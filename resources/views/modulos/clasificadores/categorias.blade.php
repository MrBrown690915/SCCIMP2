    <!-- Modal para eliminar localehedor -->
    <div class="modal fade" id="deleteModCat{{ $cat->id }}" tabindex="-1" aria-labelledby="deleteModalCatLabel" aria-hidden="true">
        <div class="modal-dialog">
            <div class="modal-content">
                <form action="{{ route('categorias.destroy',$cat->id) }}" method="POST">
                    @csrf
                    @method('DELETE')
                        <div class="modal-header bg-danger text-white">
                            <h5>Eliminar Categoria</h5>
                        </div>
                        <div class="modal-body" >
                            <div style="text-align: center">
                                ¿ Esta ud seguro de eliminar esta Categoria ?
                                <br>
                                <b>{{ $cat->nombre }}</b>
                            </div>
                            <div style="text-align: center" class="mt-2">
                                <button type="submit" class="btn btn-danger" title="Eliminar Registro"><i class="ri ri-delete-bin-5-fill"></i> Eliminar</button>
                            </div>
                        </div>

                </form>
            </div>
        </div>
    </div>

<div class="modal fade" id="editModCat{{ $cat->id }}" tabindex="-1" aria-labelledby="MdEditLabel"
    aria-hidden="true" data-bs-backdrop="false">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header bg-success text-white">
                <h5>Modificación de Categorias</h5>
            </div>
                <div class="modal-body" >

                    <form action="{{ route('categorias.update',$cat->id) }}" method="POST">
                        @csrf
                        @method('PUT')

                    <div class="row mb-3">
                        <div class="form-group">
                                <label for="nombre" class="form-label">Nombre de la Categoria:</label>
                                <input type="text" class="form-control @error('nombre') is-invalid @enderror"
                                value="{{ $cat->nombre }}" id="nombre" name="nombre">
                        </div>
                    </div>
                    <div class="row">
                        <div class="btn-group" role="group" aria-label="Basic example">
                                <button type="button" class="btn btn-secondary" data-bs-dismiss="modal" title="Cierra el Formulario sin Guardar"><i class="ri ri-arrow-left-line"></i> Cancelar</button>
                                <button type="submit" class="btn btn-success btn-block" title="Guarda el Registro y cierra el Formulario"><i class="ri ri-save-line"></i> Guardar</button>
                        </div>
                    </div>
            </form>
          </div>
        </div>
    </div>
</div>

