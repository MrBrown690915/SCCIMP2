@extends('layouts.app')

@section('title','Cierre de Caja')

@section('contenido')


    <div class="container-fluid px-4">
        <div class="row mt-4">

            <div class="col-sm-8"><h3 class="mb-0"><i class="ri ri-door-lock-line"></i> DETALLES DEL CIERRE DE CAJA DE FECHA {{ date('d-M-Y', strtotime($arqueo->fecha_apertura)) }}</h1></h3></div>
            <div class="col-sm-4">
                <ol class="breadcrumb float-sm-end">
                    <li class="breadcrumb-item"><a href="{{ route('home') }}"><i class="bi bi-house"></i> Inicio</a></li>
                    <li class="breadcrumb-item"><a href="{{ route('arqueos.index')}}">Arqueos</a></li>
                    <li class="breadcrumb-item active" aria-current="page">Cierre de Caja</li>
                </ol>
            </div>

        </div>

        <div class="row gy-4">

                <div class="p-3 border shadow-lg">

                    <div class="row">
                        <div class="col-md-2"></div>
                        <div class="col-md-8">
                            <div class="row">
                                <div class="col-md-6">
                                    <div class="input-group mb-2 mb20">
                                        <span class="input-group-text">Fecha de Inicio</span>
                                        <input type="datetime" name="fecha_apertura" class="form-control @error('fecha_apertura') is-invalid @enderror"
                                        value="{{ $arqueo->fecha_apertura }}" id="fecha_apertura" style="text-align: center" disabled>
                                    </div>
                                </div>
                                <div class="col-md-6">
                                    <div class="input-group mb-2 mb20">
                                        <span class="input-group-text">Monto Inicial</span>
                                        <input type="text" name="monto_inicial" class="form-control @error('monto') is-invalid @enderror"
                                        value="{{  number_format($arqueo->monto_inicial, 2, '.', '´' ) }} $" id="monto_inicial" style="text-align: center" disabled>
                                    </div>
                                </div>
                            </div>

                            <div class="row">
                                <hr>
                                <div class="container">
                                    <h5 style="text-align: center" class="bg-secondary text-white">FLUCTUACIONES EN EL DIA</h5>

                                    <div class="row">
                                        <div class="col-md-6">
                                            <table class="table table-striped table-hover table-sm">
                                                <thead class="table-secondary">
                                                    <tr style="text-align: center">
                                                        <th>Ingresos</th>
                                                        <th>Importe</th>
                                                    </tr>
                                                </thead>
                                                <tbody>
                                                    @foreach ($icajas as $item)
                                                    <tr>
                                                        <td>{{ $item->desc }}</td>
                                                        <td style="text-align: right">{{ number_format($item->monto, 2, '.', '´' ) }} $</td>
                                                    </tr>
                                                    @endforeach
                                                </tbody>
                                            </table>
                                        </div>
                                        <div class="col-md-6">
                                            <table class="table table-striped table-hover table-sm">
                                                <thead class="table-secondary">
                                                    <tr style="text-align: center">
                                                        <th>Gastos</th>
                                                        <th>Importe</th>
                                                    </tr>
                                                </thead>
                                                <tbody>
                                                    @foreach ($ecajas as $item)
                                                    <tr>
                                                        <td>{{ $item->desc }}</td>
                                                        <td style="text-align: right">{{ number_format($item->monto, 2, '.', '´' ) }} $</td>
                                                    </tr>
                                                    @endforeach
                                                </tbody>
                                            </table>
                                        </div>
                                    </div>


                                </div>
                                <hr>
                            </div>

                            <div class="row">
                                <div class="col-md-6">
                                    <div class="input-group mb-2 mb20">
                                        <span class="input-group-text">Fecha de Cierre</span>
                                        <input type="datetime-local" name="fecha_cierre"
                                            class="form-control @error('fecha_cierre') is-invalid @enderror"
                                            value="{{ date('Y-m-d\TH:i') }}" disabled
                                            style="text-align: center">
                                    </div>
                                </div>
                                <div class="col-md-6">
                                    <div class="input-group mb-2 mb20">
                                        <span class="input-group-text">Monto Final</span>
                                        <input type="text" name="monto_final" class="form-control"
                                        value="{{ number_format($arqueo->monto_final, 2, '.', '´' ) }} $" disabled style="text-align: center">
                                    </div>
                                </div>
                            </div>

                        </div>
                        <div class="col-md-2"></div>
                    </div>
                </div>

        </div>

    </div>

@endsection

@push('scripts')

@endpush
