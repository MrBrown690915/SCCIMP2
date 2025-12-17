    <!-- Modal para eliminar Tarifaehedor -->
    <div class="modal fade" id="delete{{ $tarifa->id }}" tabindex="-1" aria-labelledby="deleteModalTarifaLabel" aria-hidden="true">
        <div class="modal-dialog">
            <div class="modal-content">
                <form action="{{ route('tarifas.destroy',$tarifa->id) }}" method="POST">
                    @csrf
                    @method('DELETE')

                    @if ($tarifa->estado === 1)
                        <div class="modal-header bg-danger text-white">
                            <h5>Desactivar Tarifa</h5>
                        </div>
                        <div class="modal-body" >
                            <div style="text-align: center">
                                ¿ Esta ud seguro de desactivar esta Tarifa ?
                                <br>
                                <b>{{ $tarifa->nombre }}</b>
                            </div>
                            <div style="text-align: center" class="mt-2">
                                <button type="submit" class="btn btn-danger" title="Eliminar Registro"><i class="ri ri-delete-bin-5-fill"></i> Desactivar</button>
                            </div>
                        </div>
                    @else
                        <div class="modal-header bg-success text-white">
                            <h5>Restaurar Tarifa</h5>
                        </div>
                        <div class="modal-body" >
                            <div style="text-align: center">
                                ¿ Esta ud seguro de restaurar esta Tarifa ?
                                <br>
                                <b>{{ $tarifa->nombre }}</b>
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


<div class="modal fade" id="MdEdit{{ $tarifa->id }}" tabindex="-1" aria-labelledby="MdEditLabel"
    aria-hidden="true">
    <div class="modal-dialog modal-lg">
        <div class="modal-content">
            <div class="modal-header bg-success text-white">
                <h5>Modificación de Tarifas</h5>
            </div>
                <div class="modal-body" >

                <form action="{{ route('tarifas.update', $tarifa->id) }}" method="POST">
                    @csrf
                    @method('PUT')
                    <div class="mt-2 mb-2">
                        <input type="text" class="form-control" id="nombre" name="nombre" required value="{{ $tarifa->nombre }}" disabled>

                        <div class="form-group mt-2 mb-2 mb20">
                            <div class="input-group">
                                <span class="input-group-text">Precio de la Tarifa</span>
                                <input type="number" class="form-control @error('precio') is-invalid @enderror"
                                id="precio" name="precio" style="text-align: right;" value="{{ $tarifa->precio }}" required>
                            </div>
                        </div>

                        <div class="form-group mt-2 mb-3">
                          <div class="input-group">
                            <span class="input-group-text">Tipo de Servicio   </span>
                            <select class="form-select @error('operacion') is-invalid @enderror" id="operacion" name="operacion" style="background-color: beige;" required>
                              <option value="" disabled selected>Seleccione...</option>
                              <option value="Impresión" {{ $tarifa->operacion == 'Impresión' ? 'selected' : '' }}>Impresión</option>
                              <option value="Encuadernación" {{ $tarifa->operacion == 'Encuadernación' ? 'selected' : '' }}>Encuadernación</option>
                              <option value="Otros Servicios" {{ $tarifa->operacion == 'Otros Servicios' ? 'selected' : '' }}>Otros Servicios</option>
                            </select>
                            <button type="submit" class="btn btn-outline-primary" title="Guardar Registro"><i class="ri ri-save-line"></i></button>
                          </div>
                        </div>
                    </div>
                </form>

          </div>
        </div>
    </div>
</div>

