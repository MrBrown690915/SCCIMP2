<div class="modal fade" id="editModPermiso{{ $permiso->id }}" tabindex="-1" data-bs-backdrop="false">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header bg-success text-white">
                <h5>Modificar Permisos</h5>
            </div>
            <form action="{{ route('permisos.update', $permiso->id) }}" method="POST">
                @csrf
                @method('PATCH')
                <div class="modal-body">

                    <div class="row mb-2">
                        <div class="col-md-12">
                            <label for="nombre" class="form-label">Nombre del Permiso</label>
                            <input type="text" name="name" id="name" class="form-control
                            @error('name') is-invalid @enderror" value="{{ $permiso->name }}">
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


<div class="modal fade" id="deleteModPermiso{{ $permiso->id }}" tabindex="-1">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header bg-danger text-white">
                <h5>Eliminar Permiso</h5>
            </div>

            <form action="{{ route('permisos.destroy',$permiso->id) }}" method="POST">
                @csrf
                @method('DELETE')
                <div class="modal-body" >
                    <div style="text-align: center">
                        ¿ Esta ud seguro de eliminar este Permiso ?
                        <br>
                        <b>{{ $permiso->name }}</b>
                    </div>
                    <div style="text-align: center" class="mt-2">
                        <button type="submit" class="btn btn-danger" title="Eliminar Registro"><i class="ri ri-delete-bin-5-fill"> Eliminar</i></button>
                    </div>
                </div>
            </form>

        </div>
    </div>
</div>

