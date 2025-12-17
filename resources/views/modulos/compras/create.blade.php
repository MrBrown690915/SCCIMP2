@extends('layouts.app')

@section('title','- Compras')

@push('styles')
@endpush

@section('contenido')


        <div class="container-fluid px-4">
            <!--begin::Row-->
            <div class="row mt-4">
              <div class="col-sm-6"><h3 class="mb-0"><i class="bi bi-cart3"></i> Nueva Compra</h1></h3></div>
              <div class="col-sm-6">
                <ol class="breadcrumb float-sm-end">
                    <li class="breadcrumb-item"><a href="{{ route('home') }}"><i class="bi bi-house"></i> Inicio</a></li>
                    <li class="breadcrumb-item"><a href="{{ route('compras.index') }}">Compras</a></li>
                    <li class="breadcrumb-item active">Nueva Compra</li>
                </ol>
              </div>
            </div>

            <div class="row">
                <div class="col-md-12">
                    <div class="card shadow-lg border-1">
                        <div class="card-body">
                            <form action="{{ route('compras.store') }}" method="post" enctype="multipart/form-data">
                                @csrf

                                <div class="row">
                                    <div class="col-md-8">
                                        <div class="text-white bg-primary p-1 text-center">DETALLES DE LA COMPRA</div>
                                        <div class="p-3 border border-2 border-primary">

                                            <div class="row">
                                                <div class="col-md-12">
                                                    <div class="input-group">
                                                        <select name="producto_id" id="producto_id" class="form-select custom-select @error('producto_id') is-invalid @enderror">
                                                            <option value="" disabled selected>Seleccione el Producto que desea comprar</option>
                                                                @foreach ($prods as $item)
                                                                    <option value="{{ $item->id }}">{{ $item->codigo }} - {{ $item->nombre }}</option>
                                                                @endforeach
                                                        </select>
                                                        <span class="input-group-text" id="basic-addon1">
                                                            <a href="{{ route('productos.create') }}" class="btn btn-sm" title="Agrega un Nuevo Producto"><i class="bi bi-box-seam"></i></a>
                                                        </span>
                                                    </div>
                                                </div>
                                            </div>

                                            <div class="row mt-2">

                                                <div class="col-md-2 ">
                                                        <label for="cantidad" class="form-label">Cantidad</label>
                                                        <input type="number" name="cantidad" id="cantidad" class="form-control @error('cantidad') is-invalid @enderror" style="text-align: center;">
                                                </div>
                                                <div class="col-md-3 ">
                                                        <label for="precio_compra" class="form-label">Precio de Compra</label>
                                                        <input type="number" name="precio_compra" id="precio_compra" class="form-control @error('precio_compra') is-invalid @enderror" step="0.1" style="text-align: right;">
                                                </div>
                                                <div class="col-md-3 ">
                                                        <label for="precio_venta" class="form-label">Precio de Venta</label>
                                                        <input type="number" name="precio_venta" id="precio_venta" class="form-control @error('precio_venta') is-invalid @enderror" step="0.1" style="text-align: right;">
                                                </div><br>
                                                <div class="col-md-3 mt-4">
                                                    <div class="btn-group" role="group" aria-label="Basic example">
                                                            <button type="button" id="btn-agregar" class="btn btn-primary btn-block" ><i class="bi bi-plus-circle" title="Agregar Producto"></i> Agregar</button>
                                                            <button type="button" class="btn btn-danger btn-block" id="delCompra" data-bs-toggle="modal" data-bs-target="#deleteModal" title="Eliminar Compra">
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
                                                                        <th>Precio Compra</th>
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
                                                                        <th colspan="4">Total de la Compra</th>
                                                                        <th style="text-align: right;" colspan="2"> <input type="hidden" name="total" value="0" id="inputTotal"> <span id="total">0</span> $</th>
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
                                                    <label for="persona_id" class="form-label">({{ $tprovs }}) Proveedores</label>
                                                    <select name="persona_id" id="persona_id" class="form-control select2bs4 @error('persona_id') is-invalid @enderror">
                                                        <option value="" disabled selected>Seleccione al proveedor</option>
                                                        @foreach ($provs as $item)
                                                            <option value="{{ $item->id }}" {{ old('persona_id') == $item->id ? 'selected' : ''}}>{{ $item->nombre }}</option>
                                                        @endforeach
                                                    </select>
                                                </div>

                                                <div class="col-md-12">
                                                    <label for="comprobante" class="form-label">Comprobante o Factura</label>
                                                    <input type="text" name="comprobante" id="comprobante" class="form-control @error('comprobante') is-invalid @enderror" style="text-align: center;">
                                                </div>

                                                <div class="col-md-6 mt-2 text-center"><br>
                                                    <button type="submit" id="storeCompra" class="form-control btn btn-success"><i class="ri ri-save-3-fill"></i> Guardar</button>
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

    <div class="modal fade" id="deleteModal" tabindex="-1">
        <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header bg-danger text-white">
            <h5 class="modal-title">Eliminar Compra</h5>
            </div>
            <div class="modal-body text-center">
                ¿ ESTA USTED SEGURO DE CANCELAR LA COMPRA ?
                <hr>
                <button type="button" id="btnCancelarCompra" class="btn btn-danger" data-bs-dismiss="modal"><i class="ri ri-delete-bin-5-fill"></i> Confirmar</button>
            </div>
        </div>
        </div>
    </div>

