<!doctype html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge" />
    <meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no" />
    <meta name="description" content="Sistema de Control a Centros de Impresion" />
    <meta name="author" content="Carlos Moreno Collado" />

    <title>SCCIMP @yield('title')</title>

    <!-- Favicons -->
    <link href="{{ asset ('assets/img/favicon.png') }}" rel="icon">

    <!-- Vendor CSS Files -->
    <link href="{{ asset ('assets/vendor/bootstrap/css/bootstrap.min.css') }}" rel="stylesheet">
    <link href="{{ asset ('assets/vendor/bootstrap-icons/bootstrap-icons.css') }}" rel="stylesheet">
    <link href="{{ asset ('assets/vendor/boxicons/css/boxicons.min.css') }}" rel="stylesheet">
    <link href="{{ asset ('assets/vendor/quill/quill.snow.css') }}" rel="stylesheet">
    <link href="{{ asset ('assets/vendor/quill/quill.bubble.css') }}" rel="stylesheet">
    <link href="{{ asset ('assets/vendor/remixicon/remixicon.css') }}" rel="stylesheet">
    <link href="{{ asset ('assets/vendor/simple-datatables/style.css') }}" rel="stylesheet">

    <!-- SweetAlert2 -->
    <link rel="stylesheet" href="{{ asset('plugins/sweetalert2-theme-bootstrap-4/bootstrap-4.min.css')}}">
    <!-- Toastr -->
    <link rel="stylesheet" href="{{ asset('plugins/toastr/toastr.min.css') }}">

    <!-- Template Main CSS File -->
    <link href="{{ asset('css/styles.css') }}" rel="stylesheet" />

    @stack('styles')

</head>

<body class="sb-nav-fixed">

    <nav class="sb-topnav navbar navbar-expand navbar-dark bg-dark">
        <!-- Navbar Brand-->
        <img src="{{ asset ('assets/img/logo.png') }}" alt="Perfil" class="navbar-img rounded-circle ml-2" style="width: 40px; margin-left: 20px">
        <a class="navbar-brand ps-3" style="" href="{{ url('/home') }}">SC-CIMP2</a>
        <!-- Sidebar Toggle-->
        <button class="btn btn-link btn-sm order-1 order-lg-0 me-4 me-lg-0" id="sidebarToggle" href="#!"><i class="bi bi-list"></i></button>
        <!-- Navbar Search-->
        <form class="d-none d-md-inline-block form-inline ms-auto me-0 me-md-3 my-2 my-md-0">
            <div class="input-group"></div>
        </form>
        <!-- Navbar-->
        <ul class="navbar-nav ms-auto ms-md-0 me-3 me-lg-4 shadow-lg">
            <li class="nav-item dropdown">
                <a class="nav-link dropdown-toggle" id="navbarDropdown" href="#" role="button" data-bs-toggle="dropdown" aria-expanded="false"><i class="bi bi-person-circle"></i> {{Auth()->user()->name}}</a>
                <ul class="dropdown-menu dropdown-menu-end" aria-labelledby="navbarDropdown">
                    <li><a class="dropdown-item" href="#!" data-bs-toggle="modal" data-bs-target="#MdShow{{ Auth()->user()->id }}"><i class="ri ri-user-settings-line"></i> Mi Cuenta</a></li>
                    <li><a class="dropdown-item" href="#!" data-bs-toggle="modal" data-bs-target="#PasswProfile" ><i class="bi bi-shield-lock mr-2"></i> Cambiar Contraseña</a></li>
                    <li><a class="dropdown-item" href="{{ route('logs.usuarios') }}"><i class="ri ri-list-unordered"></i> Regístro Personal</a></li>
                    <li><a class="dropdown-item bg-danger text-white" href="{{ route('logout') }}"><i class="ri ri-logout-circle-r-line"></i> Cerrar Sesión</a></li>
                </ul>
            </li>
        </ul>
    </nav>

    <div id="layoutSidenav">

        @include('layouts.partials.sidebar')

            <div id="layoutSidenav_content">
                <main>
                    @yield('contenido')
                </main>

<!--                @include('layouts.partials.footer') -->

            </div>
    </div>

    @include('modulos.perfiles.detalles')

    <script src="{{ asset('js/scripts.js') }}"></script>

    <!-- Vendor JS Files -->
    <script src="{{ asset ('assets/vendor/apexcharts/apexcharts.min.js') }}"></script>
    <script src="{{ asset ('assets/vendor/bootstrap/js/bootstrap.bundle.min.js') }}"></script>
    <script src="{{ asset ('assets/vendor/chart.js/chart.umd.js') }}"></script>
    <script src="{{ asset ('assets/vendor/echarts/echarts.min.js') }}"></script>
    <script src="{{ asset ('assets/vendor/quill/quill.js') }}"></script>
    <script src="{{ asset ('assets/vendor/simple-datatables/simple-datatables.js') }}"></script>
    <script src="{{ asset ('assets/vendor/tinymce/tinymce.min.js') }}"></script>
    <script src="{{ asset ('assets/vendor/php-email-form/validate.js') }}"></script>

    <!-- SweetAlert2 -->
    <script src="{{ asset('plugins/sweetalert2/sweetalert2.min.js')}}"></script>
        <!-- Toastr -->
    <script src="{{ asset('plugins/toastr/toastr.min.js') }}"></script>

    <!-- jQuery -->
    <script src="{{ asset('plugins/jquery/jquery.min.js')}}"></script>
    <script src="{{ asset('plugins/jquery-ui/jquery-ui.min.js')}}"></script>
    <script src="{{ asset('plugins/jquery-knob/jquery.knob.min.js')}}"></script>

<!--    <script src="{{ asset('plugins/select2/dist/js/select2.full.min.js') }}"></script>
    <script src="{{ asset('plugins/select2/dist/js/select2.min.js') }}"></script>
    <script src="{{ asset('js/select2.init.js') }}"></script></body> -->


    <script>
    @if(session('success'))

      Swal.fire({
        text: '{{session('success')}}',
        icon: 'success',
        showConfirmButton: false,
        timer: 3000
      });

    @endif

    @if(session('error'))

      Swal.fire({
        title: 'Error',
        text: '{{session('error')}}',
        icon: 'warning',
        showConfirmButton: true,
      });

    @endif
  </script>

    @if ($errors->any())
    @php
    $listErrors = '<ul style="text-align: left;">';
    foreach ($errors->all() as $error) {
        // Asegurar que los errores no rompan el HTML con caracteres especiales
        $listErrors .= '<li>' . htmlspecialchars($error, ENT_QUOTES, 'UTF-8') . '</li>';
    }
    $listErrors .= '</ul>';
    @endphp
    <script>
        Swal.fire({
        icon: 'warning',
        title: 'Errores en la Validación',
        html: {!! json_encode($listErrors) !!},
        });
    </script>
    @endif

    <script>
    function cambio_password(){
        let id = $('#id_user ').val();
        let password = $('#password ').val();

        $.ajax({
        type: "GET",
        url: "perfiles/password/" + id + "/" + password,
        success :function (respuesta) {
            if(respuesta == 1){
                    Swal.fire({
                    text: 'Clave Cambiada Exitosamente!!!',
                    icon: 'success',
                    showConfirmButton: false,
                    timer: 1500
                });
            $('#frmPassword')[0].reset();
            $('#PasswProfile').modal('hide');
            location.reload();
            }
        }
        });

        return false;
    }
    </script>


   @stack('scripts')

</body>
</html>
