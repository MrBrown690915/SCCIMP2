@extends('layouts.app')

@section('title','- operaciones')

@push('styles')
@endpush

@section('contenido')


        <div class="container-fluid px-4">
            <!--begin::Row-->
            <div class="row mt-4">
              <div class="col-sm-6"><h3 class="mb-0"><i class="bi bi-printer"></i> Nueva Operación</h1></h3></div>
              <div class="col-sm-6">
                <ol class="breadcrumb float-sm-end">
                    <li class="breadcrumb-item"><a href="{{ route('home') }}"><i class="bi bi-house"></i> Inicio</a></li>
                    <li class="breadcrumb-item"><a href="{{ route('operaciones.index') }}">Operaciones</a></li>
                    <li class="breadcrumb-item active">Nueva Impresión</li>
                </ol>
              </div>
            </div>

            <div class="row">
                <div class="col-md-12">
                    <div class="card shadow-lg border-1">
                        <div class="card-body">

                            @if ($tinventarios == 0 )
                                <div class="alert alert-warning alert-dismissible fade show" role="alert">
                                    <i class="bi bi-exclamation-triangle me-1"></i>
                                    A este centro no le han cargado Materiales de Impresión (Paquetes de Hojas) o las mísmas se han agotado, haga su pedido a Comercial!
                                </div>
                            @else

                            <form action="{{ route('operaciones.store') }}" method="post">
                                @csrf

                                <div class="container-lg">
                                    <div class="row gy-4">
                                        <!------Compra producto---->
                                        <div class="col-xl-6 mb-4">
                                            <div class="text-white bg-primary p-1 text-center">
                                                Detalles de la Operación
                                            </div>
                                            <div class="p-3 border shadow-lg">
                                            <div class="form-group mb-2 mb20">
                                                <label for="tarifa_id" class="form-label">Seleccione el Servicio a Ofrecer</label>
                                                @foreach($tarifas as $tarifa)
                                                <div class="form-check mt-1">
                                                    <input class="form-check-input" type="radio" id="tarifa_id{{ $tarifa->id }}" name="tarifa_id" value="{{ $tarifa->id }}" data-precio="{{ $tarifa->precio }}">
                                                    <label class="form-check-label" for="tarifa_id{{ $tarifa->id }}">
                                                    {{ $tarifa->nombre }}
                                                    </label>
                                                </div>
                                                @endforeach
                                            </div>
                                            </div>
                                        </div>

                                        <!-----Compra---->
                                        <div class="col-xl-6">
                                            <div class="text-white bg-success p-1 text-center">
                                                Datos generales
                                            </div>
                                            <div class="p-3 border shadow-lg">

                                            <div class="row">
                                                <div class="col-md-6">
                                                <div class="form-group">
                                                    <label for="precio" class="form-label">Tiempo empleado (Horas)</label>
                                                    <input type="number" id="tiempo" name="tiempo" class="form-control" style="text-align: center" value="1">
                                                </div>
                                                </div>
                                                <div class="col-md-6">
                                                <div class="form-group">
                                                    <label for="cantidad" class="form-label">Cantidad de Hojas</label>
                                                    <input type="number" class="form-control" id="cantidad" name="cantidad" style="text-align: center" disabled>
                                                </div>
                                                </div>
                                            </div>
                                            <div class="row">
                                                <div class="col-md-6">
                                                <div class="form-group">
                                                    <label for="precio" class="form-label">Precio de la Tarifa</label>
                                                    <input type="text" class="form-control" id="precio" name="precio" style="text-align: right" readonly>
                                                </div>
                                                </div>
                                                <div class="col-md-6">
                                                <div class="form-group">
                                                    <label for="precio" class="form-label">Importe Total</label>
                                                    <input type="text" id="total" name="total" class="form-control" style="text-align: right" readonly>
                                                </div>
                                                </div>
                                            </div>
                                            <div class="row">
                                                <div class="col-md-12">
                                                <div class="form-group mb-2 mb20">
                                                    <label for="codigo" class="form-label">Cliente</label>
                                                    <div class="input-group">
                                                    <span class="input-group-text" id="basic-addon1"><i class="ri ri-user-line"></i></span>
                                                    <input type="text" id="nom_cliente" class="form-control @error('nom_cliente') is-invalid @enderror">
                                                    <input type="text" id="cliente_id" name="cliente_id" hidden>
                                                    <button type="button" data-bs-toggle="modal" data-bs-target="#Modalcliente"
                                                    class="btn btn-outline-secondary" title="Buscar Cliente"><i class="ri ri-search-line"></i></button>
                                                    </div>
                                                </div>
                                                </div>
                                                <div class="row">
                                                <div class="col-md-12">
                                                    <div class="form-group">
                                                    <label for="producto" class="form-label">Producto a Utilizar</label>
                                                    <select class="form-select" id="inventario_id" name="inventario_id" disabled>
                                                        <option value="" disabled selected>Seleccione un Producto</option>
                                                        @foreach ($inventarios as $inventario)
                                                            <option value="{{$inventario->id}}" {{ $oper->inventario_id == $inventario->id ? 'selected' : '' }}>{{$inventario->nombre}}</option>
                                                        @endforeach
                                                    </select>
                                                    </div>
                                                </div>
                                                </div>
                                                <div class="row">
                                                <div class="col-md-6">
                                                    <div class="form-group mb-2 mb20">
                                                    <label for="fecha" class="form-label">Fecha</label>
                                                    <input type="date" max="{{ date('Y-m-d') }}" class="form-control @error('fecha') is-invalid @enderror"
                                                    value="{{ old('$oper->fecha') }}" id="fecha" name="fecha" style="text-align: center;">
                                                    </div>
                                                </div>
                                                <div class="col-md-6 mt-2">
                                                    <div class="btn-group mt-4">
                                                    <button type="submit" class="btn btn-outline-success btn-block"><i class="ri ri-save-line"></i> Guardar</button>
                                                    </div>
                                                </div>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                </div>

                                @include('modulos.operaciones.modals')
                            </form>

                            @endif

                        </div>
                    </div>
                </div>
            </div>
            <!--end::Row-->
        </div>


