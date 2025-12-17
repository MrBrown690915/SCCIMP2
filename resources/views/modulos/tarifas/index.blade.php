@extends('layouts.app')

@section('title','- Tarifas')

@push('styles')
@endpush

@section('contenido')

    <div class="container-fluid px-4">
            <!--begin::Row-->
        <div class="row mt-4">
            <div class="col-sm-6"><h3 class="mb-0"><i class="bi bi-bookmark-star"></i> Tarifas de los Servicios de Impresión</h1></h3></div>
            <div class="col-sm-6">
                <ol class="breadcrumb float-sm-end">
                    <li class="breadcrumb-item"><a href="{{ route('home') }}"><i class="bi bi-house"></i> Inicio</a></li>
                    <li class="breadcrumb-item active">Tarifas</li>
                </ol>
            </div>
        </div>
        <div class="row">
            <div class="col-md-12">
                <div class="card shadow-lg">
                    <div class="card-header">
                        <div class="row" style="display: flex; justify-content: space-between; align-items: center;">
                            <div class="col-md-4">
                                @can('OPERACIONES - MODIFICAR TARIFAS')
                                    <div class="input-group">
                                        <button class="btn btn-primary" data-bs-toggle="modal"
                                            data-bs-target="#MdOpen">
                                            <i class="nav-icon bi bi-plus-circle"></i>
                                                NUEVA TARIFA
                                        </button>
                                    </div>
                                @endcan
                            </div>
                            <div class="col-md-4"></div>
                            <div class="col-md-4">
                                <form action="{{ route('tarifas.index') }}" method="get">
                                    <div class="input-group">
                                        <input type="text" name="buscar" class="form-control" placeholder="Buscar tarifas o Codigos" value="{{ $_REQUEST['buscar'] ?? '' }}">
                                        <button type="submit" class="btn btn-primary btn-sm"><i class="nav-icon bi bi-search"></i> Buscar</button>
                                    </div>
                                </form>
                            </div>
                        </div>
                    </div>
                    <div class="card-body">
                        <table class="table table-sm table-striped table-hover">
                            <thead class="table-secondary">
                                <tr style="text-align: center">
                                    <th>No</th>
                                    <th>Nombre del Servicio</th>
                                    <th>Tipo de Servicio</th>
                                    <th>Precio</th>
                                    <th>Estado</th>
                                    <th>Acciones</th>
                                </tr>
                            </thead>
                            <tbody>
                                @foreach ($tarifas as $i => $tarifa)
                                <tr>
                                    <td style="text-align: center">{{ ($i+1) }}</td>
                                    <td>{{$tarifa->nombre}}</td>
                                    <td style="text-align: center">{{$tarifa->operacion}}</td>
                                    <td style="text-align: right">{{$tarifa->precio}} $</td>
                                    <td class="text-center">

                                        @if ($tarifa->estado == 1)
                                            <span class="badge bg-success"><i class="bi bi-check-circle me-1"></i> Activo</span>
                                        @else
                                            <span class="badge bg-danger"><i class="bi bi-info-circle me-1"></i> Inactivo</span>
                                        @endif

                                    </td>
                                    <td style="justify-content: space-between; align-items: center; text-align: center">

                                        @can('OPERACIONES - MODIFICAR TARIFAS')

                                        <div class="btn-group" role="group" aria-label="Basic mixed styles example">
                                            <button class="btn btn-success btn-sm" data-bs-toggle="modal"
                                            data-bs-target="#MdEdit{{ $tarifa->id }}" title="Modificar Registro">
                                            <i class="bi bi-pencil-square"></i></button>
                                            @if ($tarifa->estado == 1)
                                                <button class="btn btn-danger btn-sm" data-bs-toggle="modal"
                                                    data-bs-target="#delete{{ $tarifa->id }}" title="Eliminar Registro">
                                                    <i class="bi bi-trash"></i>
                                                </button>
                                            @else
                                                <button class="btn btn-warning btn-sm" data-bs-toggle="modal"
                                                    data-bs-target="#delete{{ $tarifa->id }}" title="Restaurar Registro">
                                                    <i class="bi bi-trash"></i>
                                                </button>
                                            @endif
                                        </div>

                                        @endcan

                                    </td>
                                </tr>
                                @include('modulos.tarifas.detalles')
                                @endforeach
                            </tbody>
                        </table>


                        @if ($tarifas->hasPages())
                            <div class="d-flex justify-content-between align-items-center mt-4 px-3">
                                <div class="text-muted">
                                    Mostrando de {{ $tarifas->firstItem() }} a {{ $tarifas->lastItem() }} registros de un total de {{ $tarifas->total() }}
                                </div>
                                <div>
                                    {{ $tarifas->links('pagination::bootstrap-4') }}
                                </div>
                            </div>

                        @endif

                    </div>
                </div>
            </div>
        </div>
        <div class="modal fade" id="MdOpen" tabindex="-1" aria-labelledby="MdOpenLabel"
            aria-hidden="true">
            <div class="modal-dialog modal-lg">
                <div class="modal-content">
                    <div class="modal-header bg-primary text-white">
                        <h5>Creación de Tarifas</h5>
                    </div>
                    <div class="modal-body" >
                        <form action="{{ route('tarifas.store') }}" method="POST">
                        @csrf
                        <div class="modal-body">
                            <div class="mt-2 mb-2">
                                <input type="text" class="form-control" id="nombre" name="nombre" required placeholder="Agregue una nueva Tarifa">

                                <div class="form-group mt-2 mb-2 mb20">
                                    <div class="input-group">
                                        <span class="input-group-text">Precio de la Tarifa</span>
                                        <input type="number" class="form-control @error('precio') is-invalid @enderror" id="precio" name="precio" style="text-align: right;" required>
                                    </div>
                                </div>

                                <div class="form-group mt-2 mb-3">
                                <div class="input-group">
                                    <span class="input-group-text">Tipo de Servicio   </span>
                                    <select class="form-select @error('operacion') is-invalid @enderror" id="operacion" name="operacion" style="background-color: beige;" required>
                                    <option value="" disabled selected>Seleccione...</option>
                                    <option value="Impresión">Impresión</option>
                                    <option value="Encuadernación">Encuadernación</option>
                                    <option value="Otros Servicios">Otros Servicios</option>
                                    </select>
                                    <button type="submit" class="btn btn-outline-primary" title="Guardar Registro"><i class="ri ri-save-line"></i></button>
                                </div>
                                </div>
                            </div>
                        </div>
                        </form>
                    </div>
                </div>
            </div>
        </div>
    </div>

@endsection

@push('scripts')
@endpush
