    <!-- Modal para mostrar -->
    <div class="modal fade" id="showModal{{ $inv->id }}" tabindex="-1" aria-labelledby="showModalLabel" aria-hidden="true">
        <div class="modal-dialog modal-lg">
            <div class="modal-content">
                <div class="modal-header bg-primary text-white">
                    <h5>Información del Producto {{ $inv->nombre }}</h5>
                </div>
                <form action="{{ route('inventarios.show',$inv->id) }}" method="GET">
                    <div class="modal-body">

                        <div class="row">
                            <div class="col-md-6">
                                <div class="form-floating mb-3">
                                    <input type="text" class="form-control" disabled
                                    value="{{ $inv->codigo }} - {{ $inv->nombre }}">
                                    <label for="nombre" class="form-label">Nombre del Producto</label>
                                </div>
                            </div>
                            <div class="col-md-6">
                                <div class="form-floating mb-3">
                                    <input type="text" class="form-control" disabled
                                    value="{{ $inv->categoria }}" style="text-align: center;">
                                    <label for="categoria_id" class="form-label">Categoría</label>
                                </div>
                            </div>
                        </div>
                        <div class="row mt-2">
                            <div class="col-md-3">
                                <div class="form-floating mb-3">
                                    <input type="number" class="form-control" disabled
                                    value="{{ $inv->stock }}" style="text-align: center;">
                                    <label for="stock" class="form-label">Cantidad Existente</label>
                                </div>
                            </div>
                            <div class="col-md-3">
                                <div class="form-floating mb-3">
                                    <input type="number" class="form-control" disabled
                                    value="{{ $inv->stock_min }}" style="text-align: center;">
                                    <label for="stock_min" class="form-label">Cantidad Límite</label>
                                </div>
                            </div>
                            <div class="col-md-6">
                                <div class="form-floating mb-3">
                                    <input type="text" class="form-control" disabled
                                    value="{{ $inv->local->nombre }}">
                                    <label for="local_id" class="form-label">Centro a que pertenece</label>
                                </div>
                            </div>
                        </div>
                        <div class="row mt-2 mb-3">
                            <div class="col-md-3">
                                <div class="form-floating mb-3">
                                    <input type="number" class="form-control" disabled
                                    value="{{ $inv->precio_venta }}" style="text-align: right;" step="0.01">
                                    <label for="precio_compra" class="form-label">Precio de Venta</label>
                                </div>
                            </div>
                            <div class="col-md-6">
                                <div class="form-floating mb-3">
                                    <input type="text" class="form-control" disabled
                                    value="{{ $inv->user->name }}">
                                    <label for="user_id" class="form-label">Usuario que asignó el Producto</label>
                                </div>
                            </div>
                            <div class="col-md-3">
                                <div class="form-floating mb-3">
                                    <input type="text" class="form-control" disabled
                                    value="{{ date('d-M-Y', strtotime($inv->fecha))  }}" style="text-align: center;">
                                    <label for="fecha" class="form-label">Fecha de asignación</label>
                                </div>
                            </div>
                        </div>
                    </div>
                </form>
            </div>
        </div>
    </div>

    <!-- Modal para eliminar localehedor -->
    <div class="modal fade" id="deleteModalLocal{{ $inv->id }}" tabindex="-1" aria-labelledby="deleteModalLocalLabel" aria-hidden="true">
        <div class="modal-dialog">
            <div class="modal-content">
                    <div class="modal-header bg-success text-white">
                        <h5>Recepción de Productos</h5>
                    </div>
                    <form action="{{ route('inventarios.recepcion',$inv->id) }}" method="get">
                        <div class="modal-body" >
                            <div style="text-align: center">
                                ¿ Esta ud seguro de aceptar este Producto ?
                                <br>
                                <b>{{ $inv->nombre }}</b>
                            </div>
                            <div style="text-align: center" class="mt-2">
                                <button type="submit" class="btn btn-success" title="Eliminar Registro"><i class="bi bi-check2-circle"></i> Recibirlo</button>
                            </div>
                        </div>
                    </form>
            </div>
        </div>
    </div>
