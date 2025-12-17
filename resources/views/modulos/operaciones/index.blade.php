@extends('layouts.app')

@section('title','- Impresiones')

@push('styles')
@endpush

@section('contenido')


        <div class="container-fluid px-4">
            <!--begin::Row-->
            <div class="row mt-4">
              <div class="col-sm-6"><h3 class="mb-0"><i class="bi bi-printer"></i> Impresiones realizadas</h1></h3></div>
              <div class="col-sm-6">
                <ol class="breadcrumb float-sm-end">
                    <li class="breadcrumb-item"><a href="{{ route('home') }}"><i class="bi bi-house"></i> Inicio</a></li>
                    <li class="breadcrumb-item active">Operaciones</li>
                </ol>
              </div>
            </div>

            <div class="row">
                <div class="col-md-12">
                    <div class="card shadow-lg">
                        <div class="card-header">

                            @if ($topers > 0)

                                <div class="row" style="display: flex; justify-content: space-between; align-items: center;">
                                    <div class="col-md-4">

                                        @if ($openArq)
                                            <a href="{{ route('operaciones.create') }}" class="btn btn-primary"><i class="bi bi-plus-circle"></i> Nueva Impresión</a>
                                        @else
                                            <button class="btn btn-primary btn-sm" data-bs-toggle="modal" data-bs-target="#MdOpen">
                                            <i class="ri ri-add-circle-line"></i> Abrir Caja</button>
                                        @endif

                                        </div>
                                    <div class="col-md-4"></div>
                                    <div class="col-md-4">
                                        <form action="{{ route('operaciones.index') }}" method="get">
                                            <div class="input-group">
                                                <input type="text" name="buscar" class="form-control" placeholder="Buscar impresiones o Codigos" value="{{ $_REQUEST['buscar'] ?? '' }}">
                                                <button type="submit" class="btn btn-primary btn-sm"><i class="nav-icon bi bi-search"></i> Buscar</button>
                                            </div>
                                        </form>
                                    </div>
                                </div>

                            @else
                                <div class="alert alert-info alert-dismissible fade show" role="alert">
                                    <i class="bi bi-exclamation-triangle me-1"></i>
                                    Aun no le han sido asignados Materiales de Impresión a este Local, contacte con el Comercial de su Empresa
                                </div>
                            @endif

                        </div>
                        <div class="card-body">

                            @if ($topers == 0 )
                                <div class="alert alert-warning alert-dismissible fade show" role="alert">
                                    <i class="bi bi-exclamation-triangle me-1"></i>
                                    La base de datos está vacía, comience a captar ingresos!
                                </div>
                            @else
                            <table class="table table-striped table-hover table-sm">
                                <thead class="table-secondary">
                                    <tr style="text-align: center">
                                        <th>Fecha</th>
                                        <th>Operación</th>
                                        <th>Cliente</th>
                                        <th>Importe</th>
                                        <th>Cantidad de Hojas</th>
                                        <th scope="col">Acciones</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @foreach ($opers as $i => $oper)
                                        <tr style="vertical-align: middle">
                                        <td style="text-align: center">{{ date('d-M-Y', strtotime($oper->fecha)) }}</td>
                                        <td>{{$oper->nombre}}</td>
                                        <td>{{$oper->persona->nombre}}</td>
                                        <td style="text-align: right">{{ number_format($oper->total, 2, '.', '´' ) }} $</td>
                                        <td style="text-align: center">{{$oper->cantidad}}</td>
                                        <td style="text-align: center">
                                            <div class="btn-group" role="group" aria-label="Basic example">
                                                <button class="btn btn-primary btn-sm" data-bs-toggle="modal"
                                                data-bs-target="#showModal{{ $oper->id }}" title="Mostrar Registro">
                                                    <i class="ri ri-eye-fill"></i></button>
                                            </div>
                                        </td>
                                    </tr>
                                @include('modulos.operaciones.detalles')
                                @endforeach
                                </tbody>
                            </table>
                            @endif

                            @if ($opers->hasPages())
                                <div class="d-flex justify-content-between align-items-center mt-4 px-3">
                                    <div class="text-muted">
                                        Mostrando de {{ $opers->firstItem() }} a {{ $opers->lastItem() }} registros de un total de {{ $opers->total() }}
                                    </div>
                                    <div>
                                        {{ $opers->links('pagination::bootstrap-4') }}
                                    </div>
                                </div>
                            @endif
                        </div>
                    </div>
                </div>
            </div>
            <!--end::Row-->
        </div>

    <div class="modal fade" id="MdOpen" tabindex="-1" aria-labelledby="MdOpenLabel"
        aria-hidden="true">
        <div class="modal-dialog modal-sm">
            <div class="modal-content">
                <div class="modal-header bg-primary text-white">
                    <h5>Apertura de Caja</h5>
                </div>
                <form action="{{ route('arqueos.store') }}" method="POST">
                    @csrf

                    <div class="container">
                    <div class="row">
                        <label for="fecha_apertura" class="form-label">Fecha y Hora de la Apertura</label>
                        <div class="input-group mb-2">
                            <input type="datetime-local" name="fecha_apertura"
                                class="form-control @error('fecha_apertura') is-invalid @enderror"
                                value="{{ date('Y-m-d\TH:i') }}" id="fecha_apertura"
                                style="text-align: center">
                            <button type="submit" class="btn btn-outline-success"><i class="ri ri-save-line"></i></button>
                        </div>
                    </div>
                    </div>
                </form>
            </div>
        </div>
    </div>

@endsection

@push('scripts')
@endpush
