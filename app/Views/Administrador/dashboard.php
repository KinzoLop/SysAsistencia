<?= $this->extend('Layout/LayoutAdmin') ?>
<?= $this->section('contenido') ?>
<div class="row">
    <div class="col-md-6 col-lg-6 mb-4">
        <div class="card h-100">
            <div class="card-header">
                <h4 class="card-title" style="text-align: center;">Trabajadores en actividad</h4>
                <h6 class="card-subtitle text-muted" style="text-align: center;">Colores según el tiempo transcurrido desde el registro de entrada</h6>
            </div>
            <div class="card-header pt-0">
                <div class="d-flex gap-4" style="justify-content: center;">
                    <span class="badge bg-success">Hoy</span>
                    <span class="badge bg-warning">Ayer</span>
                    <span class="badge bg-info">Hace 2–3 días</span>
                    <span class="badge bg-danger">+3 días</span>
                </div>
            </div>
            <div class="card-body">
                <table id="tbl_Activos" class="display compact" style="width: 100%;"></table>
            </div>
        </div>
    </div>
    <div class="col-md-6 col-lg-6 mb-4">
        <div class="row">
            <div class="col-xl-6 col-md-6 col-sm-3 col-6 mb-4">
                <div class="card">
                    <div class="card-body p-1">
                        <span class="fw-semibold d-block mb-1" style="text-align: center;">Activos</span>
                        <h3 id="kpi-activos" class="card-title mb-2" style="text-align: center;">0</h3>
                        <small class="text-success fw-semibold"><i class="bx bx-up-arrow-alt"></i></small>
                    </div>
                </div>
            </div>
            <div class="col-xl-6 col-md-6 col-sm-3 col-6 mb-4">
                <div class="card">
                    <div class="card-body p-1">
                        <span class="fw-semibold d-block mb-1" style="text-align: center;">Ingresos</span>
                        <h3 id="kpi-entradas" class="card-title text-nowrap mb-2" style="text-align: center;">0</h3>
                        <!-- <small class="text-success fw-semibold"><i class="bx bx-up-arrow-alt"></i></small> -->
                        <small class="text-success fw-semibold"><i class="bx bx-arrow-to-top"></i></small>
                    </div>
                </div>
            </div>
            <div class="col-xl-6 col-md-6 col-sm-3 col-6 mb-4">
                <div class="card">
                    <div class="card-body p-1">
                        <span class="fw-semibold d-block mb-1" style="text-align: center;">Salidas</span>
                        <h3 id="kpi-salidas" class="card-title text-nowrap mb-2" style="text-align: center;">0</h3>
                        <!-- <small class="text-danger fw-semibold"><i class="bx bx-down-arrow-alt"></i></small> -->
                        <small class="text-danger fw-semibold"><i class="bx bx-arrow-to-bottom"></i></small>
                    </div>
                </div>
            </div>
            <div class="col-xl-6 col-md-6 col-sm-3 col-6 mb-4">
                <div class="card">
                    <div class="card-body p-1">
                        <span class="fw-semibold d-block mb-1" style="text-align: center;">Pendientes</span>
                        <h3 id="kpi-pendientes" class="card-title mb-2" style="text-align: center;">0</h3>
                        <small class="text-success fw-semibold"><i class="bx bx-up-arrow-alt"></i></small>
                    </div>
                </div>
            </div>
            <div class="col-12">
                <div class="card">
                    <div class="card-body">
                        <canvas id="chartEntradasSalidas" height="250"></canvas>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
<div class="row">
    <div class="col-xs-12 col-md-12 col-lg-9 col-xl-6 mb-4">
        <div class="card">
            <div class="card-header">
                <div class="card-title mb-0">
                    <h4 class="m-0 me-2" style="text-align: center;">Horas trabajadas de hoy</h4>
                    <!-- <small class="text-muted">42.82k Total Sales</small> -->
                </div>
            </div>
            <div class="card-body">
                <table id="tbl_horasTrabajador" class="display compact" style="width: 100%;"></table>
            </div>
        </div>
    </div>
    <div class="col-xs-12 col-md-12 col-lg-12 col-xl-12 mb-4">
        <div class="card">
            <div class="card-header">
                <h4 class="card-title p-0 m-0" style="text-align: center;">Horas trabajadas de la semana en curso</h4>
            </div>
            <!-- <div class="card-header py-0">
                <div class="d-flex justify-content-between align-items-center">
                    <button id="semanaAnterior" class="btn btn-sm btn-outline-primary">◀ Semana</button>
                    <span id="labelSemana" class="fw-bold"></span>
                    <button id="semanaSiguiente" class="btn btn-sm btn-outline-primary">Semana ▶</button>
                </div>
            </div> -->
            <div class="card-header">
                <select name="filtrotrabajador_chathorastrabajadas" id="filtrotrabajador_chathorastrabajadas" class="form-select">
                    <!-- <option value="" selected hidden>-- Seleccionar --</option> -->
                </select>
            </div>
            <div class="card-body w-100">
                <canvas id="chartHorasSemana"></canvas>
            </div>
        </div>
    </div>