@endsection

@push('scripts')

<script>

    $(function() {
        $('.select2').select2({
            theme: "boostrap-5",
            width: "100%",
            placeholder: function(){
                return(this).data("placeholder");
            },
        });
    });

</script>

<script>
    $(document).ready(function(){
        $('#btn-agregar').click(function(){
            addProducto();
        });

        $('#btnCancelarCompra').click(function(){
            cancelarCompra();
        });

        disableButton();

    });

    //variables
    let cont = 0;
    let subtotal = [];
    let sumas = 0;
    let igv = 0;
    let total = 0;


    function cancelarCompra(){
        $('#tabla_detalle > tbody').empty();

    //    let fila = '<tr>' +
    //                '<th></th>' +
    //                '<th></th>' +
    //                '<th></th>' +
    //                '<th></th>' +
    //                '<th></th>' +
    //                '<th></th>' +
    //                '<th></th>' +
    //            '</tr>'
    //            $('#tabla_detalle').append(fila);

            cont = 0;
            subtotal = [];
            sumas = 0;
            igv = 0;
            total = 0;

            //mostrar campos calculados
            $('#sumas').html(sumas);
            $('#igv').html(igv);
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

    function disableButton(){
        if(total == 0){
            $('#delCompra').hide();
            $('#storeCompra').hide();
        }else{
            $('#delCompra').show();
            $('#storeCompra').show();
        }
    }

    function addProducto(){
        let idProducto = $('#producto_id').val();
        let nameProducto = ($('#producto_id option:selected').text()).split(' - ')[1];
        let cantidad = $('#cantidad').val();
        let precioCompra = $('#precio_compra').val();
        let precioVenta = $('#precio_venta').val();

        //validaciones

        if (nameProducto != '' && cantidad != '' && precioCompra != '' && precioVenta != '') {

            if (parseInt(cantidad) > 0 && (cantidad % 1 == 0) && parseFloat(precioCompra) > 0 && parseFloat(precioVenta) > 0) {

                if (parseFloat(precioVenta) > parseFloat(precioCompra)) {

                    //calcular valores
                    subtotal[cont] = round(cantidad * precioCompra);
                    total += subtotal[cont];

                    let fila = '<tr id="fila'+ cont +'">' +
                                    '<th style="text-align: center;">'+ (cont+1) +'</th>' +
                                    '<th><input type="hidden" name="arrayidProducto[]" value=" '+ idProducto +' ">'+ nameProducto +'</th>' +
                                    '<th style="text-align: center;"><input type="hidden" name="arrayCantidad[]" value=" '+ cantidad +' ">'+ cantidad +'</th>' +
                                    '<th style="text-align: right;"><input type="hidden" name="arrayprecCompra[]" value=" '+ precioCompra +' ">'+ precioCompra +'</th>' +
                                    '<th style="text-align: right;"><input type="hidden" name="arrayprecVenta[]" value=" '+ precioVenta +' ">'+ precioVenta +'</th>' +
                                    '<th style="text-align: right;">'+ subtotal[cont] +'</th>' +
                                    '<th><button type="button" onClick="delProducto('+ cont +')" class="btn btn-danger btn-sm"><i class="bi bi-trash"></i></button></th>' +
                                '</tr>' ;

                    $('#tabla_detalle').append(fila);
                    limpiarCampos();
                    disableButton();
                    cont++;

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
                    text: 'El Precio de Venta debe ser mayor que el Precio de Compra, rectifique... ',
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
       $('#precio_compra').val('');
       $('#precio_venta').val('');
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
