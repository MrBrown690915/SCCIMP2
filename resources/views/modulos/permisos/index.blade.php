@extends('layouts.app')

@section('title','- Permisos')

@push('styles')
@endpush

@section('contenido')

    <div class="container-fluid px-4">
        <div class="row mt-4 mb-2">
            <div class="col-sm-8"><h3 class="mb-0"><i class="ri ri-shield-user-line"></i> Permisos para las Secciones del Sistema</h1></h3></div>
            <div class="col-sm-4">
                <ol class="breadcrumb float-sm-end">
                    <li class="breadcrumb-item"><a href="{{ route('home') }}"><i class="bi bi-house"></i> Inicio</a></li>
                    <li class="breadcrumb-item active">Permisos</li>
                </ol>
            </div>
        </div>

        <div class="row">
            <div class="col-md-12">
                <div class="card shadow-lg">
                    <div class="card-body">
                        <div class="row">
                            @foreach($permisos as $modulo => $groupPermisos)
                                <div class="col-md-3">
                                    <h6><b>{{ $modulo }}</b></h6>
                                    @foreach ($groupPermisos as $permiso)
                                        <div class="form-check">
                                            <label for="" class="form-check-label">{{$permiso->name}}</label>
                                        </div>
                                    @endforeach
                                    <br>
                                </div>
                            @endforeach
                        </div>
                    </div>
                </div>
            </div>
        </div>

@endsection

@push('scripts')

@endpush
