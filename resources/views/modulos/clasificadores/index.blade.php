@extends('layouts.app')

@section('title','- Clasificadores')

@push('styles')
@endpush

@section('contenido')

    <div class="container-fluid px-4">
        <div class="row mt-4 mb-2">
            <div class="col-sm-8"><h3 class="mb-0"><i class="ri ri-chat-check-line"></i> Relación de Clasificadores de Productos</h1></h3></div>
            <div class="col-sm-4">
                <ol class="breadcrumb float-sm-end">
                    <li class="breadcrumb-item"><a href="{{ route('home') }}"><i class="bi bi-house"></i> Inicio</a></li>
                    <li class="breadcrumb-item active">Clasificadores</li>
                </ol>
            </div>
        </div>

        <div class="section">
            <div class="row align-items-top">
                <div class="col-md-6">
                    <div class="card mb-4 shadow-lg">
                        <div class="card-body">

                            <table class="table table-striped table-hover table-sm">
                                <thead class="table-secondary">
                                <tr style="text-align: center">
                                    <th scope="col">Categorías</th>
                                </tr>
                                </thead>
                                <tbody>
                                    @foreach ($categorias as $cat )
                                        <tr @if ($cat->es_sistema == true)
                                            @class(['table-warning', 'font-bold' => true])
                                        @endif>
                                            <td>{{$cat->nombre}}</td>
                                        </tr>
                                    @endforeach
                                </tbody>
                            </table>
                        </div>
                    </div>
                </div>
                <div class="col-md-6">
                    <div class="card mb-4 shadow-lg">
                        <div class="card-header">
                            <button type="button" class="btn btn-primary" data-bs-toggle="modal" data-bs-target="#createModUM"><i class="bi bi-plus-circle"></i> Nueva Unidad de Medida</button>
                        </div>
                        <div class="card-body">

                            <table class="table table-striped table-hover table-sm">
                                <thead class="table-secondary">
                                <tr style="text-align: center">
                                    <th scope="col">Unidades de Medida</th>
                                    <th scope="col">Acción</th>
                                </tr>
                                </thead>
                                <tbody>
                                    @foreach ($medidas as $med )
                                        <tr @if ($med->es_sistema == true)
                                            @class(['table-warning', 'font-bold' => true])
                                        @endif>
                                            <td>{{$med->nombre}}</td>
                                            <td class="text-center">
                                                <div class="btn-group" role="group" aria-label="Basic example">
                                                    @if ($med->es_sistema == false)
                                                        <button class="btn btn-success btn-sm" data-bs-toggle="modal"
                                                        data-bs-target="#editModMed{{ $med->id }}" title="Modificar Registro">
                                                        <i class="bi bi-pencil-square"></i></button>
                                                        <button class="btn btn-danger btn-sm" data-bs-toggle="modal"
                                                        data-bs-target="#deleteModMed{{ $med->id }}" title="Eliminar Registro">
                                                        <i class="bi bi-trash"></i></button>
                                                    @else
                                                        <span class="badge bg-secondary">Medida de Sistema</span>
                                                    @endif
                                                </div>
                                            </td>
                                        </tr>
                                    @include('modulos.clasificadores.medidas')
                                    @endforeach
                                </tbody>
                            </table>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <div class="modal fade" id="createModCat" tabindex="-1" data-bs-backdrop="false">
        <div class="modal-dialog modal-dialog-scrollable" >
            <div class="modal-content">
            <div class="modal-header bg-primary text-white">
                <h5 class="modal-title">Nueva Categoría</h5>
            </div>
            <form action="{{ route('categorias.store') }}" method="POST">
                @csrf

            <div class="modal-body">

                <div class="row mb-2">
                    <div class="col-md-12">
                        <label for="nombre" class="form-label">Nombre de la Categoría</label>
                        <input type="text" name="nombre" id="nombre" class="form-control
                         @error('nombre') is-invalid @enderror" value="{{ old('nombre') }}">
                    </div>
                </div>

                <div class="row">
                    <div class="btn-group" role="group" aria-label="Basic example">
                        <button type="button" class="btn btn-secondary" data-bs-dismiss="modal" title="Cierra el Formulario sin Guardar"><i class="ri ri-arrow-left-line"></i> Cancelar</button>
                        <button type="submit" class="btn btn-success btn-block" title="Guarda el Registro y cierra el Formulario"><i class="ri ri-save-line"></i> Guardar</button>
                    </div>
                </div>
            </div>
            </form>

            </div>
        </div>
        </div>

        <div class="modal fade" id="createModUM" tabindex="-1" data-bs-backdrop="false">
            <div class="modal-dialog" >
                <div class="modal-content">
                    <div class="modal-header bg-primary text-white">
                        <h5 class="modal-title">Nueva Unidad de Medida</h5>
                    </div>
                    <form action="{{ route('medidas.store') }}" method="POST">
                        @csrf

                        <div class="modal-body">

                            <div class="row mb-2">
                                <div class="col-md-12">
                                    <label for="nombre" class="form-label">Nombre de la Unidad de Medida</label>
                                    <input type="text" name="nombre" id="nombre" class="form-control
                                    @error('nombre') is-invalid @enderror" value="{{ old('nombre') }}">
                                </div>
                            </div>

                            <div class="row">
                                <div class="btn-group" role="group" aria-label="Basic example">
                                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal" title="Cierra el Formulario sin Guardar"><i class="ri ri-arrow-left-line"></i> Cancelar</button>
                                    <button type="submit" class="btn btn-success btn-block" title="Guarda el Registro y cierra el Formulario"><i class="ri ri-save-line"></i> Guardar</button>
                                </div>
                            </div>

                        </div>
                    </form>

                </div>
            </div>
        </div>
    </div>


