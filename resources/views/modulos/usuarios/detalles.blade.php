    <!-- Modal para eliminar localehedor -->
    <div class="modal fade" id="deleteModalLocal{{ $item->id }}" tabindex="-1" aria-labelledby="deleteModalLocalLabel" aria-hidden="true">
        <div class="modal-dialog">
            <div class="modal-content">
                <form action="{{ route('usuarios.destroy',$item->id) }}" method="POST">
                    @csrf
                    @method('DELETE')

                    @if ($item->estado === 1)
                        <div class="modal-header bg-danger text-white">
                            <h5>Desactivar Usuario</h5>
                        </div>
                        <div class="modal-body" >
                            <div style="text-align: center">
                                ¿ Esta ud seguro de desactivar este Usuario ?
                                <br>
                                <b>{{ $item->name }}</b>
                            </div>
                            <div style="text-align: center" class="mt-2">
                                <button type="submit" class="btn btn-danger" title="Eliminar Registro"><i class="ri ri-delete-bin-5-fill"></i> Desactivar</button>
                            </div>
                        </div>
                    @else
                        <div class="modal-header bg-success text-white">
                            <h5>Restaurar Usuario</h5>
                        </div>
                        <div class="modal-body" >
                            <div style="text-align: center">
                                ¿ Esta ud seguro de restaurar este Usuario ?
                                <br>
                                <b>{{ $item->name }}</b>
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

    <div class="modal fade" id="MdShow{{ $item->id }}" tabindex="-1" aria-labelledby="MdShowLabel"
        aria-hidden="true">
        <div class="modal-dialog modal-lg">
            <div class="modal-content">
                <div class="modal-header bg-primary text-white">
                    <h5><i class="nav-icon ri ri-user-line"></i> Información del Usuario {{$item->name}}</h5>
                </div>
                <div class="modal-body" >

                        <div class="row">
                            <div class="col-md-12">
                                <div class="row">
                                    <div class="col-md-6">
                                        <div class="form-floating mb-3">
                                            <input type="text" class="form-control"
                                            value="{{ $item->ci }}" readonly disabled>
                                            <label for="ci">Carnet de Identidad:</label>
                                        </div>
                                    </div>

                                    <div class="col-md-6">
                                        <div class="form-floating mb-3 mb-2">
                                            <input type="text" class="form-control form-control-border"
                                            value="{{ $item->name }}" readonly disabled>
                                            <label for="name">Nombre del Usuario:</label>
                                        </div>
                                    </div>
                                </div>
                                <div class="row">
                                    <div class="col-md-6">
                                        <div class="form-floating mb-3 mb-2">
                                            <input type="text" class="form-control"
                                            value="{{ $item->empresa->nombre }}" readonly disabled>
                                            <label for="empresa">Empresa a que pertenece:</label>
                                        </div>
                                    </div>
                                    <div class="col-md-6">
                                        <div class="form-floating mb-3 mb-2">
                                            <input type="text" class="form-control"
                                            value="{{ $item->local->nombre }}" readonly disabled>
                                            <label for="Local">Local donde Trabaja:</label>
                                        </div>
                                    </div>
                                </div>
                                <div class="row">
                                    <div class="col-md-6">
                                        <div class="form-floating mb-3">
                                            <input type="email" class="form-control"
                                            value="{{ $item->email }}" readonly disabled>
                                            <label for="email">Correo Electrónico:</label>
                                        </div>
                                    </div>
                                    <div class="col-md-6">
                                        <div class="form-floating mb-3">
                                            <input type="text" class="form-control"
                                            value="{{ $item->getRoleNames()->first() }}" readonly disabled>
                                            <label for="text">Rol en el Sistema:</label>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>

                </div>
            </div>
        </div>
    </div>



<div class="modal fade" id="MdEdit{{ $item->id }}" tabindex="-1" aria-labelledby="MdEditLabel"
    aria-hidden="true" data-bs-backdrop="false">
    <div class="modal-dialog modal-lg">
        <div class="modal-content">
            <div class="modal-header bg-success text-white">
                <h5><i class="nav-icon ri ri-user-settings-line"></i> Modificación de Usuarios</h5>
            </div>
            <div class="modal-body" >

                <form action="{{ route('usuarios.update',$item->id) }}" method="POST">
                    @csrf
                    @method('PUT')
                            <div class="row">
                                <div class="col-md-4">
                                    <div class="form-group mb-2 mb20">
                                        <label for="ci" class="form-label">Carnet de Identidad</label>
                                        <input type="number" name="ci" class="form-control @error('ci') is-invalid @enderror"
                                        value="{{ old('ci', $item->ci) }}" id="ci" style="text-align: center">
                                    </div>
                                </div>
                                <div class="col-md-8">
                                    <div class="form-group mb-2 mb20">
                                        <label for="name" class="form-label">Nombre y Apellidos</label>
                                        <input type="text" name="name" class="form-control @error('name') is-invalid @enderror"
                                        value="{{ old('name',$item->name ) }}" id="name">
                                    </div>
                                </div>
                            </div>
                            <div class="row mt-2">
                                <div class="col-md-8">
                                    <div class="form-group mb-2 mb20">
                                      <label for="local_id" class="form-label">Departamento o Local donde radica</label>
                                      <select class="form-select" name="local_id" id="local_id" required>
                                        <option value="" disabled selected>Seleccione ...</option>
                                        @foreach ($locales as $local)
                                            <option value="{{$local->id}}" {{ $local->id == $item->local_id ? 'selected' : '' }}>{{$local->nombre}}</option>
                                        @endforeach
                                      </select>
                                    </div>
                                </div>

                                @if ($item->getRoleNames()->first() !== 'ADMINISTRADOR')

                                <div class="col-md-4">
                                    <div class="form-group mb-2 mb20">
                                        <label for="rol" class="form-label">Rol en el Sístema</label>
                                        <select name="rol" id="" class="form-select" required>
                                            <option value="" disabled selected>Seleccione el Rol</option>
                                            @foreach ($roles as $role )
                                                <option value="{{ $role->name }}"{{ old('rol') == $role->name ? 'selected' : '' }}>{{$role->name}}</option>
                                            @endforeach
                                        </select>
                                    </div>
                                </div>

                                @endif

                            </div>
                            <div class="row mt-2">
                                <div class="col-md-6">
                                    <div class="form-group mb-2 mb20">
                                        <label for="email" class="form-label">Correo Electronico</label>
                                        <input type="email" name="email" class="form-control
                                        @error('email') is-invalid @enderror" value="{{ old('email', $item->email) }}">
                                    </div>
                                </div>

                                <div class="col-md-6">
                                    <br>
                                    <div class="btn-group mt-2">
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