@endsection

@push('scripts')

<script>
  document.addEventListener('DOMContentLoaded', function() {
      // Función para actualizar el precio en el input
      function actualizarPrecio() {
          let precioSeleccionado = 0;

          // Selecciona todos los grupos de tarifas y sus botones de radio
          const tarifas = document.querySelectorAll('input[type="radio"][data-precio]');

          // Busca entre todos los radios seleccionados
          tarifas.forEach(function(tarifa) {
              if (tarifa.checked) {
                  precioSeleccionado = tarifa.getAttribute('data-precio');
              }
          });

          // Actualiza el campo de precio
          document.getElementById('precio').value = precioSeleccionado;
      }

      // Asocia el evento de cambio a todos los botones de radio
      const tarifas = document.querySelectorAll('input[type="radio"][data-precio]');
      tarifas.forEach(function(tarifa) {
          tarifa.addEventListener('change', actualizarPrecio);
      });
  });
</script>

<script>
  document.addEventListener('DOMContentLoaded', function () {
    // Función para actualizar el precio y el total
    function actualizarTotal() {
      // Obtiene el precio de la tarifa
      const tarifaPrecio = parseFloat(document.getElementById('precio').value) || 0;
      // Obtiene el tiempo y multiplica por 20
      const tiempo = (parseFloat(document.getElementById('tiempo').value) || 1) * 20; // Default a 1 hora, multiplicado por 20
      // Obtiene la cantidad
      const cantidad = parseFloat(document.getElementById('cantidad').value) || 1; // Default a 1 hoja

      // Calcula el total
      const total = tarifaPrecio * tiempo * cantidad;

      // Actualiza el campo de total con dos decimales
      document.getElementById('total').value = total.toFixed(2);
    }

    // Función para habilitar/deshabilitar campos según la selección
    function verificarCampos() {
      const tarifas = document.querySelectorAll('input[name="tarifa_id"]');
      let habilitarCampos = false; // Bandera para verificar si deben habilitarse los campos

      tarifas.forEach(tarifa => {
        if (tarifa.checked) {
          const tarifaTexto = tarifa.nextElementSibling.innerText;
          if (tarifaTexto.includes("Servicio de Timbrado de Hojas") ||
              tarifaTexto.includes("Impresión a Laser") ||
              tarifaTexto.includes("Escaneo de Documentos")) {
            habilitarCampos = true; // Se encontró una tarifa relevante
          }
        }
      });

      // Obtener los elementos de input y select
      const cantidadInput = document.getElementById('cantidad');
      const inventarioInput = document.getElementById('inventario_id');

      // Habilitar o deshabilitar campos según la verificación
      if (habilitarCampos) {
        cantidadInput.removeAttribute('disabled'); // Habilitar el campo de cantidad
        inventarioInput.removeAttribute('disabled'); // Habilitar el select de inventario
        cantidadInput.value = 1; // Establecer valor por defecto a 1
      } else {
        cantidadInput.setAttribute('disabled', true); // Deshabilitar el campo de cantidad
        inventarioInput.setAttribute('disabled', true); // Deshabilitar el select de inventario
      }
    }

    // Escuchar cambios en los radios y campos de entrada
    const tarifas = document.querySelectorAll('input[name="tarifa_id"]');
    tarifas.forEach(tarifa => {
      tarifa.addEventListener('change', function () {
        // Establece el precio de la tarifa seleccionada
        document.getElementById('precio').value = this.getAttribute('data-precio');
        actualizarTotal(); // Actualiza el importe total al cambiar la tarifa
        verificarCampos(); // Verifica los campos según la selección
      });
    });

    // Escuchar cambios en el tiempo y cantidad
    document.getElementById('tiempo').addEventListener('input', actualizarTotal);
    document.getElementById('cantidad').addEventListener('input', actualizarTotal);
  });
</script>

<script>
      $('.select-btn-cliente').click(function(){
        var cliente_id = $(this).data('id');
        var nom_cliente = $(this).data('nombre');
        //alert(nom_cliente);
        $('#cliente_id').val(cliente_id);
        $('#nom_cliente').val(nom_cliente);
        $('#Modalcliente').modal('hide');
    });
</script>

<script>
  function formatDateToDdMmmYy(date) {
          const options = { day: '2-digit', month: 'short', year: 'numeric' };
          return date.toLocaleDateString('es-ES', options).replace(/,/g, '').replace(/\s+/g, ' ');
      }

      // Obtener la fecha actual
      const today = new Date();
      // Formatear la fecha
      const formattedDate = formatDateToDdMmmYy(today);

      // Establecer la fecha en el input (en formato YYYY-MM-DD)
      const year = today.getFullYear();
      const month = String(today.getMonth() + 1).padStart(2, '0'); // Los meses comienzan en 0
      const day = String(today.getDate()).padStart(2, '0');
      document.getElementById('fecha').value = `${year}-${month}-${day}`;
</script>

@endpush