</div>
<!-- <div class="row">
    <div class="col-12 col-lg-8 order-2 order-md-3 order-lg-2 mb-4">
        <div class="card">
            <div class="row row-bordered g-0">
                <div class="col-md-8">
                    <h5 class="card-header m-0 me-2 pb-3">Total Revenue</h5>
                    <div id="totalRevenueChart" class="px-2" style="min-height: 315px;">
                        <div id="apexchartssu5wmj7v" class="apexcharts-canvas apexchartssu5wmj7v apexcharts-theme-light" style="width: 512px; height: 300px;"><svg id="SvgjsSvg4297" width="512" height="300" xmlns="http://www.w3.org/2000/svg" version="1.1" xmlns:xlink="http://www.w3.org/1999/xlink" xmlns:svgjs="http://svgjs.dev" class="apexcharts-svg" xmlns:data="ApexChartsNS" transform="translate(0, 0)" style="background: transparent;">
                                <foreignObject x="0" y="0" width="512" height="300">
                                    <div class="apexcharts-legend apexcharts-align-left apx-legend-position-top" xmlns="http://www.w3.org/1999/xhtml" style="right: 0px; position: absolute; left: 0px; top: 4px; max-height: 150px;">
                                        <div class="apexcharts-legend-series" rel="1" seriesname="2021" data:collapsed="false" style="margin: 2px 10px;"><span class="apexcharts-legend-marker" rel="1" data:collapsed="false" style="background: rgb(105, 108, 255) !important; color: rgb(105, 108, 255); height: 8px; width: 8px; left: -3px; top: 0px; border-width: 0px; border-color: rgb(255, 255, 255); border-radius: 12px;"></span><span class="apexcharts-legend-text" rel="1" i="0" data:default-text="2021" data:collapsed="false" style="color: rgb(161, 172, 184); font-size: 12px; font-weight: 400; font-family: Helvetica, Arial, sans-serif;">2021</span></div>
                                        <div class="apexcharts-legend-series" rel="2" seriesname="2020" data:collapsed="false" style="margin: 2px 10px;"><span class="apexcharts-legend-marker" rel="2" data:collapsed="false" style="background: rgb(3, 195, 236) !important; color: rgb(3, 195, 236); height: 8px; width: 8px; left: -3px; top: 0px; border-width: 0px; border-color: rgb(255, 255, 255); border-radius: 12px;"></span><span class="apexcharts-legend-text" rel="2" i="1" data:default-text="2020" data:collapsed="false" style="color: rgb(161, 172, 184); font-size: 12px; font-weight: 400; font-family: Helvetica, Arial, sans-serif;">2020</span></div>
                                    </div>
                                    <style type="text/css">
                                        .apexcharts-legend {
                                            display: flex;
                                            overflow: auto;
                                            padding: 0 10px;
                                        }

                                        .apexcharts-legend.apx-legend-position-bottom,
                                        .apexcharts-legend.apx-legend-position-top {
                                            flex-wrap: wrap
                                        }

                                        .apexcharts-legend.apx-legend-position-right,
                                        .apexcharts-legend.apx-legend-position-left {
                                            flex-direction: column;
                                            bottom: 0;
                                        }

                                        .apexcharts-legend.apx-legend-position-bottom.apexcharts-align-left,
                                        .apexcharts-legend.apx-legend-position-top.apexcharts-align-left,
                                        .apexcharts-legend.apx-legend-position-right,
                                        .apexcharts-legend.apx-legend-position-left {
                                            justify-content: flex-start;
                                        }

                                        .apexcharts-legend.apx-legend-position-bottom.apexcharts-align-center,
                                        .apexcharts-legend.apx-legend-position-top.apexcharts-align-center {
                                            justify-content: center;
                                        }

                                        .apexcharts-legend.apx-legend-position-bottom.apexcharts-align-right,
                                        .apexcharts-legend.apx-legend-position-top.apexcharts-align-right {
                                            justify-content: flex-end;
                                        }

                                        .apexcharts-legend-series {
                                            cursor: pointer;
                                            line-height: normal;
                                        }

                                        .apexcharts-legend.apx-legend-position-bottom .apexcharts-legend-series,
                                        .apexcharts-legend.apx-legend-position-top .apexcharts-legend-series {
                                            display: flex;
                                            align-items: center;
                                        }

                                        .apexcharts-legend-text {
                                            position: relative;
                                            font-size: 14px;
                                        }

                                        .apexcharts-legend-text *,
                                        .apexcharts-legend-marker * {
                                            pointer-events: none;
                                        }

                                        .apexcharts-legend-marker {
                                            position: relative;
                                            display: inline-block;
                                            cursor: pointer;
                                            margin-right: 3px;
                                            border-style: solid;
                                        }

                                        .apexcharts-legend.apexcharts-align-right .apexcharts-legend-series,
                                        .apexcharts-legend.apexcharts-align-left .apexcharts-legend-series {
                                            display: inline-block;
                                        }

                                        .apexcharts-legend-series.apexcharts-no-click {
                                            cursor: auto;
                                        }

                                        .apexcharts-legend .apexcharts-hidden-zero-series,
                                        .apexcharts-legend .apexcharts-hidden-null-series {
                                            display: none !important;
                                        }

                                        .apexcharts-inactive-legend {
                                            opacity: 0.45;
                                        }
                                    </style>
                                </foreignObject>
                                <g id="SvgjsG4299" class="apexcharts-inner apexcharts-graphical" transform="translate(54.55908203125, 53)">
                                    <defs id="SvgjsDefs4298">
                                        <linearGradient id="SvgjsLinearGradient4303" x1="0" y1="0" x2="0" y2="1">
                                            <stop id="SvgjsStop4304" stop-opacity="0.4" stop-color="rgba(216,227,240,0.4)" offset="0"></stop>
                                            <stop id="SvgjsStop4305" stop-opacity="0.5" stop-color="rgba(190,209,230,0.5)" offset="1"></stop>
                                            <stop id="SvgjsStop4306" stop-opacity="0.5" stop-color="rgba(190,209,230,0.5)" offset="1"></stop>
                                        </linearGradient>
                                        <clipPath id="gridRectMasksu5wmj7v">
                                            <rect id="SvgjsRect4308" width="447.44091796875" height="222.269332818985" x="-5" y="-3" rx="0" ry="0" opacity="1" stroke-width="0" stroke="none" stroke-dasharray="0" fill="#fff"></rect>
                                        </clipPath>
                                        <clipPath id="forecastMasksu5wmj7v"></clipPath>
                                        <clipPath id="nonForecastMasksu5wmj7v"></clipPath>
                                        <clipPath id="gridRectMarkerMasksu5wmj7v">
                                            <rect id="SvgjsRect4309" width="441.44091796875" height="220.269332818985" x="-2" y="-2" rx="0" ry="0" opacity="1" stroke-width="0" stroke="none" stroke-dasharray="0" fill="#fff"></rect>
                                        </clipPath>
                                    </defs>
                                    <rect id="SvgjsRect4307" width="18.74746791294643" height="216.269332818985" x="140.50843508584157" y="0" rx="0" ry="0" opacity="1" stroke-width="0" stroke-dasharray="3" fill="url(#SvgjsLinearGradient4303)" class="apexcharts-xcrosshairs" y2="216.269332818985" filter="none" fill-opacity="0.9" x1="140.50843508584157" x2="140.50843508584157"></rect>
                                    <g id="SvgjsG4329" class="apexcharts-xaxis" transform="translate(0, 0)">
                                        <g id="SvgjsG4330" class="apexcharts-xaxis-texts-g" transform="translate(0, -4)"><text id="SvgjsText4332" font-family="Helvetica, Arial, sans-serif" x="31.245779854910715" y="245.269332818985" text-anchor="middle" dominant-baseline="auto" font-size="13px" font-weight="400" fill="#a1acb8" class="apexcharts-text apexcharts-xaxis-label " style="font-family: Helvetica, Arial, sans-serif;">
                                                <tspan id="SvgjsTspan4333">Jan</tspan>
                                                <title>Jan</title>
                                            </text><text id="SvgjsText4335" font-family="Helvetica, Arial, sans-serif" x="93.73733956473214" y="245.269332818985" text-anchor="middle" dominant-baseline="auto" font-size="13px" font-weight="400" fill="#a1acb8" class="apexcharts-text apexcharts-xaxis-label " style="font-family: Helvetica, Arial, sans-serif;">
                                                <tspan id="SvgjsTspan4336">Feb</tspan>
                                                <title>Feb</title>
                                            </text><text id="SvgjsText4338" font-family="Helvetica, Arial, sans-serif" x="156.22889927455356" y="245.269332818985" text-anchor="middle" dominant-baseline="auto" font-size="13px" font-weight="400" fill="#a1acb8" class="apexcharts-text apexcharts-xaxis-label " style="font-family: Helvetica, Arial, sans-serif;">
                                                <tspan id="SvgjsTspan4339">Mar</tspan>
                                                <title>Mar</title>
                                            </text><text id="SvgjsText4341" font-family="Helvetica, Arial, sans-serif" x="218.720458984375" y="245.269332818985" text-anchor="middle" dominant-baseline="auto" font-size="13px" font-weight="400" fill="#a1acb8" class="apexcharts-text apexcharts-xaxis-label " style="font-family: Helvetica, Arial, sans-serif;">
                                                <tspan id="SvgjsTspan4342">Apr</tspan>
                                                <title>Apr</title>
                                            </text><text id="SvgjsText4344" font-family="Helvetica, Arial, sans-serif" x="281.21201869419644" y="245.269332818985" text-anchor="middle" dominant-baseline="auto" font-size="13px" font-weight="400" fill="#a1acb8" class="apexcharts-text apexcharts-xaxis-label " style="font-family: Helvetica, Arial, sans-serif;">
                                                <tspan id="SvgjsTspan4345">May</tspan>
                                                <title>May</title>
                                            </text><text id="SvgjsText4347" font-family="Helvetica, Arial, sans-serif" x="343.7035784040179" y="245.269332818985" text-anchor="middle" dominant-baseline="auto" font-size="13px" font-weight="400" fill="#a1acb8" class="apexcharts-text apexcharts-xaxis-label " style="font-family: Helvetica, Arial, sans-serif;">
                                                <tspan id="SvgjsTspan4348">Jun</tspan>
                                                <title>Jun</title>
                                            </text><text id="SvgjsText4350" font-family="Helvetica, Arial, sans-serif" x="406.19513811383933" y="245.269332818985" text-anchor="middle" dominant-baseline="auto" font-size="13px" font-weight="400" fill="#a1acb8" class="apexcharts-text apexcharts-xaxis-label " style="font-family: Helvetica, Arial, sans-serif;">
                                                <tspan id="SvgjsTspan4351">Jul</tspan>
                                                <title>Jul</title>
                                            </text></g>
                                    </g>
                                    <g id="SvgjsG4366" class="apexcharts-grid">
                                        <g id="SvgjsG4367" class="apexcharts-gridlines-horizontal">
                                            <line id="SvgjsLine4369" x1="0" y1="0" x2="437.44091796875" y2="0" stroke="#eceef1" stroke-dasharray="0" stroke-linecap="butt" class="apexcharts-gridline"></line>
                                            <line id="SvgjsLine4370" x1="0" y1="43.253866563797" x2="437.44091796875" y2="43.253866563797" stroke="#eceef1" stroke-dasharray="0" stroke-linecap="butt" class="apexcharts-gridline"></line>
                                            <line id="SvgjsLine4371" x1="0" y1="86.507733127594" x2="437.44091796875" y2="86.507733127594" stroke="#eceef1" stroke-dasharray="0" stroke-linecap="butt" class="apexcharts-gridline"></line>
                                            <line id="SvgjsLine4372" x1="0" y1="129.76159969139098" x2="437.44091796875" y2="129.76159969139098" stroke="#eceef1" stroke-dasharray="0" stroke-linecap="butt" class="apexcharts-gridline"></line>
                                            <line id="SvgjsLine4373" x1="0" y1="173.015466255188" x2="437.44091796875" y2="173.015466255188" stroke="#eceef1" stroke-dasharray="0" stroke-linecap="butt" class="apexcharts-gridline"></line>
                                            <line id="SvgjsLine4374" x1="0" y1="216.269332818985" x2="437.44091796875" y2="216.269332818985" stroke="#eceef1" stroke-dasharray="0" stroke-linecap="butt" class="apexcharts-gridline"></line>
                                        </g>
                                        <g id="SvgjsG4368" class="apexcharts-gridlines-vertical"></g>
                                        <line id="SvgjsLine4376" x1="0" y1="216.269332818985" x2="437.44091796875" y2="216.269332818985" stroke="transparent" stroke-dasharray="0" stroke-linecap="butt"></line>
                                        <line id="SvgjsLine4375" x1="0" y1="1" x2="0" y2="216.269332818985" stroke="transparent" stroke-dasharray="0" stroke-linecap="butt"></line>
                                    </g>
                                    <g id="SvgjsG4310" class="apexcharts-bar-series apexcharts-plot-series">
                                        <g id="SvgjsG4311" class="apexcharts-series" seriesName="2021" rel="1" data:realIndex="0">
                                            <path id="SvgjsPath4313" d="M 21.8720458984375 119.76159969139098L 21.8720458984375 61.90463987655639Q 21.8720458984375 51.90463987655639 31.8720458984375 51.90463987655639L 24.619513811383925 51.90463987655639Q 34.619513811383925 51.90463987655639 34.619513811383925 61.90463987655639L 34.619513811383925 61.90463987655639L 34.619513811383925 119.76159969139098Q 34.619513811383925 129.76159969139098 24.619513811383925 129.76159969139098L 31.8720458984375 129.76159969139098Q 21.8720458984375 129.76159969139098 21.8720458984375 119.76159969139098z" fill="rgba(105,108,255,0.85)" fill-opacity="1" stroke="#ffffff" stroke-opacity="1" stroke-linecap="round" stroke-width="6" stroke-dasharray="0" class="apexcharts-bar-area" index="0" clip-path="url(#gridRectMasksu5wmj7v)" pathTo="M 21.8720458984375 119.76159969139098L 21.8720458984375 61.90463987655639Q 21.8720458984375 51.90463987655639 31.8720458984375 51.90463987655639L 24.619513811383925 51.90463987655639Q 34.619513811383925 51.90463987655639 34.619513811383925 61.90463987655639L 34.619513811383925 61.90463987655639L 34.619513811383925 119.76159969139098Q 34.619513811383925 129.76159969139098 24.619513811383925 129.76159969139098L 31.8720458984375 129.76159969139098Q 21.8720458984375 129.76159969139098 21.8720458984375 119.76159969139098z" pathFrom="M 21.8720458984375 119.76159969139098L 21.8720458984375 119.76159969139098L 34.619513811383925 119.76159969139098L 34.619513811383925 119.76159969139098L 34.619513811383925 119.76159969139098L 34.619513811383925 119.76159969139098L 34.619513811383925 119.76159969139098L 21.8720458984375 119.76159969139098" cy="51.90463987655639" cx="81.36360560825892" j="0" val="18" barHeight="77.8569598148346" barWidth="18.74746791294643"></path>
                                            <path id="SvgjsPath4314" d="M 84.36360560825892 119.76159969139098L 84.36360560825892 109.48389309673308Q 84.36360560825892 99.48389309673308 94.36360560825892 99.48389309673308L 87.11107352120536 99.48389309673308Q 97.11107352120536 99.48389309673308 97.11107352120536 109.48389309673308L 97.11107352120536 109.48389309673308L 97.11107352120536 119.76159969139098Q 97.11107352120536 129.76159969139098 87.11107352120536 129.76159969139098L 94.36360560825892 129.76159969139098Q 84.36360560825892 129.76159969139098 84.36360560825892 119.76159969139098z" fill="rgba(105,108,255,0.85)" fill-opacity="1" stroke="#ffffff" stroke-opacity="1" stroke-linecap="round" stroke-width="6" stroke-dasharray="0" class="apexcharts-bar-area" index="0" clip-path="url(#gridRectMasksu5wmj7v)" pathTo="M 84.36360560825892 119.76159969139098L 84.36360560825892 109.48389309673308Q 84.36360560825892 99.48389309673308 94.36360560825892 99.48389309673308L 87.11107352120536 99.48389309673308Q 97.11107352120536 99.48389309673308 97.11107352120536 109.48389309673308L 97.11107352120536 109.48389309673308L 97.11107352120536 119.76159969139098Q 97.11107352120536 129.76159969139098 87.11107352120536 129.76159969139098L 94.36360560825892 129.76159969139098Q 84.36360560825892 129.76159969139098 84.36360560825892 119.76159969139098z" pathFrom="M 84.36360560825892 119.76159969139098L 84.36360560825892 119.76159969139098L 97.11107352120536 119.76159969139098L 97.11107352120536 119.76159969139098L 97.11107352120536 119.76159969139098L 97.11107352120536 119.76159969139098L 97.11107352120536 119.76159969139098L 84.36360560825892 119.76159969139098" cy="99.48389309673308" cx="143.85516531808037" j="1" val="7" barHeight="30.2777065946579" barWidth="18.74746791294643"></path>
                                            <path id="SvgjsPath4315" d="M 146.85516531808037 119.76159969139098L 146.85516531808037 74.88079984569548Q 146.85516531808037 64.88079984569548 156.85516531808037 64.88079984569548L 149.6026332310268 64.88079984569548Q 159.6026332310268 64.88079984569548 159.6026332310268 74.88079984569548L 159.6026332310268 74.88079984569548L 159.6026332310268 119.76159969139098Q 159.6026332310268 129.76159969139098 149.6026332310268 129.76159969139098L 156.85516531808037 129.76159969139098Q 146.85516531808037 129.76159969139098 146.85516531808037 119.76159969139098z" fill="rgba(105,108,255,0.85)" fill-opacity="1" stroke="#ffffff" stroke-opacity="1" stroke-linecap="round" stroke-width="6" stroke-dasharray="0" class="apexcharts-bar-area" index="0" clip-path="url(#gridRectMasksu5wmj7v)" pathTo="M 146.85516531808037 119.76159969139098L 146.85516531808037 74.88079984569548Q 146.85516531808037 64.88079984569548 156.85516531808037 64.88079984569548L 149.6026332310268 64.88079984569548Q 159.6026332310268 64.88079984569548 159.6026332310268 74.88079984569548L 159.6026332310268 74.88079984569548L 159.6026332310268 119.76159969139098Q 159.6026332310268 129.76159969139098 149.6026332310268 129.76159969139098L 156.85516531808037 129.76159969139098Q 146.85516531808037 129.76159969139098 146.85516531808037 119.76159969139098z" pathFrom="M 146.85516531808037 119.76159969139098L 146.85516531808037 119.76159969139098L 159.6026332310268 119.76159969139098L 159.6026332310268 119.76159969139098L 159.6026332310268 119.76159969139098L 159.6026332310268 119.76159969139098L 159.6026332310268 119.76159969139098L 146.85516531808037 119.76159969139098" cy="64.88079984569548" cx="206.3467250279018" j="2" val="15" barHeight="64.8807998456955" barWidth="18.74746791294643"></path>
                                            <path id="SvgjsPath4316" d="M 209.3467250279018 119.76159969139098L 209.3467250279018 14.325386656379678Q 209.3467250279018 4.325386656379678 219.3467250279018 4.325386656379678L 212.09419294084825 4.325386656379678Q 222.09419294084825 4.325386656379678 222.09419294084825 14.325386656379678L 222.09419294084825 14.325386656379678L 222.09419294084825 119.76159969139098Q 222.09419294084825 129.76159969139098 212.09419294084825 129.76159969139098L 219.3467250279018 129.76159969139098Q 209.3467250279018 129.76159969139098 209.3467250279018 119.76159969139098z" fill="rgba(105,108,255,0.85)" fill-opacity="1" stroke="#ffffff" stroke-opacity="1" stroke-linecap="round" stroke-width="6" stroke-dasharray="0" class="apexcharts-bar-area" index="0" clip-path="url(#gridRectMasksu5wmj7v)" pathTo="M 209.3467250279018 119.76159969139098L 209.3467250279018 14.325386656379678Q 209.3467250279018 4.325386656379678 219.3467250279018 4.325386656379678L 212.09419294084825 4.325386656379678Q 222.09419294084825 4.325386656379678 222.09419294084825 14.325386656379678L 222.09419294084825 14.325386656379678L 222.09419294084825 119.76159969139098Q 222.09419294084825 129.76159969139098 212.09419294084825 129.76159969139098L 219.3467250279018 129.76159969139098Q 209.3467250279018 129.76159969139098 209.3467250279018 119.76159969139098z" pathFrom="M 209.3467250279018 119.76159969139098L 209.3467250279018 119.76159969139098L 222.09419294084825 119.76159969139098L 222.09419294084825 119.76159969139098L 222.09419294084825 119.76159969139098L 222.09419294084825 119.76159969139098L 222.09419294084825 119.76159969139098L 209.3467250279018 119.76159969139098" cy="4.325386656379678" cx="268.83828473772326" j="3" val="29" barHeight="125.4362130350113" barWidth="18.74746791294643"></path>
                                            <path id="SvgjsPath4317" d="M 271.83828473772326 119.76159969139098L 271.83828473772326 61.90463987655639Q 271.83828473772326 51.90463987655639 281.83828473772326 51.90463987655639L 274.5857526506697 51.90463987655639Q 284.5857526506697 51.90463987655639 284.5857526506697 61.90463987655639L 284.5857526506697 61.90463987655639L 284.5857526506697 119.76159969139098Q 284.5857526506697 129.76159969139098 274.5857526506697 129.76159969139098L 281.83828473772326 129.76159969139098Q 271.83828473772326 129.76159969139098 271.83828473772326 119.76159969139098z" fill="rgba(105,108,255,0.85)" fill-opacity="1" stroke="#ffffff" stroke-opacity="1" stroke-linecap="round" stroke-width="6" stroke-dasharray="0" class="apexcharts-bar-area" index="0" clip-path="url(#gridRectMasksu5wmj7v)" pathTo="M 271.83828473772326 119.76159969139098L 271.83828473772326 61.90463987655639Q 271.83828473772326 51.90463987655639 281.83828473772326 51.90463987655639L 274.5857526506697 51.90463987655639Q 284.5857526506697 51.90463987655639 284.5857526506697 61.90463987655639L 284.5857526506697 61.90463987655639L 284.5857526506697 119.76159969139098Q 284.5857526506697 129.76159969139098 274.5857526506697 129.76159969139098L 281.83828473772326 129.76159969139098Q 271.83828473772326 129.76159969139098 271.83828473772326 119.76159969139098z" pathFrom="M 271.83828473772326 119.76159969139098L 271.83828473772326 119.76159969139098L 284.5857526506697 119.76159969139098L 284.5857526506697 119.76159969139098L 284.5857526506697 119.76159969139098L 284.5857526506697 119.76159969139098L 284.5857526506697 119.76159969139098L 271.83828473772326 119.76159969139098" cy="51.90463987655639" cx="331.3298444475447" j="4" val="18" barHeight="77.8569598148346" barWidth="18.74746791294643"></path>
                                            <path id="SvgjsPath4318" d="M 334.3298444475447 119.76159969139098L 334.3298444475447 87.85695981483458Q 334.3298444475447 77.85695981483458 344.3298444475447 77.85695981483458L 337.07731236049113 77.85695981483458Q 347.07731236049113 77.85695981483458 347.07731236049113 87.85695981483458L 347.07731236049113 87.85695981483458L 347.07731236049113 119.76159969139098Q 347.07731236049113 129.76159969139098 337.07731236049113 129.76159969139098L 344.3298444475447 129.76159969139098Q 334.3298444475447 129.76159969139098 334.3298444475447 119.76159969139098z" fill="rgba(105,108,255,0.85)" fill-opacity="1" stroke="#ffffff" stroke-opacity="1" stroke-linecap="round" stroke-width="6" stroke-dasharray="0" class="apexcharts-bar-area" index="0" clip-path="url(#gridRectMasksu5wmj7v)" pathTo="M 334.3298444475447 119.76159969139098L 334.3298444475447 87.85695981483458Q 334.3298444475447 77.85695981483458 344.3298444475447 77.85695981483458L 337.07731236049113 77.85695981483458Q 347.07731236049113 77.85695981483458 347.07731236049113 87.85695981483458L 347.07731236049113 87.85695981483458L 347.07731236049113 119.76159969139098Q 347.07731236049113 129.76159969139098 337.07731236049113 129.76159969139098L 344.3298444475447 129.76159969139098Q 334.3298444475447 129.76159969139098 334.3298444475447 119.76159969139098z" pathFrom="M 334.3298444475447 119.76159969139098L 334.3298444475447 119.76159969139098L 347.07731236049113 119.76159969139098L 347.07731236049113 119.76159969139098L 347.07731236049113 119.76159969139098L 347.07731236049113 119.76159969139098L 347.07731236049113 119.76159969139098L 334.3298444475447 119.76159969139098" cy="77.85695981483458" cx="393.82140415736615" j="5" val="12" barHeight="51.9046398765564" barWidth="18.74746791294643"></path>
                                            <path id="SvgjsPath4319" d="M 396.82140415736615 119.76159969139098L 396.82140415736615 100.83311978397369Q 396.82140415736615 90.83311978397369 406.82140415736615 90.83311978397369L 399.5688720703126 90.83311978397369Q 409.5688720703126 90.83311978397369 409.5688720703126 100.83311978397369L 409.5688720703126 100.83311978397369L 409.5688720703126 119.76159969139098Q 409.5688720703126 129.76159969139098 399.5688720703126 129.76159969139098L 406.82140415736615 129.76159969139098Q 396.82140415736615 129.76159969139098 396.82140415736615 119.76159969139098z" fill="rgba(105,108,255,0.85)" fill-opacity="1" stroke="#ffffff" stroke-opacity="1" stroke-linecap="round" stroke-width="6" stroke-dasharray="0" class="apexcharts-bar-area" index="0" clip-path="url(#gridRectMasksu5wmj7v)" pathTo="M 396.82140415736615 119.76159969139098L 396.82140415736615 100.83311978397369Q 396.82140415736615 90.83311978397369 406.82140415736615 90.83311978397369L 399.5688720703126 90.83311978397369Q 409.5688720703126 90.83311978397369 409.5688720703126 100.83311978397369L 409.5688720703126 100.83311978397369L 409.5688720703126 119.76159969139098Q 409.5688720703126 129.76159969139098 399.5688720703126 129.76159969139098L 406.82140415736615 129.76159969139098Q 396.82140415736615 129.76159969139098 396.82140415736615 119.76159969139098z" pathFrom="M 396.82140415736615 119.76159969139098L 396.82140415736615 119.76159969139098L 409.5688720703126 119.76159969139098L 409.5688720703126 119.76159969139098L 409.5688720703126 119.76159969139098L 409.5688720703126 119.76159969139098L 409.5688720703126 119.76159969139098L 396.82140415736615 119.76159969139098" cy="90.83311978397369" cx="456.3129638671876" j="6" val="9" barHeight="38.9284799074173" barWidth="18.74746791294643"></path>
                                        </g>
                                        <g id="SvgjsG4320" class="apexcharts-series" seriesName="2020" rel="2" data:realIndex="1">
                                            <path id="SvgjsPath4322" d="M 21.8720458984375 149.76159969139098L 21.8720458984375 185.9916262243271Q 21.8720458984375 195.9916262243271 31.8720458984375 195.9916262243271L 24.619513811383925 195.9916262243271Q 34.619513811383925 195.9916262243271 34.619513811383925 185.9916262243271L 34.619513811383925 185.9916262243271L 34.619513811383925 149.76159969139098Q 34.619513811383925 139.76159969139098 24.619513811383925 139.76159969139098L 31.8720458984375 139.76159969139098Q 21.8720458984375 139.76159969139098 21.8720458984375 149.76159969139098z" fill="rgba(3,195,236,0.85)" fill-opacity="1" stroke="#ffffff" stroke-opacity="1" stroke-linecap="round" stroke-width="6" stroke-dasharray="0" class="apexcharts-bar-area" index="1" clip-path="url(#gridRectMasksu5wmj7v)" pathTo="M 21.8720458984375 149.76159969139098L 21.8720458984375 185.9916262243271Q 21.8720458984375 195.9916262243271 31.8720458984375 195.9916262243271L 24.619513811383925 195.9916262243271Q 34.619513811383925 195.9916262243271 34.619513811383925 185.9916262243271L 34.619513811383925 185.9916262243271L 34.619513811383925 149.76159969139098Q 34.619513811383925 139.76159969139098 24.619513811383925 139.76159969139098L 31.8720458984375 139.76159969139098Q 21.8720458984375 139.76159969139098 21.8720458984375 149.76159969139098z" pathFrom="M 21.8720458984375 149.76159969139098L 21.8720458984375 149.76159969139098L 34.619513811383925 149.76159969139098L 34.619513811383925 149.76159969139098L 34.619513811383925 149.76159969139098L 34.619513811383925 149.76159969139098L 34.619513811383925 149.76159969139098L 21.8720458984375 149.76159969139098" cy="175.9916262243271" cx="81.36360560825892" j="0" val="-13" barHeight="-56.2300265329361" barWidth="18.74746791294643"></path>
                                            <path id="SvgjsPath4323" d="M 84.36360560825892 149.76159969139098L 84.36360560825892 207.61855950622558Q 84.36360560825892 217.61855950622558 94.36360560825892 217.61855950622558L 87.11107352120536 217.61855950622558Q 97.11107352120536 217.61855950622558 97.11107352120536 207.61855950622558L 97.11107352120536 207.61855950622558L 97.11107352120536 149.76159969139098Q 97.11107352120536 139.76159969139098 87.11107352120536 139.76159969139098L 94.36360560825892 139.76159969139098Q 84.36360560825892 139.76159969139098 84.36360560825892 149.76159969139098z" fill="rgba(3,195,236,0.85)" fill-opacity="1" stroke="#ffffff" stroke-opacity="1" stroke-linecap="round" stroke-width="6" stroke-dasharray="0" class="apexcharts-bar-area" index="1" clip-path="url(#gridRectMasksu5wmj7v)" pathTo="M 84.36360560825892 149.76159969139098L 84.36360560825892 207.61855950622558Q 84.36360560825892 217.61855950622558 94.36360560825892 217.61855950622558L 87.11107352120536 217.61855950622558Q 97.11107352120536 217.61855950622558 97.11107352120536 207.61855950622558L 97.11107352120536 207.61855950622558L 97.11107352120536 149.76159969139098Q 97.11107352120536 139.76159969139098 87.11107352120536 139.76159969139098L 94.36360560825892 139.76159969139098Q 84.36360560825892 139.76159969139098 84.36360560825892 149.76159969139098z" pathFrom="M 84.36360560825892 149.76159969139098L 84.36360560825892 149.76159969139098L 97.11107352120536 149.76159969139098L 97.11107352120536 149.76159969139098L 97.11107352120536 149.76159969139098L 97.11107352120536 149.76159969139098L 97.11107352120536 149.76159969139098L 84.36360560825892 149.76159969139098" cy="197.61855950622558" cx="143.85516531808037" j="1" val="-18" barHeight="-77.8569598148346" barWidth="18.74746791294643"></path>
                                            <path id="SvgjsPath4324" d="M 146.85516531808037 149.76159969139098L 146.85516531808037 168.69007959880827Q 146.85516531808037 178.69007959880827 156.85516531808037 178.69007959880827L 149.6026332310268 178.69007959880827Q 159.6026332310268 178.69007959880827 159.6026332310268 168.69007959880827L 159.6026332310268 168.69007959880827L 159.6026332310268 149.76159969139098Q 159.6026332310268 139.76159969139098 149.6026332310268 139.76159969139098L 156.85516531808037 139.76159969139098Q 146.85516531808037 139.76159969139098 146.85516531808037 149.76159969139098z" fill="rgba(3,195,236,0.85)" fill-opacity="1" stroke="#ffffff" stroke-opacity="1" stroke-linecap="round" stroke-width="6" stroke-dasharray="0" class="apexcharts-bar-area" index="1" clip-path="url(#gridRectMasksu5wmj7v)" pathTo="M 146.85516531808037 149.76159969139098L 146.85516531808037 168.69007959880827Q 146.85516531808037 178.69007959880827 156.85516531808037 178.69007959880827L 149.6026332310268 178.69007959880827Q 159.6026332310268 178.69007959880827 159.6026332310268 168.69007959880827L 159.6026332310268 168.69007959880827L 159.6026332310268 149.76159969139098Q 159.6026332310268 139.76159969139098 149.6026332310268 139.76159969139098L 156.85516531808037 139.76159969139098Q 146.85516531808037 139.76159969139098 146.85516531808037 149.76159969139098z" pathFrom="M 146.85516531808037 149.76159969139098L 146.85516531808037 149.76159969139098L 159.6026332310268 149.76159969139098L 159.6026332310268 149.76159969139098L 159.6026332310268 149.76159969139098L 159.6026332310268 149.76159969139098L 159.6026332310268 149.76159969139098L 146.85516531808037 149.76159969139098" cy="158.69007959880827" cx="206.3467250279018" j="2" val="-9" barHeight="-38.9284799074173" barWidth="18.74746791294643"></path>
                                            <path id="SvgjsPath4325" d="M 209.3467250279018 149.76159969139098L 209.3467250279018 190.31701288070678Q 209.3467250279018 200.31701288070678 219.3467250279018 200.31701288070678L 212.09419294084825 200.31701288070678Q 222.09419294084825 200.31701288070678 222.09419294084825 190.31701288070678L 222.09419294084825 190.31701288070678L 222.09419294084825 149.76159969139098Q 222.09419294084825 139.76159969139098 212.09419294084825 139.76159969139098L 219.3467250279018 139.76159969139098Q 209.3467250279018 139.76159969139098 209.3467250279018 149.76159969139098z" fill="rgba(3,195,236,0.85)" fill-opacity="1" stroke="#ffffff" stroke-opacity="1" stroke-linecap="round" stroke-width="6" stroke-dasharray="0" class="apexcharts-bar-area" index="1" clip-path="url(#gridRectMasksu5wmj7v)" pathTo="M 209.3467250279018 149.76159969139098L 209.3467250279018 190.31701288070678Q 209.3467250279018 200.31701288070678 219.3467250279018 200.31701288070678L 212.09419294084825 200.31701288070678Q 222.09419294084825 200.31701288070678 222.09419294084825 190.31701288070678L 222.09419294084825 190.31701288070678L 222.09419294084825 149.76159969139098Q 222.09419294084825 139.76159969139098 212.09419294084825 139.76159969139098L 219.3467250279018 139.76159969139098Q 209.3467250279018 139.76159969139098 209.3467250279018 149.76159969139098z" pathFrom="M 209.3467250279018 149.76159969139098L 209.3467250279018 149.76159969139098L 222.09419294084825 149.76159969139098L 222.09419294084825 149.76159969139098L 222.09419294084825 149.76159969139098L 222.09419294084825 149.76159969139098L 222.09419294084825 149.76159969139098L 209.3467250279018 149.76159969139098" cy="180.31701288070678" cx="268.83828473772326" j="3" val="-14" barHeight="-60.5554131893158" barWidth="18.74746791294643"></path>
                                            <path id="SvgjsPath4326" d="M 271.83828473772326 149.76159969139098L 271.83828473772326 151.3885329732895Q 271.83828473772326 161.3885329732895 281.83828473772326 161.3885329732895L 274.5857526506697 161.3885329732895Q 284.5857526506697 161.3885329732895 284.5857526506697 151.3885329732895L 284.5857526506697 151.3885329732895L 284.5857526506697 149.76159969139098Q 284.5857526506697 139.76159969139098 274.5857526506697 139.76159969139098L 281.83828473772326 139.76159969139098Q 271.83828473772326 139.76159969139098 271.83828473772326 149.76159969139098z" fill="rgba(3,195,236,0.85)" fill-opacity="1" stroke="#ffffff" stroke-opacity="1" stroke-linecap="round" stroke-width="6" stroke-dasharray="0" class="apexcharts-bar-area" index="1" clip-path="url(#gridRectMasksu5wmj7v)" pathTo="M 271.83828473772326 149.76159969139098L 271.83828473772326 151.3885329732895Q 271.83828473772326 161.3885329732895 281.83828473772326 161.3885329732895L 274.5857526506697 161.3885329732895Q 284.5857526506697 161.3885329732895 284.5857526506697 151.3885329732895L 284.5857526506697 151.3885329732895L 284.5857526506697 149.76159969139098Q 284.5857526506697 139.76159969139098 274.5857526506697 139.76159969139098L 281.83828473772326 139.76159969139098Q 271.83828473772326 139.76159969139098 271.83828473772326 149.76159969139098z" pathFrom="M 271.83828473772326 149.76159969139098L 271.83828473772326 149.76159969139098L 284.5857526506697 149.76159969139098L 284.5857526506697 149.76159969139098L 284.5857526506697 149.76159969139098L 284.5857526506697 149.76159969139098L 284.5857526506697 149.76159969139098L 271.83828473772326 149.76159969139098" cy="141.3885329732895" cx="331.3298444475447" j="4" val="-5" barHeight="-21.626933281898502" barWidth="18.74746791294643"></path>
                                            <path id="SvgjsPath4327" d="M 334.3298444475447 149.76159969139098L 334.3298444475447 203.2931728498459Q 334.3298444475447 213.2931728498459 344.3298444475447 213.2931728498459L 337.07731236049113 213.2931728498459Q 347.07731236049113 213.2931728498459 347.07731236049113 203.2931728498459L 347.07731236049113 203.2931728498459L 347.07731236049113 149.76159969139098Q 347.07731236049113 139.76159969139098 337.07731236049113 139.76159969139098L 344.3298444475447 139.76159969139098Q 334.3298444475447 139.76159969139098 334.3298444475447 149.76159969139098z" fill="rgba(3,195,236,0.85)" fill-opacity="1" stroke="#ffffff" stroke-opacity="1" stroke-linecap="round" stroke-width="6" stroke-dasharray="0" class="apexcharts-bar-area" index="1" clip-path="url(#gridRectMasksu5wmj7v)" pathTo="M 334.3298444475447 149.76159969139098L 334.3298444475447 203.2931728498459Q 334.3298444475447 213.2931728498459 344.3298444475447 213.2931728498459L 337.07731236049113 213.2931728498459Q 347.07731236049113 213.2931728498459 347.07731236049113 203.2931728498459L 347.07731236049113 203.2931728498459L 347.07731236049113 149.76159969139098Q 347.07731236049113 139.76159969139098 337.07731236049113 139.76159969139098L 344.3298444475447 139.76159969139098Q 334.3298444475447 139.76159969139098 334.3298444475447 149.76159969139098z" pathFrom="M 334.3298444475447 149.76159969139098L 334.3298444475447 149.76159969139098L 347.07731236049113 149.76159969139098L 347.07731236049113 149.76159969139098L 347.07731236049113 149.76159969139098L 347.07731236049113 149.76159969139098L 347.07731236049113 149.76159969139098L 334.3298444475447 149.76159969139098" cy="193.2931728498459" cx="393.82140415736615" j="5" val="-17" barHeight="-73.5315731584549" barWidth="18.74746791294643"></path>
                                            <path id="SvgjsPath4328" d="M 396.82140415736615 149.76159969139098L 396.82140415736615 194.64239953708648Q 396.82140415736615 204.64239953708648 406.82140415736615 204.64239953708648L 399.5688720703126 204.64239953708648Q 409.5688720703126 204.64239953708648 409.5688720703126 194.64239953708648L 409.5688720703126 194.64239953708648L 409.5688720703126 149.76159969139098Q 409.5688720703126 139.76159969139098 399.5688720703126 139.76159969139098L 406.82140415736615 139.76159969139098Q 396.82140415736615 139.76159969139098 396.82140415736615 149.76159969139098z" fill="rgba(3,195,236,0.85)" fill-opacity="1" stroke="#ffffff" stroke-opacity="1" stroke-linecap="round" stroke-width="6" stroke-dasharray="0" class="apexcharts-bar-area" index="1" clip-path="url(#gridRectMasksu5wmj7v)" pathTo="M 396.82140415736615 149.76159969139098L 396.82140415736615 194.64239953708648Q 396.82140415736615 204.64239953708648 406.82140415736615 204.64239953708648L 399.5688720703126 204.64239953708648Q 409.5688720703126 204.64239953708648 409.5688720703126 194.64239953708648L 409.5688720703126 194.64239953708648L 409.5688720703126 149.76159969139098Q 409.5688720703126 139.76159969139098 399.5688720703126 139.76159969139098L 406.82140415736615 139.76159969139098Q 396.82140415736615 139.76159969139098 396.82140415736615 149.76159969139098z" pathFrom="M 396.82140415736615 149.76159969139098L 396.82140415736615 149.76159969139098L 409.5688720703126 149.76159969139098L 409.5688720703126 149.76159969139098L 409.5688720703126 149.76159969139098L 409.5688720703126 149.76159969139098L 409.5688720703126 149.76159969139098L 396.82140415736615 149.76159969139098" cy="184.64239953708648" cx="456.3129638671876" j="6" val="-15" barHeight="-64.8807998456955" barWidth="18.74746791294643"></path>
                                        </g>
                                        <g id="SvgjsG4312" class="apexcharts-datalabels" data:realIndex="0"></g>
                                        <g id="SvgjsG4321" class="apexcharts-datalabels" data:realIndex="1"></g>
                                    </g>
                                    <line id="SvgjsLine4377" x1="0" y1="0" x2="437.44091796875" y2="0" stroke="#b6b6b6" stroke-dasharray="0" stroke-width="1" stroke-linecap="butt" class="apexcharts-ycrosshairs"></line>
                                    <line id="SvgjsLine4378" x1="0" y1="0" x2="437.44091796875" y2="0" stroke-dasharray="0" stroke-width="0" stroke-linecap="butt" class="apexcharts-ycrosshairs-hidden"></line>
                                    <g id="SvgjsG4379" class="apexcharts-yaxis-annotations"></g>
                                    <g id="SvgjsG4380" class="apexcharts-xaxis-annotations"></g>
                                    <g id="SvgjsG4381" class="apexcharts-point-annotations"></g>
                                </g>
                                <g id="SvgjsG4352" class="apexcharts-yaxis" rel="0" transform="translate(16.55908203125, 0)">
                                    <g id="SvgjsG4353" class="apexcharts-yaxis-texts-g"><text id="SvgjsText4354" font-family="Helvetica, Arial, sans-serif" x="20" y="54.5" text-anchor="end" dominant-baseline="auto" font-size="13px" font-weight="400" fill="#a1acb8" class="apexcharts-text apexcharts-yaxis-label " style="font-family: Helvetica, Arial, sans-serif;">
                                            <tspan id="SvgjsTspan4355">30</tspan>
                                            <title>30</title>
                                        </text><text id="SvgjsText4356" font-family="Helvetica, Arial, sans-serif" x="20" y="97.753866563797" text-anchor="end" dominant-baseline="auto" font-size="13px" font-weight="400" fill="#a1acb8" class="apexcharts-text apexcharts-yaxis-label " style="font-family: Helvetica, Arial, sans-serif;">
                                            <tspan id="SvgjsTspan4357">20</tspan>
                                            <title>20</title>
                                        </text><text id="SvgjsText4358" font-family="Helvetica, Arial, sans-serif" x="20" y="141.007733127594" text-anchor="end" dominant-baseline="auto" font-size="13px" font-weight="400" fill="#a1acb8" class="apexcharts-text apexcharts-yaxis-label " style="font-family: Helvetica, Arial, sans-serif;">
                                            <tspan id="SvgjsTspan4359">10</tspan>
                                            <title>10</title>
                                        </text><text id="SvgjsText4360" font-family="Helvetica, Arial, sans-serif" x="20" y="184.261599691391" text-anchor="end" dominant-baseline="auto" font-size="13px" font-weight="400" fill="#a1acb8" class="apexcharts-text apexcharts-yaxis-label " style="font-family: Helvetica, Arial, sans-serif;">
                                            <tspan id="SvgjsTspan4361">0</tspan>
                                            <title>0</title>
                                        </text><text id="SvgjsText4362" font-family="Helvetica, Arial, sans-serif" x="20" y="227.51546625518802" text-anchor="end" dominant-baseline="auto" font-size="13px" font-weight="400" fill="#a1acb8" class="apexcharts-text apexcharts-yaxis-label " style="font-family: Helvetica, Arial, sans-serif;">
                                            <tspan id="SvgjsTspan4363">-10</tspan>
                                            <title>-10</title>
                                        </text><text id="SvgjsText4364" font-family="Helvetica, Arial, sans-serif" x="20" y="270.769332818985" text-anchor="end" dominant-baseline="auto" font-size="13px" font-weight="400" fill="#a1acb8" class="apexcharts-text apexcharts-yaxis-label " style="font-family: Helvetica, Arial, sans-serif;">
                                            <tspan id="SvgjsTspan4365">-20</tspan>
                                            <title>-20</title>
                                        </text></g>
                                </g>
                                <g id="SvgjsG4300" class="apexcharts-annotations"></g>
                            </svg>
                            <div class="apexcharts-tooltip apexcharts-theme-light" style="left: 204.441px; top: 197.561px;">
                                <div class="apexcharts-tooltip-title" style="font-family: Helvetica, Arial, sans-serif; font-size: 12px;">Mar</div>
                                <div class="apexcharts-tooltip-series-group apexcharts-active" style="order: 1; display: flex;"><span class="apexcharts-tooltip-marker" style="background-color: rgba(3, 195, 236, 0.85);"></span>
                                    <div class="apexcharts-tooltip-text" style="font-family: Helvetica, Arial, sans-serif; font-size: 12px;">
                                        <div class="apexcharts-tooltip-y-group"><span class="apexcharts-tooltip-text-y-label">2020: </span><span class="apexcharts-tooltip-text-y-value">-9</span></div>
                                        <div class="apexcharts-tooltip-goals-group"><span class="apexcharts-tooltip-text-goals-label"></span><span class="apexcharts-tooltip-text-goals-value"></span></div>
                                        <div class="apexcharts-tooltip-z-group"><span class="apexcharts-tooltip-text-z-label"></span><span class="apexcharts-tooltip-text-z-value"></span></div>
                                    </div>
                                </div>
                                <div class="apexcharts-tooltip-series-group" style="order: 2; display: none;"><span class="apexcharts-tooltip-marker" style="background-color: rgba(3, 195, 236, 0.85);"></span>
                                    <div class="apexcharts-tooltip-text" style="font-family: Helvetica, Arial, sans-serif; font-size: 12px;">
                                        <div class="apexcharts-tooltip-y-group"><span class="apexcharts-tooltip-text-y-label">2020: </span><span class="apexcharts-tooltip-text-y-value">-9</span></div>
                                        <div class="apexcharts-tooltip-goals-group"><span class="apexcharts-tooltip-text-goals-label"></span><span class="apexcharts-tooltip-text-goals-value"></span></div>
                                        <div class="apexcharts-tooltip-z-group"><span class="apexcharts-tooltip-text-z-label"></span><span class="apexcharts-tooltip-text-z-value"></span></div>
                                    </div>
                                </div>
                            </div>
                            <div class="apexcharts-yaxistooltip apexcharts-yaxistooltip-0 apexcharts-yaxistooltip-left apexcharts-theme-light">
                                <div class="apexcharts-yaxistooltip-text"></div>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="col-md-4">
                    <div class="card-body">
                        <div class="text-center">
                            <div class="dropdown">
                                <button class="btn btn-sm btn-outline-primary dropdown-toggle" type="button" id="growthReportId" data-bs-toggle="dropdown" aria-haspopup="true" aria-expanded="false">
                                    2022
                                </button>
                                <div class="dropdown-menu dropdown-menu-end" aria-labelledby="growthReportId">
                                    <a class="dropdown-item" href="javascript:void(0);">2021</a>
                                    <a class="dropdown-item" href="javascript:void(0);">2020</a>
                                    <a class="dropdown-item" href="javascript:void(0);">2019</a>
                                </div>
                            </div>
                        </div>
                    </div>
                    <div id="growthChart" style="min-height: 154.875px;">
                        <div id="apexcharts07x4y8ba" class="apexcharts-canvas apexcharts07x4y8ba apexcharts-theme-light" style="width: 264px; height: 154.875px;"><svg id="SvgjsSvg4167" width="264" height="154.875" xmlns="http://www.w3.org/2000/svg" version="1.1" xmlns:xlink="http://www.w3.org/1999/xlink" xmlns:svgjs="http://svgjs.dev" class="apexcharts-svg" xmlns:data="ApexChartsNS" transform="translate(0, 0)" style="background: transparent;">
                                <g id="SvgjsG4169" class="apexcharts-inner apexcharts-graphical" transform="translate(25, -25)">
                                    <defs id="SvgjsDefs4168">
                                        <clipPath id="gridRectMask07x4y8ba">
                                            <rect id="SvgjsRect4171" width="222" height="285" x="-3" y="-1" rx="0" ry="0" opacity="1" stroke-width="0" stroke="none" stroke-dasharray="0" fill="#fff"></rect>
                                        </clipPath>
                                        <clipPath id="forecastMask07x4y8ba"></clipPath>
                                        <clipPath id="nonForecastMask07x4y8ba"></clipPath>
                                        <clipPath id="gridRectMarkerMask07x4y8ba">
                                            <rect id="SvgjsRect4172" width="220" height="287" x="-2" y="-2" rx="0" ry="0" opacity="1" stroke-width="0" stroke="none" stroke-dasharray="0" fill="#fff"></rect>
                                        </clipPath>
                                        <linearGradient id="SvgjsLinearGradient4177" x1="1" y1="0" x2="0" y2="1">
                                            <stop id="SvgjsStop4178" stop-opacity="1" stop-color="rgba(105,108,255,1)" offset="0.3"></stop>
                                            <stop id="SvgjsStop4179" stop-opacity="0.6" stop-color="rgba(255,255,255,0.6)" offset="0.7"></stop>
                                            <stop id="SvgjsStop4180" stop-opacity="0.6" stop-color="rgba(255,255,255,0.6)" offset="1"></stop>
                                        </linearGradient>
                                        <linearGradient id="SvgjsLinearGradient4188" x1="1" y1="0" x2="0" y2="1">
                                            <stop id="SvgjsStop4189" stop-opacity="1" stop-color="rgba(105,108,255,1)" offset="0.3"></stop>
                                            <stop id="SvgjsStop4190" stop-opacity="0.6" stop-color="rgba(105,108,255,0.6)" offset="0.7"></stop>
                                            <stop id="SvgjsStop4191" stop-opacity="0.6" stop-color="rgba(105,108,255,0.6)" offset="1"></stop>
                                        </linearGradient>
                                    </defs>
                                    <g id="SvgjsG4173" class="apexcharts-radialbar">
                                        <g id="SvgjsG4174">
                                            <g id="SvgjsG4175" class="apexcharts-tracks">
                                                <g id="SvgjsG4176" class="apexcharts-radialbar-track apexcharts-track" rel="1">
                                                    <path id="apexcharts-radialbarTrack-0" d="M 73.83506097560974 167.17541022773656 A 68.32987804878049 68.32987804878049 0 1 1 142.16493902439026 167.17541022773656" fill="none" fill-opacity="1" stroke="rgba(255,255,255,0.85)" stroke-opacity="1" stroke-linecap="butt" stroke-width="17.357317073170734" stroke-dasharray="0" class="apexcharts-radialbar-area" data:pathOrig="M 73.83506097560974 167.17541022773656 A 68.32987804878049 68.32987804878049 0 1 1 142.16493902439026 167.17541022773656"></path>
                                                </g>
                                            </g>
                                            <g id="SvgjsG4182">
                                                <g id="SvgjsG4187" class="apexcharts-series apexcharts-radial-series" seriesName="Growth" rel="1" data:realIndex="0">
                                                    <path id="SvgjsPath4192" d="M 73.83506097560974 167.17541022773656 A 68.32987804878049 68.32987804878049 0 1 1 175.95555982735613 100.85758285229481" fill="none" fill-opacity="0.85" stroke="url(#SvgjsLinearGradient4188)" stroke-opacity="1" stroke-linecap="butt" stroke-width="17.357317073170734" stroke-dasharray="5" class="apexcharts-radialbar-area apexcharts-radialbar-slice-0" data:angle="234" data:value="78" index="0" j="0" data:pathOrig="M 73.83506097560974 167.17541022773656 A 68.32987804878049 68.32987804878049 0 1 1 175.95555982735613 100.85758285229481"></path>
                                                </g>
                                                <circle id="SvgjsCircle4183" r="54.65121951219512" cx="108" cy="108" class="apexcharts-radialbar-hollow" fill="transparent"></circle>
                                                <g id="SvgjsG4184" class="apexcharts-datalabels-group" transform="translate(0, 0) scale(1)" style="opacity: 1;"><text id="SvgjsText4185" font-family="Public Sans" x="108" y="123" text-anchor="middle" dominant-baseline="auto" font-size="15px" font-weight="500" fill="#566a7f" class="apexcharts-text apexcharts-datalabel-label" style="font-family: &quot;Public Sans&quot;;">Growth</text><text id="SvgjsText4186" font-family="Public Sans" x="108" y="99" text-anchor="middle" dominant-baseline="auto" font-size="22px" font-weight="500" fill="#566a7f" class="apexcharts-text apexcharts-datalabel-value" style="font-family: &quot;Public Sans&quot;;">78%</text></g>
                                            </g>
                                        </g>
                                    </g>
                                    <line id="SvgjsLine4193" x1="0" y1="0" x2="216" y2="0" stroke="#b6b6b6" stroke-dasharray="0" stroke-width="1" stroke-linecap="butt" class="apexcharts-ycrosshairs"></line>
                                    <line id="SvgjsLine4194" x1="0" y1="0" x2="216" y2="0" stroke-dasharray="0" stroke-width="0" stroke-linecap="butt" class="apexcharts-ycrosshairs-hidden"></line>
                                </g>
                                <g id="SvgjsG4170" class="apexcharts-annotations"></g>
                            </svg>
                            <div class="apexcharts-legend"></div>
                        </div>
                    </div>
                    <div class="text-center fw-semibold pt-3 mb-2">62% Company Growth</div>

                    <div class="d-flex px-xxl-4 px-lg-2 p-4 gap-xxl-3 gap-lg-1 gap-3 justify-content-between">
                        <div class="d-flex">
                            <div class="me-2">
                                <span class="badge bg-label-primary p-2"><i class="bx bx-dollar text-primary"></i></span>
                            </div>
                            <div class="d-flex flex-column">
                                <small>2022</small>
                                <h6 class="mb-0">$32.5k</h6>
                            </div>
                        </div>
                        <div class="d-flex">
                            <div class="me-2">
                                <span class="badge bg-label-info p-2"><i class="bx bx-wallet text-info"></i></span>
                            </div>
                            <div class="d-flex flex-column">
                                <small>2021</small>
                                <h6 class="mb-0">$41.2k</h6>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
    <div class="col-12 col-md-8 col-lg-4 order-3 order-md-2">
        <div class="row">
            <div class="col-12 mb-4">
                <div class="card">
                    <div class="card-body">
                        <div class="d-flex justify-content-between flex-sm-row flex-column gap-3" style="position: relative;">
                            <div class="d-flex flex-sm-column flex-row align-items-start justify-content-between">
                                <div class="card-title">
                                    <h5 class="text-nowrap mb-2">Profile Report</h5>
                                    <span class="badge bg-label-warning rounded-pill">Year 2021</span>
                                </div>
                                <div class="mt-sm-auto">
                                    <small class="text-success text-nowrap fw-semibold"><i class="bx bx-chevron-up"></i> 68.2%</small>
                                    <h3 class="mb-0">$84,686k</h3>
                                </div>
                            </div>
                            <div id="profileReportChart" style="min-height: 80px;">
                                <div id="apexchartsuhajk3zl" class="apexcharts-canvas apexchartsuhajk3zl apexcharts-theme-light" style="width: 300px; height: 80px;"><svg id="SvgjsSvg4119" width="300" height="80" xmlns="http://www.w3.org/2000/svg" version="1.1" xmlns:xlink="http://www.w3.org/1999/xlink" xmlns:svgjs="http://svgjs.dev" class="apexcharts-svg" xmlns:data="ApexChartsNS" transform="translate(0, 0)" style="background: transparent;">
                                        <g id="SvgjsG4121" class="apexcharts-inner apexcharts-graphical" transform="translate(0, 0)">
                                            <defs id="SvgjsDefs4120">
                                                <clipPath id="gridRectMaskuhajk3zl">
                                                    <rect id="SvgjsRect4126" width="301" height="85" x="-4.5" y="-2.5" rx="0" ry="0" opacity="1" stroke-width="0" stroke="none" stroke-dasharray="0" fill="#fff"></rect>
                                                </clipPath>
                                                <clipPath id="forecastMaskuhajk3zl"></clipPath>
                                                <clipPath id="nonForecastMaskuhajk3zl"></clipPath>
                                                <clipPath id="gridRectMarkerMaskuhajk3zl">
                                                    <rect id="SvgjsRect4127" width="296" height="84" x="-2" y="-2" rx="0" ry="0" opacity="1" stroke-width="0" stroke="none" stroke-dasharray="0" fill="#fff"></rect>
                                                </clipPath>
                                                <filter id="SvgjsFilter4133" filterUnits="userSpaceOnUse" width="200%" height="200%" x="-50%" y="-50%">
                                                    <feFlood id="SvgjsFeFlood4134" flood-color="#ffab00" flood-opacity="0.15" result="SvgjsFeFlood4134Out" in="SourceGraphic"></feFlood>
                                                    <feComposite id="SvgjsFeComposite4135" in="SvgjsFeFlood4134Out" in2="SourceAlpha" operator="in" result="SvgjsFeComposite4135Out"></feComposite>
                                                    <feOffset id="SvgjsFeOffset4136" dx="5" dy="10" result="SvgjsFeOffset4136Out" in="SvgjsFeComposite4135Out"></feOffset>
                                                    <feGaussianBlur id="SvgjsFeGaussianBlur4137" stdDeviation="3 " result="SvgjsFeGaussianBlur4137Out" in="SvgjsFeOffset4136Out"></feGaussianBlur>
                                                    <feMerge id="SvgjsFeMerge4138" result="SvgjsFeMerge4138Out" in="SourceGraphic">
                                                        <feMergeNode id="SvgjsFeMergeNode4139" in="SvgjsFeGaussianBlur4137Out"></feMergeNode>
                                                        <feMergeNode id="SvgjsFeMergeNode4140" in="[object Arguments]"></feMergeNode>
                                                    </feMerge>
                                                    <feBlend id="SvgjsFeBlend4141" in="SourceGraphic" in2="SvgjsFeMerge4138Out" mode="normal" result="SvgjsFeBlend4141Out"></feBlend>
                                                </filter>
                                            </defs>
                                            <line id="SvgjsLine4125" x1="291.5" y1="0" x2="291.5" y2="80" stroke="#b6b6b6" stroke-dasharray="3" stroke-linecap="butt" class="apexcharts-xcrosshairs" x="291.5" y="0" width="1" height="80" fill="#b1b9c4" filter="none" fill-opacity="0.9" stroke-width="1"></line>
                                            <g id="SvgjsG4142" class="apexcharts-xaxis" transform="translate(0, 0)">
                                                <g id="SvgjsG4143" class="apexcharts-xaxis-texts-g" transform="translate(0, -4)"></g>
                                            </g>
                                            <g id="SvgjsG4151" class="apexcharts-grid">
                                                <g id="SvgjsG4152" class="apexcharts-gridlines-horizontal" style="display: none;">
                                                    <line id="SvgjsLine4154" x1="0" y1="0" x2="292" y2="0" stroke="#e0e0e0" stroke-dasharray="0" stroke-linecap="butt" class="apexcharts-gridline"></line>
                                                    <line id="SvgjsLine4155" x1="0" y1="20" x2="292" y2="20" stroke="#e0e0e0" stroke-dasharray="0" stroke-linecap="butt" class="apexcharts-gridline"></line>
                                                    <line id="SvgjsLine4156" x1="0" y1="40" x2="292" y2="40" stroke="#e0e0e0" stroke-dasharray="0" stroke-linecap="butt" class="apexcharts-gridline"></line>
                                                    <line id="SvgjsLine4157" x1="0" y1="60" x2="292" y2="60" stroke="#e0e0e0" stroke-dasharray="0" stroke-linecap="butt" class="apexcharts-gridline"></line>
                                                    <line id="SvgjsLine4158" x1="0" y1="80" x2="292" y2="80" stroke="#e0e0e0" stroke-dasharray="0" stroke-linecap="butt" class="apexcharts-gridline"></line>
                                                </g>
                                                <g id="SvgjsG4153" class="apexcharts-gridlines-vertical" style="display: none;"></g>
                                                <line id="SvgjsLine4160" x1="0" y1="80" x2="292" y2="80" stroke="transparent" stroke-dasharray="0" stroke-linecap="butt"></line>
                                                <line id="SvgjsLine4159" x1="0" y1="1" x2="0" y2="80" stroke="transparent" stroke-dasharray="0" stroke-linecap="butt"></line>
                                            </g>
                                            <g id="SvgjsG4128" class="apexcharts-line-series apexcharts-plot-series">
                                                <g id="SvgjsG4129" class="apexcharts-series" seriesName="seriesx1" data:longestSeries="true" rel="1" data:realIndex="0">
                                                    <path id="SvgjsPath4132" d="M 0 76C 20.44 76 37.96000000000001 12 58.400000000000006 12C 78.84 12 96.36000000000001 62 116.80000000000001 62C 137.24 62 154.76000000000002 22 175.20000000000002 22C 195.64000000000001 22 213.16000000000003 38 233.60000000000002 38C 254.04000000000002 38 271.56 6 292 6" fill="none" fill-opacity="1" stroke="rgba(255,171,0,0.85)" stroke-opacity="1" stroke-linecap="butt" stroke-width="5" stroke-dasharray="0" class="apexcharts-line" index="0" clip-path="url(#gridRectMaskuhajk3zl)" filter="url(#SvgjsFilter4133)" pathTo="M 0 76C 20.44 76 37.96000000000001 12 58.400000000000006 12C 78.84 12 96.36000000000001 62 116.80000000000001 62C 137.24 62 154.76000000000002 22 175.20000000000002 22C 195.64000000000001 22 213.16000000000003 38 233.60000000000002 38C 254.04000000000002 38 271.56 6 292 6" pathFrom="M -1 120L -1 120L 58.400000000000006 120L 116.80000000000001 120L 175.20000000000002 120L 233.60000000000002 120L 292 120"></path>
                                                    <g id="SvgjsG4130" class="apexcharts-series-markers-wrap" data:realIndex="0">
                                                        <g class="apexcharts-series-markers">
                                                            <circle id="SvgjsCircle4166" r="0" cx="292" cy="6" class="apexcharts-marker wx0w69t7h no-pointer-events" stroke="#ffffff" fill="#ffab00" fill-opacity="1" stroke-width="2" stroke-opacity="0.9" default-marker-size="0"></circle>
                                                        </g>
                                                    </g>
                                                </g>
                                                <g id="SvgjsG4131" class="apexcharts-datalabels" data:realIndex="0"></g>
                                            </g>
                                            <line id="SvgjsLine4161" x1="0" y1="0" x2="292" y2="0" stroke="#b6b6b6" stroke-dasharray="0" stroke-width="1" stroke-linecap="butt" class="apexcharts-ycrosshairs"></line>
                                            <line id="SvgjsLine4162" x1="0" y1="0" x2="292" y2="0" stroke-dasharray="0" stroke-width="0" stroke-linecap="butt" class="apexcharts-ycrosshairs-hidden"></line>
                                            <g id="SvgjsG4163" class="apexcharts-yaxis-annotations"></g>
                                            <g id="SvgjsG4164" class="apexcharts-xaxis-annotations"></g>
                                            <g id="SvgjsG4165" class="apexcharts-point-annotations"></g>
                                        </g>
                                        <rect id="SvgjsRect4124" width="0" height="0" x="0" y="0" rx="0" ry="0" opacity="1" stroke-width="0" stroke="none" stroke-dasharray="0" fill="#fefefe"></rect>
                                        <g id="SvgjsG4150" class="apexcharts-yaxis" rel="0" transform="translate(-18, 0)"></g>
                                        <g id="SvgjsG4122" class="apexcharts-annotations"></g>
                                    </svg>
                                    <div class="apexcharts-legend" style="max-height: 40px;"></div>
                                    <div class="apexcharts-tooltip apexcharts-theme-light" style="left: 161.208px; top: 9px;">
                                        <div class="apexcharts-tooltip-title" style="font-family: Helvetica, Arial, sans-serif; font-size: 12px;">6</div>
                                        <div class="apexcharts-tooltip-series-group apexcharts-active" style="order: 1; display: flex;"><span class="apexcharts-tooltip-marker" style="background-color: rgb(255, 171, 0);"></span>
                                            <div class="apexcharts-tooltip-text" style="font-family: Helvetica, Arial, sans-serif; font-size: 12px;">
                                                <div class="apexcharts-tooltip-y-group"><span class="apexcharts-tooltip-text-y-label">series-1: </span><span class="apexcharts-tooltip-text-y-value">285</span></div>
                                                <div class="apexcharts-tooltip-goals-group"><span class="apexcharts-tooltip-text-goals-label"></span><span class="apexcharts-tooltip-text-goals-value"></span></div>
                                                <div class="apexcharts-tooltip-z-group"><span class="apexcharts-tooltip-text-z-label"></span><span class="apexcharts-tooltip-text-z-value"></span></div>
                                            </div>
                                        </div>
                                    </div>
                                    <div class="apexcharts-yaxistooltip apexcharts-yaxistooltip-0 apexcharts-yaxistooltip-left apexcharts-theme-light">
                                        <div class="apexcharts-yaxistooltip-text"></div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
