@extends('layouts.app')

@section('title','- Personas')

@push('styles')
@endpush

@section('contenido')

    <div class="container-fluid px-4">
            <!--begin::Row-->
        <div class="row mt-4">
            <div class="col-sm-8"><h3 class="mb-0"><i class="bi bi-people"></i> Modificación de Clientes y Proveedores</h1></h3></div>
            <div class="col-sm-4">
                <ol class="breadcrumb float-sm-end">
                    <li class="breadcrumb-item"><a href="{{ route('home') }}"><i class="bi bi-house"></i> Inicio</a></li>
                    <li class="breadcrumb-item"><a href="{{ route('personas.index') }}">Personas</a></li>
                    <li class="breadcrumb-item active">Edición de Personas</li>
                </ol>
            </div>
        </div>

        <div class="row">
            <div class="col-md-12">
                <div class="card shadow-lg">
                    <div class="card-body mt-2">

                    <form action="{{ route('personas.update', $persona->id) }}" method="POST">
                        @csrf
                        @method('PUT')

                        <div class="row">

                        <div class="col-md-4">
                            <label for="tipo" class="form-label">Tipo de Persona</label>
                            <select class="form-select @error('razon_social') is-invalid @enderror" name="razon_social" id="razon_social">
                                <option value="Persona Natural" {{ $persona->razon_social == 'Persona Natural' ? 'selected' : '' }}>Persona Natural</option>
                                <option value="Persona Juridica" {{ $persona->razon_social == 'Persona Juridica' ? 'selected' : '' }}>Persona Juridica</option>
                                <option value="MYPIME" {{ $persona->razon_social == 'MYPIME' ? 'selected' : '' }}>MYPIME</option>
                                <option value="TCP" {{ $persona->razon_social == 'TCP' ? 'selected' : '' }}>TCP</option>
                                <option value="sin especificar" {{ $persona->razon_social == 'sin especificar' ? 'selected' : '' }}>sin especificar</option>
                            </select>
                        </div>

                        <div class="col-md-8">
                            <label for="nombre" class="form-label">Nombre y Apellidos</label>
                            <input type="text" name="nombre" id="nombre" class="form-control
                            @error('nombre') is-invalid @enderror" value="{{ old('nombre', $persona->nombre) }}">
                        </div>

                        </div>

                        <div class="row mt-2">
                        <div class="col-md-12">
                            <label for="direccion" class="form-label">Dirección Postal</label>
                            <input type="text" name="direccion" id="direccion" class="form-control
                            @error('direccion') is-invalid @enderror" value="{{ old('direccion', $persona->direccion) }}">
                        </div>
                        </div>

                        <div class="row mt-2">

                            <div class="col-md-4" >
                            <label for="telefono" class="form-label">Teléfono o Movil</label>
                            <input type="text" name="telefono" id="telefono" class="form-control
                            @error('telefono') is-invalid @enderror" value="{{ old('telefono', $persona->telefono) }}" style="text-align: center">
                            </div>

                            <div class="col-md-4">
                            <label for="correo" class="form-label">Correo Electrónico</label>
                            <input type="email" name="correo" id="correo" class="form-control
                            @error('correo') is-invalid @enderror" value="{{ old('correo', $persona->correo) }}" style="text-align: center">
                            </div>

                            <div class="col-md-4">
                            <label for="ci" class="form-label">Carnet de Identidad o Credencial</label>
                            <input type="text" name="ci" id="ci" class="form-control
                            @error('ci') is-invalid @enderror" value="{{ old('ci', $persona->ci) }}" style="text-align: center">
                            </div>

                            <div class="row mt-2 mb-2">

                                @if (Auth::user()->getRoleNames()->first() !== 'OPERADOR')
                                <div class="col-md-4">
                                    <label for="tipo" class="form-label">Status en el Sistema</label>
                                    <select class="form-select @error('tipo') is-invalid @enderror" name="tipo" id="tipo">
                                        <option value="Cliente" {{ $persona->tipo == 'Cliente' ? 'selected' : '' }}>Cliente</option>
                                        <option value="Proveedor" {{ $persona->tipo == 'Proveedor' ? 'selected' : '' }}>Proveedor</option>
                                        <option value="Sin especificar" {{ $persona->tipo == 'Sin especificar' ? 'selected' : '' }}>Sin especificar</option>
                                    </select>
                                </div>
                                @endif

                                <div class="col-md-4">
                                    <label for="contrato" class="form-label">Contrato No.</label>
                                    <input type="text" name="contrato" id="contrato" class="form-control
                                    @error('contrato') is-invalid @enderror" value="{{ old('contrato', $persona->contrato) }}" style="text-align: center">
                                </div>
                                <div class="col-md-4 mt-4">
                                    <div class="btn-group" role="group" aria-label="Basic example">
                                        <button type="submit" class="btn btn-success btn-block"><i class="bi bi-save"></i> Guardar</button>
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
