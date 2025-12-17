@extends('layouts.app')

@section('title', '- Mantenimiento')

@push('styles')
@endpush

@section('contenido')

<div class="container-fluid px-4">
    <div class="row mt-4">
        <div class="col-sm-6"><h3 class="mb-0"><i class="bi bi-wrench"></i> Mantenimiento al Sístema</h3></div>
        <div class="col-sm-6">
            <ol class="breadcrumb float-sm-end">
                <li class="breadcrumb-item"><a href="{{ route('home') }}"><i class="bi bi-house"></i> Inicio</a></li>
                <li class="breadcrumb-item active">Mantenimiento</li>
            </ol>
        </div>
    </div>

    <div class="row">
        <div class="col-md-12">
            <div class="card shadow-lg">
                <div class="card-header bg-danger text-white">
                    <div class="row" style="display: flex; justify-content: space-between; align-items: center;">
                        <div class="col-md-6">
                            <i class="bi bi-trash"></i> Eliminar regístros de tablas de forma Definitiva.
                        </div>
                        <div class="col-md-6">
                            <div class="btn-group" role="group" aria-label="Basic example">
                                <button class="btn btn-info" data-bs-toggle="modal" data-bs-target="#MdHist"><i class="bi bi-hourglass"></i> Eliminar Regístros del Histórico</button>
                                <button class="btn btn-primary btn-block" data-bs-toggle="modal" data-bs-target="#MdLogs"><i class="ri ri-user-settings-line"></i> Eliminar Logs de Usuarios</button>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
            <div class="card shadow-lg mt-2">
                <div class="card-body">
                    <div class="alert alert-primary bg-success text-light border-0 alert-dismissible fade show" role="alert">
                        <i class="ri ri-save-line"></i> Salvas y Restauración de Datos del Sítema.
                    </div>

                    <div class="row mt-2">
                        <div class="col-md-6">
                            <form action="{{ route('backup') }}" method="POST">
                                @csrf
                                <label for="backup_path" class="form-label">Ruta de almacenamiento del respaldo:</label>
                                <div class="input-group">
                                    <input type="text" class="form-control" name="custom_path" value="C:\Salvas" required>
                                    <button type="submit" class="btn btn-success"><i class="bi bi-box-arrow-in-up"></i> Respaldar</button>
                                </div>
                            </form>
                            <div class="progress mt-1" id="backupProgressContainer" style="display: none; height: 10px;">
                                <div id="backupProgress" class="progress-bar progress-bar-striped progress-bar-animated" role="progressbar" style="width: 0; height: 20px; background-color: #4caf50;"></div>
                            </div>
                        </div>
                        <div class="col-md-6">
                            <form id="restoreForm" action="{{ route('sistema.restore') }}" method="POST" enctype="multipart/form-data">
                                @csrf
                                <label for="backup_file" class="form-label">Archivo de respaldo:</label>
                                <div class="input-group">
                                    <input type="file" class="form-control" name="backup_file" required>
                                    <button type="submit" class="btn btn-success"><i class="bi bi-box-arrow-in-down"></i> Restaurar</button>
                                </div>
                            </form>
                            <div class="progress mt-1" id="restoreProgressContainer" style="display: none; height: 10px;">
                                <div id="restoreProgress" class="progress-bar progress-bar-striped progress-bar-animated " role="progressbar" style="width: 0; height: 20px; background-color: #4caf50;"></div>
                            </div>
                        </div>
                    </div>

                </div>
            </div>
        </div>
    </div>
