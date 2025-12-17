    <!-- Modal para eliminar localehedor -->
    <div class="modal fade" id="deleteModalLocal{{ $persona->id }}" tabindex="-1" aria-labelledby="deleteModalLocalLabel" aria-hidden="true">
        <div class="modal-dialog">
            <div class="modal-content">

                @if ($persona->estado == 1)
                    <div class="modal-header bg-danger text-white">
                        <h5><i class="bi bi-person-dash"></i> Eliminar Persona</h5>
                    </div>

                    <form action="{{ route('personas.destroy',$persona->id) }}" method="POST">
                            @csrf
                            @method('DELETE')
                        <div class="modal-body" >
                            <div style="text-align: center">
                                ¿ Esta ud seguro de eliminar esta Persona ?
                                <br>
                                <b>{{ $persona->nombre }}</b>
                            </div>
                            <div style="text-align: center" class="mt-2">
                                <button type="submit" class="btn btn-danger" title="Eliminar Registro"><i class="ri ri-delete-bin-5-fill"></i> Eliminar</button>
                            </div>
                        </div>
                    </form>

                @else
                    <div class="modal-header bg-success text-white">
                        <h5><i class="bi bi-person-plus"></i> Restaurar Persona</h5>
                    </div>

                    <form action="{{ route('personas.destroy',$persona->id) }}" method="POST">
                        @csrf
                        @method('DELETE')
                        <div class="modal-body" >
                            <div style="text-align: center">
                                ¿ Esta ud seguro de restaurar esta Persona ?
                                <br>
                                <b>{{ $persona->nombre }}</b>
                            </div>
                            <div style="text-align: center" class="mt-2">
                                <button type="submit" class="btn btn-success" title="Recuperar Registro"><i class="ri ri-save-fill"></i> Restaurar</button>
                            </div>
                        </div>
                    </form>

                @endif

            </div>
        </div>
    </div>

    <div class="modal fade" id="MdShow{{ $persona->id }}" tabindex="-1" aria-labelledby="MdShowLabel"
        aria-hidden="true" data-bs-backdrop="true">
        <div class="modal-dialog modal-lg">
            <div class="modal-content">
                <div class="modal-header bg-info text-white">
                    <h5>Información de {{ $persona->nombre }}</h5>
                </div>
                <div class="modal-body">

                    <div class="row">

                        <div class="col-md-4">
                            <div class="form-floating">
                                <input type="text" class="form-control" value="{{ $persona->razon_social }}" disabled>
                                <label for="nombre" class="form-label">Razon Social</label>
                            </div>
                        </div>

                        <div class="col-md-8">
                            <div class="form-floating">
                                <input type="text" class="form-control" value="{{ $persona->nombre }}" disabled>
                                <label for="nombre" class="form-label">Nombre y Apellidos o Empresa que representa</label>
                            </div>
                        </div>

                    </div>

                    <div class="row mt-2">
                        <div class="col-md-12">
                            <div class="form-floating">
                                <input type="text" class="form-control" value="{{ $persona->direccion }}" disabled>
                                <label for="nombre" class="form-label">Dirección Postal</label>
                            </div>
                        </div>
                    </div>

                    <div class="row mt-2">

                        <div class="col-md-4" >
                        <div class="form-floating">
                            <input type="text" class="form-control" value="{{ $persona->telefono }}" disabled>
                            <label for="nombre" class="form-label">Teléfono o Movil</label>
                        </div>
                        </div>

                        <div class="col-md-4">
                        <div class="form-floating">
                            <input type="text" class="form-control" value="{{ $persona->correo }}" disabled>
                            <label for="nombre" class="form-label">Correo Electrónico</label>
                        </div>
                        </div>

                        <div class="col-md-4">
                        <div class="form-floating">
                            <input type="text" class="form-control" value="{{ $persona->ci }}" disabled>
                            <label for="nombre" class="form-label">Carnet de Identidad</label>
                        </div>
                        </div>

                    </div>

                    <div class="row mt-2 mb-2">

                        <div class="col-md-6">
                        <div class="form-floating">
                            <input type="text" class="form-control" value="{{ $persona->contrato }}"disabled>
                            <label for="nombre" class="form-label">Contrato No.</label>
                        </div>
                        </div>

                        <div class="col-md-6">
                        <div class="form-floating">
                            <input type="text" class="form-control" value="{{ $persona->tipo }}" disabled>
                            <label for="nombre" class="form-label">Status en el Sistema</label>
                        </div>
                    </div>

                </div>
            </div>
        </div>
    </div>



