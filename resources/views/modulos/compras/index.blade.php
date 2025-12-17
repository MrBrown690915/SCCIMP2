@extends('layouts.app')

@section('title','- Compras')

@push('styles')
@endpush

@section('contenido')

        <div class="container-fluid px-4">
            <!--begin::Row-->
            <div class="row mt-4">
              <div class="col-sm-6"><h3 class="mb-0"><i class="bi bi-cart3"></i> Relación de Compras de Productos </h1></h3></div>
              <div class="col-sm-6">
                <ol class="breadcrumb float-sm-end">
                    <li class="breadcrumb-item"><a href="{{ route('home') }}"><i class="bi bi-house"></i> Inicio</a></li>
                    <li class="breadcrumb-item active">Compras</li>
                </ol>
              </div>
            </div>

            <div class="row">
                <div class="col-md-12">
                    <div class="card shadow-lg">
                        <div class="card-header">
                            <div class="row" style="display: flex; justify-content: space-between; align-items: center;">
                                <div class="col-md-4">
                                    <a href="{{ route('compras.create') }}" class="btn icon icon-left btn-primary"><i class="bi bi-plus-circle"></i> Nueva Compra </a>
                                </div>
                                <div class="col-md-4"></div>
                                <div class="col-md-4">
                                    <form action="{{ route('productos.index') }}" method="get">
                                        <div class="input-group">
                                            <input type="text" name="buscar" class="form-control" placeholder="Buscar por facturas o proveedores" value="{{ $_REQUEST['buscar'] ?? '' }}">
                                            <button type="submit" class="btn btn-primary btn-sm"><i class="nav-icon bi bi-search"></i> Buscar</button>
                                        </div>
                                    </form>
                                </div>
                            </div>
                        </div>
                        <div class="card-body">

                            @if ($tcompras == 0 )
                                <div class="alert alert-warning alert-dismissible fade show" role="alert">
                                    <i class="bi bi-exclamation-triangle me-1"></i>
                                    La base de datos está vacía, comience a comprar productos!
                                </div>
                            @else
                            <table class="table table-striped table-hover table-sm">
                                <thead class="table-secondary">
                                    <tr style="text-align: center">
                                        <th scope="col">Fecha</th>
                                        <th scope="col">Medio de Pago</th>
                                        <th scope="col">Proveedor</th>
                                        <th scope="col">Total</th>
                                        <th scope="col"></th>
                                    </tr>
                                </thead>
                                <tbody>
                                @foreach ($compras as $item )
                                    <tr style="vertical-align: middle">
                                        <td style="text-align: center">{{ date('d-M-Y', strtotime($item->fecha)) }}</td>
                                        <td>{{ $item->comprobante }} <span class="badge bg-success">{{ $item->tip_comprobante }}</span></td>
                                        <td>{{ $item->persona->nombre }} <span class="badge bg-primary">{{ $item->persona->razon_social }}</span></td>
                                        <td style="text-align: right">{{ number_format($item->total, 2, '.', ' ' ) }} $</td>
                                        <td class="text-center">
                                            <div class="btn-group" role="group" aria-label="Basic mixed styles example">
                                            <a href="{{ route('compras.show', $item->id) }}" class="btn btn-info btn-sm" title="Ver Registro"><i class="ri ri-eye-line"></i> Detalles</a>
                                            </div>
                                        </td>
                                    </tr>
                                @endforeach
                                </tbody>
                            </table>
                            @endif


                        @if ($compras->hasPages())
                            <div class="d-flex justify-content-between align-items-center mt-4 px-3">
                                <div class="text-muted">
                                    Mostrando de {{ $compras->firstItem() }} a {{ $compras->lastItem() }} registros de un total de {{ $compras->total() }}
                                </div>
                                <div>
                                    {{ $compras->links('pagination::bootstrap-4') }}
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