</div>

        <div class="modal fade" id="MdHist" tabindex="-1" aria-labelledby="MdHistLabel"
            aria-hidden="true" data-bs-backdrop="false">
            <div class="modal-dialog">
                <div class="modal-content">
                    <div class="modal-header bg-primary text-white">
                        <h5>Establezca las Fechas</h5>
                    </div>
                    <form action="{{ route('historicos.destroy') }}" method="POST">
                        @csrf
                        @method('DELETE')
                        <div class="container">
                        <div class="row mt-2">
                            <div class="col-md-6">
                                <label for="" class="form-label">Fecha Inicial</label>
                                <input type="date" name="start_date" id="start_date" class="form-control" style="text-align: center" max="{{ date('Y-m-d') }}" value="{{ request('startdate',date('Y-m-d')) }}">
                            </div>
                            <div class="col-md-6">
                                <label for="" class="form-label">Fecha Final</label>
                                <input type="date" name="end_date" id="end_date" class="form-control" style="text-align: center" max="{{ date('Y-m-d') }}" value="{{ request('enddate',date('Y-m-d')) }}">
                            </div>
                        </div>
                        <div class="row mb-2">
                            <div class="col-md-3"></div>
                            <div class="col-md-6">
                                <div class="btn-group mt-2">
                                    <button type="button" class="btn btn-secondary btn-block" data-bs-dismiss="modal"><i class="bi bi-arrow-left-circle"></i> Cancelar</button>
                                    <button type="submit" class="btn btn-danger btn-block"><i class="bi bi-trash"></i> Eliminar</button>
                                </div>
                            </div>
                            <div class="col-md-3"></div>
                        </div>
                        </div>

                    </form>
                </div>
            </div>
        </div>

        <div class="modal fade" id="MdLogs" tabindex="-1" aria-labelledby="MdLogsLabel"
            aria-hidden="true" data-bs-backdrop="false">
            <div class="modal-dialog">
                <div class="modal-content">
                    <div class="modal-header bg-primary text-white">
                        <h5>Establezca las Fechas</h5>
                    </div>
                    <form action="{{ route('logs.destroy') }}" method="POST">
                        @csrf
                        @method('DELETE')
                        <div class="container">
                        <div class="row mt-2">
                            <div class="col-md-6">
                                <label for="" class="form-label">Fecha Inicial</label>
                                <input type="date" name="start_date" id="start_date" class="form-control" style="text-align: center" max="{{ date('Y-m-d') }}" value="{{ request('startdate',date('Y-m-d')) }}">
                            </div>
                            <div class="col-md-6">
                                <label for="" class="form-label">Fecha Final</label>
                                <input type="date" name="end_date" id="end_date" class="form-control" style="text-align: center" max="{{ date('Y-m-d') }}" value="{{ request('enddate',date('Y-m-d')) }}">
                            </div>
                        </div>
                        <div class="row mb-2">
                            <div class="col-md-3"></div>
                            <div class="col-md-6">
                                <div class="btn-group mt-2">
                                    <button type="button" class="btn btn-secondary btn-block" data-bs-dismiss="modal"><i class="bi bi-arrow-left-circle"></i> Cancelar</button>
                                    <button type="submit" class="btn btn-danger btn-block"><i class="bi bi-trash"></i> Eliminar</button>
                                </div>
                            </div>
                            <div class="col-md-3"></div>
                        </div>
                        </div>

                    </form>
                </div>
            </div>
        </div>

@endsection

@push('scripts')

<script>
    $('form#backupForm').on('submit', function(e) {
        e.preventDefault(); // Prevenir el envío del formulario por defecto

        $('#backupProgressContainer').show(); // Muestra la barra de progreso

        // Actualizar el progreso a 0 al inicio
        $('#backupProgress').css('width', '0%');

        $.ajax({
            url: "{{ route('backup') }}",
            type: 'POST',
            data: $(this).serialize(),
            xhr: function() {
                // Crear un nuevo objeto XMLHttpRequest para controlar el evento de progresión
                const xhr = new window.XMLHttpRequest();
                xhr.upload.addEventListener('progress', function(evt) {
                    if (evt.lengthComputable) {
                        const percentComplete = (evt.loaded / evt.total) * 100;
                        $('#backupProgress').css('width', percentComplete + '%'); // Actualiza la barra de progreso
                    }
                }, false);

                return xhr;
            },
            success: function(response) {
                Swal.fire({
                    text: response.message,
                    icon: 'success',
                    position: 'center',
                    showConfirmButton: false,
                    timer: 3000
                });
                $('#backupProgress').css('width', '100%'); // Completar barra al 100%
            },
            error: function() {
                Swal.fire({
                    text: 'Ocurrió un error durante el respaldo.',
                    icon: 'warning',
                    position: 'center',
                    showConfirmButton: false,
                    timer: 3000
                });
            }
        });
    });
</script>

<script>
    $('form#restoreForm').on('submit', function(e) {
        e.preventDefault(); // Prevenir el envío del formulario por defecto

        $('#restoreProgressContainer').show(); // Muestra la barra de progreso

        // Actualizar el progreso a 0 al inicio
        $('#restoreProgress').css('width', '0%');

        const formData = new FormData(this); // Captura el formData

        $.ajax({
            url: "{{ route('sistema.restore') }}",
            type: 'POST',
            data: formData,
            processData: false,
            contentType: false,
            xhr: function() {
                // Crear un nuevo objeto XMLHttpRequest para controlar el evento de progresión
                const xhr = new window.XMLHttpRequest();
                xhr.upload.addEventListener('progress', function(evt) {
                    if (evt.lengthComputable) {
                        const percentComplete = (evt.loaded / evt.total) * 100;
                        $('#restoreProgress').css('width', percentComplete + '%'); // Actualiza la barra de progreso
                    }
                }, false);

                return xhr;
            },
            success: function(response) {
                Swal.fire({
                    text: response.message,
                    icon: 'success',
                    position: 'center',
                    showConfirmButton: false,
                    timer: 3000
                });
                $('#restoreProgress').css('width', '100%'); // Completar barra al 100%
            },
            error: function() {
                Swal.fire({
                    text: 'Ocurrió un error durante la restauración.',
                    icon: 'warning',
                    position: 'center',
                    showConfirmButton: false,
                    timer: 3000
                });

            }
        });
    });
</script>

@endpush
