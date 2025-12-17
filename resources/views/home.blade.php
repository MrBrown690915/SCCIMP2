@extends('layouts.app')

@section('title','- Inicio')

@push('styles')
@endpush

@section('contenido')

    <div class="container-fluid px-4">
        <div class="row mt-4">
            <div class="col-md-12">

                <div class="card shadow-lg">
                    <div class="card-header bg-primary text-white" style="text-align: center">
                            <h4>SÍSTEMA DE CONTROL A CENTROS DE IMPRESIÓN Y PUNTOS DE VENTA</h4>
                            <h5>{{$empresa->nombre}}</h5>
                            <h6>{{$local_name}}</h6>
                    </div>
                    <div class="card-body">
                        <div class="row">
                            <div class="col-xl-6 col-md-3">

                                <div class="accordion shadow-lg" id="accordionComunes">
                                    <div class="accordion-item">
                                        <h2 class="accordion-header" id="headingOne">
                                            <button class="accordion-button bg-primary text-white" type="button" data-bs-toggle="collapse" data-bs-target="#collapseComun" aria-expanded="true" aria-controls="collapseComun">
                                                {{$total_local}} Locales de la Empresa
                                            </button>
                                        </h2>
                                        <div id="collapseComun" class="accordion-collapse collapse show" aria-labelledby="headingOne" data-bs-parent="#accordionComunes">
                                            <div class="accordion-body">
                                                <div class="row">
                                                    <div class="col-md-12">
                                                        <div class="table-responsive mt-2">

                                                            <table class="table table-striped table-hover table-sm">
                                                                <tbody>
                                                                    @foreach ($locales as $i => $local)
                                                                    <tr>
                                                                        <td>{{$local->nombre}}</td>
                                                                        <td class="text-center" >
                                                                            @if ($local->cimp == 1)
                                                                                <span class="badge bg-success"><i class="bi bi-printer me-1"></i> Centro de Impresión</span>
                                                                            @endif
                                                                        </td>
                                                                        <td class="text-center">
                                                                            @if ($local->pventa == 1)
                                                                                <span class="badge bg-primary"><i class="bi bi-shop me-1"></i> Punto de Venta</span>
                                                                            @endif
                                                                        </td>
                                                                    </tr>
                                                                    @endforeach
                                                                </tbody>
                                                            </table>

                                                        </div>
                                                    </div>
                                                </div>

                                            </div>
                                        </div>
                                    </div>
                                </div>

                            </div>



                            <div class="col-xl-6 col-md-3">

                                <div class="accordion shadow-lg" id="accordionComunes">
                                    <div class="accordion-item">
                                        <h2 class="accordion-header" id="headingOne">
                                            <button class="accordion-button bg-primary text-white" type="button" data-bs-toggle="collapse" data-bs-target="#collapseComun" aria-expanded="true" aria-controls="collapseComun">
                                                {{$total_users}} Usuarios Registrados
                                            </button>
                                        </h2>
                                        <div id="collapseComun" class="accordion-collapse collapse show" aria-labelledby="headingOne" data-bs-parent="#accordionComunes">
                                            <div class="accordion-body">
                                                <div class="row">
                                                    <div class="col-md-12">
                                                        <div class="table-responsive mt-2">

                                                            <table class="table table-striped table-hover table-sm">
                                                                <tbody>

                                                                    @foreach ($usuarios as $item)
                                                                    <tr
                                                                        @if ($item->getRoleNames()->first() == 'ADMINISTRADOR')
                                                                            class = "table-danger"
                                                                        @elseif ($item->getRoleNames()->first() == 'COMERCIAL')
                                                                            class = "table-warning"
                                                                        @elseif ($item->getRoleNames()->first() == 'CONTABILIDAD')
                                                                            class = "table-warning"
                                                                        @elseif ($item->getRoleNames()->first() == 'OPERADOR')
                                                                            class = "table-success"
                                                                        @endif>
                                                                        <td>{{$item->name}}</td>
                                                                        <td>{{$item->local->nombre}}</td>
                                                                        <td style="text-align: center;">{{ $item->getRoleNames()->first() }}</td>
                                                                    </tr>
                                                                    @endforeach

                                                                </tbody>
                                                            </table>

                                                        </div>
                                                    </div>
                                                </div>

                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>

                        @can('CAJAS - MOSTRAR DATOS')
                        <div class="row mt-2">
                            <div class="col-xl-4 col-md-3">
                                <div class="accordion shadow-lg" id="accordionLocales">
                                    <div class="accordion-item">
                                        <h2 class="accordion-header" id="headingOne">
                                            <button class="accordion-button bg-success text-white" type="button" data-bs-toggle="collapse" data-bs-target="#collapseLocal" aria-expanded="true" aria-controls="collapseLocal">
                                                Estado de los Productos
                                            </button>
                                        </h2>
                                        <div id="collapseLocal" class="accordion-collapse collapse show" aria-labelledby="headingOne" data-bs-parent="#accordionLocales">
                                            <div class="accordion-body">
                                                <div id="ProdChart"></div>
                                            </div>
                                        </div>
                                    </div>
                                </div>

                            </div>
                            <div class="col-xl-8 col-md-3">

                                <div class="accordion shadow-lg" id="accordionLocales">
                                    <div class="accordion-item">
                                        <h2 class="accordion-header" id="headingOne">
                                            <button class="accordion-button bg-success text-white" type="button" data-bs-toggle="collapse" data-bs-target="#collapseLocal" aria-expanded="true" aria-controls="collapseLocal">
                                                Operaciones realizadas por el Centro en el año en Curso
                                            </button>
                                        </h2>
                                        <div id="collapseLocal" class="accordion-collapse collapse show" aria-labelledby="headingOne" data-bs-parent="#accordionLocales">
                                            <div class="accordion-body">
                                                <div id="CompraChart"></div>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                        @endcan

                        @can('COMPRAS - MOSTRAR DATOS')
                        <div class="row mt-2">
                            <div class="col-xl-4 col-md-3">
                                <div class="accordion shadow-lg" id="accordionProds">
                                    <div class="accordion-item">
                                        <h2 class="accordion-header" id="headingOne">
                                            <button class="accordion-button bg-success text-white" type="button" data-bs-toggle="collapse" data-bs-target="#collapseLocal" aria-expanded="true" aria-controls="collapseLocal">
                                                Estado de los Productos en Almacén
                                            </button>
                                        </h2>
                                        <div id="collapseLocal" class="accordion-collapse collapse show" aria-labelledby="headingOne" data-bs-parent="#accordionProds">
                                            <div class="accordion-body">
                                                <div id="ProductoChart"></div>
                                            </div>
                                        </div>
                                    </div>
                                </div>

                            </div>
                            <div class="col-xl-8 col-md-3">

                                <div class="accordion shadow-lg" id="accordionProds">
                                    <div class="accordion-item">
                                        <h2 class="accordion-header" id="headingOne">
                                            <button class="accordion-button bg-success text-white" type="button" data-bs-toggle="collapse" data-bs-target="#collapseLocal" aria-expanded="true" aria-controls="collapseLocal">
                                                Compras realizadas por la Empresa en el año en Curso
                                            </button>
                                        </h2>
                                        <div id="collapseLocal" class="accordion-collapse collapse show" aria-labelledby="headingOne" data-bs-parent="#accordionProds">
                                            <div class="accordion-body">
                                                <div id="ComprasChart"></div>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                        @endcan

                    </div>
                </div>

            </div>
        </div>
    </div>

