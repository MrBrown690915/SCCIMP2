@extends('layouts.app')

@section('title','- Empresa')

@push('styles')
@endpush

@section('contenido')

  <div class="container-fluid px-4">
    <div class="row mt-4">
        <div class="col-sm-6"><h3 class="mb-0"><i class="ri ri-building-2-line"></i> Datos de la Empresa</h1></h3></div>
        <div class="col-sm-6">
            <ol class="breadcrumb float-sm-end">
                <li class="breadcrumb-item"><a href="{{ route('home') }}"><i class="bi bi-house"></i> Inicio</a></li>
                <li class="breadcrumb-item active">Empresa</li>
            </ol>
        </div>
    </div>

            <div class="row">
                <div class="col-md-12">
                <div class="card shadow-lg">
                    <div class="card-body mt-2">
                        <table class="table table-sm">
                            <thead class="table-secondary">
                                <tr style="text-align: center">
                                    <th>Nombre de la Empresa</th>
                                    <th>Dirección</th>
                                    <th>Teléfono</th>
                                    <th>Código ONAT</th>
                                    <th scope="col">Acciones</th>
                                </tr>
                            </thead>
                            <tbody>
                                @foreach ($empresas as $empresa)
                                <tr>
                                    <td>{{$empresa->nombre}}</td>
                                    <td>{{$empresa->direccion}}</td>
                                    <td style="text-align: center">{{$empresa->telef}}</td>
                                    <td style="text-align: center">{{$empresa->nit}}</td>
                                    <td style="justify-content: space-between; align-items: center; text-align: center">
                                        <div class="btn-group" role="group" aria-label="Basic mixed styles example">
                                            <button class="btn btn-info btn-sm" data-bs-toggle="modal"
                                            data-bs-target="#MdShow{{ $empresa->id }}" title="Mostrar Registro">
                                            <i class="bi bi-eye"></i></button>
                                            <button class="btn btn-success btn-sm" data-bs-toggle="modal"
                                            data-bs-target="#MdEdit{{ $empresa->id }}" title="Modificar Registro">
                                            <i class="bi bi-pencil-square"></i></button>
                                        </div>
                                    </td>
                                </tr>
                                @include('modulos.empresa.detalles')
                                @endforeach
                            </tbody>
                        </table>
                    </div>
                </div>
                </div>
            </div>
  </div>


@endsection

@push('scripts')
@endpush
