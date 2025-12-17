@extends('layouts.app')

@section('title','- Compras')

@push('styles')
@endpush

@section('contenido')


        <div class="container-fluid px-4">
            <!--begin::Row-->
            <div class="row mt-4">
              <div class="col-sm-6"><h3 class="mb-0"><i class="bi bi-cart3"></i> Detalles de la Compra No {{ $compra->id }}</h1></h3></div>
              <div class="col-sm-6">
                <ol class="breadcrumb float-sm-end">
                    <li class="breadcrumb-item"><a href="{{ route('home') }}"><i class="bi bi-house"></i> Inicio</a></li>
                    <li class="breadcrumb-item"><a href="{{ route('compras.index') }}">Compras</a></li>
                    <li class="breadcrumb-item active">Mostrar Compra</li>
                </ol>
              </div>
            </div>

        <div class="row mt-3">
            <div class="card shadow-lg">
                <div class="card-header bg-primary text-white">
                    Desglose de los productos comprados a {{ $compra->persona->nombre }} en fecha {{ date('d-M-Y', strtotime($compra->fecha)) }} por un importe de {{ number_format($compra->total, 2, '.', ' ' ) }} $
                </div>
                <div class="card-body table-responsive">
                    <table class="table table-striped table-sm">
                        <thead class="table-secondary">
                            <tr style="text-align: center;">
                                <th>Producto</th>
                                <th>Cantidad</th>
                                <th>Precio de Compra</th>
                                <th>Precio de venta</th>
                                <th>Subtotal</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach ($compra->productos as $item)
                                <?php
                                    $subTotal = $item->pivot->cantidad * $item->pivot->precio_compra
                                ?>
                                <tr>
                                    <td>{{$item->nombre}}</td>
                                    <td style="text-align: center;">{{$item->pivot->cantidad}}</td>
                                    <td style="text-align: right;">{{ number_format($item->pivot->precio_compra, 2, '.', ' ' ) }} $</td>
                                    <td style="text-align: right;">{{ number_format($item->pivot->precio_venta, 2, '.', ' ' ) }} $</td>
                                    <td style="text-align: right;" class="td-subtotal">{{ number_format($subTotal, 2, '.', ' ' ) }} $</td>
                            @endforeach
                        </tbody>
                    </table>
                </div>
            </div>
        </div>

        </div>

@endsection

@push('scripts')

@endpush
