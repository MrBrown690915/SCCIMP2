@extends('layouts.app')

@section('title','- Locales')

@push('styles')
@endpush

@section('contenido')

    <div class="container-fluid px-4">
            <!--begin::Row-->
        <div class="row mt-4">
            <div class="col-sm-6"><h3 class="mb-0"><i class="ri ri-building-line"></i> Locales de la Empresa</h1></h3></div>
            <div class="col-sm-6">
                <ol class="breadcrumb float-sm-end">
                    <li class="breadcrumb-item"><a href="{{ route('home') }}"><i class="bi bi-house"></i> Inicio</a></li>
                    <li class="breadcrumb-item active">Locales</li>
                </ol>
            </div>
        </div>
        <div class="row">
            <div class="col-md-12">
                <div class="card shadow-lg">
                    <div class="card-header">
                        <div class="row" style="display: flex; justify-content: space-between; align-items: center;">
                            <div class="col-md-4">
                                <div class="input-group">
                                    <button class="btn btn-primary" data-bs-toggle="modal"
                                        data-bs-target="#MdOpen">
                                        <i class="nav-icon bi bi-plus-circle"></i>
                                            NUEVO LOCAL
                                    </button>
                                </div>
                            </div>
                            <div class="col-md-4"></div>
                            <div class="col-md-4">
                                <form action="{{ route('locales.index') }}" method="get">
                                    <div class="input-group">
                                        <input type="text" name="buscar" class="form-control" placeholder="Buscar Locales o Codigos" value="{{ $_REQUEST['buscar'] ?? '' }}">
                                        <button type="submit" class="btn btn-primary btn-sm"><i class="nav-icon bi bi-search"></i> Buscar</button>
                                    </div>
                                </form>
                            </div>
                        </div>
                    </div>
                    <div class="card-body">

                        @if ($tlocals == 0 )
                            <div class="alert alert-warning alert-dismissible fade show" role="alert">
                                    <i class="bi bi-exclamation-triangle me-1"></i>
                                    La base de datos está vacía, comience a poner locales!
                            </div>
                        @else
                        <table class="table table-sm table-striped table-hover">
                            <thead class="table-secondary">
                                <tr style="text-align: center">
                                        <th>No</th>
                                        <th>Nombre del Local</th>
                                        <th colspan="2">Características</th>
                                        <th>Código Postal</th>
                                        <th>Estado</th>
                                        <th scope="col">Acciones</th>
                                </tr>
                            </thead>
                            <tbody>
                                @foreach ($locales as $i => $local)
                                <tr>
                                    <td style="text-align: center">{{ ($i+1) }}</td>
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
                                    <td style="text-align: center">{{$local->cp}}</td>
                                    <td class="text-center">

                                        @if ($local->activo == 1)
                                            <span class="badge bg-success"><i class="bi bi-check-circle me-1"></i> Activo</span>
                                        @else
                                            <span class="badge bg-danger"><i class="bi bi-info-circle me-1"></i> Inactivo</span>
                                        @endif

                                    </td>
                                    <td style="justify-content: space-between; align-items: center; text-align: center">
                                        <div class="btn-group" role="group" aria-label="Basic mixed styles example">
                                            <button class="btn btn-info btn-sm" data-bs-toggle="modal"
                                            data-bs-target="#MdShow{{ $local->id }}" title="Mostrar Registro">
                                            <i class="bi bi-eye"></i></button>
                                            <button class="btn btn-success btn-sm" data-bs-toggle="modal"
                                            data-bs-target="#MdEdit{{ $local->id }}" title="Modificar Registro">
                                            <i class="bi bi-pencil-square"></i></button>

                                            @if ($local->activo == 1)
                                                <button class="btn btn-danger btn-sm" data-bs-toggle="modal"
                                                    data-bs-target="#deleteModalLocal{{ $local->id }}" title="Eliminar Registro">
                                                    <i class="bi bi-trash"></i>
                                                </button>
                                            @else
                                                <button class="btn btn-warning btn-sm" data-bs-toggle="modal"
                                                    data-bs-target="#deleteModalLocal{{ $local->id }}" title="Restaurar Registro">
                                                    <i class="bi bi-trash"></i>
                                                </button>
                                            @endif

                                        </div>
                                    </td>
                                </tr>
                                @include('modulos.locales.detalles')
                                @endforeach
                            </tbody>
                        </table>
                        @endif


                        @if ($locales->hasPages())
                            <div class="d-flex justify-content-between align-items-center mt-4 px-3">
                                <div class="text-muted">
                                    Mostrando de {{ $locales->firstItem() }} a {{ $locales->lastItem() }} registros de un total de {{ $locales->total() }}
                                </div>
                                <div>
                                    {{ $locales->links('pagination::bootstrap-4') }}
                                </div>
                            </div>

                        @endif

                    </div>
                </div>
            </div>
        </div>
        <div class="modal fade" id="MdOpen" tabindex="-1" aria-labelledby="MdOpenLabel"
            aria-hidden="true" data-bs-backdrop="false">
            <div class="modal-dialog modal-lg">
                <div class="modal-content">
                    <div class="modal-header bg-primary text-white">
                        <h5>Creación de Locales</h5>
                    </div>
                    <div class="modal-body" >
                            <form action="{{ route('locales.store') }}" method="POST">
                            @csrf
                            <div class="row">
                                <div class="col-md-8">
                                    <div class="mb-3">
                                        <div class="form-group">
                                            <label for="nombre" class="form-label">Nombre del local:</label>
                                            <input type="text" class="form-control @error('nombre') is-invalid @enderror"
                                            value="{{ old('nombre') }}" id="nombre" name="nombre">
                                        </div>
                                    </div>
                                </div>
                                <div class="col-md-4">
                                    <div class="mb-3">
                                        <div class="form-group">
                                            <label for="cp" class="form-label">Código Postal:</label>
                                            <input type="number" class="form-control @error('cp') is-invalid @enderror"
                                            value="{{ old('cp') }}" id="cp" name="cp" style="text-align: center;">
                                        </div>
                                    </div>
                                </div>
                            </div>
                            <div class="row">
                                <div class="col-md-12">
                                    <div class="mb-3">
                                        <div class="form-group">
                                            <label for="direccion" class="form-label">Dirección Postal:</label>
                                            <input type="text" class="form-control @error('direccion') is-invalid @enderror"
                                                value="{{ old('direccion') }}" id="direccion" name="direccion">
                                        </div>
                                    </div>
                                </div>
                            </div>
                            <div class="row">
                                <div class="col-md-8">
                                    <div class="mb-3">
                                        <div class="form-group">
                                            <label for="email" class="form-label">Correo Electrónico:</label>
                                            <input type="email" class="form-control @error('email') is-invalid @enderror"
                                            value="{{ old('email') }}" id="email" name="email">
                                        </div>
                                    </div>
                                </div>
                                <div class="col-md-4">
                                    <div class="mb-3">
                                        <div class="form-group">
                                            <label for="telef" class="form-label">Teléfonos:</label>
                                            <input type="text" class="form-control @error('telef') is-invalid @enderror"
                                            value="{{ old('telef') }}" id="telef" name="telef" style="text-align: center;">
                                        </div>
                                    </div>
                                </div>
                            </div>
                            <div class="row mb-3">
                                <div class="col-md-4">
                                    <div class="form-check form-switch">
                                        <input type="checkbox" class="form-check-input" id="pventa" name="pventa">
                                        <label class="form-check-label" for="pventa">Punto de venta</label>
                                    </div>
                                </div>
                                <div class="col-md-4">
                                    <div class="form-check form-switch">
                                        <input type="checkbox" class="form-check-input" id="cimp" name="cimp">
                                        <label class="form-check-label" for="cimp">Centro de Impresión</label>
                                    </div>
                                </div>
                                <div class="col-md-4">
                                    <div class="btn-group">
                                            <button type="button" class="btn btn-secondary" data-bs-dismiss="modal"><i class="bi bi-arrow-left-circle"></i> Cancelar</button>
                                            <button type="submit" class="btn btn-success"><i class="bi bi-save"></i> Guardar</button>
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
