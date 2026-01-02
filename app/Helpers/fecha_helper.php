<?php

function fecha_larga_es(string $fecha): string
{
    $dias = [
        'Sunday'    => 'Domingo',
        'Monday'    => 'Lunes',
        'Tuesday'   => 'Martes',
        'Wednesday' => 'Miércoles',
        'Thursday'  => 'Jueves',
        'Friday'    => 'Viernes',
        'Saturday'  => 'Sábado'
    ];

    $meses = [
        'January'   => 'enero',
        'February'  => 'febrero',
        'March'     => 'marzo',
        'April'     => 'abril',
        'May'       => 'mayo',
        'June'      => 'junio',
        'July'      => 'julio',
        'August'    => 'agosto',
        'September' => 'septiembre',
        'October'   => 'octubre',
        'November'  => 'noviembre',
        'December'  => 'diciembre'
    ];
    $diaIngles  = date('l', strtotime($fecha));
    $mesIngles  = date('F', strtotime($fecha));
    $diaNumero  = date('d', strtotime($fecha));

    return $dias[$diaIngles] . ' ' . $diaNumero . ' de ' . $meses[$mesIngles];
}
