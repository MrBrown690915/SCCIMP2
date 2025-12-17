@extends('layouts.app')

@section('title','- Ventas')

@push('styles')
@endpush

@section('contenido')


        <div class="container-fluid px-4">
            <!--begin::Row-->
            <div class="row mt-4">
              <div class="col-sm-6"><h3 class="mb-0"><i class="bi bi-cash-coin"></i> Nueva Venta</h1></h3></div>
              <div class="col-sm-6">
                <ol class="breadcrumb float-sm-end">
                    <li class="breadcrumb-item"><a href="{{ route('home') }}"><i class="bi bi-house"></i> Inicio</a></li>
                    <li class="breadcrumb-item"><a href="{{ route('ventas.index') }}">Ventas</a></li>
                    <li class="breadcrumb-item active">Nueva Venta</li>
                </ol>
              </div>
            </div>

            <div class="row">
                <div class="col-md-12">
                    <div class="card shadow-lg border-1">
                        <div class="card-body">
                            <form action="{{ route('ventas.store') }}" method="post" enctype="multipart/form-data">
                                @csrf

                                <div class="row">
                                    <div class="col-md-8">
                                        <div class="text-white bg-primary p-1 text-center">DETALLES DE LA VENTA</div>
                                        <div class="p-3 border border-2 border-primary">

                                            <div class="row">
                                                <div class="col-md-10">
                                                    <label for="producto_id" class="form-label">Código y Nombre del Producto</label>
                                                    <div class="input-group">
                                                        <select name="producto_id" id="producto_id" class="form-select select2bs4 @error('producto_id') is-invalid @enderror">
                                                            <option value="" disabled selected>Seleccione el Producto que desea vender</option>
                                                                @foreach ($prods as $item)
                                                                    <option value="{{ $item->id }}-{{ $item->stock }}-{{ $item->precio_venta }}">{{ $item->codigo }} - {{ $item->nombre }}</option>
                                                                @endforeach
                                                        </select>
                                                    </div>
                                                </div>
                                                <div class="col-md-2">
                                                    <label for="stock" class="form-label">Stock</label>
                                                    <input type="text" name="stock" id="stock" class="form-control" disabled style="text-align: center;">
                                                </div>
                                            </div>

                                            <div class="row">

                                                <div class="col-md-3 mt-2">
                                                        <label for="cantidad" class="form-label">Cantidad</label>
                                                        <input type="number" name="cantidad" id="cantidad" class="form-control @error('cantidad') is-invalid @enderror" style="text-align: center;">
                                                </div>
                                                <div class="col-md-4 mt-2">
                                                        <label for="precio_venta" class="form-label">Precio de Venta</label>
                                                        <input type="number" name="precio_venta" id="precio_venta" class="form-control" disabled step="0.1" style="text-align: right;">
                                                </div><br>
                                                <div class="col-md-4 mt-3 text-right"><br>
                                                    <div class="btn-group" role="group" aria-label="Basic example">
                                                            <button type="button" id="btn-agregar" class="btn btn-primary btn-block" ><i class="bi bi-plus-circle" title="Agregar Producto"></i> Agregar</button>
                                                            <button type="button" class="btn btn-danger btn-block" id="delVenta" title="Eliminar Compra">
                                                                <i class="ri ri-delete-bin-5-fill"></i></button>
                                                            </button>
                                                    </div>
                                                </div>

                                            </div>

                                            <div class="row">
                                                <div class="col-md-12 mt-3">
                                                    <div class="table-responsive">
                                                        <table id="tabla_detalle" class="table table-stripped table-sm">
                                                            <thead class="table-secondary">
                                                                <tr style="text-align: center;">
                                                                        <th>#</th>
                                                                        <th>Producto</th>
                                                                        <th>Cantidad</th>
                                                                        <th>Precio Venta</th>
                                                                        <th>Subtotal</th>
                                                                        <th></th>
                                                                </tr>
                                                            </thead>
                                                            <tbody>
                                                            </tbody>
                                                            <tfoot>
                                                                <tr class="table-warning">
                                                                        <th></th>
                                                                        <th colspan="3">Total de la Venta</th>
                                                                        <th style="text-align: right;" colspan="2"> <input type="hidden" name="total" value="0" id="inputTotal"> <span id="total">0</span> $</th>
                                                                        <th></th>
                                                                </tr>
                                                            </tfoot>
                                                        </table>
                                                    </div>
                                                </div>
                                            </div>

                                        </div>
                                    </div>

                                    <div class="col-md-4">
                                        <div class="text-white bg-success p-1 text-center">DATOS GENERALES</div>
                                        <div class="p-3 border border-2 border-success">
                                            <div class="row">
                                                <div class="col-md-12 mb-2">
                                                    <label for="persona_id" class="form-label">({{ $tclients }}) Clientes</label>
                                                    <select name="persona_id" id="persona_id" class="form-control select2bs4 @error('persona_id') is-invalid @enderror">
                                                        <option value="" disabled selected>Seleccione al Cliente</option>
                                                        @foreach ($clients as $item)
                                                            <option value="{{ $item->id }}" {{ old('persona_id') == $item->id ? 'selected' : ''}}>{{ $item->nombre }}</option>
                                                        @endforeach
                                                    </select>
                                                </div>

                                                <div class="col-md-12">
                                                    <label for="comprobante" class="form-label">Comprobante o Factura</label>
                                                    <input type="text" name="comprobante" id="comprobante" class="form-control @error('comprobante') is-invalid @enderror" style="text-align: center;">
                                                </div>

                                                <div class="col-md-6 mt-2 text-center"><br>
                                                    <button type="submit" id="storeVenta" class="form-control btn btn-success"><i class="ri ri-save-3-fill"></i> Guardar</button>
                                                </div>

                                                <div class="col-md-6">
                                                    <label for="fecha" class="form-label">Fecha</label>
                                                    <input type="date" name="fecha" id="fecha" class="form-control border-success"
                                                    style="text-align: center;" value="<?php echo date("Y-m-d") ?>" max="{{ date('Y-m-d') }}">
                                                </div>

                                            </div>
                                        </div>
                                    </div>
                                </div>

                            </form>
                        </div>
                    </div>

                </div>
            </div>
            <!--end::Row-->
        </div>



