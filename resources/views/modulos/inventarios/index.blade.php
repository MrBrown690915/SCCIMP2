@extends('layouts.app')

@section('title','- Inventarios')

@push('styles')
@endpush

@section('contenido')


        <div class="container-fluid px-4">
            <!--begin::Row-->
            <div class="row mt-4">
              <div class="col-sm-6"><h3 class="mb-0"><i class="bi bi-list-check"></i> Inventarios en Centros de Impresión</h1></h3></div>
              <div class="col-sm-6">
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
                            <div class="row" >
                                <div class="col-md-4">
                                    <div class="btn-group" role="group" aria-label="Basic example">
                                        <a href="{{ route('inventarios.create') }}" class="btn btn-primary" ><i class="bi bi-plus-circle"></i> Nueva Asignación</a>
                                    </div>
                                </div>
                                <div class="col-md-4">
                                    <div class="form-group">
                                        <div class="input-group">
                                        <select id="localSelect" name="local_id" class="form-select">
                                            <option value="" disabled selected>Seleccione un Local para Filtrar</option>
                                            @foreach($locals as $local)
                                                <option value="{{$local->id}}">{{$local->nombre}}</option>
                                            @endforeach
                                        </select>
                                        <a href="" class="btn btn-secondary"><i class="ri ri-building-line"></i></a>
                                        </div>
                                    </div>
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
                                    La base de datos está vacía, comience a asignar productos a los centros!
                                </div>
                            @else
                            <table class="table table-striped table-hover table-sm" id="TLocals">
                                <thead class="table-secondary">
                                    <tr style="text-align: center">
                                        <th>Centro</th>
                                        <th>Código</th>
                                        <th>Producto</th>
                                        <th>Cantidad</th>
                                        <th>Límite</th>
                                        <th>Categoría</th>
                                        <th>Estado</th>
                                        <th>Acciones</th>
                                    </tr>
                                </thead>
                                <tbody>

                                @foreach ($invs as $inv )
                                    <tr data-local-id="{{ $inv->local_id }}"
                                        @if ($inv->stock < $inv->stock_min)
                                        class = "table-danger"
                                        @endif
                                    >
                                        <td>{{$inv->local->nombre}}</td>
                                        <td style="text-align: center">{{$inv->codigo}}</td>
                                        <td>{{$inv->nombre}}</td>
                                        <td style="text-align: center">{{$inv->stock}}</td>
                                        <td style="text-align: center">{{$inv->stock_min}}</td>
                                        <td style="text-align: center">{{$inv->categoria}}</td>
                                        <td style="text-align: center">
                                            @if ($inv->estado == 1)
                                                <span class="badge bg-primary"><i class="bi bi-truck"></i> Enviado</span>
                                            @else
                                                <span class="badge bg-success"><i class="bi bi-check-circle-fill"></i> Recibido</span>
                                            @endif
                                        </td>

                                        <td style="justify-content: space-between; align-items: center; text-align: center; vertical-align: middle">

                                            <div class="btn-group" role="group" aria-label="Basic example">
                                                <button class="btn btn-info btn-sm" data-bs-toggle="modal"
                                                data-bs-target="#showModal{{ $inv->id }}" title="Mostrar Registro">
                                                    <i class="bi bi-eye"></i></button>
                                            </div>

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

<script>
  // Filtrar la tabla manualmente al cambiar el select
$('#localSelect').on('change', function () {
  var selectedLocalId = $(this).val();

  $('#TLocals tbody tr').each(function() {
    var localId = $(this).data('local-id');
    // Mostrar u ocultar filas basado en el ID del centro seleccionado
    if (selectedLocalId === '' || localId == selectedLocalId) {
      $(this).show(); // Muestra la fila si el ID coincide
    } else {
      $(this).hide(); // Oculta la fila si no coincide
    }
  });

  // Reiniciar la paginación si no hay un filtro seleccionado
  if (selectedLocalId === '') {
    table.page.len(10).draw();
  } else {
    table.page.len(-1).draw(); // Muestra todas las filas
  }
});

</script>

@endpush
