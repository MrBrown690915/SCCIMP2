 <div class="modal fade" id="MdShow{{ $empresa->id }}" tabindex="-1">
    <div class="modal-dialog modal-lg">
        <div class="modal-content">
            <div class="modal-header bg-primary text-white">
                <h5>Información de la {{ $empresa->nombre }}</h5>
            </div>
            <div class="modal-body">

                        <div class="row">
                            <div class="col-md-8">
                                <div class="form-floating mb-3">
                                    <input type="text" class="form-control"
                                    value="{{  $empresa->nombre }}" readonly disabled>
                                    <label for="nombre" class="form-label">Nombre de la Entidad:</label>
                                </div>
                            </div>
                            <div class="col-md-4">
                                <div class="form-floating mb-3">
                                    <input type="text" class="form-control"
                                    value="{{ $empresa->nit }}"readonly disabled style="text-align: center;">
                                    <label for="nit" class="form-label">Código NIT (ONAT)</label>
                                </div>
                            </div>
                        </div>
                        <div class="row">
                            <div class="col-md-6">
                                <div class="form-floating mb-3">
                                    <input type="email" class="form-control"
                                    value="{{ $empresa->email }}" readonly disabled>
                                    <label for="email" class="form-label">Correo Electrónico</label>
                                </div>
                            </div>
                            <div class="col-md-3">
                                <div class="form-floating mb-3">
                                    <input type="number" class="form-control"
                                    value="{{ $empresa->telef }}" readonly disabled style="text-align: center;" >
                                    <label for="telefono" class="form-label">Teléfono</label>
                                </div>
                            </div>
                            <div class="col-md-3">
                                <div class="form-floating mb-3">
                                    <input type="number" class="form-control"
                                    value="{{ $empresa->cp }}" style="text-align: center;" readonly disabled>
                                    <label for="cp" class="form-label">Código Postal</label>
                                </div>
                            </div>
                        </div>
                        <div class="row">
                            <div class="col-md-12">
                                <div class="form-floating mb-3">
                                    <input type="text" class="form-control"
                                    value="{{ $empresa->direccion }}" readonly disabled>
                                    <label for="direccion" class="form-label">Dirección Postal</label>
                                </div>
                            </div>
                        </div>

            </div>
        </div>
    </div>
</div>

<div class="modal fade" id="MdEdit{{ $empresa->id }}" tabindex="-1" aria-labelledby="MdEditLabel"
        aria-hidden="true" data-bs-backdrop="false">
        <div class="modal-dialog modal-lg">
            <div class="modal-content">
                <div class="modal-header bg-success text-white">
                    <h5>Modificación de Datos</h5>
                </div>
                    <div class="modal-body" >

                        <form action="{{ route('empresa.update', $empresa->id) }}" method="POST">
                            @csrf
                            @method('PUT')

                            <div class="row">
                                <div class="col-md-8">
                                    <div class="form-floating mb-3">
                                        <input type="text" class="form-control @error('nombre') is-invalid @enderror"
                                        value="{{ $empresa->nombre }}" id="nombre" name="nombre">
                                        <label for="nombre" class="form-label">Nombre de la Entidad:</label>
                                    </div>
                                </div>
                                <div class="col-md-4">
                                    <div class="form-floating mb-3">
                                        <input type="text" class="form-control @error('nit') is-invalid @enderror"
                                        value="{{ $empresa->nit }}" id="nit" name="nit" style="text-align: center;">
                                        <label for="nit" class="form-label">Código NIT (ONAT)</label>
                                    </div>
                                </div>
                            </div>
                            <div class="row">
                                <div class="col-md-6">
                                    <div class="form-floating mb-3">
                                        <input type="email" class="form-control @error('email') is-invalid @enderror"
                                        value="{{ $empresa->email }}" id="email" name="email">
                                        <label for="email" class="form-label">Correo Electrónico</label>
                                    </div>
                                </div>
                                <div class="col-md-3">
                                    <div class="form-floating mb-3">
                                        <input type="number" class="form-control @error('telef') is-invalid @enderror"
                                        value="{{ $empresa->telef }}" id="telef" name="telef" style="text-align: center;">
                                        <label for="telefono" class="form-label">Teléfono</label>
                                    </div>
                                </div>
                                <div class="col-md-3">
                                    <div class="form-floating mb-3">
                                        <input type="number" class="form-control @error('cp') is-invalid @enderror"
                                        value="{{ $empresa->cp }}" id="cp" name="cp" style="text-align: center;">
                                        <label for="cp" class="form-label">Código Postal</label>
                                    </div>
                                </div>
                            </div>
                            <div class="row">
                                <div class="col-md-12">
                                    <div class="form-floating mb-3">
                                        <div class="input-group">
                                            <span class="input-group-text">Dirección </span>
                                            <input type="text" class="form-control @error('direccion') is-invalid @enderror"
                                            value="{{ $empresa->direccion }}" id="direccion" name="direccion">
                                            <button type="button" class="btn btn-secondary" data-bs-dismiss="modal"><i class="bi bi-arrow-left-circle"></i> Cancelar</button>
                                            <button type="submit" class="btn btn-success"><i class="bi bi-save"></i> Guardar</button>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </form>
                    </div>
                </div>
            </div>
</div>