<div class="row">
    <div class="col-md-6 col-lg-6 col-xl-4 order-0 mb-4">
        <div class="card h-100">
            <div class="card-header d-flex align-items-center justify-content-between pb-0">
                <div class="card-title mb-0">
                    <h5 class="m-0 me-2">Order Statistics</h5>
                    <small class="text-muted">42.82k Total Sales</small>
                </div>
                <div class="dropdown">
                    <button class="btn p-0" type="button" id="orederStatistics" data-bs-toggle="dropdown" aria-haspopup="true" aria-expanded="false">
                        <i class="bx bx-dots-vertical-rounded"></i>
                    </button>
                    <div class="dropdown-menu dropdown-menu-end" aria-labelledby="orederStatistics">
                        <a class="dropdown-item" href="javascript:void(0);">Select All</a>
                        <a class="dropdown-item" href="javascript:void(0);">Refresh</a>
                        <a class="dropdown-item" href="javascript:void(0);">Share</a>
                    </div>
                </div>
            </div>
            <div class="card-body">
                <div class="d-flex justify-content-between align-items-center mb-3" style="position: relative;">
                    <div class="d-flex flex-column align-items-center gap-1">
                        <h2 class="mb-2">8,258</h2>
                        <span>Total Orders</span>
                    </div>
                    <div id="orderStatisticsChart" style="min-height: 137.55px;">
                        <div id="apexchartsl129lc5m" class="apexcharts-canvas apexchartsl129lc5m apexcharts-theme-light" style="width: 130px; height: 137.55px;"><svg id="SvgjsSvg4195" width="130" height="137.55" xmlns="http://www.w3.org/2000/svg" version="1.1" xmlns:xlink="http://www.w3.org/1999/xlink" xmlns:svgjs="http://svgjs.dev" class="apexcharts-svg" xmlns:data="ApexChartsNS" transform="translate(0, 0)" style="background: transparent;">
                                <g id="SvgjsG4197" class="apexcharts-inner apexcharts-graphical" transform="translate(-7, 0)">
                                    <defs id="SvgjsDefs4196">
                                        <clipPath id="gridRectMaskl129lc5m">
                                            <rect id="SvgjsRect4199" width="150" height="173" x="-4.5" y="-2.5" rx="0" ry="0" opacity="1" stroke-width="0" stroke="none" stroke-dasharray="0" fill="#fff"></rect>
                                        </clipPath>
                                        <clipPath id="forecastMaskl129lc5m"></clipPath>
                                        <clipPath id="nonForecastMaskl129lc5m"></clipPath>
                                        <clipPath id="gridRectMarkerMaskl129lc5m">
                                            <rect id="SvgjsRect4200" width="145" height="172" x="-2" y="-2" rx="0" ry="0" opacity="1" stroke-width="0" stroke="none" stroke-dasharray="0" fill="#fff"></rect>
                                        </clipPath>
                                    </defs>
                                    <g id="SvgjsG4201" class="apexcharts-pie">
                                        <g id="SvgjsG4202" transform="translate(0, 0) scale(1)">
                                            <circle id="SvgjsCircle4203" r="44.835365853658544" cx="70.5" cy="70.5" fill="transparent"></circle>
                                            <g id="SvgjsG4204" class="apexcharts-slices">
                                                <g id="SvgjsG4205" class="apexcharts-series apexcharts-pie-series" seriesName="Electronic" rel="1" data:realIndex="0">
                                                    <path id="SvgjsPath4206" d="M 70.5 10.71951219512195 A 59.78048780487805 59.78048780487805 0 0 1 97.63977353321047 123.7648046533095 L 90.85483014990785 110.44860348998213 A 44.835365853658544 44.835365853658544 0 0 0 70.5 25.664634146341456 L 70.5 10.71951219512195 z" fill="rgba(105,108,255,1)" fill-opacity="1" stroke-opacity="1" stroke-linecap="butt" stroke-width="5" stroke-dasharray="0" class="apexcharts-pie-area apexcharts-donut-slice-0" index="0" j="0" data:angle="153" data:startAngle="0" data:strokeWidth="5" data:value="85" data:pathOrig="M 70.5 10.71951219512195 A 59.78048780487805 59.78048780487805 0 0 1 97.63977353321047 123.7648046533095 L 90.85483014990785 110.44860348998213 A 44.835365853658544 44.835365853658544 0 0 0 70.5 25.664634146341456 L 70.5 10.71951219512195 z" stroke="#ffffff"></path>
                                                </g>
                                                <g id="SvgjsG4207" class="apexcharts-series apexcharts-pie-series" seriesName="Sports" rel="2" data:realIndex="1">
                                                    <path id="SvgjsPath4208" d="M 97.63977353321047 123.7648046533095 A 59.78048780487805 59.78048780487805 0 0 1 70.5 130.28048780487805 L 70.5 115.33536585365854 A 44.835365853658544 44.835365853658544 0 0 0 90.85483014990785 110.44860348998213 L 97.63977353321047 123.7648046533095 z" fill="rgba(133,146,163,1)" fill-opacity="1" stroke-opacity="1" stroke-linecap="butt" stroke-width="5" stroke-dasharray="0" class="apexcharts-pie-area apexcharts-donut-slice-1" index="0" j="1" data:angle="27" data:startAngle="153" data:strokeWidth="5" data:value="15" data:pathOrig="M 97.63977353321047 123.7648046533095 A 59.78048780487805 59.78048780487805 0 0 1 70.5 130.28048780487805 L 70.5 115.33536585365854 A 44.835365853658544 44.835365853658544 0 0 0 90.85483014990785 110.44860348998213 L 97.63977353321047 123.7648046533095 z" stroke="#ffffff"></path>
                                                </g>
                                                <g id="SvgjsG4209" class="apexcharts-series apexcharts-pie-series" seriesName="Decor" rel="3" data:realIndex="2">
                                                    <path id="SvgjsPath4210" d="M 70.5 130.28048780487805 A 59.78048780487805 59.78048780487805 0 0 1 10.71951219512195 70.50000000000001 L 25.664634146341456 70.5 A 44.835365853658544 44.835365853658544 0 0 0 70.5 115.33536585365854 L 70.5 130.28048780487805 z" fill="rgba(3,195,236,1)" fill-opacity="1" stroke-opacity="1" stroke-linecap="butt" stroke-width="5" stroke-dasharray="0" class="apexcharts-pie-area apexcharts-donut-slice-2" index="0" j="2" data:angle="90" data:startAngle="180" data:strokeWidth="5" data:value="50" data:pathOrig="M 70.5 130.28048780487805 A 59.78048780487805 59.78048780487805 0 0 1 10.71951219512195 70.50000000000001 L 25.664634146341456 70.5 A 44.835365853658544 44.835365853658544 0 0 0 70.5 115.33536585365854 L 70.5 130.28048780487805 z" stroke="#ffffff"></path>
                                                </g>
                                                <g id="SvgjsG4211" class="apexcharts-series apexcharts-pie-series" seriesName="Fashion" rel="4" data:realIndex="3">
                                                    <path id="SvgjsPath4212" d="M 10.71951219512195 70.50000000000001 A 59.78048780487805 59.78048780487805 0 0 1 70.48956633664653 10.719513105630845 L 70.4921747524849 25.664634829223125 A 44.835365853658544 44.835365853658544 0 0 0 25.664634146341456 70.5 L 10.71951219512195 70.50000000000001 z" fill="rgba(113,221,55,1)" fill-opacity="1" stroke-opacity="1" stroke-linecap="butt" stroke-width="5" stroke-dasharray="0" class="apexcharts-pie-area apexcharts-donut-slice-3" index="0" j="3" data:angle="90" data:startAngle="270" data:strokeWidth="5" data:value="50" data:pathOrig="M 10.71951219512195 70.50000000000001 A 59.78048780487805 59.78048780487805 0 0 1 70.48956633664653 10.719513105630845 L 70.4921747524849 25.664634829223125 A 44.835365853658544 44.835365853658544 0 0 0 25.664634146341456 70.5 L 10.71951219512195 70.50000000000001 z" stroke="#ffffff"></path>
                                                </g>
                                            </g>
                                        </g>
                                        <g id="SvgjsG4213" class="apexcharts-datalabels-group" transform="translate(0, 0) scale(1)"><text id="SvgjsText4214" font-family="Helvetica, Arial, sans-serif" x="70.5" y="90.5" text-anchor="middle" dominant-baseline="auto" font-size="0.8125rem" font-weight="400" fill="#a1acb8" class="apexcharts-text apexcharts-datalabel-label" style="font-family: Helvetica, Arial, sans-serif;">Weekly</text><text id="SvgjsText4215" font-family="Public Sans" x="70.5" y="71.5" text-anchor="middle" dominant-baseline="auto" font-size="1.5rem" font-weight="400" fill="#566a7f" class="apexcharts-text apexcharts-datalabel-value" style="font-family: &quot;Public Sans&quot;;">38%</text></g>
                                    </g>
                                    <line id="SvgjsLine4216" x1="0" y1="0" x2="141" y2="0" stroke="#b6b6b6" stroke-dasharray="0" stroke-width="1" stroke-linecap="butt" class="apexcharts-ycrosshairs"></line>
                                    <line id="SvgjsLine4217" x1="0" y1="0" x2="141" y2="0" stroke-dasharray="0" stroke-width="0" stroke-linecap="butt" class="apexcharts-ycrosshairs-hidden"></line>
                                </g>
                                <g id="SvgjsG4198" class="apexcharts-annotations"></g>
                            </svg>
                            <div class="apexcharts-legend"></div>
                            <div class="apexcharts-tooltip apexcharts-theme-dark">
                                <div class="apexcharts-tooltip-series-group" style="order: 1;"><span class="apexcharts-tooltip-marker" style="background-color: rgb(105, 108, 255);"></span>
                                    <div class="apexcharts-tooltip-text" style="font-family: Helvetica, Arial, sans-serif; font-size: 12px;">
                                        <div class="apexcharts-tooltip-y-group"><span class="apexcharts-tooltip-text-y-label"></span><span class="apexcharts-tooltip-text-y-value"></span></div>
                                        <div class="apexcharts-tooltip-goals-group"><span class="apexcharts-tooltip-text-goals-label"></span><span class="apexcharts-tooltip-text-goals-value"></span></div>
                                        <div class="apexcharts-tooltip-z-group"><span class="apexcharts-tooltip-text-z-label"></span><span class="apexcharts-tooltip-text-z-value"></span></div>
                                    </div>
                                </div>
                                <div class="apexcharts-tooltip-series-group" style="order: 2;"><span class="apexcharts-tooltip-marker" style="background-color: rgb(133, 146, 163);"></span>
                                    <div class="apexcharts-tooltip-text" style="font-family: Helvetica, Arial, sans-serif; font-size: 12px;">
                                        <div class="apexcharts-tooltip-y-group"><span class="apexcharts-tooltip-text-y-label"></span><span class="apexcharts-tooltip-text-y-value"></span></div>
                                        <div class="apexcharts-tooltip-goals-group"><span class="apexcharts-tooltip-text-goals-label"></span><span class="apexcharts-tooltip-text-goals-value"></span></div>
                                        <div class="apexcharts-tooltip-z-group"><span class="apexcharts-tooltip-text-z-label"></span><span class="apexcharts-tooltip-text-z-value"></span></div>
                                    </div>
                                </div>
                                <div class="apexcharts-tooltip-series-group" style="order: 3;"><span class="apexcharts-tooltip-marker" style="background-color: rgb(3, 195, 236);"></span>
                                    <div class="apexcharts-tooltip-text" style="font-family: Helvetica, Arial, sans-serif; font-size: 12px;">
                                        <div class="apexcharts-tooltip-y-group"><span class="apexcharts-tooltip-text-y-label"></span><span class="apexcharts-tooltip-text-y-value"></span></div>
                                        <div class="apexcharts-tooltip-goals-group"><span class="apexcharts-tooltip-text-goals-label"></span><span class="apexcharts-tooltip-text-goals-value"></span></div>
                                        <div class="apexcharts-tooltip-z-group"><span class="apexcharts-tooltip-text-z-label"></span><span class="apexcharts-tooltip-text-z-value"></span></div>
                                    </div>
                                </div>
                                <div class="apexcharts-tooltip-series-group" style="order: 4;"><span class="apexcharts-tooltip-marker" style="background-color: rgb(113, 221, 55);"></span>
                                    <div class="apexcharts-tooltip-text" style="font-family: Helvetica, Arial, sans-serif; font-size: 12px;">
                                        <div class="apexcharts-tooltip-y-group"><span class="apexcharts-tooltip-text-y-label"></span><span class="apexcharts-tooltip-text-y-value"></span></div>
                                        <div class="apexcharts-tooltip-goals-group"><span class="apexcharts-tooltip-text-goals-label"></span><span class="apexcharts-tooltip-text-goals-value"></span></div>
                                        <div class="apexcharts-tooltip-z-group"><span class="apexcharts-tooltip-text-z-label"></span><span class="apexcharts-tooltip-text-z-value"></span></div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
                <ul class="p-0 m-0">
                    <li class="d-flex mb-4 pb-1">
                        <div class="avatar flex-shrink-0 me-3">
                            <span class="avatar-initial rounded bg-label-primary"><i class="bx bx-mobile-alt"></i></span>
                        </div>
                        <div class="d-flex w-100 flex-wrap align-items-center justify-content-between gap-2">
                            <div class="me-2">
                                <h6 class="mb-0">Electronic</h6>
                                <small class="text-muted">Mobile, Earbuds, TV</small>
                            </div>
                            <div class="user-progress">
                                <small class="fw-semibold">82.5k</small>
                            </div>
                        </div>
                    </li>
                    <li class="d-flex mb-4 pb-1">
                        <div class="avatar flex-shrink-0 me-3">
                            <span class="avatar-initial rounded bg-label-success"><i class="bx bx-closet"></i></span>
                        </div>
                        <div class="d-flex w-100 flex-wrap align-items-center justify-content-between gap-2">
                            <div class="me-2">
                                <h6 class="mb-0">Fashion</h6>
                                <small class="text-muted">T-shirt, Jeans, Shoes</small>
                            </div>
                            <div class="user-progress">
                                <small class="fw-semibold">23.8k</small>
                            </div>
                        </div>
                    </li>
                    <li class="d-flex mb-4 pb-1">
                        <div class="avatar flex-shrink-0 me-3">
                            <span class="avatar-initial rounded bg-label-info"><i class="bx bx-home-alt"></i></span>
                        </div>
                        <div class="d-flex w-100 flex-wrap align-items-center justify-content-between gap-2">
                            <div class="me-2">
                                <h6 class="mb-0">Decor</h6>
                                <small class="text-muted">Fine Art, Dining</small>
                            </div>
                            <div class="user-progress">
                                <small class="fw-semibold">849k</small>
                            </div>
                        </div>
                    </li>
                    <li class="d-flex">
                        <div class="avatar flex-shrink-0 me-3">
                            <span class="avatar-initial rounded bg-label-secondary"><i class="bx bx-football"></i></span>
                        </div>
                        <div class="d-flex w-100 flex-wrap align-items-center justify-content-between gap-2">
                            <div class="me-2">
                                <h6 class="mb-0">Sports</h6>
                                <small class="text-muted">Football, Cricket Kit</small>
                            </div>
                            <div class="user-progress">
                                <small class="fw-semibold">99</small>
                            </div>
                        </div>
                    </li>
                </ul>
            </div>
        </div>
    </div>
    <div class="col-md-6 col-lg-6 order-1 mb-4">
        <div class="card h-100">
            <div class="card-header">
                <ul class="nav nav-pills" role="tablist">
                    <li class="nav-item">
                        <button type="button" class="nav-link active" role="tab" data-bs-toggle="tab" data-bs-target="#navs-tabs-line-card-income" aria-controls="navs-tabs-line-card-income" aria-selected="true">
                            Income
                        </button>
                    </li>
                    <li class="nav-item">
                        <button type="button" class="nav-link" role="tab">Expenses</button>
                    </li>
                    <li class="nav-item">
                        <button type="button" class="nav-link" role="tab">Profit</button>
                    </li>
                </ul>
            </div>
            <div class="card-body px-0">
                <div class="tab-content p-0">
                    <div class="tab-pane fade show active" id="navs-tabs-line-card-income" role="tabpanel" style="position: relative;">
                        <div class="d-flex p-4 pt-3">
                            <div class="avatar flex-shrink-0 me-3">
                                <img src="../assets/img/icons/unicons/wallet.png" alt="User">
                            </div>
                            <div>
                                <small class="text-muted d-block">Total Balance</small>
                                <div class="d-flex align-items-center">
                                    <h6 class="mb-0 me-1">$459.10</h6>
                                    <small class="text-success fw-semibold">
                                        <i class="bx bx-chevron-up"></i>
                                        42.9%
                                    </small>
                                </div>
                            </div>
                        </div>
                        <div id="incomeChart" style="min-height: 215px;">
                            <div id="apexchartsgbrtx1h2" class="apexcharts-canvas apexchartsgbrtx1h2 apexcharts-theme-light" style="width: 383px; height: 215px;"><svg id="SvgjsSvg4218" width="383" height="215" xmlns="http://www.w3.org/2000/svg" version="1.1" xmlns:xlink="http://www.w3.org/1999/xlink" xmlns:svgjs="http://svgjs.dev" class="apexcharts-svg apexcharts-zoomable hovering-zoom" xmlns:data="ApexChartsNS" transform="translate(0, 0)" style="background: transparent;">
                                    <g id="SvgjsG4220" class="apexcharts-inner apexcharts-graphical" transform="translate(0, 10)">
                                        <defs id="SvgjsDefs4219">
                                            <clipPath id="gridRectMaskgbrtx1h2">
                                                <rect id="SvgjsRect4225" width="371.6875" height="176.269332818985" x="-3" y="-1" rx="0" ry="0" opacity="1" stroke-width="0" stroke="none" stroke-dasharray="0" fill="#fff"></rect>
                                            </clipPath>
                                            <clipPath id="forecastMaskgbrtx1h2"></clipPath>
                                            <clipPath id="nonForecastMaskgbrtx1h2"></clipPath>
                                            <clipPath id="gridRectMarkerMaskgbrtx1h2">
                                                <rect id="SvgjsRect4226" width="393.6875" height="202.269332818985" x="-14" y="-14" rx="0" ry="0" opacity="1" stroke-width="0" stroke="none" stroke-dasharray="0" fill="#fff"></rect>
                                            </clipPath>
                                            <linearGradient id="SvgjsLinearGradient4246" x1="0" y1="0" x2="0" y2="1">
                                                <stop id="SvgjsStop4247" stop-opacity="0.5" stop-color="rgba(105,108,255,0.5)" offset="0"></stop>
                                                <stop id="SvgjsStop4248" stop-opacity="0.25" stop-color="rgba(195,196,255,0.25)" offset="0.95"></stop>
                                                <stop id="SvgjsStop4249" stop-opacity="0.25" stop-color="rgba(195,196,255,0.25)" offset="1"></stop>
                                            </linearGradient>
                                        </defs>
                                        <line id="SvgjsLine4224" x1="208.46428571428572" y1="0" x2="208.46428571428572" y2="174.269332818985" stroke="#b6b6b6" stroke-dasharray="3" stroke-linecap="butt" class="apexcharts-xcrosshairs" x="208.46428571428572" y="0" width="1" height="174.269332818985" fill="#b1b9c4" filter="none" fill-opacity="0.9" stroke-width="1"></line>
                                        <g id="SvgjsG4252" class="apexcharts-xaxis" transform="translate(0, 0)">
                                            <g id="SvgjsG4253" class="apexcharts-xaxis-texts-g" transform="translate(0, -4)"><text id="SvgjsText4255" font-family="Helvetica, Arial, sans-serif" x="0" y="203.269332818985" text-anchor="middle" dominant-baseline="auto" font-size="13px" font-weight="400" fill="#a1acb8" class="apexcharts-text apexcharts-xaxis-label " style="font-family: Helvetica, Arial, sans-serif;">
                                                    <tspan id="SvgjsTspan4256"></tspan>
                                                    <title></title>
                                                </text><text id="SvgjsText4258" font-family="Helvetica, Arial, sans-serif" x="52.24107142857142" y="203.269332818985" text-anchor="middle" dominant-baseline="auto" font-size="13px" font-weight="400" fill="#a1acb8" class="apexcharts-text apexcharts-xaxis-label " style="font-family: Helvetica, Arial, sans-serif;">
                                                    <tspan id="SvgjsTspan4259">Jan</tspan>
                                                    <title>Jan</title>
                                                </text><text id="SvgjsText4261" font-family="Helvetica, Arial, sans-serif" x="104.48214285714283" y="203.269332818985" text-anchor="middle" dominant-baseline="auto" font-size="13px" font-weight="400" fill="#a1acb8" class="apexcharts-text apexcharts-xaxis-label " style="font-family: Helvetica, Arial, sans-serif;">
                                                    <tspan id="SvgjsTspan4262">Feb</tspan>
                                                    <title>Feb</title>
                                                </text><text id="SvgjsText4264" font-family="Helvetica, Arial, sans-serif" x="156.72321428571428" y="203.269332818985" text-anchor="middle" dominant-baseline="auto" font-size="13px" font-weight="400" fill="#a1acb8" class="apexcharts-text apexcharts-xaxis-label " style="font-family: Helvetica, Arial, sans-serif;">
                                                    <tspan id="SvgjsTspan4265">Mar</tspan>
                                                    <title>Mar</title>
                                                </text><text id="SvgjsText4267" font-family="Helvetica, Arial, sans-serif" x="208.96428571428572" y="203.269332818985" text-anchor="middle" dominant-baseline="auto" font-size="13px" font-weight="400" fill="#a1acb8" class="apexcharts-text apexcharts-xaxis-label " style="font-family: Helvetica, Arial, sans-serif;">
                                                    <tspan id="SvgjsTspan4268">Apr</tspan>
                                                    <title>Apr</title>
                                                </text><text id="SvgjsText4270" font-family="Helvetica, Arial, sans-serif" x="261.20535714285717" y="203.269332818985" text-anchor="middle" dominant-baseline="auto" font-size="13px" font-weight="400" fill="#a1acb8" class="apexcharts-text apexcharts-xaxis-label " style="font-family: Helvetica, Arial, sans-serif;">
                                                    <tspan id="SvgjsTspan4271">May</tspan>
                                                    <title>May</title>
                                                </text><text id="SvgjsText4273" font-family="Helvetica, Arial, sans-serif" x="313.4464285714286" y="203.269332818985" text-anchor="middle" dominant-baseline="auto" font-size="13px" font-weight="400" fill="#a1acb8" class="apexcharts-text apexcharts-xaxis-label " style="font-family: Helvetica, Arial, sans-serif;">
                                                    <tspan id="SvgjsTspan4274">Jun</tspan>
                                                    <title>Jun</title>
                                                </text><text id="SvgjsText4276" font-family="Helvetica, Arial, sans-serif" x="365.68750000000006" y="203.269332818985" text-anchor="middle" dominant-baseline="auto" font-size="13px" font-weight="400" fill="#a1acb8" class="apexcharts-text apexcharts-xaxis-label " style="font-family: Helvetica, Arial, sans-serif;">
                                                    <tspan id="SvgjsTspan4277">Jul</tspan>
                                                    <title>Jul</title>
                                                </text></g>
                                        </g>
                                        <g id="SvgjsG4280" class="apexcharts-grid">
                                            <g id="SvgjsG4281" class="apexcharts-gridlines-horizontal">
                                                <line id="SvgjsLine4283" x1="0" y1="0" x2="365.6875" y2="0" stroke="#eceef1" stroke-dasharray="3" stroke-linecap="butt" class="apexcharts-gridline"></line>
                                                <line id="SvgjsLine4284" x1="0" y1="43.56733320474625" x2="365.6875" y2="43.56733320474625" stroke="#eceef1" stroke-dasharray="3" stroke-linecap="butt" class="apexcharts-gridline"></line>
                                                <line id="SvgjsLine4285" x1="0" y1="87.1346664094925" x2="365.6875" y2="87.1346664094925" stroke="#eceef1" stroke-dasharray="3" stroke-linecap="butt" class="apexcharts-gridline"></line>
                                                <line id="SvgjsLine4286" x1="0" y1="130.70199961423873" x2="365.6875" y2="130.70199961423873" stroke="#eceef1" stroke-dasharray="3" stroke-linecap="butt" class="apexcharts-gridline"></line>
                                                <line id="SvgjsLine4287" x1="0" y1="174.269332818985" x2="365.6875" y2="174.269332818985" stroke="#eceef1" stroke-dasharray="3" stroke-linecap="butt" class="apexcharts-gridline"></line>
                                            </g>
                                            <g id="SvgjsG4282" class="apexcharts-gridlines-vertical"></g>
                                            <line id="SvgjsLine4289" x1="0" y1="174.269332818985" x2="365.6875" y2="174.269332818985" stroke="transparent" stroke-dasharray="0" stroke-linecap="butt"></line>
                                            <line id="SvgjsLine4288" x1="0" y1="1" x2="0" y2="174.269332818985" stroke="transparent" stroke-dasharray="0" stroke-linecap="butt"></line>
                                        </g>
                                        <g id="SvgjsG4227" class="apexcharts-area-series apexcharts-plot-series">
                                            <g id="SvgjsG4228" class="apexcharts-series" seriesName="seriesx1" data:longestSeries="true" rel="1" data:realIndex="0">
                                                <path id="SvgjsPath4250" d="M 0 174.269332818985L 0 113.27506633234026C 18.284375 113.27506633234026 33.95669642857143 126.34526629376414 52.24107142857143 126.34526629376414C 70.52544642857143 126.34526629376414 86.19776785714286 87.13466640949252 104.48214285714286 87.13466640949252C 122.76651785714286 87.13466640949252 138.4388392857143 121.98853297328951 156.72321428571428 121.98853297328951C 175.0075892857143 121.98853297328951 190.6799107142857 34.85386656379703 208.96428571428572 34.85386656379703C 227.24866071428573 34.85386656379703 242.92098214285716 104.56159969139101 261.20535714285717 104.56159969139101C 279.4897321428572 104.56159969139101 295.1620535714286 65.3509998071194 313.44642857142856 65.3509998071194C 331.73080357142857 65.3509998071194 347.403125 91.49139972996714 365.6875 91.49139972996714C 365.6875 91.49139972996714 365.6875 91.49139972996714 365.6875 174.269332818985M 365.6875 91.49139972996714z" fill="url(#SvgjsLinearGradient4246)" fill-opacity="1" stroke-opacity="1" stroke-linecap="butt" stroke-width="0" stroke-dasharray="0" class="apexcharts-area" index="0" clip-path="url(#gridRectMaskgbrtx1h2)" pathTo="M 0 174.269332818985L 0 113.27506633234026C 18.284375 113.27506633234026 33.95669642857143 126.34526629376414 52.24107142857143 126.34526629376414C 70.52544642857143 126.34526629376414 86.19776785714286 87.13466640949252 104.48214285714286 87.13466640949252C 122.76651785714286 87.13466640949252 138.4388392857143 121.98853297328951 156.72321428571428 121.98853297328951C 175.0075892857143 121.98853297328951 190.6799107142857 34.85386656379703 208.96428571428572 34.85386656379703C 227.24866071428573 34.85386656379703 242.92098214285716 104.56159969139101 261.20535714285717 104.56159969139101C 279.4897321428572 104.56159969139101 295.1620535714286 65.3509998071194 313.44642857142856 65.3509998071194C 331.73080357142857 65.3509998071194 347.403125 91.49139972996714 365.6875 91.49139972996714C 365.6875 91.49139972996714 365.6875 91.49139972996714 365.6875 174.269332818985M 365.6875 91.49139972996714z" pathFrom="M -1 217.83666602373125L -1 217.83666602373125L 52.24107142857143 217.83666602373125L 104.48214285714286 217.83666602373125L 156.72321428571428 217.83666602373125L 208.96428571428572 217.83666602373125L 261.20535714285717 217.83666602373125L 313.44642857142856 217.83666602373125L 365.6875 217.83666602373125"></path>
                                                <path id="SvgjsPath4251" d="M 0 113.27506633234026C 18.284375 113.27506633234026 33.95669642857143 126.34526629376414 52.24107142857143 126.34526629376414C 70.52544642857143 126.34526629376414 86.19776785714286 87.13466640949252 104.48214285714286 87.13466640949252C 122.76651785714286 87.13466640949252 138.4388392857143 121.98853297328951 156.72321428571428 121.98853297328951C 175.0075892857143 121.98853297328951 190.6799107142857 34.85386656379703 208.96428571428572 34.85386656379703C 227.24866071428573 34.85386656379703 242.92098214285716 104.56159969139101 261.20535714285717 104.56159969139101C 279.4897321428572 104.56159969139101 295.1620535714286 65.3509998071194 313.44642857142856 65.3509998071194C 331.73080357142857 65.3509998071194 347.403125 91.49139972996714 365.6875 91.49139972996714" fill="none" fill-opacity="1" stroke="#696cff" stroke-opacity="1" stroke-linecap="butt" stroke-width="2" stroke-dasharray="0" class="apexcharts-area" index="0" clip-path="url(#gridRectMaskgbrtx1h2)" pathTo="M 0 113.27506633234026C 18.284375 113.27506633234026 33.95669642857143 126.34526629376414 52.24107142857143 126.34526629376414C 70.52544642857143 126.34526629376414 86.19776785714286 87.13466640949252 104.48214285714286 87.13466640949252C 122.76651785714286 87.13466640949252 138.4388392857143 121.98853297328951 156.72321428571428 121.98853297328951C 175.0075892857143 121.98853297328951 190.6799107142857 34.85386656379703 208.96428571428572 34.85386656379703C 227.24866071428573 34.85386656379703 242.92098214285716 104.56159969139101 261.20535714285717 104.56159969139101C 279.4897321428572 104.56159969139101 295.1620535714286 65.3509998071194 313.44642857142856 65.3509998071194C 331.73080357142857 65.3509998071194 347.403125 91.49139972996714 365.6875 91.49139972996714" pathFrom="M -1 217.83666602373125L -1 217.83666602373125L 52.24107142857143 217.83666602373125L 104.48214285714286 217.83666602373125L 156.72321428571428 217.83666602373125L 208.96428571428572 217.83666602373125L 261.20535714285717 217.83666602373125L 313.44642857142856 217.83666602373125L 365.6875 217.83666602373125"></path>
                                                <g id="SvgjsG4229" class="apexcharts-series-markers-wrap" data:realIndex="0">
                                                    <g id="SvgjsG4231" class="apexcharts-series-markers" clip-path="url(#gridRectMarkerMaskgbrtx1h2)">
                                                        <circle id="SvgjsCircle4232" r="6" cx="0" cy="113.27506633234026" class="apexcharts-marker no-pointer-events wz5eo4ahb" stroke="transparent" fill="transparent" fill-opacity="1" stroke-width="4" stroke-opacity="0.9" rel="0" j="0" index="0" default-marker-size="6"></circle>
                                                        <circle id="SvgjsCircle4233" r="6" cx="52.24107142857143" cy="126.34526629376414" class="apexcharts-marker no-pointer-events wwj60dkea" stroke="transparent" fill="transparent" fill-opacity="1" stroke-width="4" stroke-opacity="0.9" rel="1" j="1" index="0" default-marker-size="6"></circle>
                                                    </g>
                                                    <g id="SvgjsG4234" class="apexcharts-series-markers" clip-path="url(#gridRectMarkerMaskgbrtx1h2)">
                                                        <circle id="SvgjsCircle4235" r="6" cx="104.48214285714286" cy="87.13466640949252" class="apexcharts-marker no-pointer-events wzy5116b1h" stroke="transparent" fill="transparent" fill-opacity="1" stroke-width="4" stroke-opacity="0.9" rel="2" j="2" index="0" default-marker-size="6"></circle>
                                                    </g>
                                                    <g id="SvgjsG4236" class="apexcharts-series-markers" clip-path="url(#gridRectMarkerMaskgbrtx1h2)">
                                                        <circle id="SvgjsCircle4237" r="6" cx="156.72321428571428" cy="121.98853297328951" class="apexcharts-marker no-pointer-events wcsqqkcrn" stroke="transparent" fill="transparent" fill-opacity="1" stroke-width="4" stroke-opacity="0.9" rel="3" j="3" index="0" default-marker-size="6"></circle>
                                                    </g>
                                                    <g id="SvgjsG4238" class="apexcharts-series-markers" clip-path="url(#gridRectMarkerMaskgbrtx1h2)">
                                                        <circle id="SvgjsCircle4239" r="6" cx="208.96428571428572" cy="34.85386656379703" class="apexcharts-marker no-pointer-events way3wzhnx" stroke="transparent" fill="transparent" fill-opacity="1" stroke-width="4" stroke-opacity="0.9" rel="4" j="4" index="0" default-marker-size="6"></circle>
                                                    </g>
                                                    <g id="SvgjsG4240" class="apexcharts-series-markers" clip-path="url(#gridRectMarkerMaskgbrtx1h2)">
                                                        <circle id="SvgjsCircle4241" r="6" cx="261.20535714285717" cy="104.56159969139101" class="apexcharts-marker no-pointer-events wo8lm4rl" stroke="transparent" fill="transparent" fill-opacity="1" stroke-width="4" stroke-opacity="0.9" rel="5" j="5" index="0" default-marker-size="6"></circle>
                                                    </g>
                                                    <g id="SvgjsG4242" class="apexcharts-series-markers" clip-path="url(#gridRectMarkerMaskgbrtx1h2)">
                                                        <circle id="SvgjsCircle4243" r="6" cx="313.44642857142856" cy="65.3509998071194" class="apexcharts-marker no-pointer-events wtztwpccf" stroke="transparent" fill="transparent" fill-opacity="1" stroke-width="4" stroke-opacity="0.9" rel="6" j="6" index="0" default-marker-size="6"></circle>
                                                    </g>
                                                    <g id="SvgjsG4244" class="apexcharts-series-markers" clip-path="url(#gridRectMarkerMaskgbrtx1h2)">
                                                        <circle id="SvgjsCircle4245" r="6" cx="365.6875" cy="91.49139972996714" class="apexcharts-marker no-pointer-events whfaf62em" stroke="#696cff" fill="#ffffff" fill-opacity="1" stroke-width="4" stroke-opacity="0.9" rel="7" j="7" index="0" default-marker-size="6"></circle>
                                                    </g>
                                                </g>
                                            </g>
                                            <g id="SvgjsG4230" class="apexcharts-datalabels" data:realIndex="0"></g>
                                        </g>
                                        <line id="SvgjsLine4290" x1="0" y1="0" x2="365.6875" y2="0" stroke="#b6b6b6" stroke-dasharray="0" stroke-width="1" stroke-linecap="butt" class="apexcharts-ycrosshairs"></line>
                                        <line id="SvgjsLine4291" x1="0" y1="0" x2="365.6875" y2="0" stroke-dasharray="0" stroke-width="0" stroke-linecap="butt" class="apexcharts-ycrosshairs-hidden"></line>
                                        <g id="SvgjsG4292" class="apexcharts-yaxis-annotations"></g>
                                        <g id="SvgjsG4293" class="apexcharts-xaxis-annotations"></g>
                                        <g id="SvgjsG4294" class="apexcharts-point-annotations"></g>
                                        <rect id="SvgjsRect4295" width="0" height="0" x="0" y="0" rx="0" ry="0" opacity="1" stroke-width="0" stroke="none" stroke-dasharray="0" fill="#fefefe" class="apexcharts-zoom-rect"></rect>
                                        <rect id="SvgjsRect4296" width="0" height="0" x="0" y="0" rx="0" ry="0" opacity="1" stroke-width="0" stroke="none" stroke-dasharray="0" fill="#fefefe" class="apexcharts-selection-rect"></rect>
                                    </g>
                                    <rect id="SvgjsRect4223" width="0" height="0" x="0" y="0" rx="0" ry="0" opacity="1" stroke-width="0" stroke="none" stroke-dasharray="0" fill="#fefefe"></rect>
                                    <g id="SvgjsG4278" class="apexcharts-yaxis" rel="0" transform="translate(-8, 0)">
                                        <g id="SvgjsG4279" class="apexcharts-yaxis-texts-g"></g>
                                    </g>
                                    <g id="SvgjsG4221" class="apexcharts-annotations"></g>
                                </svg>
                                <div class="apexcharts-legend" style="max-height: 107.5px;"></div>
                                <div class="apexcharts-tooltip apexcharts-theme-light" style="left: 86.2768px; top: 38.3539px;">
                                    <div class="apexcharts-tooltip-title" style="font-family: Helvetica, Arial, sans-serif; font-size: 12px;">Apr</div>
                                    <div class="apexcharts-tooltip-series-group apexcharts-active" style="order: 1; display: flex;"><span class="apexcharts-tooltip-marker" style="background-color: rgb(105, 108, 255);"></span>
                                        <div class="apexcharts-tooltip-text" style="font-family: Helvetica, Arial, sans-serif; font-size: 12px;">
                                            <div class="apexcharts-tooltip-y-group"><span class="apexcharts-tooltip-text-y-label">series-1: </span><span class="apexcharts-tooltip-text-y-value">42</span></div>
                                            <div class="apexcharts-tooltip-goals-group"><span class="apexcharts-tooltip-text-goals-label"></span><span class="apexcharts-tooltip-text-goals-value"></span></div>
                                            <div class="apexcharts-tooltip-z-group"><span class="apexcharts-tooltip-text-z-label"></span><span class="apexcharts-tooltip-text-z-value"></span></div>
                                        </div>
                                    </div>
                                </div>
                                <div class="apexcharts-xaxistooltip apexcharts-xaxistooltip-bottom apexcharts-theme-light" style="left: 185.037px; top: 186.269px;">
                                    <div class="apexcharts-xaxistooltip-text" style="font-family: Helvetica, Arial, sans-serif; font-size: 12px; min-width: 26.3472px;">Apr</div>
                                </div>
                                <div class="apexcharts-yaxistooltip apexcharts-yaxistooltip-0 apexcharts-yaxistooltip-left apexcharts-theme-light">
                                    <div class="apexcharts-yaxistooltip-text"></div>
                                </div>
                            </div>
                        </div>
                        <div class="d-flex justify-content-center pt-4 gap-2">
                            <div class="flex-shrink-0" style="position: relative;">
                                <div id="expensesOfWeek" style="min-height: 57.7px;">
                                    <div id="apexchartsm3xw0k2k" class="apexcharts-canvas apexchartsm3xw0k2k apexcharts-theme-light" style="width: 60px; height: 57.7px;"><svg id="SvgjsSvg4099" width="60" height="57.7" xmlns="http://www.w3.org/2000/svg" version="1.1" xmlns:xlink="http://www.w3.org/1999/xlink" xmlns:svgjs="http://svgjs.dev" class="apexcharts-svg" xmlns:data="ApexChartsNS" transform="translate(0, 0)" style="background: transparent;">
                                            <g id="SvgjsG4101" class="apexcharts-inner apexcharts-graphical" transform="translate(-10, -10)">
                                                <defs id="SvgjsDefs4100">
                                                    <clipPath id="gridRectMaskm3xw0k2k">
                                                        <rect id="SvgjsRect4103" width="86" height="87" x="-3" y="-1" rx="0" ry="0" opacity="1" stroke-width="0" stroke="none" stroke-dasharray="0" fill="#fff"></rect>
                                                    </clipPath>
                                                    <clipPath id="forecastMaskm3xw0k2k"></clipPath>
                                                    <clipPath id="nonForecastMaskm3xw0k2k"></clipPath>
                                                    <clipPath id="gridRectMarkerMaskm3xw0k2k">
                                                        <rect id="SvgjsRect4104" width="84" height="89" x="-2" y="-2" rx="0" ry="0" opacity="1" stroke-width="0" stroke="none" stroke-dasharray="0" fill="#fff"></rect>
                                                    </clipPath>
                                                </defs>
                                                <g id="SvgjsG4105" class="apexcharts-radialbar">
                                                    <g id="SvgjsG4106">
                                                        <g id="SvgjsG4107" class="apexcharts-tracks">
                                                            <g id="SvgjsG4108" class="apexcharts-radialbar-track apexcharts-track" rel="1">
                                                                <path id="apexcharts-radialbarTrack-0" d="M 40 18.098170731707313 A 21.901829268292687 21.901829268292687 0 1 1 39.99617740968999 18.098171065291247" fill="none" fill-opacity="1" stroke="rgba(236,238,241,0.85)" stroke-opacity="1" stroke-linecap="round" stroke-width="2.0408536585365864" stroke-dasharray="0" class="apexcharts-radialbar-area" data:pathOrig="M 40 18.098170731707313 A 21.901829268292687 21.901829268292687 0 1 1 39.99617740968999 18.098171065291247"></path>
                                                            </g>
                                                        </g>
                                                        <g id="SvgjsG4110">
                                                            <g id="SvgjsG4114" class="apexcharts-series apexcharts-radial-series" seriesName="seriesx1" rel="1" data:realIndex="0">
                                                                <path id="SvgjsPath4115" d="M 40 18.098170731707313 A 21.901829268292687 21.901829268292687 0 1 1 22.2810479140526 52.873572242130095" fill="none" fill-opacity="0.85" stroke="rgba(105,108,255,0.85)" stroke-opacity="1" stroke-linecap="round" stroke-width="4.081707317073173" stroke-dasharray="0" class="apexcharts-radialbar-area apexcharts-radialbar-slice-0" data:angle="234" data:value="65" index="0" j="0" data:pathOrig="M 40 18.098170731707313 A 21.901829268292687 21.901829268292687 0 1 1 22.2810479140526 52.873572242130095"></path>
                                                            </g>
                                                            <circle id="SvgjsCircle4111" r="18.881402439024395" cx="40" cy="40" class="apexcharts-radialbar-hollow" fill="transparent"></circle>
                                                            <g id="SvgjsG4112" class="apexcharts-datalabels-group" transform="translate(0, 0) scale(1)" style="opacity: 1;"><text id="SvgjsText4113" font-family="Helvetica, Arial, sans-serif" x="40" y="45" text-anchor="middle" dominant-baseline="auto" font-size="13px" font-weight="400" fill="#697a8d" class="apexcharts-text apexcharts-datalabel-value" style="font-family: Helvetica, Arial, sans-serif;">$65</text></g>
                                                        </g>
                                                    </g>
                                                </g>
                                                <line id="SvgjsLine4116" x1="0" y1="0" x2="80" y2="0" stroke="#b6b6b6" stroke-dasharray="0" stroke-width="1" stroke-linecap="butt" class="apexcharts-ycrosshairs"></line>
                                                <line id="SvgjsLine4117" x1="0" y1="0" x2="80" y2="0" stroke-dasharray="0" stroke-width="0" stroke-linecap="butt" class="apexcharts-ycrosshairs-hidden"></line>
                                            </g>
                                            <g id="SvgjsG4102" class="apexcharts-annotations"></g>
                                        </svg>
                                        <div class="apexcharts-legend"></div>
                                    </div>
                                </div>
                            </div>
                            <div>
                                <p class="mb-n1 mt-1">Expenses This Week</p>
                                <small class="text-muted">$39 less than last week</small>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div> -->
<?= $this->endSection() ?>