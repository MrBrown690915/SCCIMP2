<form id="frmPassword" onsubmit="return cambio_password()">
    <div class="modal fade" id="PasswProfile" tabindex="-1" aria-labelledby="PasswProfileCatLabel" aria-hidden="true">
        <div class="modal-dialog">
            <div class="modal-content">
                <div class="modal-header bg-primary text-white">
                    <h5>Escriba su nueva clave {{ Auth::user()->name }}</h5>
                </div>
                <div class="modal-body">
                    <div class="mt-2 mb-2">
                        <div class="input-group mb-3">
                            <input type="text" hidden id="id_user" name="id_user" value="{{ Auth::user()->id }}">
                            <input type="text" class="form-control" id="password" name="password" value="" style="text-align: center" required>
                            <button class="btn btn-outline-success"><i class="ri ri-save-line"></i> Actualizar</button>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</form>

    <!-- Modal para mostrar Usuario -->
    <div class="modal fade" id="MdShow{{ Auth::user()->id }}" tabindex="-1" aria-labelledby="ShowLabel" aria-hidden="true">
        <div class="modal-dialog modal-lg">
            <div class="modal-content">
                <div class="modal-header bg-primary text-white">
                    <h5>Información del usuario: {{ Auth::user()->name }}</h5>
                </div>
                    <div class="modal-body">

                        <div class="row">
                            <div class="col-md-4">

                                <center>

                                    @if (Auth::user()->getRoleNames()->first() == "ADMINISTRADOR")
                                        <img src="{{ asset('assets/img/user.png') }}" id="preview" style="max-width: 300px; margin-top:20px;" alt="">
                                    @elseif (Auth::user()->getRoleNames()->first() == "OPERADOR")
                                        <img src="{{ asset('assets/img/user3.png') }}" id="preview" style="max-width: 300px; margin-top:20px;" alt="">
                                    @else
                                        <img src="{{ asset('assets/img/user2.png') }}" id="preview" style="max-width: 300px; margin-top:20px;" alt="">
                                    @endif

                                </center>

                            </div>
                            <div class="col-md-8">
                                <div class="row">
                                    <div class="col-md-6">
                                        <div class="form-group">
                                            <label for="ci">Carnet de Identidad:</label>
                                            <input type="text" class="form-control"
                                            value="{{ Auth::user()->ci }}" readonly disabled>
                                        </div>
                                    </div>

                                    <div class="col-md-6">
                                        <div class="form-group mb-2">
                                            <label for="name">Nombre del Usuario:</label>
                                            <input type="text" class="form-control form-control-border"
                                            value="{{ Auth::user()->name }}" readonly disabled>
                                        </div>
                                    </div>
                                </div>
                                <div class="row">
                                    <div class="col-md-6">
                                        <div class="form-group mb-2">
                                            <label for="empresa">Empresa a que pertenece:</label>
                                            <input type="text" class="form-control"
                                            value="{{ Auth::user()->empresa->nombre }}" readonly disabled>
                                        </div>
                                    </div>
                                    <div class="col-md-6">
                                        <div class="form-group mb-2">
                                            <label for="Local">Local donde Trabaja:</label>
                                            <input type="text" class="form-control"
                                            value="{{ Auth::user()->local->nombre }}" readonly disabled>
                                        </div>
                                    </div>
                                </div>
                                <div class="row">
                                    <div class="col-md-6">
                                        <div class="form-group">
                                            <label for="email">Correo Electrónico:</label>
                                            <input type="email" class="form-control"
                                            value="{{ Auth::user()->email }}" readonly disabled>
                                        </div>
                                    </div>
                                    <div class="col-md-6">
                                        <div class="form-group">
                                            <label for="text">Rol en el Sistema:</label>
                                            <input type="text" class="form-control"
                                            value="{{ Auth::user()->getRoleNames()->first() }}" readonly disabled>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>

                    </div>
            </div>
        </div>
    </div>

    <div class="modal fade" id="MdAbout" tabindex="-1" aria-labelledby="MdAboutLabel" aria-hidden="true">
        <div class="modal-dialog modal-xl">
            <div class="modal-content">
                <div class="modal-header bg-primary text-white">
                    <h5><i class="bi bi-question-circle"></i> Acerca de la Aplicación</h5>
                </div>
                  <div class="modal-body">

                            <ul class="nav nav-tabs nav-tabs-bordered d-flex" id="borderedTabJustified" role="tablist">
                                <li class="nav-item flex-fill" role="presentation">
                                    <button class="nav-link w-100 active" id="home-tab" data-bs-toggle="tab" data-bs-target="#bordered-justified-home" type="button" role="tab" aria-controls="home" aria-selected="true"><i class="bi bi-clock-history"></i> Un poco de Historia</button>
                                </li>
                                <li class="nav-item flex-fill" role="presentation">
                                    <button class="nav-link w-100" id="profile-tab" data-bs-toggle="tab" data-bs-target="#bordered-justified-profile" type="button" role="tab" aria-controls="profile" aria-selected="false"><i class="bi bi-code-slash"></i> ¿ Porque Laravel ?</button>
                                </li>
                                <li class="nav-item flex-fill" role="presentation">
                                    <button class="nav-link w-100" id="contact-tab" data-bs-toggle="tab" data-bs-target="#bordered-justified-contact" type="button" role="tab" aria-controls="contact" aria-selected="false"><i class="bi bi-person-bounding-box"></i> Sobre el Autor</button>
                                </li>
                            </ul>
                            <div class="tab-content pt-2" id="borderedTabJustifiedContent">
                                <div class="tab-pane fade show active" id="bordered-justified-home" role="tabpanel" aria-labelledby="home-tab">
                                    <div class="row">
                                        <div class="col-md-6">
                                            <center>
                                                <img src="{{ asset('assets/img/grupo.bmp') }}" class="product-image mt-2" style="width: 90%; height: auto;">
                                            </center>
                                        </div>
                                        <div class="col-md-6">
                                            <p>
                                            A raíz de la Creación de Centros de Impresión pertenecientes al GECC como una alernativa para generar ingresos,
                                            la Dirección de Comunicaciones y Redes de la Empresa de Correos Artemisa se dió a la tarea de buscar una vía factible
                                            para  monitorear, controlar y auditar las actividades en dichos locales.
                                            </p>
                                            <p>
                                            Se hizo una Investigación sobre los Softwares de Código Abierto existentes que cumplieran dicho requisito
                                            y al final se llegó a la conclusión de que era más factible crearlo desde cero ajustandolo a las actividades afines
                                            a estos centros.
                                            </p>
                                            <p>
                                                Fue entónces que, debido a la necesidad, se emprendió un largo y bello camino de investigación, aprendizaje, domínio y desempeño de uno de los mejores Frameworks
                                                de desarrollo WEB que exísten en la actualidad. Después de varios Video-Tutoriales sobre sistemas TPV, manejo de Inventarios y hasta E-Comerce se fortaleció este proyecto.
                                            </p>
                                        </div>
                                    </div>

                                </div>
                                <div class="tab-pane fade" id="bordered-justified-profile" role="tabpanel" aria-labelledby="profile-tab">
                                    <div class="row">
                                        <div class="col-md-6">
                                            <center>
                                                <img src="{{ asset('assets/img/laravel.png') }}" class="product-image mt-2" style="width: 90%; height: auto;">
                                            </center>
                                        </div>
                                        <div class="col-md-6">
                                            <p>
                                                Laravel es un framework de PHP que proporciona una estructura elegante y expresiva para desarrollar aplicaciones web.
                                                Con un enfoque en la simplicidad y la elegancia, Laravel permite a los desarrolladores construir aplicaciones robustas
                                                y escalables de manera rápida y eficiente.
                                            </p>
                                            <p>
                                                Esta aplicación hace uso de la Plantilla NiceAdmin con Boostrap 5, la cual trae implicita los estilos y eleméntos que enriquecen la visión de sus páginas.
                                                Además se instalaron otras librerías como Laravel Spatie Permission (Roles y Permisos), Laravel Spanish (Traducción de la Interfáz), SweetAlert2 (Alertas Visuales) y muchas más.
                                            </p>
                                            <p>
                                                La aplicación se encuentra en GitHub y está abierta a transformaciones y expansiones a raíz de las ideas que puedan surgir.
                                            </p>
                                        </div>
                                    </div>
                                </div>
                                <div class="tab-pane fade" id="bordered-justified-contact" role="tabpanel" aria-labelledby="contact-tab">
                                    <div class="row">
                                        <div class="col-md-4">
                                            <center>
                                            <img src="{{ asset('assets/img/yop.png') }}" class="rounded-circle shadow-lg mt-2" style="width: 50%; height: auto;">
                                            </center>
                                        </div>
                                        <div class="col-md-8">
                                            <br>
                                            <br>
                                            <h2>Carlos Moreno Collado</h2>
                                            <h4>Especialísta en Sístemas Empresa de Correos Artemisa</h4>
                                            <p><i class="ri ri-mail-open-line"></i> carlos.mc@art.correos.cu, cmc690915@gmail.com <i class="ri ri-phone-line"></i> 59316071 </p>

                                        </div>
                                    </div>
                                </div>
                            </div>


                  </div>
            </div>
        </div>
    </div>


