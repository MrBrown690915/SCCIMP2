@extends('layouts.app')

@section('title','- Logs de Usuarios')

@push('styles')
@endpush

@section('contenido')

    <div class="container-fluid px-4">
        <div class="row mt-4">
            <div class="col-sm-8"><h3 class="mb-0"><i class="ri ri-user-settings-line"></i>Logs del Usuario {{ Auth::user()->name }}</h1></h3></div>
              <div class="col-sm-4">
                <ol class="breadcrumb float-sm-end">
                    <li class="breadcrumb-item"><a href="{{ route('home') }}"><i class="bi bi-house"></i> Inicio</a></li>
                    <li class="breadcrumb-item active">Logs</li>
                </ol>
            </div>
        </div>

        <div class="row">
            <div class="col-md-12">
                <div class="card shadow-lg">
                    <div class="card-body mt-2">
                        <table class="table table-sm table-striped table-hover" id="TData">
                            <thead class="table-secondary">
                                <tr style="text-align: center">
                                    <th>Fecha</th>
                                    <th>Acción Realizada</th>
                                    <th>Módulo</th>
                                </tr>
                            </thead>
                            <tbody>
                            @foreach ($activitylogs as $i => $log)
                            <tr>
                                <td style="text-align: center">{{ date('d-M-Y', strtotime($log->created_at)) }}</td>
                                <td>{{$log->accion}}</td>
                                <td style="text-align: center">{{$log->modulo}}</td>
                            </tr>
                            @endforeach
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
        </div>

    </div>

@endsection

@push('scripts')
@endpush
