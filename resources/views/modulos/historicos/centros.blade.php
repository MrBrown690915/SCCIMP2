@extends('layouts.app')

@section('title','- Históricos')

@push('styles')
@endpush

@section('contenido')

    <div class="container-fluid px-4">
            <!--begin::Row-->
        <div class="row mt-4">
            <div class="col-sm-6"><h3 class="mb-0"><i class="bi bi-hourglass"></i> Relación de Operaciones Realizadas en el Local</h1></h3></div>
            <div class="col-sm-6">
                <ol class="breadcrumb float-sm-end">
                    <li class="breadcrumb-item"><a href="{{ route('home') }}"><i class="bi bi-house"></i> Inicio</a></li>
                    <li class="breadcrumb-item active">Regístros</li>
                </ol>
            </div>
        </div>

            <div class="row">
                <div class="col-md-12">
                    <div class="card shadow-lg">
                        <div class="card-header">

                            <form action="{{ route('registros.centros') }}" method="get">
                                <div class="row">
                                    <div class="col-md-3"></div>
                                    <div class="col-md-3">Búsqueda por fechas: Fecha Inicial</div>
                                    <div class="col-md-3">Fecha Final</div>
                                    <div class="col-md-3"></div>
                                </div>
                                <div class="row mt-1">
                                    <div class="col-md-3">
                                    </div>
                                    <div class="col-md-3">
                                        <input type="date" name="startdate" id="startdate" class="form-control" style="text-align: center" max="{{ date('Y-m-d') }}" value="{{ request('startdate',date('Y-m-d')) }}">
                                    </div>
                                    <div class="col-md-3">
                                        <input type="date" name="enddate" id="enddate" class="form-control" style="text-align: center" max="{{ date('Y-m-d') }}" value="{{ request('enddate',date('Y-m-d')) }}">
                                    </div>
                                    <div class="col-md-3">
                                        <div class="btn-group" role="group" aria-label="Basic example">
                                            <button type="submit" class="btn btn-success btn-block"><i class="ri ri-filter-line" title="Filtrar Rango de Fechas"></i></button>
                                            <button type="button" id="clear_filter" class="btn btn-danger btn-block "><i class="ri ri-filter-off-line" title="Elimina el Filtro de Fecha"></i></button>
                                            <a href="{{ route('reporte.historicos.locales', request()->only('startdate','enddate')) }}" class="btn btn-primary btn-block" title="Vista previa del listado para Imprimir" target="_blank"><i class="bi bi-printer"></i></a>
                                        </div>
                                    </div>
                                </div>
                            </form>

                        </div>
                        <div class="card-body">

                            <div class="row">
                                <div class="col-md-12">
                                    <div class="card">
                                        <div class="card-body">
                                            <div class="table-responsive">
                                                <table class="table table-striped table-hover table-sm" id="TLocals">
                                                    <thead class="table-secondary">
                                                        <tr style="text-align: center">
                                                            <th>Fecha</th>
                                                            <th>Local</th>
                                                            <th>Tipo de Operación</th>
                                                            <th>Descripción</th>
                                                            <th>Importe</th>
                                                        </tr>
                                                    </thead>
                                                    <tbody>
                                                    @foreach ($historicos as $item )
                                                        <tr>
                                                            <td style="text-align: center">{{ date('d-M-Y', strtotime($item->fecha)) }}</td>
                                                            <td>{{$item->local->nombre}}</td>
                                                            <td style="text-align: center">{{$item->tipo}}</td>
                                                            <td>{{$item->descripcion}}</td>
                                                            <td style="text-align: right">{{ number_format($item->monto, 2, '.', '´' ) }} $</td>
                                                        </tr>
                                                    @endforeach
                                                    </tbody>
                                                </table>

                                                @if ($historicos->hasPages())
                                                    <div class="d-flex justify-content-between align-items-center mt-4 px-3">
                                                        <div class="text-muted">
                                                            Mostrando de {{ $historicos->firstItem() }} a {{ $historicos->lastItem() }} registros de un total de {{ $historicos->total() }}
                                                        </div>
                                                        <div>
                                                            {{ $historicos->links('pagination::bootstrap-4') }}
                                                        </div>
                                                    </div>
                                                @endif

                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <div class="row mt-2">
                <div class="col-md-6">
                    <div class="accordion shadow-lg" id="accordionCompras">
                        <div class="accordion-item">
                            <h2 class="accordion-header" id="headingOne">
                                <button class="accordion-button bg-primary text-white" type="button" data-bs-toggle="collapse" data-bs-target="#collapseCompra" aria-expanded="true" aria-controls="collapseCompra">
                                        Comportamiento de las Operaciones en el Período
                                </button>
                            </h2>
                            <div id="collapseCompra" class="accordion-collapse collapse show" aria-labelledby="headingOne" data-bs-parent="#accordionCompras">
                                <div class="accordion-body">
                                    <div class="row">
                                        <div class="col-md-12">
                                            <div class="table-responsive mt-2">

                                                <table class="table table-striped table-hover table-sm">
                                                    <thead class="table-secondary">
                                                        <tr style="text-align: center">
                                                            <th>Operación</th>
                                                            <th>Cantidad</th>
                                                            <th>Importe</th>
                                                        </tr>
                                                    </thead>
                                                    <tbody>
                                                        <tr>
                                                            <td>Asignación de Materiales</td>
                                                            <td style="text-align: center">{{ $tasignaciones }}</td>
                                                            <td style="text-align: right">{{ number_format($asignaciones, 2, '.', '´' ) }} $</td>
                                                        </tr>
                                                        <tr>
                                                            <td>Impresión de Documentos</td>
                                                            <td style="text-align: center">{{ $timpresiones }}</td>
                                                            <td style="text-align: right">{{ number_format($impresiones, 2, '.', '´' ) }} $</td>
                                                        </tr>
                                                        <tr>
                                                            <td>Venta de Mercancías</td>
                                                            <td style="text-align: center">{{ $tventas }}</td>
                                                            <td style="text-align: right">{{ number_format($ventas, 2, '.', '´' ) }} $</td>
                                                        </tr>
                                                    </tbody>
                                                    <tfoot>
                                                        <tr
                                                            @if ($montos > 0)
                                                                class="table-warning"
                                                            @else
                                                                class="table-danger"
                                                            @endif
                                                        >
                                                            <th>Totales</th>
                                                            <th style="text-align: center">{{ $totales }}</th>
                                                            <td style="text-align: right">{{ number_format($montos, 2, '.', '´' ) }} $</td>
                                                        </tr>
                                                    </tfoot>
                                                </table>

                                            </div>
                                        </div>
                                    </div>

                                </div>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="col-md-6">
                    <div class="accordion shadow-lg" id="accordionCompras">
                        <div class="accordion-item">
                            <h2 class="accordion-header" id="headingOne">
                                <button class="accordion-button bg-primary text-white" type="button" data-bs-toggle="collapse" data-bs-target="#collapseCompra" aria-expanded="true" aria-controls="collapseCompra">
                                    Fluctuaciones por Caja
                                </button>
                            </h2>
                            <div id="collapseCompra" class="accordion-collapse collapse show" aria-labelledby="headingOne" data-bs-parent="#accordionCompras">
                                <div class="accordion-body">
                                    <div class="row">
                                        <div class="col-md-8">
                                            <div class="table-responsive mt-2">

                                                <table class="table table-striped table-hover table-sm">
                                                    <thead class="table-secondary">
                                                        <tr style="text-align: center">
                                                            <th>Operación</th>
                                                            <th>Cantidad</th>
                                                            <th>Importe</th>
                                                        </tr>
                                                    </thead>
                                                    <tbody>
                                                        <tr>
                                                            <td>PAGOS</td>
                                                            <td style="text-align: center">{{ $tpagos }}</td>
                                                            <td style="text-align: right">{{ number_format($pagos, 2, '.', '´' ) }} $</td>
                                                        </tr>
                                                        <tr>
                                                            <td>COBROS</td>
                                                            <td style="text-align: center">{{ $tcobros }}</td>
                                                            <td style="text-align: right">{{ number_format($cobros, 2, '.', '´' ) }} $</td>
                                                        </tr>
                                                    </tbody>
                                                    <tfoot>
                                                        <tr
                                                            @if ($cajas > 0)
                                                                class="table-warning"
                                                            @else
                                                                class="table-danger"
                                                            @endif
                                                        >
                                                            <th>Totales</th>
                                                            <th style="text-align: center">{{ $totcajas }}</th>
                                                            <td style="text-align: right">{{ number_format($cajas, 2, '.', '´' ) }} $</td>
                                                        </tr>
                                                    </tfoot>
                                                </table>

                                            </div>
                                        </div>
                                        <div class="col-md-4">
                                            <canvas id="pieChart" style="max-height: 150px;"></canvas>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

           </div>

            <div class="row mt-2">
                <div class="col-md-12">
                    <div class="card shadow-lg">
                        <div class="card-body">
                            <div id="CompraChart"></div>
                        </div>
                    </div>
                </div>
            </div>


    </div>

