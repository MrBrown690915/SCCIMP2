@extends('layouts.app')

@section('title','- Roles')

@push('styles')
@endpush

@section('contenido')

    <div class="container-fluid px-4">
        <div class="row mt-4 mb-2">
            <div class="col-sm-8"><h3 class="mb-0"><i class="ri ri-shield-star-line"></i> Roles para Usuarios del Sistema</h1></h3></div>
            <div class="col-sm-4">
                <ol class="breadcrumb float-sm-end">
                    <li class="breadcrumb-item"><a href="{{ route('home') }}"><i class="bi bi-house"></i> Inicio</a></li>
                    <li class="breadcrumb-item active">Roles</li>
                </ol>
            </div>
        </div>

        <div class="section">
            <div class="row align-items-top">
                <div class="col-md-3"></div>
                <div class="col-md-6">
                    <div class="card mb-4 shadow-lg">
                        <div class="card-body">

                            <table class="table table-striped table-hover table-sm">
                                <thead class="table-secondary">
                                <tr style="text-align: center">
                                    <th scope="col">Nombre del Rol</th>
                                    <th scope="col">Acción</th>
                                </tr>
                                </thead>
                                <tbody>
                                    @foreach ($roles as $rol )
                                        <tr>
                                            <td>{{$rol->name}}</td>
                                            <td class="text-center">
                                                <div class="btn-group" role="group" aria-label="Basic mixed styles example">
                                                    @can('CONFIGURACION - ASIGNAR PERMISOS A ROLES')
                                                        <a href="{{ route('roles.permisos', $rol->id) }}" class="btn btn-success btn-sm"><i class="bi bi-shield-check"></i> Asignar / Editar Permisos</a>
                                                    @endcan
                                                </div>
                                            </td>
                                        </tr>
                                    @endforeach
                                </tbody>
                            </table>

                        </div>
                    </div>
                </div>
                <div class="col-md-3">
                </div>
            </div>
        </div>

    </div>


@endsection

@push('scripts')

@endpush
