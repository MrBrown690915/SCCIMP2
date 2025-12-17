    <!-- Modal para eliminar localehedor -->
    <div class="modal fade" id="deleteModalLocal{{ $compra->id }}" tabindex="-1" aria-labelledby="deleteModalLocalLabel" aria-hidden="true">
        <div class="modal-dialog">
            <div class="modal-content">
                <form action="{{ route('compras.destroy',$compra->id) }}" method="POST">
                    @csrf
                    @method('DELETE')

                        <div class="modal-header bg-danger text-white">
                            <h5>Eliminar Compra</h5>
                        </div>
                        <div class="modal-body" >
                            <div style="text-align: center">
                                ¿ Esta ud seguro de Eliminar esta Compra ?
                            </div>
                            <div style="text-align: center" class="mt-2">
                                <button type="submit" class="btn btn-danger" title="Eliminar Registro"><i class="ri ri-delete-bin-5-fill"></i> Eliminar</button>
                            </div>
                        </div>

                </form>
            </div>
        </div>
    </div>


