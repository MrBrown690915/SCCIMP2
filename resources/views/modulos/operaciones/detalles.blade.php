      <!-- Modal para mostrar oper -->
    <div class="modal fade" id="showModal{{ $oper->id }}" tabindex="-1" aria-labelledby="showModalLabel" aria-hidden="true">
        <div class="modal-dialog modal-lg">
            <div class="modal-content">
                <div class="modal-header bg-info text-white">
                    <h5>Información de la Operación</h5>
                </div>
                    <div class="modal-body">

                      <div class="row">
                        <div class="col-md-4">
                            <div class="form-floating">
                                <input type="text" class="form-control" style="text-align: center;"
                                value="{{ date('d-M-Y', strtotime($oper->fecha)) }}" disabled>
                                <label for="">Fecha</label>

                            </div>
                        </div>
                        <div class="col-md-8">
                            <div class="form-floating">
                                <input type="text" class="form-control" style="text-align: center;"
                                value="{{ $oper->nombre }}" disabled>
                                <label for="">Servicio Brindado</label>
                            </div>
                        </div>
                      </div>

                      <div class="row mt-2">

                        <div class="col-md-5">
                            <div class="form-floating">
                                <input type="text" class="form-control" style="text-align: center;"
                                value="{{ $oper->operacion }}" disabled>
                                <label for="">Tipo de Servicio</label>
                            </div>
                        </div>

                        <div class="col-md-2">
                            <div class="form-floating">
                                <input type="text" class="form-control" style="text-align: right;"
                                value="{{ ($oper->importe) }} $" disabled>
                                <label for="">Tarifa</label>
                            </div>
                        </div>
                        <div class="col-md-2">
                            <div class="form-floating">
                                <input type="text" class="form-control" style="text-align: center;"
                                value="{{ $oper->cantidad }}" disabled>
                                <label for="">Hojas</label>
                            </div>
                        </div>
                        <div class="col-md-3">
                            <div class="form-floating">
                                <input type="text" class="form-control" style="text-align: right;"
                                value="{{ number_format($oper->total, 2, '.', '´' ) }} $" disabled>
                                <label for="">Total</label>
                            </div>
                        </div>
                      </div>

                      <div class="row mt-2">
                        <div class="col-md-6">
                            <div class="form-floating">
                                <input type="text" class="form-control" style="text-align: center;"
                                value="{{ $oper->persona->ci }} - {{ $oper->persona->nombre }}" disabled>
                                <label for="">Cliente</label>
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="form-floating">
                                <input type="text" class="form-control" style="text-align: center;"
                                value="{{ $oper->user->name }}" disabled>
                                <label for="">Ejecutado por:</label>
                            </div>
                        </div>

                      </div>


                    </div>
            </div>
        </div>
    </div>