@endsection

@push('scripts')

<script>
  function formatDateToDdMmmYy(date) {
          const options = { day: '2-digit', month: 'short', year: 'numeric' };
          return date.toLocaleDateString('es-ES', options).replace(/,/g, '').replace(/\s+/g, ' ');
      }

      // Obtener la fecha actual
      const today = new Date();
      // Formatear la fecha
      const formattedDate = formatDateToDdMmmYy(today);

      // Establecer la fecha en el input (en formato YYYY-MM-DD)
      const year = today.getFullYear();
      const month = String(today.getMonth() + 1).padStart(2, '0'); // Los meses comienzan en 0
      const day = String(today.getDate()).padStart(2, '0');
</script>

<script>
    document.getElementById('clear_filter').addEventListener('click', function() {
        window.location.href = "{{ route('registros.centros') }}";
    });
</script>

    <script>
        document.addEventListener("DOMContentLoaded", () => {
        const comprasData = @json(array_values($compra_data));
        const ventasData = @json(array_values($venta_data));
        const impresData = @json(array_values($impresion_data));

        new ApexCharts(document.querySelector("#CompraChart"), {
            series: [
            { name: "Asignaciones", data: comprasData },
            { name: "Ventas", data: ventasData },
            { name: "Impresiones", data: impresData },
            ],
            chart: {
            height: 350,
            type: 'area',
            zoom: { enabled: false }
            },
            colors: ['#FF4560', '#008FFB', '#00FF00'],
            fill: {
            type: 'gradient',
            gradient: {
                type: 'vertical',
                shadeIntensity: 0,
                gradientToColors: ['#FF4560', '#008FFB', '#00FF00'],
                opacityFrom: 0.6,
                opacityTo: 0,
                stops: [0, 100]
            }
            },
            dataLabels: { enabled: false },
            stroke: { curve: 'smooth', width: 4 },
            grid: {
            row: { colors: ['#f3f3f3', 'transparent'], opacity: 0.5 }
            },
            xaxis: {
            categories: ['Enero','Febrero','Marzo','Abril','Mayo','Junio','Julio','Agosto','Septiembre','Octubre','Noviembre','Diciembre']
            },
            tooltip: { shared: true },
            legend: { show: true }
        }).render();
        });
    </script>


<script>

    const TPagos = {{ $pagos }};
    const TCobros = {{ $cobros }};

    document.addEventListener("DOMContentLoaded", () => {
        new Chart(document.querySelector('#pieChart'), {
            type: 'doughnut',
            data: {
                labels: ['Pagos','Cobros',],
                datasets: [{
                    data: [TPagos, TCobros],
                    backgroundColor: ['rgb(255, 99, 132)','rgb(54, 162, 235)'],
                    hoverOffset: 6
                    }]
            },

                options: {
                    responsive: true,
                    plugins: {
                        legend: {
                            position: 'botton',
                            }
                    }

                }

            });

        });
</script>

@endpush
