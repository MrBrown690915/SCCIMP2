@extends('layouts.app')

@section('title','- Asignaciones')

@push('styles')
@endpush

@section('contenido')


        <div class="container-fluid px-4">
            <!--begin::Row-->
            <div class="row mt-4">
              <div class="col-sm-8"></div>
              <div class="col-sm-4">
                <ol class="breadcrumb float-sm-end">
                    <li class="breadcrumb-item"><a href="{{ route('home') }}"><i class="bi bi-house"></i> Inicio</a></li>
                    <li class="breadcrumb-item"><a href="{{ route('inventarios.index') }}">Inventarios</a></li>
                    <li class="breadcrumb-item active">Nueva Asignación</li>
                </ol>
              </div>
            </div>

            <div class="row">
                <div class="col-md-12">

                    <h1>ASIGNACIONES DE PRODUCTOS</h1>

                </div>
            </div>
            <!--end::Row-->
        </div>

@endsection

@push('scripts')


@endpush
