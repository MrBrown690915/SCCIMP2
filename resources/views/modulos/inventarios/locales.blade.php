@extends('layouts.app')

@section('title','- Inventarios')

@push('styles')
@endpush

@section('contenido')


        <div class="container-fluid px-4">
            <!--begin::Row-->
            <div class="row mt-4">
              <div class="col-sm-8"><h3 class="mb-0"><i class="bi bi-list-check"></i> Relación de Productos Asignados a su Centro</h1></h3></div>
              <div class="col-sm-4">
                <ol class="breadcrumb float-sm-end">
                    <li class="breadcrumb-item"><a href="{{ route('home') }}"><i class="bi bi-house"></i> Inicio</a></li>
                    <li class="breadcrumb-item active">Inventarios</li>
                </ol>
              </div>
            </div>

            <div class="row">
                <div class="col-md-12">
                    <div class="card shadow-lg">
                        <div class="card-header">
                            <div class="row" style="display: flex; justify-content: space-between; align-items: center;">
                                <div class="col-md-4">
                                </div>
                                <div class="col-md-4">
                                </div>
                                <div class="col-md-4">
                                    <form action="{{ route('inventarios.index') }}" method="get">
                                        <div class="input-group">
                                            <input type="text" name="buscar" class="form-control" placeholder="Buscar Productos o Codigos" value="{{ $_REQUEST['buscar'] ?? '' }}">
                                            <button type="submit" class="btn btn-primary btn-sm"><i class="nav-icon bi bi-search"></i> Buscar</button>
                                        </div>
                                    </form>
                                </div>
                            </div>
                        </div>
                        <div class="card-body">
                            @if ($tinvs == 0 )
                                <div class="alert alert-warning alert-dismissible fade show" role="alert">
                                    <i class="bi bi-exclamation-triangle me-1"></i>
                                    La base de datos está vacía, aun no le han asignado productos!
                                </div>
                            @else
                            <table class="table table-striped table-hover table-sm">
                                <thead class="table-secondary">
                                    <tr style="text-align: center">
                                        <th>Código</th>
                                        <th>Producto</th>
                                        <th>Cantidad</th>
                                        <th>Límite</th>
                                        <th>Categoría</th>
                                        <th>UM</th>
                                        <th>P/Venta</th>
                                        <th>Estado</th>
                                        <th></th>
                                    </tr>
                                </thead>
                                <tbody>

                                @foreach ($invs as $inv )
                                    <tr data-local-id="{{ $inv->local_id }}"
                                        @if ($inv->stock < $inv->stock_min)
                                        class = "table-danger"
                                        @endif
                                    >
                                        <td style="text-align: center">{{$inv->codigo}}</td>
                                        <td>{{$inv->nombre}}</td>
                                        <td style="text-align: center">{{$inv->stock}}</td>
                                        <td style="text-align: center">{{$inv->stock_min}}</td>
                                        <td style="text-align: center">{{$inv->categoria}}</td>
                                        <td style="text-align: center">{{$inv->medida}}</td>
                                        <td style="text-align: right">
                                            @if ($inv->categoria == "MERCANCIAS PARA LA VENTA")
                                                {{ number_format($inv->precio_venta, 2, '.', ' ' ) }} $</td>
                                            @else
                                               ---
                                            @endif
                                        </td>
                                        <td style="text-align: center">
                                            @if ($inv->estado == 1)
                                                <span class="badge bg-primary"><i class="bi bi-truck me-1"></i> Enviado</span>
                                            @else
                                                <span class="badge bg-success"><i class="bi bi-check-circle-fill me-1"></i> Recibido</span>
                                            @endif
                                        </td>
                                        <td style="justify-content: space-between; align-items: center; text-align: center">
                                            @can('INVENTARIOS - RECIBIR MERCANCIA')
                                                @if ($inv->estado == 1)
                                                    <button class="btn btn-secondary btn-sm" data-bs-toggle="modal"
                                                        data-bs-target="#deleteModalLocal{{ $inv->id }}" title="Aceptar Envío">
                                                        <i class="bi bi-check2-circle"></i>
                                                    </button>
                                                @endif
                                            @endcan
                                        </td>
                                    </tr>
                                    @include('modulos.inventarios.detalles')
                                    @endforeach
                                </tbody>
                            </table>
                            @endif


                            @if ($invs->hasPages())
                                <div class="d-flex justify-content-between align-items-center mt-4 px-3">
                                    <div class="text-muted">
                                        Mostrando de {{ $invs->firstItem() }} a {{ $invs->lastItem() }} registros de un total de {{ $invs->total() }}
                                    </div>
                                    <div>
                                        {{ $invs->links('pagination::bootstrap-4') }}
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
