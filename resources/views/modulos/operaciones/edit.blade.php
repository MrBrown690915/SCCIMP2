@extends('layouts.app')

@section('title','- Productos')

@push('styles')
@endpush

@section('contenido')


        <div class="container-fluid px-4">
            <!--begin::Row-->
            <div class="row mt-4">
              <div class="col-sm-6"><h3 class="mb-0"><i class="bi bi-box-seam"></i> Modificación de un Producto</h1></h3></div>
              <div class="col-sm-6">
                <ol class="breadcrumb float-sm-end">
                    <li class="breadcrumb-item"><a href="{{ route('home') }}"><i class="bi bi-house"></i> Inicio</a></li>
                    <li class="breadcrumb-item"><a href="{{ route('productos.index') }}">Productos</a></li>
                    <li class="breadcrumb-item active">Editar Producto</li>
                </ol>
              </div>
            </div>

            <div class="row">
                <div class="col-md-12">
                    <div class="card shadow-lg border-1">
                        <div class="card-body">
                            <form action="{{ route('productos.update',$producto->id) }}" method="POST" enctype="multipart/form-data">
                                @csrf
                                @method('PUT')

                                <div class="row">
                                    <div class="col-md-8">
                                        <div class="row g-2">

                                            <div class="col-md-4">
                                                <label for="codigo" class="form-label">Código</label>
                                                <input type="text" class="form-control @error('codigo') is-invalid @enderror"
                                                name="codigo" id="codigo" value="{{ old('codigo', $producto->codigo) }}" style="text-align: center">
                                            </div>

                                            <div class="col-md-8">
                                                <label for="nombre" class="form-label">Nombre del producto</label>
                                                <input type="text" class="form-control @error('nombre') is-invalid @enderror"
                                                name="nombre" id="nombre" value="{{ old('nombre', $producto->nombre) }}">
                                            </div>

                                        </div>

                                        <div class="row mt-2">

                                            <div class="col-md-12">
                                                <label for="descripcion" class="form-label">Descripción del producto</label>
                                                <textarea name="descripcion" class="form-control @error('descripcion') is-invalid @enderror"
                                                id="descripcion" cols="30" rows="3">{{ old('descripcion', $producto->descripcion) }}</textarea>
                                            </div>

                                        </div>

                                        <div class="row mt-2">

                                            <div class="col-md-4">
                                                <label for="stock" class="form-label">Cantidad Almacenada</label>
                                                <input type="number" class="form-control @error('stock') is-invalid @enderror"
                                                name="stock" id="stock" value="{{ old('stock',$producto->stock) }}" style="text-align: center">
                                            </div>

                                            <div class="col-md-4">
                                                <label for="stock_min" class="form-label">Cantidad Minima Permitida</label>
                                                <input type="number" class="form-control @error('stock_min') is-invalid @enderror"
                                                name="stock_min" id="stock_min" value="{{ old('stock_min',$producto->stock_min) }}" style="text-align: center">
                                            </div>

                                            <div class="col-md-4">
                                                <label for="medida_id" class="form-label">Unidad de Medida </label>
                                                <div class="input-group">
                                                    <select name="medida_id" id="medida_id" class="form-control select2bs4 @error('medida_id') is-invalid @enderror">
                                                            <option value="" disabled selected>Seleccione ...</option>
                                                        @foreach ($medidas as $medida)
                                                            <option value="{{$medida->id}}" {{ $medida->id == $producto->medida_id ? 'selected' : '' }}>{{$medida->nombre}}</option>
                                                        @endforeach
                                                    </select>
                                                    <button type="button" data-bs-toggle="modal" data-bs-target="#createModUM"
                                                        class="btn btn-secondary" title="Añadir nueva Unidad de Medida"><i class="bi bi-moisture"></i></button>
                                                </div>
                                            </div>

                                        </div>

                                        <div class="row mt-2">

                                            <div class="col-md-4 mb-3">
                                                <label for="categoria_id" class="form-label">Categoría </label>
                                                <div class="input-group">
                                                    <select name="categoria_id" id="categoria_id" class="form-control select2bs4 @error('categoria_id') is-invalid @enderror">
                                                            <option value="" disabled selected>Seleccione ...</option>
                                                        @foreach ($categorias as $categoria)
                                                            <option value="{{$categoria->id}}" {{ $categoria->id == $producto->categoria_id ? 'selected' : '' }}>{{$categoria->nombre}}</option>
                                                        @endforeach
                                                    </select>
                                                    <button type="button" data-bs-toggle="modal" data-bs-target="#createModCat"
                                                        class="btn btn-secondary" title="Añadir nueva Categoria"><i class="bi bi-tags"></i></button>
                                                </div>
                                            </div>

                                            <div class="col-md-4 mb-3 text-center">
                                                <label for="precio_venta" class="form-label">Precio de Venta</label>
                                                <input type="number" name="precio_venta" id="precio_venta" class="form-control @error('precio_venta') is-invalid @enderror"
                                                step="0.2" style="text-align: right;" value="{{ old('precio_venta',$producto->precio_venta) }}">
                                            </div>

                                            <div class="col-md-4 mb-3 text-center">
                                                <br>
                                                <div class="btn-group mt-2" role="group" aria-label="Basic mixed styles example">
                                                    <a href="{{ route('productos.index') }}" class="btn btn-secondary btn-block"><i class="bi bi-arrow-left"></i> Regresar</a>
                                                    <button type="submit" class="btn btn-success btn-block"><i class="ri ri-save-line"></i> Guardar</button>
                                                </div>
                                            </div>

                                        </div>
                                    </div>
                                    <div class="col-md-4">
                                        <div class="row">
                                            <div class="col-md-12">
                                                <div class="form-group">
                                                    <label for="stock" class="form-label">Imágen del producto</label>
                                                    <input type="file" class="form-control @error('img_path') is-invalid @enderror"
                                                    name="img_path" id="img_path" value="{{ old('img_path') }}" accept="Image/*" onchange="mostrarImagen(event)">
                                                </div>
                                                <center>
                                                    @if (isset($producto) && $producto->img_path)
                                                        <img src="{{ asset('storage/' . $producto->img_path) }}" id="preview" style="max-width: 300px; margin-top:20px;" alt="">
                                                    @else
                                                        <img src="{{ asset('assets/img/noimagen.png') }}" id="preview" style="max-width: 300px; margin-top:20px;" alt="">
                                                    @endif
                                                </center>
                                                <script>
                                                    const mostrarImagen = e =>
                                                        document.getElementById('preview').src = URL.createObjectURL(e.target.files[0]);
                                                </script>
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

        <div class="modal fade" id="createModCat" tabindex="-1" data-bs-backdrop="false">
        <div class="modal-dialog modal-dialog-scrollable" >
            <div class="modal-content">
            <div class="modal-header bg-primary text-white">
                <h5 class="modal-title"><i class="bi bi-tags"></i> Nueva Categoría</h5>
            </div>
            <form action="{{ route('categorias.store') }}" method="POST">
                @csrf

            <div class="modal-body">

                <div class="row mb-2">
                    <div class="col-md-12">
                        <label for="nombre" class="form-label"> Nombre de la Categoría</label>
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
                        <h5 class="modal-title"><i class="bi bi-moisture"></i> Nueva Unidad de Medida</h5>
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

@endsection

@push('scripts')
@endpush
