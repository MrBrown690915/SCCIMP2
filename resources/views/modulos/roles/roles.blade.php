<div class="modal fade" id="editModRol{{ $rol->id }}" tabindex="-1" data-bs-backdrop="false">
    <div class="modal-dialog modal-dialog-scrollable modal-lg">
        <div class="modal-content">
            <div class="modal-header bg-success text-white">
                <h5>Modificar Roles</h5>
            </div>
            <form action="{{ route('roles.update', $rol->id) }}" method="POST">
                @csrf
                @method('PATCH')
                <div class="modal-body">

                    <div class="row mb-2">
                        <div class="col-md-12">
                            <label for="nombre" class="form-label">Nombre del Rol</label>
                            <input type="text" name="name" id="name" class="form-control
                            @error('name') is-invalid @enderror" value="{{ old('name',$rol->name) }}">
                        </div>
                    </div>

                    <div class="row mt-3">
                        <div class="btn-group" role="group" aria-label="Basic example">
                            <button type="button" class="btn btn-secondary" data-bs-dismiss="modal"><i class="bi bi-arrow-left-circle"></i> Cancelar</button>
                            <button type="submit" class="btn btn-success"><i class="bi bi-save"></i> Guardar</button>
                        </div>
                    </div>

                </div>

            </form>
        </div>
    </div>
</div>

<div class="modal fade" id="deleteModRol{{ $rol->id }}" tabindex="-1">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header bg-danger text-white">
                <h5>Eliminar Rol</h5>
            </div>

            <form action="{{ route('roles.destroy',$rol->id) }}" method="POST">
                @csrf
                @method('DELETE')
                <div class="modal-body" >
                    <div style="text-align: center">
                        ¿ Esta ud seguro de eliminar este Rol ?
                        <br>
                        <b>{{ $rol->name }}</b>
                    </div>
                    <div style="text-align: center" class="mt-2">
                        <button type="submit" class="btn btn-danger" title="Eliminar Registro"><i class="bi bi-trash"></i> Eliminar</button>
                    </div>
                </div>
            </form>

        </div>
    </div>
</div>



