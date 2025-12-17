@extends('layouts.app')

@section('title','- Productos')

@push('styles')
@endpush

@section('contenido')


        <div class="container-fluid px-4">
            <!--begin::Row-->
            <div class="row mt-4">
              <div class="col-sm-6"><h3 class="mb-0"><i class="bi bi-box-seam"></i> Productos en Almacén</h1></h3></div>
              <div class="col-sm-6">
                <ol class="breadcrumb float-sm-end">
                    <li class="breadcrumb-item"><a href="{{ route('home') }}"><i class="bi bi-house"></i> Inicio</a></li>
                    <li class="breadcrumb-item active">Productos</li>
                </ol>
              </div>
            </div>

            <div class="row">
                <div class="col-md-12">
                    <div class="card shadow-lg">
                        <div class="card-header">
                            <div class="row" style="display: flex; justify-content: space-between; align-items: center;">
                                <div class="col-md-4">
                                    <a href="{{ route('productos.create') }}" class="btn btn-primary"><i class="bi bi-plus-circle"></i> Nuevo Producto</a>
                                </div>
                                <div class="col-md-4"></div>
                                <div class="col-md-4">
                                    <form action="{{ route('productos.index') }}" method="get">
                                        <div class="input-group">
                                            <input type="text" name="buscar" class="form-control" placeholder="Buscar Productos o Codigos" value="{{ $_REQUEST['buscar'] ?? '' }}">
                                            <button type="submit" class="btn btn-primary btn-sm"><i class="nav-icon bi bi-search"></i> Buscar</button>
                                        </div>
                                    </form>
                                </div>
                            </div>
                        </div>
                        <div class="card-body">

                            @if ($tprods == 0 )
                                <div class="alert alert-warning alert-dismissible fade show" role="alert">
                                    <i class="bi bi-exclamation-triangle me-1"></i>
                                    La base de datos está vacía, comience a captar productos!
                                </div>
                            @else
                            <table class="table table-striped table-hover table-sm">
                                <thead class="table-secondary">
                                    <tr style="text-align: center">
                                        <th scope="col">Código</th>
                                        <th scope="col">Nombre</th>
                                        <th scope="col">UM</th>
                                        <th scope="col">Categoría</th>
                                        <th scope="col">Stock</th>
                                        <th scope="col">Estado</th>
                                        <th scope="col">Acciones</th>
                                    </tr>
                                </thead>
                                <tbody>
                                @foreach ($productos as $producto )
                                    <tr @if ($producto->stock < $producto->stock_min)
                                       class = "table-danger"
                                    @endif>
                                        <td style="text-align: center">{{ $producto->codigo }}</td>
                                        <td>{{ $producto->nombre }}</td>
                                        <td style="text-align: center">{{ $producto->medida->nombre }}</td>
                                        <td style="text-align: center">{{ $producto->categoria->nombre }}</td>
                                        <td style="text-align: center">{{ $producto->stock }}</td>
                                        <td style="text-align: center">
                                            @if ($producto->estado == 1)
                                            <span class="badge bg-success">Activo</span>
                                            @else
                                            <span class="badge bg-danger">Inactivo</span>
                                            @endif
                                        </td>
                                        <td style="text-align: center">
                                            <div class="btn-group" role="group" aria-label="Basic example">
                                                <button class="btn btn-primary btn-sm" data-bs-toggle="modal"
                                                data-bs-target="#showModal{{ $producto->id }}" title="Mostrar Registro">
                                                    <i class="ri ri-eye-fill"></i></button>
                                                <a href="{{ route('productos.edit', $producto->id) }}" class="btn btn-success btn-sm" title="Modificar Registro"><i class="ri ri-edit-2-fill"></i></a>

                                                @if ($producto->estado == 1)
                                                    <button class="btn btn-danger btn-sm" data-bs-toggle="modal"
                                                    data-bs-target="#deleteModal{{ $producto->id }}" title="Eliminar Registro">
                                                    <i class="ri ri-delete-bin-5-fill"></i></button>
                                                @else
                                                    <button class="btn btn-warning btn-sm" data-bs-toggle="modal"
                                                    data-bs-target="#deleteModal{{ $producto->id }}" title="Restaurar Registro">
                                                    <i class="ri ri-delete-bin-2-fill"></i></button>
                                                @endif

                                            </div>
                                        </td>
                                    </tr>
                                @include('modulos.productos.detalles')
                                @endforeach
                                </tbody>
                            </table>
                            @endif

                            @if ($productos->hasPages())
                                <div class="d-flex justify-content-between align-items-center mt-4 px-3">
                                    <div class="text-muted">
                                        Mostrando de {{ $productos->firstItem() }} a {{ $productos->lastItem() }} registros de un total de {{ $productos->total() }}
                                    </div>
                                    <div>
                                        {{ $productos->links('pagination::bootstrap-4') }}
                                    </div>
                                </div>
                            @endif
                        </div>
                    </div>
                </div>
            </div>
            <!--end::Row-->
        </div>

@endsection

@push('scripts')
@endpush
