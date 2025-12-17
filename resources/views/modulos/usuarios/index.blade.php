@extends('layouts.app')

@section('title','- Usuarios')

@push('styles')
@endpush

@section('contenido')

    <div class="container-fluid px-4">
            <!--begin::Row-->
        <div class="row mt-4">
            <div class="col-sm-6"><h3 class="mb-0"><i class="bi bi-people"></i> Usuarios del Sistema</h1></h3></div>
            <div class="col-sm-6">
                <ol class="breadcrumb float-sm-end">
                    <li class="breadcrumb-item"><a href="{{ route('home') }}"><i class="bi bi-house"></i> Inicio</a></li>
                    <li class="breadcrumb-item active">Usuarios</li>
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
                                    <i class="nav-icon ri ri-user-add-line"></i>
                                        NUEVO USUARIO
                                    </button>
                                </div>
                            </div>
                            <div class="col-md-4"></div>
                            <div class="col-md-4">
                                <form action="{{ route('usuarios.index') }}" method="get">
                                    <div class="input-group">
                                        <input type="text" name="buscar" class="form-control" placeholder="Buscar Usuarios o Carnet de Identidad" value="{{ $_REQUEST['buscar'] ?? '' }}">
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
                                    <th>Identidad</th>
                                    <th>Nombre y Apellidos</th>
                                    <th>Local</th>
                                    <th>Rol</th>
                                    <th>Estado</th>
                                    <th scope="col">Acciones</th>
                                </tr>
                            </thead>
                            <tbody>

                                @php
                                    $nro = ($usuarios->currentPage() - 1) * $usuarios->perPage() + 1;
                                @endphp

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
                                <td style="text-align: center">{{ ($nro++) }}</td>
                                <td>{{$item->ci}}</td>
                                <td>{{$item->name}}</td>
                                <td>{{$item->local->nombre}}</td>
                                <td style="text-align: center;">{{ $item->getRoleNames()->first() }}</td>
                                <td class="text-center">

                                    @if ($item->estado == 1)
                                        <span class="badge bg-success"><i class="bi bi-check-circle me-1"></i> Activo</span>
                                    @else
                                        <span class="badge bg-danger"><i class="bi bi-info-circle me-1"></i> Inactivo</span>
                                    @endif

                                </td>
                                <td style="justify-content: space-between; align-items: center; text-align: center">
                                    <div class="btn-group" role="group" aria-label="Basic mixed styles example">

                                        @if ($item->getRoleNames()->first() == 'ADMINISTRADOR')
                                            <button class="btn btn-info btn-sm" data-bs-toggle="modal"
                                            data-bs-target="#MdShow{{ $item->id }}" title="Mostrar Registro">
                                            <i class="bi bi-eye"></i></button>
                                            <button class="btn btn-success btn-sm" data-bs-toggle="modal"
                                            data-bs-target="#MdEdit{{ $item->id }}" title="Modificar Registro">
                                            <i class="bi bi-pencil-square"></i></button>
                                        @else
                                            <button class="btn btn-info btn-sm" data-bs-toggle="modal"
                                            data-bs-target="#MdShow{{ $item->id }}" title="Mostrar Registro">
                                            <i class="bi bi-eye"></i></button>
                                            <button class="btn btn-success btn-sm" data-bs-toggle="modal"
                                            data-bs-target="#MdEdit{{ $item->id }}" title="Modificar Registro">
                                            <i class="bi bi-pencil-square"></i></button>

                                            @if ($item->estado == 1)
                                                <button class="btn btn-danger btn-sm" data-bs-toggle="modal"
                                                    data-bs-target="#deleteModalLocal{{ $item->id }}" title="Eliminar Registro">
                                                    <i class="bi bi-trash"></i>
                                                </button>
                                            @else
                                                <button class="btn btn-warning btn-sm" data-bs-toggle="modal"
                                                    data-bs-target="#deleteModalLocal{{ $item->id }}" title="Restaurar Registro">
                                                    <i class="bi bi-trash"></i>
                                                </button>
                                            @endif
                                        @endif


                                    </div>
                                </td>
                            </tr>
                            @include('modulos.usuarios.detalles')
                            @endforeach
                            </tbody>
                        </table>

                        @if ($usuarios->hasPages())
                            <div class="d-flex justify-content-between align-items-center mt-4 px-3">
                                <div class="text-muted">
                                    {{ $usuarios->firstItem() }} a {{ $usuarios->lastItem() }} de {{ $usuarios->total() }} registros
                                </div>
                                <div>
                                    {{ $usuarios->links('pagination::bootstrap-4') }}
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
                  <h5><i class="nav-icon ri ri-user-add-line"></i> Creación de Usuarios</h5>
              </div>
              <div class="modal-body" >
                    <form action="{{ route('usuarios.store') }}" method="POST">
                      @csrf

                            <div class="row">
                                <div class="col-md-4">
                                    <div class="form-group mb-2 mb20">
                                        <label for="ci" class="form-label">Carnet de Identidad</label>
                                        <input type="number" name="ci" class="form-control @error('ci') is-invalid @enderror"
                                        value="{{ old('ci') }}" id="ci" style="text-align: center">
                                    </div>
                                </div>
                                <div class="col-md-8">
                                    <div class="form-group mb-2 mb20">
                                        <label for="name" class="form-label">Nombre y Apellidos</label>
                                        <input type="text" name="name" class="form-control @error('name') is-invalid @enderror"
                                        value="{{ old('name') }}" id="">
                                    </div>
                                </div>
                            </div>
                            <div class="row mt-2">
                                <div class="col-md-8">
                                    <div class="form-group mb-2 mb20">
                                      <label for="local_id" class="form-label">Departamento o Local donde radica</label>
                                      <select class="form-control" name="local_id" id="local_id" required>
                                        <option value="" disabled selected>Seleccione ...</option>
                                        @foreach ($locales as $item)
                                          <option value="{{ $item->id }}" {{ old('local_id') == $item->id ? 'selected' : ''}}>{{ $item->nombre }}</option>
                                        @endforeach
                                      </select>
                                    </div>
                                </div>

                                <div class="col-md-4">
                                    <div class="form-group mb-2 mb20">
                                        <label for="rol" class="form-label">Rol en el Sístema</label>
                                        <select name="rol" id="" class="form-select" required>
                                            <option value="" disabled selected>Seleccione el Rol</option>
                                            @foreach ($roles as $role )
                                                <option value="{{ $role->name }}"
                                                    {{ old('rol') == $role->name ? 'selected' : '' }}>
                                                    {{$role->name}}
                                                </option>
                                            @endforeach
                                        </select>
                                    </div>
                                </div>
                            </div>
                            <div class="row mt-2">
                                <div class="col-md-6">
                                    <div class="form-group mb-2 mb20">
                                        <label for="email" class="form-label">Email</label>
                                        <input type="email" name="email" class="form-control @error('email') is-invalid @enderror"
                                        value="{{ old('email') }}" id="email">
                                    </div>
                                </div>

                                <div class="col-md-3">
                                    <div class="form-group mb-2 mb20">
                                        <label for="password" class="form-label">Contraseña</label>
                                        <input type="password" name="password" class="form-control @error('password') is-invalid @enderror"
                                        value="{{ old('password') }}" id="password" style="text-align: center">
                                    </div>
                                </div>
                                <div class="col-md-3">
                                    <div class="form-group mb-2 mb20">
                                        <label for="password_confirmation" class="form-label">Repita la Contraseña</label>
                                        <input type="password" name="password_confirmation" class="form-control @error('password_confirmation') is-invalid @enderror"
                                        value="{{ old('password') }}" id="password_confirmation" style="text-align: center">
                                    </div>
                                </div>

                                <div class="row">
                                    <div class="col-md-2"></div>
                                      <div class="col-md-8">
                                          <div class="row mt-4">
                                                <div class="btn-group">
                                                        <button type="button" class="btn btn-secondary" data-bs-dismiss="modal"><i class="bi bi-arrow-left-circle"></i> Cancelar</button>
                                                        <button type="submit" class="btn btn-success"><i class="bi bi-save"></i> Guardar</button>
                                                </div>
                                            </div>
                                        </div>
                                    <div class="col-md-2"></div>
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
