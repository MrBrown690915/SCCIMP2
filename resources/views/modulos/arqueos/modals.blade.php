<div class="modal fade" id="MdEdit{{ $arqueo->id }}" tabindex="-1" aria-labelledby="MdEditLabel"
    aria-hidden="true">
    <div class="modal-dialog modal-sm">
        <div class="modal-content">
            <div class="modal-header bg-success text-white">
                <h5>Modificación de Apertura</h5>
            </div>
            <form action="{{ route('arqueos.update',$arqueo->id) }}" method="POST">
                @csrf
                @method('PUT')

                <div class="modal-body">

                    <div class="row">
                        <label for="fecha_apertura" class="form-label">Fecha de Inicio</label>
                        <div class="input-group mb-2 mb20">
                            <input type="datetime" name="fecha_apertura" max="{{ date('Y-m-d') }}" class="form-control @error('fecha_apertura') is-invalid @enderror"
                            value="{{ $arqueo->fecha_apertura }}" id="fecha_apertura" style="text-align: center">
                            <button type="submit" class="btn btn-outline-success"><i class="ri ri-save-line"></i></button>
                        </div>
                    </div>
                    <div class="row">
                        <div class="form-group mb-2 mb20">
                            <div class="input-group">
                                <input type="text" name="monto_inicial" class="form-control @error('monto_inicial') is-invalid @enderror"
                                value="{{ $arqueo->monto_inicial }}" id="monto_inicial" style="text-align: center" hidden>
                            </div>
                        </div>
                    </div>
                </div>
            </form>
        </div>
    </div>
</div>

<div class="modal fade" id="MdFluct{{ $arqueo->id }}" tabindex="-1" aria-labelledby="MdCierreLabel"
    aria-hidden="true">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header bg-success text-white">
                <h5>Fluctuaciones de Caja</h5>
            </div>
            <div class="container">
            <form action="{{ route('arqueos.storefluctuacion',$arqueo->id) }}" method="POST">
                @csrf

                <input type="text" value="{{ $arqueo->id }}" name="id" hidden>

                        <div class="row">
                            <div class="col-md-6">
                                <div class="form-group mt-2 ml-4">
                                    <label for="tipo" class="form-label">Tipo de Operación</label>
                                    <select id="tipo" name="tipo" class="form-select">
                                        <option selected disabled>Seleccione el tipo...</option>
                                        <option value="EGRESO">GASTO</option>
                                        <option value="INGRESO">INGRESO</option>
                                    </select>
                                </div>
                            </div>
                            <div class="col-md-6">
                                <div class="form-group mt-2 mr-4 mb20">
                                    <label for="monto" class="form-label">Monto</label>
                                    <input type="number" name="monto" class="form-control @error('monto') is-invalid @enderror"
                                    value="{{  $arqueo->monto, old('$arqueo->monto') }}" step="0.2" id="monto" style="text-align: center">
                                </div>
                            </div>
                        </div>

                        <div class="row mb-2 ml-2 mr-2">
                                <label for="desc" class="form-label">Observación</label>
                                <div class="input-group">
                                    <input type="text" name="desc" class="form-control @error('desc') is-invalid @enderror"
                                    value="{{  $arqueo->desc, old('$arqueo->desc') }}" id="desc">
                                    <button type="submit" class="btn btn-outline-success"><i class="ri ri-save-line"></i> Guardar</button>
                                </div>
                        </div>

                        <div class="row">
                            <div class="form-group mt-4">
                            </div>
                        </div>


            </form>
            </div>
        </div>
    </div>
</div>




