<?php

namespace App\Controllers\Administrador;

use App\Controllers\BaseController;
use App\Services\ConexionEmpresaService;
use App\Models\Master\EmpresaModel;
use App\Models\Empresa\EmpleadoModel;
use App\Models\Empresa\AsistenciaModel;

use PhpOffice\PhpSpreadsheet\Style\Alignment;
use PhpOffice\PhpSpreadsheet\Style\Border;
use PhpOffice\PhpSpreadsheet\Style\Fill;
use PhpOffice\PhpSpreadsheet\Worksheet\Drawing;
use PhpOffice\PhpSpreadsheet\Worksheet\Worksheet;
use PhpOffice\PhpSpreadsheet\Writer\Xlsx;
use PhpOffice\PhpSpreadsheet\Spreadsheet;
use PhpOffice\PhpSpreadsheet\Worksheet\PageSetup;
use PhpOffice\PhpSpreadsheet\IOFactory;

class ReportesController extends BaseController
{
    private function conectarDBEmpresa()
    {
        $empresaRuc = session('empresa_contexto.ruc');

        $empresaModel = new EmpresaModel();
        $empresa = $empresaModel->getEmpresaActiva($empresaRuc);

        $conexionService = new ConexionEmpresaService();
        return $conexionService->conectar([
            'hostname' => $empresa['db_host'],
            'database' => $empresa['db_name'],
            'username' => $empresa['db_user'],
            'password' => $empresa['db_pass'],
            'port'     => $empresa['db_port'],
        ]);
    }
    /**
     * Generar reporte general de asistencia
     */
    public function exportarAsistenciaPorMes()
    {
        $db = $this->conectarDBEmpresa();
        $asistenciaModel = new AsistenciaModel();
        $asistenciaModel->setDBConnection($db);

        $asistencia = $asistenciaModel->historialAsistencia(session()->get('empresa_contexto.ruc'));

        if (empty($asistencia)) {
            return redirect()->to(empresa_url('Portal/asistencias'))->with('alerta', [
                'tipo' => 'error',
                'mensaje' => 'No hay registros disponibles para exportar.'
            ]);
        }

        // Agrupar registros por mes (YYYY-MM)
        $registrosPorMes = [];
        foreach ($asistencia as $row) {
            $mes = date('m-Y', strtotime($row['fechahora_registro']));
            $registrosPorMes[$mes][] = $row;
        }

        $spreadsheet = new Spreadsheet();
        $primeraHoja = true;
        foreach ($registrosPorMes as $mes => $registros) {

            // 🔽 ORDENAR POR FECHA Y HORA (ASC)
            usort($registros, function ($a, $b) {
                return strtotime($a['fechahora_registro']) <=> strtotime($b['fechahora_registro']);
            });

            if ($primeraHoja) {
                $sheet = $spreadsheet->getActiveSheet();
                $sheet->setTitle($mes);
                $primeraHoja = false;
            } else {
                $sheet = $spreadsheet->createSheet();
                $sheet->setTitle($mes);
            }

            $sheet->mergeCells('A1:E1');
            $sheet->mergeCells('A2:E2');
            $sheet->mergeCells('A3:E3');
            $sheet->mergeCells('A4:E4');

            $sheet->setCellValue('A2', 'REPORTE DE ASISTENCIA');
            $sheet->setCellValue('A3', 'Mes: ' . $mes);

            $sheet->getStyle('A1:A3')->applyFromArray([
                'font' => [
                    'bold' => true,
                    'size' => 14,
                ],
                'alignment' => [
                    'horizontal' => Alignment::HORIZONTAL_CENTER,
                    'vertical' => Alignment::VERTICAL_CENTER,
                ],
            ]);

            $sheet->getStyle("A4:E4")->applyFromArray([
                'borders' => [
                    'bottom' => [
                        'borderStyle' => Border::BORDER_THIN,
                    ],
                ],
            ]);

            // Encabezados
            $filaEncabezado = 5;
            $sheet->setCellValue("A$filaEncabezado", 'Empleado');
            $sheet->setCellValue("B$filaEncabezado", 'Área');
            $sheet->setCellValue("C$filaEncabezado", 'Fecha y hora');
            $sheet->setCellValue("D$filaEncabezado", 'Evento');
            $sheet->setCellValue("E$filaEncabezado", 'Firma');

            // Estilos del encabezado
            $sheet->getStyle("A$filaEncabezado:E$filaEncabezado")->applyFromArray([
                'font' => [
                    'bold' => true,
                    'size' => 12,
                ],
                'alignment' => [
                    'horizontal' => Alignment::HORIZONTAL_CENTER,
                    'vertical' => Alignment::VERTICAL_CENTER,
                ],
                'borders' => [
                    'allBorders' => [
                        'borderStyle' => Border::BORDER_THIN,
                    ],
                ],
                'fill' => [
                    'fillType' => Fill::FILL_SOLID,
                    'startColor' => ['rgb' => 'F2F2F2'],
                ],
            ]);


            $alturaImagenPx = 50;
            $alturaFilaPt = 42;
            $fila = $filaEncabezado + 1;

            foreach ($registros as $row) {
                $sheet->setCellValue("A$fila", $row['nombre_completo']);
                $sheet->setCellValue("B$fila", $row['area']);
                $sheet->setCellValue("C$fila", date("d/m/Y, h:i a", strtotime($row['fechahora_registro'])));
                $sheet->setCellValue("D$fila", $row['tipo_evento']);

                // Ajustar SIEMPRE la altura de la fila
                $sheet->getRowDimension($fila)->setRowHeight($alturaFilaPt);

                // Agregar firma si existe
                if (!empty($row['firma_path'])) {
                    $rutaFirma = WRITEPATH . 'firmas/' . $row['firma_path']; // Ajusta según tu carpeta
                    if (file_exists($rutaFirma)) {
                        $drawing = new Drawing();
                        $drawing->setPath($rutaFirma);
                        $drawing->setHeight($alturaImagenPx);
                        $drawing->setCoordinates("E$fila");
                        // Centramos mejor la firma
                        $drawing->setOffsetX(10);
                        $drawing->setOffsetY(5);
                        $drawing->setWorksheet($sheet);
                    }
                }
                $fila++;
            }
            $ultimaFila = $fila - 1;
            $sheet->getStyle("A$filaEncabezado:E$ultimaFila")->applyFromArray([
                'alignment' => [
                    'vertical' => Alignment::VERTICAL_CENTER,
                    'horizontal' => Alignment::HORIZONTAL_CENTER,
                ],
                'borders' => [
                    'allBorders' => [
                        'borderStyle' => Border::BORDER_THIN,
                        'color' => ['rgb' => '000000'],
                    ],
                ],
            ]);

            for ($i = $filaEncabezado + 1; $i <= $ultimaFila; $i++) {
                if ($i % 2 === 0) {
                    $sheet->getStyle("A$i:E$i")->applyFromArray([
                        'fill' => [
                            'fillType' => Fill::FILL_SOLID,
                            'startColor' => ['rgb' => 'FAFAFA'],
                        ],
                    ]);
                }
            }

            // Ajuste de ancho de columnas
            foreach (range('A', 'D') as $col) {
                $sheet->getColumnDimension($col)->setAutoSize(true);
            }
            $sheet->getColumnDimension('E')->setWidth(40);
        }

        $sheet->getPageSetup()->setRowsToRepeatAtTopByStartAndEnd(
            $filaEncabezado,
            $filaEncabezado
        );

        $sheet->getPageSetup()
            ->setOrientation(PageSetup::ORIENTATION_LANDSCAPE)
            ->setPaperSize(PageSetup::PAPERSIZE_A4)
            ->setFitToWidth(1)
            ->setFitToHeight(0);
        $sheet->getPageMargins()->setTop(0.6);
        $sheet->getPageMargins()->setBottom(0.6);
        $sheet->getPageMargins()->setLeft(0.5);
        $sheet->getPageMargins()->setRight(0.5);
        $sheet->getPageSetup()->setHorizontalCentered(true);
        $sheet->getHeaderFooter()->setOddFooter(
            '&LReporte de asistencia&RGenerado: &D &T'
        );

        // Limpiar cualquier buffer previo
        if (ob_get_length()) {
            ob_end_clean();
        }

        $writer = new Xlsx($spreadsheet);
        // Generar el archivo en memoria
        ob_start();
        $writer->save('php://output');
        $excelOutput = ob_get_clean();

        $filename = 'asistencias_reporte_general_' . date('Ymd_His') . '.xlsx';
        return $this->response
            ->setHeader('Content-Type', 'application/vnd.openxmlformats-officedocument.spreadsheetml.sheet')
            ->setHeader('Content-Disposition', 'attachment; filename="' . $filename . '"')
            ->setHeader('Cache-Control', 'max-age=0')
            ->setHeader('Pragma', 'public')
            ->setBody($excelOutput);
    }
    /**
     * Generar reporte del mes actual
     */
    public function exportarAsistenciaMesActual()
    {
        $db = $this->conectarDBEmpresa();
        $asistenciaModel = new AsistenciaModel();
        $asistenciaModel->setDBConnection($db);

        $periodo_actual = date('m-Y');
        list($mes, $anio) = explode('-', $periodo_actual);
        $asistencia = $asistenciaModel->historialAsistenciaMes($mes);

        if (empty($asistencia)) {
            return redirect()->to(empresa_url('Portal/asistencias'))->with('alerta', [
                'tipo' => 'error',
                'mensaje' => 'No hay registros disponibles para exportar.'
            ]);
        }

        $spreadsheet = new Spreadsheet();
        $sheet = $spreadsheet->createSheet();
        $sheet->setTitle($periodo_actual);
        $sheet->mergeCells('A1:E1');
        $sheet->mergeCells('A2:E2');
        $sheet->mergeCells('A3:E3');
        $sheet->mergeCells('A4:E4');

        $mesNombre = [
            '01' => 'Enero',
            '02' => 'Febrero',
            '03' => 'Marzo',
            '04' => 'Abril',
            '05' => 'Mayo',
            '06' => 'Junio',
            '07' => 'Julio',
            '08' => 'Agosto',
            '09' => 'Septiembre',
            '10' => 'Octubre',
            '11' => 'Noviembre',
            '12' => 'Diciembre'
        ];

        $sheet->setCellValue('A2', 'REPORTE DE ASISTENCIA');
        $sheet->setCellValue('A3', 'Mes: ' . $mesNombre[$mes]);

        $sheet->getStyle('A1:A3')->applyFromArray([
            'font' => [
                'bold' => true,
                'size' => 14,
            ],
            'alignment' => [
                'horizontal' => Alignment::HORIZONTAL_CENTER,
                'vertical' => Alignment::VERTICAL_CENTER,
            ],
        ]);

        $sheet->getStyle("A4:E4")->applyFromArray([
            'borders' => [
                'bottom' => [
                    'borderStyle' => Border::BORDER_THIN,
                ],
            ],
        ]);

        // Encabezados
        $filaEncabezado = 5;
        $sheet->setCellValue("A$filaEncabezado", 'Empleado');
        $sheet->setCellValue("B$filaEncabezado", 'Área');
        $sheet->setCellValue("C$filaEncabezado", 'Fecha y hora');
        $sheet->setCellValue("D$filaEncabezado", 'Evento');
        $sheet->setCellValue("E$filaEncabezado", 'Firma');

        // Estilos del encabezado
        $sheet->getStyle("A$filaEncabezado:E$filaEncabezado")->applyFromArray([
            'font' => [
                'bold' => true,
                'size' => 12,
            ],
            'alignment' => [
                'horizontal' => Alignment::HORIZONTAL_CENTER,
                'vertical' => Alignment::VERTICAL_CENTER,
            ],
            'borders' => [
                'allBorders' => [
                    'borderStyle' => Border::BORDER_THIN,
                ],
            ],
            'fill' => [
                'fillType' => Fill::FILL_SOLID,
                'startColor' => ['rgb' => 'F2F2F2'],
            ],
        ]);


        $alturaImagenPx = 50;
        $alturaFilaPt = 42;
        $fila = $filaEncabezado + 1;
        foreach ($asistencia as $row) {
            $sheet->setCellValue("A$fila", $row['nombre_completo']);
            $sheet->setCellValue("B$fila", $row['area']);
            $sheet->setCellValue("C$fila", date("d/m/Y, h:i a", strtotime($row['fechahora_registro'])));
            $sheet->setCellValue("D$fila", $row['tipo_evento']);

            // Ajustar SIEMPRE la altura de la fila
            $sheet->getRowDimension($fila)->setRowHeight($alturaFilaPt);

            // Agregar firma si existe
            if (!empty($row['firma_path'])) {
                $rutaFirma = WRITEPATH . 'firmas/' . $row['firma_path']; // Ajusta según tu carpeta
                if (file_exists($rutaFirma)) {
                    $drawing = new Drawing();
                    $drawing->setPath($rutaFirma);
                    $drawing->setHeight($alturaImagenPx);
                    $drawing->setCoordinates("E$fila");
                    // Centramos mejor la firma
                    $drawing->setOffsetX(10);
                    $drawing->setOffsetY(5);
                    $drawing->setWorksheet($sheet);
                }
            }
            $fila++;
        }
        $ultimaFila = $fila - 1;
        $sheet->getStyle("A$filaEncabezado:E$ultimaFila")->applyFromArray([
            'alignment' => [
                'vertical' => Alignment::VERTICAL_CENTER,
                'horizontal' => Alignment::HORIZONTAL_CENTER,
            ],
            'borders' => [
                'allBorders' => [
                    'borderStyle' => Border::BORDER_THIN,
                    'color' => ['rgb' => '000000'],
                ],
            ],
        ]);

        for ($i = $filaEncabezado + 1; $i <= $ultimaFila; $i++) {
            if ($i % 2 === 0) {
                $sheet->getStyle("A$i:E$i")->applyFromArray([
                    'fill' => [
                        'fillType' => Fill::FILL_SOLID,
                        'startColor' => ['rgb' => 'FAFAFA'],
                    ],
                ]);
            }
        }
        // Ajuste de ancho de columnas
        foreach (range('A', 'D') as $col) {
            $sheet->getColumnDimension($col)->setAutoSize(true);
        }
        $sheet->getColumnDimension('E')->setWidth(40);
        $sheet->getPageSetup()->setRowsToRepeatAtTopByStartAndEnd(
            $filaEncabezado,
            $filaEncabezado
        );

        $sheet->getPageSetup()
            ->setOrientation(PageSetup::ORIENTATION_LANDSCAPE)
            ->setPaperSize(PageSetup::PAPERSIZE_A4)
            ->setFitToWidth(1)
            ->setFitToHeight(0);
        $sheet->getPageMargins()->setTop(0.6);
        $sheet->getPageMargins()->setBottom(0.6);
        $sheet->getPageMargins()->setLeft(0.5);
        $sheet->getPageMargins()->setRight(0.5);
        $sheet->getPageSetup()->setHorizontalCentered(true);
        $sheet->getHeaderFooter()->setOddFooter(
            '&LReporte de asistencia&RGenerado: &D &T'
        );

        // Limpiar cualquier buffer previo
        if (ob_get_length()) {
            ob_end_clean();
        }

        $writer = new Xlsx($spreadsheet);
        // Generar el archivo en memoria
        ob_start();
        $writer->save('php://output');
        $excelOutput = ob_get_clean();

        $filename = 'asistencias_reporte_mes_actual_' . date('Ymd_His') . '.xlsx';
        return $this->response
            ->setHeader('Content-Type', 'application/vnd.openxmlformats-officedocument.spreadsheetml.sheet')
            ->setHeader('Content-Disposition', 'attachment; filename="' . $filename . '"')
            ->setHeader('Cache-Control', 'max-age=0')
            ->setHeader('Pragma', 'public')
            ->setBody($excelOutput);
    }
    /**
     * Generar reporte por trabajador DNI y mes actual
     */
    public function exportarAsistenciaDNI_MesActual(string $dni)
    {
        $db = $this->conectarDBEmpresa();
        $asistenciaModel = new AsistenciaModel();
        $asistenciaModel->setDBConnection($db);

        $plantilla = WRITEPATH . 'formatos/Control_asistencia_dni_mes.xlsx';

        if (!is_readable($plantilla)) {
            log_message('error', 'No se puede leer la plantilla Excel en ' . $plantilla);
            throw new \RuntimeException('No se puede leer la plantilla Excel');
        }

        $spreadsheet = IOFactory::load($plantilla);
        $worksheet = $spreadsheet->getActiveSheet();

        // LIMPIAR CABECERA
        $worksheet->setCellValue("C8", "");
        $worksheet->setCellValue("C11", "");
        $worksheet->setCellValue("C12", "");
        $worksheet->setCellValue("C13", "");

        $Cabecera = $asistenciaModel->historialCabecera($dni);
        if (empty($Cabecera)) {
            return redirect()->to(empresa_url('Portal/asistencias'))->with('alerta', [
                'tipo' => 'error',
                'mensaje' => 'El trabajador seleccionado no está registrado.'
            ]);
        }

        $mesNombre = [
            '01' => 'Enero',
            '02' => 'Febrero',
            '03' => 'Marzo',
            '04' => 'Abril',
            '05' => 'Mayo',
            '06' => 'Junio',
            '07' => 'Julio',
            '08' => 'Agosto',
            '09' => 'Septiembre',
            '10' => 'Octubre',
            '11' => 'Noviembre',
            '12' => 'Diciembre'
        ];

        $mes = date('m');
        $cabeceraMes = $mesNombre[$mes] . " " . date('Y');
        foreach ($Cabecera as $dato) {
            $worksheet->setCellValue("C8", $cabeceraMes);
            $worksheet->setCellValue("C11", $dato['nombre_completo']);
            $worksheet->setCellValue("C12", $dni);
            $worksheet->setCellValue("C13", $dato['area']);
        }

        $worksheet->getStyle('B8:C8')->getFont()->setBold(true);
        $worksheet->getStyle("C6:C13")->applyFromArray([
            'alignment' => [
                'horizontal' => Alignment::HORIZONTAL_LEFT,
                'vertical'   => Alignment::VERTICAL_CENTER,
            ]
        ]);

        $alturaImagenPx = 50;
        $alturaFilaPt = 42;
        $fila = 16;

        $listaAsistencia = $asistenciaModel->historialAsistenciaDNI_Mes($dni, $mes);
        if (empty($listaAsistencia)) {
            return redirect()->to(empresa_url('Portal/asistencias'))
                ->with('alerta', [
                    'tipo' => 'error',
                    'mensaje' => 'Este trabajador no tiene registros de asistencia.'
                ]);
        }

        foreach ($listaAsistencia as $value) {
            $tipoEvento = strtolower($value['tipo_evento']); // entrada / salida

            $worksheet->setCellValue("B$fila", $value['tipo_evento']);
            $worksheet->setCellValue("C$fila", date('d-m-Y', strtotime($value['fecha'])));
            $worksheet->setCellValue("D$fila", date('h:i a', strtotime($value['hora'])));
            // Ajustar SIEMPRE la altura de la fila
            $worksheet->getRowDimension($fila)->setRowHeight($alturaFilaPt);

            $borderStyle = ($tipoEvento === 'salida') ? Border::BORDER_MEDIUM : Border::BORDER_THIN;
            $worksheet->getStyle("B$fila:E$fila")->applyFromArray([
                'alignment' => [
                    'horizontal' => Alignment::HORIZONTAL_CENTER,
                    'vertical'   => Alignment::VERTICAL_CENTER,
                ],
                'borders' => [
                    'bottom' => [
                        'borderStyle' => $borderStyle
                    ],
                ]
            ]);

            // Agregar firma si existe
            if (!empty($value['firma_path'])) {
                $rutaFirma = WRITEPATH . 'firmas/' . $value['firma_path']; // Ajusta según tu carpeta
                if (file_exists($rutaFirma)) {
                    $drawing = new Drawing();
                    $drawing->setPath($rutaFirma);
                    $drawing->setHeight($alturaImagenPx);
                    $drawing->setCoordinates("E$fila");
                    // Centramos mejor la firma
                    $drawing->setOffsetX(10);
                    $drawing->setOffsetY(5);
                    $drawing->setWorksheet($worksheet);
                }
            }
            $fila++;
        }

        if (ob_get_length()) {
            ob_end_clean();
        }

        ob_start();
        $writer = new Xlsx($spreadsheet);
        $writer->save('php://output');
        $excelOutput = ob_get_clean();

        $spreadsheet->disconnectWorksheets();
        unset($spreadsheet);

        $filename = 'asistencias_reporte_' . $dni . '_' . $mesNombre[$mes] . date('Y') . '_' . time() . '.xlsx';
        return $this->response
            ->setHeader('Content-Type', 'application/vnd.openxmlformats-officedocument.spreadsheetml.sheet')
            ->setHeader('Content-Disposition', 'attachment; filename="' . $filename . '"')
            ->setHeader('Cache-Control', 'max-age=0')
            ->setHeader('Pragma', 'public')
            ->setBody($excelOutput);
    }
    /**
     * Generar reporte por trabajador DNI y un mes específico
     *
     * $data = ['dni' => '87948749', 'anio_mes' => '2026-01']
     */
    public function exportarAsistenciaDNI_AnioMes($dni, $anio_mes)
    {
        $db = $this->conectarDBEmpresa();
        $asistenciaModel = new AsistenciaModel();
        $asistenciaModel->setDBConnection($db);

        $plantilla = WRITEPATH . 'formatos/Control_asistencia_dni_mes.xlsx';

        if (!is_readable($plantilla)) {
            log_message('error', 'No se puede leer la plantilla Excel en ' . $plantilla);
            throw new \RuntimeException('No se puede leer la plantilla Excel');
        }

        $spreadsheet = IOFactory::load($plantilla);
        $worksheet = $spreadsheet->getActiveSheet();

        // LIMPIAR CABECERA
        $worksheet->setCellValue("C8", "");
        $worksheet->setCellValue("C11", "");
        $worksheet->setCellValue("C12", "");
        $worksheet->setCellValue("C13", "");

        list($anio, $mes) = explode('-', $anio_mes);

        $Cabecera = $asistenciaModel->historialCabecera($dni);
        if (empty($Cabecera)) {
            return redirect()->to(empresa_url('Portal/asistencias'))->with('alerta', [
                'tipo' => 'error',
                'mensaje' => 'El trabajador seleccionado no está registrado.'
            ]);
        }

        $mesNombre = [
            '01' => 'Enero',
            '02' => 'Febrero',
            '03' => 'Marzo',
            '04' => 'Abril',
            '05' => 'Mayo',
            '06' => 'Junio',
            '07' => 'Julio',
            '08' => 'Agosto',
            '09' => 'Septiembre',
            '10' => 'Octubre',
            '11' => 'Noviembre',
            '12' => 'Diciembre'
        ];


        $cabeceraMes = $mesNombre[$mes] . " " . $anio;
        foreach ($Cabecera as $dato) {
            $worksheet->setCellValue("C8", $cabeceraMes);
            $worksheet->setCellValue("C11", $dato['nombre_completo']);
            $worksheet->setCellValue("C12", $dni);
            $worksheet->setCellValue("C13", $dato['area']);
        }

        $worksheet->getStyle('B8:C8')->getFont()->setBold(true);
        $worksheet->getStyle("C6:C13")->applyFromArray([
            'alignment' => [
                'horizontal' => Alignment::HORIZONTAL_LEFT,
                'vertical'   => Alignment::VERTICAL_CENTER,
            ]
        ]);

        $alturaImagenPx = 50;
        $alturaFilaPt = 42;
        $fila = 16;

        $listaAsistencia = $asistenciaModel->historialAsistenciaDNI_AnioMes($dni, $anio, $mes);
        if (empty($listaAsistencia)) {
            return redirect()->to(empresa_url('Portal/asistencias'))
                ->with('alerta', [
                    'tipo' => 'error',
                    'mensaje' => 'Este trabajador no tiene registros de asistencia.'
                ]);
        }

        foreach ($listaAsistencia as $value) {
            $tipoEvento = strtolower($value['tipo_evento']); // entrada / salida

            $worksheet->setCellValue("B$fila", $value['tipo_evento']);
            $worksheet->setCellValue("C$fila", date('d-m-Y', strtotime($value['fecha'])));
            $worksheet->setCellValue("D$fila", date('h:i a', strtotime($value['hora'])));
            // Ajustar SIEMPRE la altura de la fila
            $worksheet->getRowDimension($fila)->setRowHeight($alturaFilaPt);

            $borderStyle = ($tipoEvento === 'salida') ? Border::BORDER_MEDIUM : Border::BORDER_THIN;
            $worksheet->getStyle("B$fila:E$fila")->applyFromArray([
                'alignment' => [
                    'horizontal' => Alignment::HORIZONTAL_CENTER,
                    'vertical'   => Alignment::VERTICAL_CENTER,
                ],
                'borders' => [
                    'bottom' => [
                        'borderStyle' => $borderStyle
                    ],
                ]
            ]);

            // Agregar firma si existe
            if (!empty($value['firma_path'])) {
                $rutaFirma = WRITEPATH . 'firmas/' . $value['firma_path']; // Ajusta según tu carpeta
                if (file_exists($rutaFirma)) {
                    $drawing = new Drawing();
                    $drawing->setPath($rutaFirma);
                    $drawing->setHeight($alturaImagenPx);
                    $drawing->setCoordinates("E$fila");
                    // Centramos mejor la firma
                    $drawing->setOffsetX(10);
                    $drawing->setOffsetY(5);
                    $drawing->setWorksheet($worksheet);
                }
            }
            $fila++;
        }

        if (ob_get_length()) {
            ob_end_clean();
        }

        ob_start();
        $writer = new Xlsx($spreadsheet);
        $writer->save('php://output');
        $excelOutput = ob_get_clean();

        $spreadsheet->disconnectWorksheets();
        unset($spreadsheet);

        $filename = 'asistencias_reporte_' . $dni . '_' . $mesNombre[$mes] . $anio . '_' . time() . '.xlsx';
        return $this->response
            ->setHeader('Content-Type', 'application/vnd.openxmlformats-officedocument.spreadsheetml.sheet')
            ->setHeader('Content-Disposition', 'attachment; filename="' . $filename . '"')
            ->setHeader('Cache-Control', 'max-age=0')
            ->setHeader('Pragma', 'public')
            ->setBody($excelOutput);
    }
    /**
     * Generar general de trabajadores mes actual
     */
    public function exportarAsistenciaGeneralMesActual()
    {
        $db = $this->conectarDBEmpresa();
        $asistenciaModel = new AsistenciaModel();
        $asistenciaModel->setDBConnection($db);

        $plantilla = WRITEPATH . 'formatos/Control_asistencia_dni_mes.xlsx';

        if (!is_readable($plantilla)) {
            log_message('error', 'No se puede leer la plantilla Excel en ' . $plantilla);
            throw new \RuntimeException('No se puede leer la plantilla Excel');
        }

        $mes  = date('m');
        $anio = date('Y');

        $listaEmpleados = $asistenciaModel->historialCabeceraTodos();
        if (empty($listaEmpleados)) {
            return redirect()->to(empresa_url('Portal/asistencias'))
                ->with('alerta', [
                    'tipo' => 'error',
                    'mensaje' => 'No se encontró registros de asistencia.'
                ]);
        }

        $mesNombre = [
            '01' => 'Enero',
            '02' => 'Febrero',
            '03' => 'Marzo',
            '04' => 'Abril',
            '05' => 'Mayo',
            '06' => 'Junio',
            '07' => 'Julio',
            '08' => 'Agosto',
            '09' => 'Septiembre',
            '10' => 'Octubre',
            '11' => 'Noviembre',
            '12' => 'Diciembre'
        ];
        $nombreMes = $mesNombre[$mes] . " " . $anio;

        // 📌 Libro final
        $spreadsheetFinal = new Spreadsheet();
        $spreadsheetFinal->removeSheetByIndex(0);
        foreach ($listaEmpleados as $emp) {
            // 📌 Cargar plantilla NUEVA
            $tmpSpreadsheet = IOFactory::load($plantilla);
            $sheet = $tmpSpreadsheet->getActiveSheet();

            // 📌 Datos trabajador
            $sheet->setCellValue("C11", $emp['nombre_completo']);
            $sheet->setCellValue("C12", $emp['dni']);
            $sheet->setCellValue("C13", $emp['area']);
            $sheet->setCellValue("C8", $nombreMes);

            $sheet->getStyle('B8:C8')->getFont()->setBold(true);
            $sheet->getStyle("C6:C13")->applyFromArray([
                'alignment' => [
                    'horizontal' => Alignment::HORIZONTAL_LEFT,
                    'vertical'   => Alignment::VERTICAL_CENTER,
                ]
            ]);

            $alturaImagenPx = 50;
            $alturaFilaPt = 42;

            // 📌 Historial
            $dni = $emp['dni'];
            $fila = 16;
            $listaAsistencia = $asistenciaModel->historialAsistenciaDNI_Mes($dni, $mes);
            foreach ($listaAsistencia as $row) {
                $sheet->setCellValue("B$fila", $row['tipo_evento']);
                $sheet->setCellValue("C$fila", date('d-m-Y', strtotime($row['fecha'])));
                $sheet->setCellValue("D$fila", date('h:i a', strtotime($row['hora'])));

                $sheet->getRowDimension($fila)->setRowHeight($alturaFilaPt);
                $tipoEvento = strtolower($row['tipo_evento']);
                $borderStyle = ($tipoEvento === 'salida') ? Border::BORDER_MEDIUM : Border::BORDER_THIN;
                $sheet->getStyle("B$fila:E$fila")->applyFromArray([
                    'alignment' => [
                        'horizontal' => Alignment::HORIZONTAL_CENTER,
                        'vertical'   => Alignment::VERTICAL_CENTER,
                    ],
                    'borders' => [
                        'bottom' => [
                            'borderStyle' => $borderStyle
                        ],
                    ]
                ]);

                // Agregar firma si existe
                if (!empty($row['firma_path'])) {
                    $rutaFirma = WRITEPATH . 'firmas/' . $row['firma_path']; // Ajusta según tu carpeta
                    if (file_exists($rutaFirma)) {
                        $drawing = new Drawing();
                        $drawing->setPath($rutaFirma);
                        $drawing->setHeight($alturaImagenPx);
                        $drawing->setCoordinates("E$fila");
                        // Centramos mejor la firma
                        $drawing->setOffsetX(10);
                        $drawing->setOffsetY(5);
                        $drawing->setWorksheet($sheet);
                    }
                }
                $fila++;
            }

            // 📌 Mover hoja al libro final
            $sheet->setTitle(substr($emp['nombre_completo'], 0, 28));
            $spreadsheetFinal->addExternalSheet($sheet);

            // 📌 Liberar plantilla temporal
            $tmpSpreadsheet->disconnectWorksheets();
            unset($tmpSpreadsheet);
        }

        // Preparar salida
        if (ob_get_length()) {
            ob_end_clean();
        }

        // $writer = new Xlsx($spreadsheet);
        $writer = new Xlsx($spreadsheetFinal);
        ob_start();
        $writer->save('php://output');
        $excelOutput = ob_get_clean();

        // $spreadsheet->disconnectWorksheets();
        $spreadsheetFinal->disconnectWorksheets();
        unset($spreadsheet);

        $filename = 'Asistencias_' . date('m_Y') . '.xlsx';

        return $this->response
            ->setHeader('Content-Type', 'application/vnd.openxmlformats-officedocument.spreadsheetml.sheet')
            ->setHeader('Content-Disposition', 'attachment; filename="' . $filename . '"')
            ->setHeader('Cache-Control', 'max-age=0')
            ->setHeader('Pragma', 'public')
            ->setBody($excelOutput);
    }
    /**
     * Devuelve los años en que se registró asistencias en JSON
     */
    public function AniosPorTrabajador($dni)
    {
        $db = $this->conectarDBEmpresa();
        $asistencia = new AsistenciaModel();
        $asistencia->setDBConnection($db);

        $anios = $asistencia->getAniosAsistencia_DNI($dni);
        return $this->response->setJSON([
            'data' => $anios
        ]);
    }
}
