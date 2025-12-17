@extends('layouts.app')

@section('title', '- Logs')

@push('styles')
@endpush

@section('contenido')

<div class="container-fluid px-4">
    <div class="row mt-4">
        <div class="col-sm-6"><h3 class="mb-0"><i class="ri ri-user-settings-line"></i>Logs de Usuarios</h3></div>
        <div class="col-sm-6">
            <ol class="breadcrumb float-sm-end">
                <li class="breadcrumb-item"><a href="{{ route('home') }}"><i class="bi bi-house"></i> Inicio</a></li>
                <li class="breadcrumb-item active">Logs</li>
            </ol>
        </div>
    </div>

    <div class="row">
        <div class="col-md-12">
            <div class="card shadow-lg">
                <div class="card-body">

                    <form action="{{ route('logs.index') }}" method="GET" id="filtro-form">
                        <div class="row mb-3">
                            <div class="col-md-3"></div>
                            <div class="col-md-6">
                                <div class="input-group">
                                    <input type="text" name="buscar" class="form-control" placeholder="Buscar Acciones o Módulos..." value="{{ $_REQUEST['buscar'] ?? '' }}">
                                    <button type="submit" class="btn btn-primary btn-sm"><i class="nav-icon bi bi-search"></i> Buscar</button>
                                </div>
                            </div>
                            <div class="col-md-3">
                                <div class="btn-group" role="group" aria-label="Basic example">
                                    <button type="button" id="clear_filter" class="btn btn-secondary btn-block "><i class="ri ri-filter-off-line" title="Elimina el Filtro de Fecha"></i></button>
                                    <button type="button" class="btn btn-success btn-block "><i class="ri ri-file-excel-2-line" title="Exporta el listado en Excell"></i></button>
                                    <button type="button" class="btn btn-warning btn-block "><i class="ri ri-printer-line" title="Vista previa del listado para Imprimir"></i></button>
                                </div>
                            </div>
                        </div>
                    </form>

                    <table class="table table-sm table-striped table-hover" id="TLog">
                        <thead class="table-secondary">
                            <tr style="text-align: center">
                                <th>Fecha</th>
                                <th>Acción</th>
                                <th>Módulo</th>
                                <th>Usuario</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach ($activitylogs as $log)
                            <tr>
                                <td style="text-align: center">{{ date('d-M-Y', strtotime($log->created_at)) }}</td>
                                <td>{{ $log->accion }}</td>
                                <td>{{ $log->modulo }}</td>
                                <td>{{ $log->user->name }}</td>
                            </tr>
                            @endforeach
                        </tbody>
                    </table>

                    @if ($activitylogs->hasPages())
                    <div class="d-flex justify-content-between align-items-center mt-4 px-3">
                        <div class="text-muted">
                            Mostrando de {{ $activitylogs->firstItem() }} a {{ $activitylogs->lastItem() }} registros de un total de {{ $activitylogs->total() }}
                        </div>
                        <div>{{ $activitylogs->links('pagination::bootstrap-4') }}</div>
                    </div>
                    @endif

                </div>
            </div>
        </div>
    </div>
</div>

@endsection

@push('scripts')


@endpush