@endsection

@push('scripts')

    <script>
        document.addEventListener("DOMContentLoaded", () => {
        const ventasData = @json(array_values($ventasData));
        const opersData = @json(array_values($opersData));
        const asignData = @json(array_values($asignData));

        new ApexCharts(document.querySelector("#CompraChart"), {
            series: [
            { name: "Ventas", data: ventasData },
            { name: "Impresiones", data: opersData },
            { name: "Asignaciones", data: asignData },
            ],
            chart: {
            height: 250,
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
            categories: ['Ene','Feb','Mar','Abr','May','Jun','Jul','Ago','Sept','Oct','Nov','Dic']
            },
            tooltip: { shared: true },
            legend: { show: true,}
        }).render();
        });
    </script>

    <script>
        document.addEventListener("DOMContentLoaded", () => {
        const comprasData = @json(array_values($comprasData));

        new ApexCharts(document.querySelector("#ComprasChart"), {
            series: [
            { name: "Compras", data: comprasData },
            ],
            chart: {
            height: 250,
            type: 'area',
            zoom: { enabled: false }
            },
            colors: ['#FF4560'],
            fill: {
            type: 'gradient',
            gradient: {
                type: 'vertical',
                shadeIntensity: 0,
                gradientToColors: ['#FF4560'],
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
            categories: ['Ene','Feb','Mar','Abr','May','Jun','Jul','Ago','Sept','Oct','Nov','Dic']
            },
            tooltip: { shared: true },
            legend: { show: true,}
        }).render();
        });
    </script>

    <script>

        const Tprods = {{ $prods }};
        const Tlows = {{ $lowprods }};
        const Tcero = {{ $cerprods }};

        document.addEventListener("DOMContentLoaded", () => {
            new ApexCharts(document.querySelector("#ProdChart"), {
                series: [Tprods, Tlows, Tcero],
                chart: {
                    height: 350,
                    type: 'pie',
                    toolbar: {
                        show: true
                      }
                    },
                    labels: ['Altos en Stock', 'Bajos en Stock', 'Productos en Cero']
                }).render();
            });
    </script>

    <script>

        const Tproductos = {{ $productos }};
        const TlowProductos = {{ $lowproductos }};
        const TceroProductos = {{ $cerproductos }};

        document.addEventListener("DOMContentLoaded", () => {
            new ApexCharts(document.querySelector("#ProductoChart"), {
                series: [Tproductos, TlowProductos, TceroProductos],
                chart: {
                    height: 350,
                    type: 'pie',
                    toolbar: {
                        show: true
                      }
                    },
                    labels: ['Altos en Stock', 'Bajos en Stock', 'Productos en Cero']
                }).render();
            });
    </script>

@endpush

