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
                    <div class="card shadow-lg border-1">
                        <div class="card-body">

                            <form action="{{ route('inventarios.store') }}" method="post">
                                @csrf

                            <div class="row">
                                <div class="col-md-12">
                                <ul class="nav nav-pills mb-2" id="borderedTabJustified" role="tablist">
                                    <li class="nav-item flex-fill" role="presentation">
                                    <button class="nav-link w-100 active" id="prod-tab" data-bs-toggle="tab" data-bs-target="#prod-justified" type="button" role="tab" aria-controls="prod" aria-selected="true">
                                        <i class="bi bi-printer"></i> PRODUCTOS E INSÚMOS A CENTROS DE IMPRESIÓN</button>
                                    </li>
                                    <li class="nav-item flex-fill" role="presentation">
                                    <button class="nav-link w-100" id="merc-tab" data-bs-toggle="tab" data-bs-target="#merc-justified" type="button" role="tab" aria-controls="merc" aria-selected="false">
                                        <i class="bi bi-shop"></i> MERCANCÍAS A LOS PUNTOS DE VENTAS</button>
                                    </li>
                                </ul>
                                <div class="tab-content pt-2" id="TabProdContent">
                                    <div class="tab-pane fade show active" id="prod-justified" role="tabpanel" aria-labelledby="prod-tab">

                                        <div class="row">
                                            <div class="col-md-6">
                                                <div class="form-group" id="centros_container">
                                                    <select name="local_id" id="local_id" class="form-select">
                                                        <option value="" disabled selected>Seleccione el Centro de Impresion Destino</option>
                                                        @foreach ($cimps as $item)
                                                            <option value="{{ $item->id }}-{{ $item->nombre }}">{{ $item->nombre }}</option>
                                                        @endforeach
                                                    </select>
                                                </div>
                                            </div>
                                            <div class="col-md-6">
                                                <div class="form-group">
                                                    <select name="producto_id" id="producto_id" class="form-select @error('producto_id') is-invalid @enderror">
                                                        <option value="" disabled selected>Seleccione los materiales a asignar</option>
                                                            @foreach ($materiales as $item)
                                                                <option value="{{ $item->id }}-{{ $item->stock }}-{{ $item->precio_venta }}-{{ $item->categoria->nombre }}-{{ $item->medida->nombre }}-{{ $item->codigo }}-{{ $item->nombre }}">{{ $item->codigo }} - {{ $item->nombre }}</option>
                                                            @endforeach
                                                    </select>
                                                </div>
                                            </div>
                                        </div>

                                    </div>

                                    <div class="tab-pane fade" id="merc-justified" role="tabpanel" aria-labelledby="merc-tab">

                                        <div class="row">
                                            <div class="col-md-6">
                                                <div class="form-group" id="puntos_container" >
                                                    <select name="punto_id" id="punto_id" class="form-select">
                                                        <option value="" disabled selected>Seleccione el Punto de Venta Destino</option>
                                                        @foreach ($puntos as $item)
                                                            <option value="{{ $item->id }}-{{ $item->nombre }}">{{ $item->nombre }}</option>
                                                        @endforeach
                                                    </select>
                                                </div>
                                            </div>
                                            <div class="col-md-6">
                                                <div class="form-group">
                                                    <select name="mercancia_id" id="mercancia_id" class="form-select @error('mercancia_id') is-invalid @enderror">
                                                        <option value="" disabled selected>Seleccione la Mercancía</option>
                                                        @foreach ($mercancias as $item)
                                                            <option value="{{ $item->id }}-{{ $item->stock }}-{{ $item->precio_venta }}-{{ $item->categoria->nombre }}-{{ $item->medida->nombre }}-{{ $item->codigo }}-{{ $item->nombre }}">{{ $item->codigo }} - {{ $item->nombre }}</option>
                                                        @endforeach
                                                    </select>
                                                </div>
                                            </div>
                                        </div>

                                    </div>
                                </div>
                                </div>
                            </div>

                            <div class="row mt-2">
                                <div class="col-md-3">
                                    <label for="stock" class="form-label">Stock</label>
                                    <input type="text" name="stock" id="stock" class="form-control is-invalid" disabled style="text-align: center;">
                                </div>
                                <div class="col-md-3">
                                    <label for="cantidad" class="form-label">Cantidad a Asignar</label>
                                    <input type="number" name="cantidad" id="cantidad" class="form-control @error('cantidad') is-invalid @enderror" style="text-align: center;">
                                </div>
                                <div class="col-md-3">
                                    <div class="form-group mb20" id="stock_paq_container" style="display: none">
                                        <label for="stock_paq" class="form-label">Hojas por Paquete:</label>
                                        <input type="number" class="form-control is-invalid" id="stock_paq" value="1" name="stock_paq" min="1" style="background-color: beige; text-align: center;">
                                    </div>
                                </div>
                                <div class="col-md-3">
                                    <label for="precio_venta" class="form-label">Precio de Venta</label>
                                    <input type="number" name="precio_venta" id="precio_venta" class="form-control" disabled step="0.1" style="text-align: right;">
                                </div>
                            </div>

                            <div class="row">
                                <div class="col-md-4 mt-2">
                                    <label for="categoria" class="form-label">Categoria</label>
                                    <input type="text" name="categoria" id="categoria" class="form-control" disabled style="text-align: center;">
                                </div><br>
                                <div class="col-md-3 mt-2">
                                    <label for="medida" class="form-label">Unidad de Medida</label>
                                    <input type="text" name="medida" id="medida" class="form-control" disabled style="text-align: center;">
                                </div><br>
                                <div class="col-md-4 mt-3 text-right"><br>
                                    <div class="btn-group" role="group" aria-label="Basic example">
                                        <button type="button" id="btn-addProd" class="btn btn-primary btn-block"  style="display: none"><i class="bi bi-plus-circle" title="Agregar Materiales"></i> Agregar Material</button>
                                        <button type="button" id="btn-addMerc" class="btn btn-primary btn-block"  style="display: none"><i class="bi bi-plus-circle" title="Agregar Mercancías"></i> Agregar Mercancía</button>
                                        <button type="button" class="btn btn-danger btn-block" id="delVenta" title="Eliminar Compra" style="display: none">
                                            <i class="ri ri-delete-bin-5-fill"></i></button>
                                        </button>
                                    </div>
                                </div>

                                <input type="text" name="codigo" id="codigo" hidden>
                                <input type="text" name="nombre" id="nombre" hidden>

                            </div>

                            <div class="row">
                                <div class="col-md-12 mt-3">
                                    <div class="table-responsive">
                                        <table id="tabla_detalle" class="table table-stripped table-sm">
                                            <thead class="table-secondary">
                                                <tr style="text-align: center;">
                                                    <th>#</th>
                                                    <th>Local Destino</th>
                                                    <th>Producto</th>
                                                    <th>Cantidad</th>
                                                    <th>Precio de Venta</th>
                                                    <th>Subtotal</th>
                                                    <th></th>
                                                </tr>
                                            </thead>
                                            <tbody>
                                            </tbody>
                                            <tfoot>
                                                <tr class="table-warning">
                                                    <th></th>
                                                    <th style="text-align: right;" colspan="4">Deuda Total por los Productos Asignados</th>
                                                    <th style="text-align: right;" colspan="1"> <input type="hidden" name="total" value="0" id="inputTotal"> <span id="total">0</span> $</th>
                                                    <th></th>
                                                </tr>
                                            </tfoot>
                                        </table>
                                    </div>
                                </div>
                            </div>

                            <div class="row">
                                <div class="col-md-2">
                                </div>

                                <div class="col-md-4">
                                    <label for="fecha" class="form-label">Fecha</label>
                                    <input type="date" name="fecha" id="fecha" class="form-control border-success"
                                    style="text-align: center;" value="<?php echo date("Y-m-d") ?>" max="{{ date('Y-m-d') }}">
                                </div>

                                <div class="col-md-4 mt-2 text-center"><br>
                                    <button type="submit" id="storeVenta" class="form-control btn btn-success"><i class="ri ri-save-3-fill"></i> Asignar</button>
                                </div>
                                <div class="col-md-2">
                                </div>
                            </div>

                            </form>

                        </div>
                    </div>

                </div>
            </div>

        </div>