@endsection

@push('scripts')

<script>
  $(function () {
    $("#TPerm").DataTable({
    "pageLength": 10,
    "language": {
      "empyTable": "No hay Información a mostrar.",
      "info": "_START_ a _END_ de _TOTAL_ Permisos",
      "infoEmpty": "Mostrando 0 a 0 de 0 Permisos",
      "infoFiltered": "(Filtrado de _MAX_ total Permisos)",
      "infoPostFix": "",
      "thousands": "'",
      "lengthMenu": "Mostrar _MENU_ Permisos",
      "loadingRecords": "Cargando...",
      "processing": "Procesando...",
      "search": "Buscador",
      "zeroRecords": "... la base de datos está vacia ...",
      "paginate": {
          "first": "Primer",
          "last": "Último",
          "next": "Siguiente",
          "previous": "Anterior",
      }
    },
      "responsive": true, "lengthChange": false, "autoWidth": false,
      "buttons": ["copy", "excel"]
    }).buttons().container().appendTo('#TPerm_wrapper .col-md-6:eq(0)');
  });

</script>

<script>
  $(function () {
    $("#TRol").DataTable({
    "pageLength": 10,
    "language": {
      "empyTable": "No hay Información a mostrar.",
      "info": "Mostrando _START_ a _END_ de _TOTAL_ Roles",
      "infoEmpty": "Mostrando 0 a 0 de 0 Permisos",
      "infoFiltered": "(Filtrado de _MAX_ total Roles)",
      "infoPostFix": "",
      "thousands": "'",
      "lengthMenu": "Mostrar _MENU_ Roles",
      "loadingRecords": "Cargando...",
      "processing": "Procesando...",
      "search": "Buscador",
      "zeroRecords": "... la base de datos está vacia ...",
      "paginate": {
          "first": "Primer",
          "last": "Último",
          "next": "Siguiente",
          "previous": "Anterior",
      }
    },
      "responsive": true, "lengthChange": false, "autoWidth": false,
      "buttons": ["copy", "excel"]
    }).buttons().container().appendTo('#TRol_wrapper .col-md-6:eq(0)');
  });

</script>

@endpush
