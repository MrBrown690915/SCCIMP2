<!--MODAL PARA BUSCAR inventarioS-->

    <div class="modal fade" id="Modalcliente" tabindex="-1" aria-labelledby="ModalclienteLabel"
    aria-hidden="true" data-bs-backdrop="false">
    <div class="modal-dialog modal-dialog-scrollable">
        <div class="modal-content">
            <div class="modal-header bg-primary text-white">
                <h5>Listado de Clientes</h5>
                <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cerrar</button>
            </div>
                <div class="modal-body" >

                    <table class="table table-sm table-striped table-hover">
                        <thead>
                        <tr style="text-align: center;">
                            <th>Seleccionar</th>
                            <th>Identidad</th>
                            <th>Nombre</th>
                        </tr>
                        </thead>
                        <tbody>
                        @foreach ($clientes as $cliente)
                        <tr>
                            <td style="text-align: center">
                                <button type="button" class="btn btn-outline-success btn-sm select-btn-cliente" data-id="{{$cliente->id}}" data-nombre="{{$cliente->nombre}}"
                                title="Seleccionar este cliente"><i class="bi bi-check-circle"></i></button>
                            </td>
                            <td style="text-align: center">{{ $cliente->ci }}</td>
                            <td>{{$cliente->nombre}}</td>
                        </tr>
                        @endforeach
                        </tbody>
                    </table>
                </div>
        </div>
    </div>

</div>

<div class="modal fade" id="MdAddClient" tabindex="-1" aria-labelledby="MdAddClientLabel"
    aria-hidden="true" data-bs-backdrop="false">
    <div class="modal-dialog modal-lg">
        <div class="modal-content">
            <div class="modal-header bg-primary text-white">
                <h5>Agregar nuevo Cliente</h5>
            </div>
                <div class="modal-body" >

                    <div class="alert alert-warning  alert-dismissible fade show" role="alert">
                        <h4 class="alert-heading">ATENCIÓN!!!</h4>
                        <p>Los campos Carnet de Identidad y Correo Electrónico son Únicos por lo que si ya exísten
                            en la base de datos, no se guardarán los datos.</p>
                        <hr>
                        <p class="mb-0">Tenga mucho cuidado.</p>
                        <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                      </div>

                            <div class="row mt-3">
                                <div class="col-md-4">
                                    <div class="form-group mb-2 mb20">
                                        <label for="ci" class="form-label">Carnet de Identidad</label>
                                        <input type="number" class="form-control @error('ci') is-invalid @enderror"
                                        value="{{ old('$cliente->ci') }}" id="ci" style="text-align: center">
                                    </div>
                                </div>
                                <div class="col-md-8">
                                    <div class="form-group mb-2 mb20">
                                        <label for="nombre" class="form-label">Nombre y Apellidos</label>
                                        <input type="text" class="form-control @error('nombre') is-invalid @enderror"
                                        value="{{ old('$cliente->nombre') }}" id="nombre">
                                    </div>
                                </div>
                            </div>

                            <div class="row mt-2">
                                <div class="col-md-6">
                                    <div class="form-group mb-2 mb20">
                                        <label for="email" class="form-label">Dirección Postal</label>
                                        <input type="text" class="form-control @error('direc') is-invalid @enderror"
                                        value="{{ old('$cliente->direc') }}" id="direc">
                                    </div>
                                </div>
                                <div class="col-md-6">
                                    <div class="form-group mb-2 mb20">
                                        <label for="email" class="form-label">Correo Electrónico</label>
                                        <input type="email" class="form-control @error('email') is-invalid @enderror"
                                        value="{{ old('$cliente->email') }}" id="email">
                                    </div>
                                </div>
                            </div>

                            <div class="row mt-2">
                                <div class="col-md-6">
                                    <div class="form-group mb-2 mb20">
                                        <label for="telef" class="form-label">Teléfono o Movil</label>
                                        <input type="text" class="form-control @error('telef') is-invalid @enderror"
                                        value="{{ old('$cliente->telef') }}" id="telef">
                                    </div>
                                </div>
                                <div class="col-md-6 mt-4">
                                    <div class="btn-group" role="group" aria-label="Basic mixed styles example">
                                        <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cerrar</button>
                                        <button type="button" onclick="guardar_cliente()" class="btn btn-outline-success btn-lg"><i class="ri ri-save-line"></i> Guardar</button>
                                    </div>
                                </div>

                            </div>

                </div>
        </div>
    </div>
</div>


