    <!-- Modal para eliminar localehedor -->
    <div class="modal fade" id="deleteModalLocal{{ $local->id }}" tabindex="-1" aria-labelledby="deleteModalLocalLabel" aria-hidden="true">
        <div class="modal-dialog">
            <div class="modal-content">
                <form action="{{ route('locales.destroy',$local->id) }}" method="POST">
                    @csrf
                    @method('DELETE')

                    @if ($local->activo === 1)
                        <div class="modal-header bg-danger text-white">
                            <h5>Desactivar Local</h5>
                        </div>
                        <div class="modal-body" >
                            <div style="text-align: center">
                                ¿ Esta ud seguro de desactivar este Local ?
                                <br>
                                <b>{{ $local->name }}</b>
                            </div>
                            <div style="text-align: center" class="mt-2">
                                <button type="submit" class="btn btn-danger" title="Eliminar Registro"><i class="ri ri-delete-bin-5-fill"></i> Desactivar</button>
                            </div>
                        </div>
                    @else
                        <div class="modal-header bg-success text-white">
                            <h5>Restaurar Local</h5>
                        </div>
                        <div class="modal-body" >
                            <div style="text-align: center">
                                ¿ Esta ud seguro de restaurar este Local ?
                                <br>
                                <b>{{ $local->name }}</b>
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

    <div class="modal fade" id="MdShow{{ $local->id }}" tabindex="-1" aria-labelledby="MdShowLabel"
        aria-hidden="true" data-backdrop="true">
        <div class="modal-dialog modal-lg">
            <div class="modal-content">
                <div class="modal-header bg-primary text-white">
                    <h5>Información del Local</h5>
                </div>
                <div class="modal-body" >

                            <div class="row">
                                <div class="col-md-8">
                                    <div class="mb-3">
                                        <div class="form-floating mb-3">
                                            <input type="text" class="form-control"
                                            value="{{ $local->nombre }}" readonly disabled>
                                            <label for="nombre" class="form-label">Nombre del local:</label>
                                        </div>
                                    </div>
                                </div>
                                <div class="col-md-4">
                                    <div class="form-floating mb-3">
                                        <input type="number" class="form-control"
                                            value="{{ $local->cp }}" readonly disabled style="text-align: center;">
                                        <label for="cp" class="form-label">Código Postal:</label>
                                    </div>
                                </div>
                            </div>
                            <div class="row">
                                <div class="col-md-12">
                                    <div class="mb-3">
                                        <div class="form-floating mb-3">
                                            <input type="text" class="form-control"
                                            value="{{ $local->direccion }}" readonly disabled>
                                            <label for="direccion" class="form-label">Dirección Postal:</label>
                                        </div>
                                    </div>
                                </div>
                            </div>
                            <div class="row">
                                <div class="col-md-8">
                                    <div class="mb-3">
                                        <div class="form-floating mb-3">
                                            <input type="email" class="form-control "
                                            value="{{ $local->email }}" readonly disabled>
                                            <label for="email" class="form-label">Correo Electrónico:</label>
                                        </div>
                                    </div>
                                </div>
                                <div class="col-md-4">
                                    <div class="mb-3">
                                        <div class="form-floating mb-3">
                                            <input type="text" class="form-control "
                                            value="{{ $local->telef }}" readonly disabled style="text-align: center;">
                                            <label for="telef" class="form-label">Teléfonos:</label>
                                        </div>
                                    </div>
                                </div>
                            </div>

                </div>
            </div>
        </div>
    </div>



<div class="modal fade" id="MdEdit{{ $local->id }}" tabindex="-1" aria-labelledby="MdEditLabel"
    aria-hidden="true" data-bs-backdrop="false">
    <div class="modal-dialog modal-lg">
        <div class="modal-content">
            <div class="modal-header bg-success text-white">
                <h5>Modificación de Locales</h5>
            </div>
                <div class="modal-body" >

                    <form action="{{ route('locales.update',$local->id) }}" method="POST">
                        @csrf
                        @method('PUT')

                    <div class="row">
                    <div class="col-md-8">
                        <div class="mb-3">
                            <div class="form-group">
                                <label for="nombre" class="form-label">Nombre del local:</label>
                                <input type="text" class="form-control @error('nombre') is-invalid @enderror"
                                value="{{ $local->nombre }}" id="nombre" name="nombre">
                            </div>
                        </div>
                    </div>
                    <div class="col-md-4">
                        <div class="form-group">
                            <label for="cp" class="form-label">Código Postal:</label>
                            <input type="number" class="form-control @error('cp') is-invalid @enderror"
                                value="{{ $local->cp }}" id="cp" name="cp" style="text-align: center;">
                        </div>
                    </div>
                </div>
                <div class="row">
                    <div class="col-md-12">
                        <div class="mb-3">
                            <div class="form-group">
                                <label for="direccion" class="form-label">Dirección Postal:</label>
                                <input type="text" class="form-control @error('direccion') is-invalid @enderror"
                                  value="{{ $local->direccion }}" id="direccion" name="direccion">
                            </div>
                        </div>
                    </div>
                </div>
                <div class="row">
                    <div class="col-md-8">
                        <div class="mb-3">
                            <div class="form-group">
                                <label for="email" class="form-label">Correo Electrónico:</label>
                                <input type="email" class="form-control @error('email') is-invalid @enderror"
                                value="{{ $local->email }}" id="email" name="email">
                            </div>
                        </div>
                    </div>
                    <div class="col-md-4">
                        <div class="mb-3">
                            <div class="form-group">
                                <label for="telef" class="form-label">Teléfonos:</label>
                                <input type="text" class="form-control @error('telef') is-invalid @enderror"
                                value="{{ $local->telef }}" id="telef" name="telef" style="text-align: center;">
                            </div>
                        </div>
                    </div>
                </div>
                <div class="row">
                    <div class="col-md-4">
                        <div class="form-check form-switch">
                            <input type="checkbox" class="form-check-input" id="pventa" name="pventa" {{ $local->pventa ? 'checked' : '' }}>
                            <label class="form-check-label" for="pventa">Punto de Venta</label>
                        </div>
                    </div>
                    <div class="col-md-4">
                        <div class="form-check form-switch">
                            <input type="checkbox" class="form-check-input" id="cimp" name="cimp" {{ $local->cimp ? 'checked' : '' }}>
                            <label class="form-check-label" for="cimp">Centro de Impresión</label>
                        </div>
                    </div>
                    <div class="col-md-4">
                        <div class="btn-group">
                            <button type="button" class="btn btn-secondary" data-bs-dismiss="modal"><i class="bi bi-arrow-left-circle"></i> Cancelar</button>
                            <button type="submit" class="btn btn-success"><i class="bi bi-save"></i> Guardar</button>
                        </div>
                    </div>
                </div>
            </form>
          </div>
        </div>
    </div>
</div>

