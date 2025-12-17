@extends('layouts.app')

@section('title','- Personas')

@push('styles')
@endpush

@section('contenido')

    <div class="container-fluid px-4">
            <!--begin::Row-->
        <div class="row mt-4">
            <div class="col-sm-6"><h3 class="mb-0"><i class="bi bi-people-fill"></i> Clientes y Proveedores del Sistema</h1></h3></div>
            <div class="col-sm-6">
                <ol class="breadcrumb float-sm-end">
                    <li class="breadcrumb-item"><a href="{{ route('home') }}"><i class="bi bi-house"></i> Inicio</a></li>
                    <li class="breadcrumb-item active">Personas</li>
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
                                        data-bs-target="#createModal">
                                    <i class="nav-icon ri ri-user-add-line"></i>
                                            NUEVA PERSONA
                                    </button>
                                </div>
                            </div>
                            <div class="col-md-4"></div>
                            <div class="col-md-4">
                                <form action="{{ route('personas.index') }}" method="get">
                                    <div class="input-group">
                                        <input type="text" name="buscar" class="form-control" placeholder="Buscar Personas, CI o Contratos" value="{{ $_REQUEST['buscar'] ?? '' }}">
                                        <button type="submit" class="btn btn-primary btn-sm"><i class="nav-icon bi bi-search"></i> Buscar</button>
                                    </div>
                                </form>
                            </div>
                        </div>
                    </div>
                    <div class="card-body">

                        @if ($tpersons == 0 )
                            <div class="alert alert-warning alert-dismissible fade show" role="alert">
                                <i class="bi bi-exclamation-triangle me-1"></i>
                                La base de datos está vacía, comience a captar Clientes o Proveedores!
                            </div>
                        @else
                        <table class="table table-sm table-striped table-hover">
                            <thead class="table-secondary">
                                <tr style="text-align: center">
                                    <th>No</th>
                                    <th>Identidad</th>
                                    <th>Nombre y Apellidos</th>
                                    <th>Razón Social</th>
                                    <th>Tipo</th>
                                    <th>Contrato</th>
                                    <th>Estado</th>
                                    <th>Acciones</th>
                                </tr>
                            </thead>
                            <tbody>
                            @foreach ($personas as $i => $persona)
                            <tr
                                @if ($persona->tipo == 'Cliente')
                                    class = "table-danger"
                                @elseif ($persona->tipo == 'Proveedor')
                                    class = "table-warning"
                                @endif>
                                <td style="text-align: center">{{ ($i+1) }}</td>
                                <td>{{$persona->ci}}</td>
                                <td>{{$persona->nombre}}</td>
                                <td style="text-align: center">{{$persona->razon_social}}</td>
                                <td style="text-align: center;">

                                        @if ($persona->tipo == 'Cliente')
                                            <span class="badge bg-secondary"><i class="bi bi-person-check me-1"></i> {{ $persona->tipo }}</span>
                                        @elseif ($persona->tipo == 'Proveedor')
                                            <span class="badge bg-secondary"><i class="bi bi-truck me-1"></i> {{ $persona->tipo }}</span>
                                        @endif

                                </td>
                                <td style="text-align: center;">{{ $persona->contrato }}</td>
                                <td class="text-center">

                                    @if ($persona->estado == 1)
                                        <span class="badge bg-success"><i class="bi bi-check-circle me-1"></i> Activo</span>
                                    @else
                                        <span class="badge bg-danger"><i class="bi bi-info-circle me-1"></i> Inactivo</span>
                                    @endif

                                </td>
                                <td style="justify-content: space-between; align-items: center; text-align: center">
                                        <div class="btn-group" role="group" aria-label="Basic mixed styles example">
                                            <button class="btn btn-info btn-sm" data-bs-toggle="modal"
                                            data-bs-target="#MdShow{{ $persona->id }}" title="Mostrar Registro">
                                            <i class="bi bi-eye"></i></button>
                                            <a href="{{ route('personas.edit', $persona->id) }}" class="btn btn-success btn-sm" title="Modificar Registro"><i class="bi bi-pencil-square"></i></a>

                                            @if ($persona->estado == 1)
                                                <button class="btn btn-danger btn-sm" data-bs-toggle="modal"
                                                    data-bs-target="#deleteModalLocal{{ $persona->id }}" title="Eliminar Registro">
                                                    <i class="bi bi-trash"></i>
                                                </button>
                                            @else
                                                <button class="btn btn-warning btn-sm" data-bs-toggle="modal"
                                                    data-bs-target="#deleteModalLocal{{ $persona->id }}" title="Restaurar Registro">
                                                    <i class="bi bi-trash"></i>
                                                </button>
                                            @endif

                                        </div>
                                </td>
                            </tr>
                            @include('modulos.personas.detalles')
                            @endforeach
                            </tbody>
                        </table>
                        @endif


                        @if ($personas->hasPages())
                            <div class="d-flex justify-content-between align-items-center mt-4 px-3">
                                <div class="text-muted">
                                    Mostrando de {{ $personas->firstItem() }} a {{ $personas->lastItem() }} registros de un total de {{ $personas->total() }}
                                </div>
                                <div>
                                    {{ $personas->links('pagination::bootstrap-4') }}
                                </div>
                            </div>
                        @endif


                    </div>
                </div>
                </div>
            </div>

    <div class="modal fade" id="createModal" tabindex="-1" data-bs-backdrop="false">
      <div class="modal-dialog modal-lg" >
        <div class="modal-content">
          <div class="modal-header bg-primary text-white">
            <h5 class="modal-title"><i class="bi bi-person-plus"></i> Nueva Persona</h5>
          </div>
          <form action="{{ route('personas.store') }}" method="POST">
            @csrf

          <div class="modal-body">

            <div class="row">

              <div class="col-md-4">
                <label for="razon_social" class="form-label">Tipo de Persona</label>
                <select class="form-select @error('razon_social') is-invalid @enderror" name="razon_social" id="razon_social">
                  <option value="" disabled selected>Selecciona una Opción</option>
                  <option value="Persona Natural" {{ old('razon_social') == 'Persona Natural' ? 'selected' : '' }}>Persona Natural</option>
                  <option value="Persona Juridica" {{ old('razon_social') == 'Persona Juridica' ? 'selected' : '' }}>Persona Jurídica</option>
                  <option value="MYPIME" {{ old('razon_social') == 'MYPIME' ? 'selected' : '' }}>MYPIME</option>
                  <option value="TCP" {{ old('razon_social') == 'TCP' ? 'selected' : '' }}>TCP</option>
                  <option value="sin especificar" {{ old('razon_social') == 'sin especificar' ? 'selected' : '' }}>sin especificar</option>
                </select>
              </div>

              <div class="col-md-8">
                <label for="nombre" class="form-label">Nombre y Apellidos o Empresa que representa</label>
                <input type="text" name="nombre" id="nombre" class="form-control
                  @error('nombre') is-invalid @enderror" value="{{ old('nombre') }}">
              </div>

            </div>

            <div class="row mt-2">
              <div class="col-md-12">
                <label for="direccion" class="form-label">Dirección Postal</label>
                <input type="text" name="direccion" id="direccion" class="form-control
                  @error('direccion') is-invalid @enderror" value="{{ old('direccion') }}">
              </div>
            </div>

            <div class="row mt-2">

                <div class="col-md-4" >
                  <label for="telefono" class="form-label">Teléfono o Movil</label>
                  <input type="text" name="telefono" id="telefono" class="form-control
                  @error('telefono') is-invalid @enderror" value="{{ old('telefono') }}" style="text-align: center">
                </div>

                <div class="col-md-4" id="">
                  <label for="correo" class="form-label">Correo Electrónico</label>
                  <input type="email" name="correo" id="correo" class="form-control
                  @error('correo') is-invalid @enderror" value="{{ old('correo') }}" style="text-align: center">
                </div>

                <div class="col-md-4" id="">
                  <label for="ci" class="form-label">Carnet de Identidad</label>
                  <input type="text" name="ci" id="ci" class="form-control
                  @error('ci') is-invalid @enderror" value="{{ old('ci') }}" style="text-align: center">
                </div>

            </div>

            <div class="row mt-2 mb-2">

                <div class="col-md-4" id="">
                  <label for="contrato" class="form-label">Contrato No.</label>
                  <input type="text" name="contrato" id="contrato" class="form-control
                  @error('contrato') is-invalid @enderror" value="{{ old('contrato') }}" style="text-align: center">
                </div>

                <div class="col-md-4">
                    <label for="tipo" class="form-label">Status en el Sistema</label>
                    <select class="form-select @error('tipo') is-invalid @enderror" name="tipo" id="tipo">
                        <option value="" disabled selected>Selecciona una Opción</option>
                        <option value="Cliente" {{ old('tipo') == 'Cliente' ? 'selected' : '' }}>Cliente</option>
                        <option value="Proveedor" {{ old('tipo') == 'Proveedor' ? 'selected' : '' }}>Proveedor</option>
                        <option value="sin especificar" {{ old('tipo') == 'sin especificar' ? 'selected' : '' }}>sin especificar</option>
                    </select>
                </div>
                <div class="col-md-4 mt-2"><br>
                    <div class="btn-group" role="group" aria-label="Basic example">
                        <button type="button" class="btn btn-secondary" data-bs-dismiss="modal"><i class="bi bi-arrow-left-circle"></i> Cancelar</button>
                        <button type="submit" class="btn btn-success"><i class="bi bi-save"></i> Guardar</button>
                    </div>
                </div>
            </div>

          </div>
          </form>

        </div>
      </div>
    </div>

    </div>

@endsection

@push('scripts')
@endpush
