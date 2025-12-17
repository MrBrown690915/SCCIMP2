    <div class="modal fade" id="showModal{{ $producto->id }}" tabindex="-1" aria-labelledby="MdShowLabel"
        aria-hidden="true" data-backdrop="true">
        <div class="modal-dialog modal-xl">
            <div class="modal-content">
                <div class="modal-header bg-primary text-white">
                    <h5>Información del Producto {{$producto->nombre}}</h5>
                </div>
                <div class="modal-body" >

                    <div class="row">
                        <div class="col-md-12">
                            <div class="row g-2">

                                <div class="col-md-4">
                                    <div class="form-floating">
                                        <input type="text" class="form-control"
                                        value="{{ $producto->codigo }}" disabled style="text-align: center">
                                        <label for="codigo" class="form-label">Código</label>
                                    </div>
                                </div>

                                <div class="col-md-8">
                                    <div class="form-floating">
                                        <input type="text" class="form-control "
                                        value="{{ $producto->nombre }}" disabled>
                                        <label for="nombre" class="form-label">Nombre del producto</label>
                                    </div>
                                </div>

                            </div>

                            <div class="row mt-2">

                                <div class="col-md-12">
                                    <div class="form-floating">
                                        <textarea name="descripcion" class="form-control"
                                        cols="30" rows="3" disabled>{{ $producto->descripcion }}</textarea>
                                        <label for="descripcion" class="form-label">Descripción del producto</label>
                                    </div>
                                </div>

                            </div>

                            <div class="row mt-2">

                                <div class="col-md-4">
                                    <div class="form-floating">
                                        <input type="text" class="form-control"
                                        value="{{ $producto->stock }}" disabled style="text-align: center">
                                        <label for="stock" class="form-label">Cantidad Almacenada</label>
                                    </div>
                                </div>

                                <div class="col-md-4">
                                    <div class="form-floating">
                                        <input type="text" class="form-control"
                                        value="{{ $producto->stock_min }}" disabled style="text-align: center">
                                        <label for="stock_min" class="form-label">Cantidad Minima Permitida</label>
                                    </div>
                                </div>

                                <div class="col-md-4">
                                    <div class="form-floating">
                                        <input type="text" class="form-control"
                                        value="{{ $producto->medida->nombre }}" disabled style="text-align: center">
                                        <label for="stock_min" class="form-label">Unidad de Medida</label>
                                    </div>
                                </div>

                            </div>

                            <div class="row mt-2">

                                <div class="col-md-4 mb-3">
                                    <div class="form-floating">
                                        <input type="text" class="form-control"
                                        value="{{ $producto->categoria->nombre }}" disabled style="text-align: center">
                                        <label for="stock_min" class="form-label">Categoria</label>
                                    </div>
                                </div>

                                <div class="col-md-4 mb-3 text-center">
                                    <div class="form-floating">
                                        <input type="text" class="form-control"
                                        style="text-align: right;" value="{{ $producto->precio_venta }}" disabled>
                                        <label for="precio_venta" class="form-label">Precio de Venta</label>
                                    </div>
                                </div>

                                <div class="col-md-4 mb-3 text-center">
                                    <div class="form-floating">
                                        <input type="text" class="form-control"
                                        style="text-align: center;" value="{{ date('d-M-Y', strtotime($producto->updated_at)) }}" disabled>
                                        <label for="precio_venta" class="form-label">Fecha de Actualización</label>
                                    </div>
                                </div>

                            </div>
                        </div>
                    </div>

                </div>
            </div>
        </div>
    </div>

        <div class="modal fade" id="deleteModal{{ $producto->id }}" tabindex="-1" aria-labelledby="deleteModalLocalLabel" aria-hidden="true">
        <div class="modal-dialog">
            <div class="modal-content">
                <form action="{{ route('productos.destroy',$producto->id) }}" method="POST">
                    @csrf
                    @method('DELETE')

                    @if ($producto->estado === 1)
                        <div class="modal-header bg-danger text-white">
                            <h5>Desactivar Producto</h5>
                        </div>
                        <div class="modal-body" >
                            <div style="text-align: center">
                                ¿ Esta ud seguro de desactivar este Producto ?
                                <br>
                                <b>{{ $producto->nombre }}</b>
                            </div>
                            <div style="text-align: center" class="mt-2">
                                <button type="submit" class="btn btn-danger" title="Eliminar Registro"><i class="ri ri-delete-bin-5-fill"></i> Desactivar</button>
                            </div>
                        </div>
                    @else
                        <div class="modal-header bg-success text-white">
                            <h5>Restaurar Producto</h5>
                        </div>
                        <div class="modal-body" >
                            <div style="text-align: center">
                                ¿ Esta ud seguro de restaurar este Producto ?
                                <br>
                                <b>{{ $producto->nombre }}</b>
                            </div>
                            <div style="text-align: center" class="mt-2">
                                <button type="submit" class="btn btn-success" title="Recuperar Registro"><i class="ri ri-save-fill"></i> Restaurar</button>
                            </div>
                        </div>
                    @endif


                </form>
            </div>
        </div>
    </div>