@endsection

@push('scripts')

<script>

    $(document).ready(function() {
        $('#producto_id').change(MostrarValorProd);
        $('#mercancia_id').change(MostrarValorMerc);

        $('#btn-addProd').click(function(){
            addProducto();
        });

        $('#btn-addMerc').click(function(){
            addMercancia();
        });

        $('#prod-tab').click(function(){
            limpiarCampos();
        });

        $('#merc-tab').click(function(){
            limpiarCampos();
        });

        $('#delVenta').click(function(){
            borrarVenta();
        });

        disableSelect();
        disableButton();
    });

        let cont = 0;
        let subtotal = [];
        let total = 0;
        let centros = null;

        const stockPaqInput = document.getElementById('stock_paq');
        const stockPaqContainer = document.getElementById('stock_paq_container');
        const selectCentroContainer = document.getElementById('centros_container');
        const selectPuntoContainer = document.getElementById('puntos_container');

        const btnProd = document.getElementById('btn-addProd');
        const btnMerc = document.getElementById('btn-addMerc');

    function MostrarValorProd(){

        btnMerc.style.display = 'none';
        btnProd.style.display = 'block';

        let dataProd = document.getElementById('producto_id').value.split('-');
        console.log(dataProd);
        $('#stock').val(dataProd[1]);
        $('#precio_venta').val(dataProd[2]);
        $('#categoria').val(dataProd[3]);
        $('#medida').val(dataProd[4]);
        $('#codigo').val(dataProd[5]);
        $('#nombre').val(dataProd[6]);

        if ($('#categoria').val() == 'MATERIAL DE IMPRESION' && $('#medida').val() == 'PAQUETE') {
            stockPaqContainer.style.display = 'block';
            stockPaqInput.required = true; // Hacer que sea obligatorio

                    Swal.fire({
                        text: 'Atención, en el caso de los PAQUETES DE HOJAS asignados a los Centros, USTED TIENE QUE PONER LA CANTIDAD DE HOJAS QUE TRAE UN PAQUETE en el Input habilitado',
                        icon: 'warning',
                        position: 'center',
                        showConfirmButton: true,
                    });

        }else{
            stockPaqContainer.style.display = 'none';
            stockPaqInput.required = false; // No obligatorio
            stockPaqInput.value = '1'; // Limpiar el campo si cambia la selección
        }

    }

    function MostrarValorMerc(){

        btnMerc.style.display = 'block';
        btnProd.style.display = 'none';

        let dataMerc = document.getElementById('mercancia_id').value.split('-');
    //    console.log(dataMerc);

        $('#stock').val(dataMerc[1]);
        $('#precio_venta').val(dataMerc[2]);
        $('#categoria').val(dataMerc[3]);
        $('#medida').val(dataMerc[4]);
        $('#codigo').val(dataMerc[5]);
        $('#nombre').val(dataMerc[6]);

    }

    function addProducto(){
        let dataProd = document.getElementById('producto_id').value.split('-');
        let dataLocal = document.getElementById('local_id').value.split('-');
        let idProducto = dataProd[0];
        let idLocal = dataLocal[0];
        let nameProducto = $('#producto_id option:selected').text();
        let nameLocal = $('#local_id option:selected').text();
        let cantidad = $('#cantidad').val();
        let precioVenta = $('#precio_venta').val();
        let categoria = $('#categoria').val();
        let medida = $('#medida').val();
        let stock = $('#stock').val();
        let codigo = $('#codigo').val();
        let nombre = $('#nombre').val();
        let stockpaq = $('#stock_paq').val();

        //validaciones

        if (idProducto != '' && cantidad != '') {

            if (parseInt(cantidad) > 0 && (cantidad % 1 == 0)) {

                    if (parseFloat(cantidad) <= parseFloat(stock)) {

                        //calcular valores
                        subtotal[cont] = round(cantidad * precioVenta);
                        tcant = round(cantidad * stockpaq);
                        total += subtotal[cont];

                        let fila = '<tr id="fila'+ cont +'">' +
                                        '<th style="text-align: center;">'+ (cont+1) +'</th>' +
                                        '<th><input type="hidden" name="arrayidLocal[]" value=" '+ idLocal +' ">'+ nameLocal +'</th>' +
                                        '<th><input type="hidden" name="arrayidProducto[]" value=" '+ idProducto +' ">'+ nameProducto +'</th>' +
                                        '<th style="text-align: center;"><input type="hidden" name="arrayCantidad[]" value=" '+ tcant +' ">'+ tcant +'</th>' +
                                        '<th style="text-align: right;"><input type="hidden" name="arrayprecVenta[]" value=" '+ precioVenta +' ">'+ precioVenta +'</th>' +
                                        '<th style="text-align: right;">'+ subtotal[cont] +'</th>' +
                                        '<th><button type="button" onClick="delProducto('+ cont +')" class="btn btn-danger btn-sm"><i class="bi bi-trash"></i></button></th>' +
                                        '<input type="hidden" name="arrayMedida[]" value=" '+ medida +' ">' +
                                        '<input type="hidden" name="arrayCat[]" value=" '+ categoria +' ">' +
                                        '<input type="hidden" name="arrayCod[]" value=" '+ codigo +' ">' +
                                        '<input type="hidden" name="arrayNombre[]" value=" '+ nombre +' ">' +
                                        '<input type="hidden" name="arrayCant[]" value=" '+ cantidad +' ">' +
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
                        text: 'La Cantidad asignada debe ser menor o igual al Stock, rectifique... ',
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

    function addMercancia(){
        let dataMerc = document.getElementById('mercancia_id').value.split('-');
        let dataLocal = document.getElementById('punto_id').value.split('-');
        let idProducto = dataMerc[0];
        let idLocal = dataLocal[0];
        let nameProducto = $('#mercancia_id option:selected').text();
        let nameLocal = $('#punto_id option:selected').text();
        let cantidad = $('#cantidad').val();
        let precioVenta = $('#precio_venta').val();
        let categoria = $('#categoria').val();
        let medida = $('#medida').val();
        let stock = $('#stock').val();
        let codigo = $('#codigo').val();
        let nombre = $('#nombre').val();
        let stockpaq = $('#stock_paq').val();

        //validaciones

        if (idProducto != '' && cantidad != '') {

            if (parseInt(cantidad) > 0 && (cantidad % 1 == 0)) {

                    if (parseFloat(cantidad) <= parseFloat(stock)) {

                        //calcular valores
                        subtotal[cont] = round(cantidad * precioVenta);
                        tcant = round(cantidad * stockpaq);
                        total += subtotal[cont];

                        let fila = '<tr id="fila'+ cont +'">' +
                                        '<th style="text-align: center;">'+ (cont+1) +'</th>' +
                                        '<th><input type="hidden" name="arrayidLocal[]" value=" '+ idLocal +' ">'+ nameLocal +'</th>' +
                                        '<th><input type="hidden" name="arrayidProducto[]" value=" '+ idProducto +' ">'+ nameProducto +'</th>' +
                                        '<th style="text-align: center;"><input type="hidden" name="arrayCantidad[]" value=" '+ tcant +' ">'+ tcant +'</th>' +
                                        '<th style="text-align: right;"><input type="hidden" name="arrayprecVenta[]" value=" '+ precioVenta +' ">'+ precioVenta +'</th>' +
                                        '<th style="text-align: right;">'+ subtotal[cont] +'</th>' +
                                        '<th><button type="button" onClick="delProducto('+ cont +')" class="btn btn-danger btn-sm"><i class="bi bi-trash"></i></button></th>' +
                                        '<input type="hidden" name="arrayMedida[]" value=" '+ medida +' ">' +
                                        '<input type="hidden" name="arrayCat[]" value=" '+ categoria +' ">' +
                                        '<input type="hidden" name="arrayCod[]" value=" '+ codigo +' ">' +
                                        '<input type="hidden" name="arrayNombre[]" value=" '+ nombre +' ">' +
                                        '<input type="hidden" name="arrayCant[]" value=" '+ cantidad +' ">' +
                                    '</tr>' ;

                        $('#tabla_detalle').append(fila);
                        limpiarCampos();
                        cont++;
                        disableButton();

                        //mostrar campos calculados
                        $('#total').html(total);
                        $('#inputTotal').val(total);

                        Swal.fire({
                            text: 'Mercancía Agregada',
                            icon: 'success',
                            position: 'center',
                            showConfirmButton: false,
                            timer: 3000
                        });

                    } else {

                        Swal.fire({
                        text: 'La Cantidad asignada debe ser menor o igual al Stock, rectifique... ',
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
              text: 'Llene todos los campos para poder cargar la Mercancía',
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


    function disableButton(){
        if(total == 0){
            $('#delVenta').hide();
            $('#storeVenta').hide();
        }else{
            $('#delVenta').show();
            $('#storeVenta').show();
        }
    }

    function limpiarCampos() {
        $('#producto_id').val('');
        $('#mercancia_id').val('');
        $('#cantidad').val('');
        $('#precio_venta').val('');
        $('#stock').val('');
        $('#categoria').val('');
        $('#medida').val('');
        $('#codigo').val('');
        $('#nombre').val('');
        stockPaqContainer.style.display = 'none';
        stockPaqInput.required = false; // No obligatorio
        stockPaqInput.value = '1'; // Limpiar el campo si cambia la selección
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
