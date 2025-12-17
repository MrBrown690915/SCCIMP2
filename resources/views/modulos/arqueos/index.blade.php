@extends('layouts.app')

@section('title','- Arqueos de Caja')

@push('styles')
@endpush

@section('contenido')

    <div class="container-fluid px-4">
            <!--begin::Row-->
        <div class="row mt-4">
            <div class="col-sm-6"><h3 class="mb-0"><i class="ri ri-money-dollar-circle-fill"></i> Relación de Arqueos de Caja</h1></h3></div>
            <div class="col-sm-6">
                <ol class="breadcrumb float-sm-end">
                    <li class="breadcrumb-item"><a href="{{ route('home') }}"><i class="bi bi-house"></i> Inicio</a></li>
                    <li class="breadcrumb-item active">Arqueos</li>
                </ol>
            </div>
        </div>

            <div class="row">
                <div class="col-md-12">
                <div class="card shadow-lg">
                    <div class="card-header">
                        <div class="row" style="display: flex; justify-content: space-between; align-items: center;">
                            <div class="col-md-4">
                                <div class="btn-group" role="group" aria-label="Basic mixed styles example">
                                    @if($openArq)
                                    <a href="" target="_blank" class="btn btn-success" title="Mostrar Reporte"><i class="ri ri-printer-line"></i> Reporte</a>
                                    @else
                                            <button class="btn btn-info" data-bs-toggle="modal"
                                            data-bs-target="#MdOpen">
                                            <i class="ri ri-add-circle-line"></i> Abrir Caja</button>
                                    <a href="" target="_blank" class="btn btn-success" title="Mostrar Reporte"><i class="ri ri-printer-line"></i> Reporte</a>
                                    @endif
                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="card-body">

                <div class="card-body">
                      <table class="table table-sm table-striped table-hover">
                        <thead class="table-secondary">
                          <tr style="text-align: center">
                            <th>Fecha de Apertura</th>
                            <th>Monto Inicial</th>
                            <th>Ingresos</th>
                            <th>Gastos</th>
                            <th>Monto Final</th>
                            <th>Fecha de Cierre</th>
                            <th>Resultado</th>
                            <th scope="col">Acciones</th>
                          </tr>
                        </thead>
                        <tbody>
                          @foreach ($arqueos as $arqueo)

                          @php
                            $total = 0;
                            $total = $arqueo->monto_inicial + $arqueo->t_ings - $arqueo->t_egs;
                          @endphp

                            <tr>
                                <td style="text-align: center">{{ $arqueo->fecha_apertura }}</td>
                                <td style="text-align: right">{{ number_format($monto_inicial, 2, '.', '´' ) }} $</td>
                                <td style="text-align: right">{{ number_format($arqueo->t_ings, 2, '.', '´' ) }} $</td>
                                <td style="text-align: right">{{ number_format($arqueo->t_egs, 2, '.', '´' ) }} $</td>
                                <td style="text-align: right">{{ number_format($total, 2, '.', '´' ) }} $</td>
                                @if (!$arqueo->fecha_cierre)
                                    <td style="text-align: center; background-color: yellow;">Caja Abierta</td>
                                @else
                                    <td style="text-align: center">{{ $arqueo->fecha_cierre }}</td>
                                @endif

                                <td style="text-align: center">
                                    @if ($total < 0)
                                      <span class="badge bg-danger">Pérdidas</span>
                                    @else
                                      <span class="badge bg-success">Ganancias</span>
                                    @endif
                                </td>

                            <td style="justify-content: space-between; align-items: center; text-align: center; vertical-align: middle">
                              <div class="btn-group" role="group" aria-label="Basic mixed styles example">
                                  @if (!$arqueo->fecha_cierre)

                                        <button class="btn btn-success btn-sm" data-bs-toggle="modal"
                                            data-bs-target="#MdEdit{{ $arqueo->id }}"
                                            title="Editar Registro" id="edit_arq">
                                            <i class="bi bi-pencil-square"></i>
                                        </button>

                                        <button class="btn btn-secondary btn-sm" data-bs-toggle="modal"
                                        data-bs-target="#MdFluct{{ $arqueo->id }}"
                                        title="Fluctuación" id="fluct_arq">
                                        <i class="ri ri-money-dollar-circle-line"></i>
                                        </button>

                                        <a href="{{ route('arqueos.cierre', $arqueo->id) }}" class="btn btn-warning btn-sm" title="Cerrar Caja" >
                                        <i class="ri ri-door-lock-line"></i>
                                        </a>

                                @else
                                    <a href="{{ route('arqueos.show', $arqueo->id) }}" class="btn btn-info btn-sm" title="Mostrar Registro" >
                                      <i class="bi bi-eye"></i>
                                    </a>
                                @endif
                              </div>
                            </td>
                            @include('modulos.arqueos.modals')
                          @endforeach
                        </tbody>
                      </table>

                </div>

                    </div>
                </div>
                </div>
            </div>

        <div class="modal fade" id="MdOpen" tabindex="-1" aria-labelledby="MdOpenLabel"
            aria-hidden="true">
            <div class="modal-dialog modal-sm">
                <div class="modal-content">
                    <div class="modal-header bg-primary text-white">
                        <h5>Apertura de Caja</h5>
                    </div>
                    <form action="{{ route('arqueos.store') }}" method="POST">
                        @csrf

                        <div class="container">
                        <div class="row">
                            <label for="fecha_apertura" class="form-label">Fecha y Hora de la Apertura</label>
                            <div class="input-group mb-2">
                                <input type="datetime-local" name="fecha_apertura"
                                    class="form-control @error('fecha_apertura') is-invalid @enderror"
                                    value="{{ date('Y-m-d\TH:i') }}" id="fecha_apertura"
                                    style="text-align: center">
                                <button type="submit" class="btn btn-outline-success"><i class="ri ri-save-line"></i></button>
                            </div>
                        </div>
                        <div class="row">
                            <div class="form-group mb-2">
                                <input type="text" name="monto_inicial"
                                    class="form-control @error('monto_inicial') is-invalid @enderror"
                                    id="monto_inicial" style="text-align: center" hidden>
                            </div>
                        </div>
                        </div>
                    </form>
                </div>
            </div>
        </div>

    </div>

@endsection

@push('scripts')
@endpush
