@extends('layouts.app')

@section('title','- Roles y Permisos')

@push('styles')
@endpush

@section('contenido')

    <div class="container-fluid px-4">
            <!--begin::Row-->
        <div class="row mt-4 mb-2">
            <div class="col-sm-8"></div>
            <div class="col-sm-4">
                <ol class="breadcrumb float-sm-end">
                    <li class="breadcrumb-item"><a href="{{ route('home') }}"><i class="bi bi-house"></i> Inicio</a></li>
                    <li class="breadcrumb-item"><a href="{{ route('roles.index') }}">Roles</a></li>
                    <li class="breadcrumb-item active">Permisos a Roles</li>
                </ol>
            </div>
        </div>
            <!--end::Row-->

            <div class="row">
                <div class="col-md-12">
                    <div class="card shadow-lg">
                        <div class="card-header d-flex justify-content-between bg-primary text-white">
                            <h4><i class="ri ri-shield-user-line"></i> Asignación - Modificación de Permisos para el Rol de {{$rol->name}}</h4>
                        </div>
                        <div class="card-body">
                            <form action="{{ route('roles.asignar', $rol->id) }}" method="post">
                                @csrf
                                @method('PUT')
                                <div class="row">
                                    @foreach($permisos as $modulo => $groupPermisos)
                                        <div class="col-md-3">
                                            <h6><b>{{ $modulo }}</b></h6>
                                            @foreach ($groupPermisos as $permiso)
                                                <div class="form-check">
                                                    <input class="form-check-input" type="checkbox" name="permisos[]" id="permiso_{{ $permiso->id }}"
                                                            value="{{ $permiso->id }}" {{ $rol->hasPermissionTo($permiso->name) ? 'checked' : '' }}>
                                                    <label for="" class="form-check-label">{{$permiso->name}}</label>
                                                </div>
                                            @endforeach
                                            <br>
                                        </div>
                                    @endforeach
                                </div>
                                <div class="row mt-3">
                                    <div class="col-md-4"></div>
                                    <div class="col-md-4">
                                        <div class="btn-group" role="group" aria-label="Basic example">
                                            <a class="btn btn-secondary" href="{{ route('roles.index') }}"><i class="ri ri-arrow-left-line"></i> Cancelar</a>
                                            <button type="submit" class="btn btn-success btn-block" title="Guarda el Registro y cierra el Formulario"><i class="ri ri-save-line"></i> Guardar</button>
                                        </div>
                                    </div>
                                    <div class="col-md-4"></div>
                                </div>
                            </form>
                    </div>
                </div>
            </div>

    </div>

@endsection

@push('scripts')
@endpush
