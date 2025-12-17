<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">

<head>
  <meta charset="utf-8">
  <meta content="width=device-width, initial-scale=1.0" name="viewport">

  <title>SCCIMP / Login</title>
  <meta content="" name="description">
  <meta content="" name="keywords">

  <!-- Favicons -->
  <link href="{{ asset ('assets/img/favicon.png') }}" rel="icon">
  <link href="{{ asset ('assets/img/apple-touch-icon.png') }}" rel="apple-touch-icon">

  <!-- Google Fonts -->
  <link href="https://fonts.gstatic.com" rel="preconnect">
  <link href="https://fonts.googleapis.com/css?family=Open+Sans:300,300i,400,400i,600,600i,700,700i|Nunito:300,300i,400,400i,600,600i,700,700i|Poppins:300,300i,400,400i,500,500i,600,600i,700,700i" rel="stylesheet">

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
  <link href="assets/css/style.css" rel="stylesheet">

  <!-- =======================================================
  * Template Name: NiceAdmin
  * Template URL: https://bootstrapmade.com/nice-admin-bootstrap-admin-html-template/
  * Updated: Apr 20 2024 with Bootstrap v5.3.3
  * Author: BootstrapMade.com
  * License: https://bootstrapmade.com/license/
  ======================================================== -->
</head>

<body>

  <main>

    <div class="container">

      <section class="section register min-vh-100 d-flex flex-column align-items-center justify-content-center py-4">
        <div class="container ">
        <div class="row justify-content-center">
            <div class="col-lg-4 col-md-6 d-flex flex-column align-items-center justify-content-center">

                <div class="card shadow-lg">
                    <img src="{{ asset('assets/img/banner2.png')}}" alt="Logo" style="width: 450px;">
                    <div class="card-header text-center">
                        <h5 class="card-title text-center pb-0 fs-4">Sistema de Control a Centros de Impresion</h5>
                        <p class="text-center small">Ponga sus credenciales por favor</p>
                    </div>

                    <div class="card-body">
                        <form method="POST" action="{{ route('login') }}">
                            @csrf

                            <div class="row">
                            <div class="col-12">
                                <div class="input-group has-validation">
                                    <span class="input-group-text" id="inputGroupPrepend">@</span>
                                    <input id="email" type="email" class="form-control @error('email') is-invalid @enderror" name="email"
                                    value="{{ old('email') }}" required autocomplete="email" autofocus placeholder="Correo Electronico">
                                    <div class="invalid-feedback">Ingrese su correo por favor.</div>
                                </div>
                            </div>
                            </div>

                            <div class="row mt-2">
                            <div class="col-12">
                                <div class="input-group has-validation">
                                    <span class="input-group-text" id="inputGroupPrepend"><i class="bi bi-shield-check"></i></span>
                                    <input id="password" type="password" class="form-control @error('password') is-invalid @enderror"
                                    name="password" required autocomplete="current-password" placeholder="Contraseña">
                                    <div class="invalid-feedback">Ingrese su clave por favor</div>
                                </div>
                            </div>
                            </div>

                            <div class="row mt-4">
                                <div class="col-md-12">
                                    <button class="btn btn-primary w-100" type="submit">Iniciar Sesión <i class="bi bi-arrow-right-circle"></i></button>
                                </div>
                            </div>
                        </form>
                    </div>
                </div>
            </div>
        </div>
        </div>
      </section>

    </div>

  </main><!-- End #main -->

  <a href="#" class="back-to-top d-flex align-items-center justify-content-center"><i class="bi bi-arrow-up-short"></i></a>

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

  <!-- Template Main JS File -->
  <script src="{{ asset ('assets/js/main.js') }}"></script>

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


</body>

</html>