@endsection

@push('scripts')

<script>

    $(document).ready(function(){

        $('#producto_id').change(mostrarValores);

        $('#btn-agregar').click(function(){
            addProducto();
        });

        $('#btncancelarVenta').click(function(){
            cancelarVenta();
        });

        $('#delVenta').click(function(){
            borrarVenta();
        });

        disableButton();

    });

        //variables
        let cont = 0;
        let subtotal = [];
        let total = 0;

    function borrarVenta(){
            Swal.fire({
                title: 'ATENCIÓN!!!',
                text: "¿Está Ud. seguro de querer eliminar esta venta?",
                icon: 'warning',
                showCancelButton: true,
                confirmButtonColor: '#d33 ',
                cancelButtonColor: '#3085d6',
                confirmButtonText: 'Sí, eliminar!',
                cancelButtonText: 'Cancelar'
            }).then((result) => {
                if (result.isConfirmed) {

                    $('#tabla_detalle > tbody').empty();

                        cont = 0;
                        subtotal = [];
                        total = 0;

                        //mostrar campos calculados
                        $('#total').html(total);
                        $('#inputTotal').val(total);

                        limpiarCampos();
                        disableButton();

                        Swal.fire({
                            text: 'Venta Eliminada!!!',
                            icon: 'success',
                            position: 'center',
                            showConfirmButton: false,
                            timer: 3000
                        });
                }
            });

    }

    function cancelarVenta(){
        $('#tabla_detalle > tbody').empty();

            cont = 0;
            subtotal = [];
            total = 0;

            //mostrar campos calculados
            $('#total').html(total);
            $('#inputTotal').val(total);

            limpiarCampos();
            disableButton();

            Swal.fire({
                text: 'Compra Eliminada!!!',
                icon: 'success',
                position: 'center',
                showConfirmButton: false,
                timer: 3000
            });

    }

    function mostrarValores(){
        let dataProd = document.getElementById('producto_id').value.split('-');
        $('#stock').val(dataProd[1]);
        $('#precio_venta').val(dataProd[2]);
    }

    function addProducto(){
        let dataProd = document.getElementById('producto_id').value.split('-');
        let idProducto = dataProd[0];
        let nameProducto = $('#producto_id option:selected').text();
        let cantidad = $('#cantidad').val();
        let precioVenta = $('#precio_venta').val();
        let stock = $('#stock').val();

        //validaciones

        if (idProducto != '' && cantidad != '') {

            if (parseInt(cantidad) > 0 && (cantidad % 1 == 0)) {

                if (parseFloat(cantidad) <= parseFloat(stock)) {

                    //calcular valores
                    subtotal[cont] = round(cantidad * precioVenta);
                    total += subtotal[cont];

                    let fila = '<tr id="fila'+ cont +'">' +
                                    '<th style="text-align: center;">'+ (cont+1) +'</th>' +
                                    '<th><input type="hidden" name="arrayidProducto[]" value=" '+ idProducto +' ">'+ nameProducto +'</th>' +
                                    '<th style="text-align: center;"><input type="hidden" name="arrayCantidad[]" value=" '+ cantidad +' ">'+ cantidad +'</th>' +
                                    '<th style="text-align: right;"><input type="hidden" name="arrayprecVenta[]" value=" '+ precioVenta +' ">'+ precioVenta +'</th>' +
                                    '<th style="text-align: right;">'+ subtotal[cont] +'</th>' +
                                    '<th><button type="button" onClick="delProducto('+ cont +')" class="btn btn-danger btn-sm"><i class="bi bi-trash"></i></button></th>' +
                                '</tr>' ;

                    $('#tabla_detalle').append(fila);
                    limpiarCampos();
                    cont++;
                    disableButton();

                    //mostrar campos calculados
                    $('#total').html(total);
                    $('#inputTotal').val(total);

                    Swal.fire({
                        text: 'Producto Agregado',
                        icon: 'success',
                        position: 'center',
                        showConfirmButton: false,
                        timer: 3000
                    });

                } else {

                    Swal.fire({
                    text: 'La Cantidad a vender debe ser menor o igual al Stock, rectifique... ',
                        icon: 'warning',
                        position: 'center',
                        showConfirmButton: true,
                    });

                }

            } else {

                Swal.fire({
                text: 'Los valores introducidos son incorrectos, revise...',
                    icon: 'warning',
                    position: 'center',
                    showConfirmButton: true,
                });

            }

        } else {

            Swal.fire({
              text: 'Llene todos los campos para poder cargar el Producto',
                icon: 'warning',
                position: 'center',
                showConfirmButton: true,
            });

        }

    }

    function delProducto(indice){
        //calcular valores
        total -= round(subtotal[indice]);

        //mostrar campos calculados
        $('#total').html(total);
        $('#inputTotal').val(total);

        //eliminar la fila de la tabla
        $('#fila'+indice).remove();
        disableButton();

        Swal.fire({
            text: 'Producto Eliminado',
            icon: 'success',
            position: 'center',
            showConfirmButton: false,
            timer: 3000
        });

    }
    function limpiarCampos() {
       $('#producto_id').val('');
       $('#cantidad').val('');
       $('#precio_venta').val('');
       $('#stock').val('');
    }

    function disableButton(){
        if(total == 0){
            $('#delVenta').hide();
            $('#storeVenta').hide();
        }else{
            $('#delVenta').show();
            $('#storeVenta').show();
        }
    }

    function round(num, decimales = 2){
        var signo = (num >= 0 ? 1 : -1);
        num = num * signo;
        if(decimales === 0)
            return signo * Math.round(num);
        num = num.toString().split('e');
        num = Math.round(+(num[0] + 'e' + (num[1] ? (num[1] + decimales) : decimales)));

        num = num.toString().split('e');
        return signo * (num[0] + 'e' + (num[1] ? (num[1] - decimales) : -decimales));
    }

</script>

@endpush
