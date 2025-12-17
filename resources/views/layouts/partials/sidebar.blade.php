<div id="layoutSidenav_nav">
    <nav class="sb-sidenav accordion sb-sidenav-dark" id="sidenavAccordion">
        <div class="sb-sidenav-menu">
            <div class="nav">
                <a class="nav-link {{ request()->is("home") || request()->is("home/*") ? "active" : ""}}" href="{{ route('home') }}">
                    <div class="sb-nav-link-icon"><i class="bi bi-house"></i></div>
                        Inicio
                </a>

                @can('CONFIGURACION - DATOS EMPRESA')
                    <a class="nav-link {{ request()->is("empresa") || request()->is("empresa/*") ? "active" : ""}}" href="{{ route('empresa.index') }}">
                        <div class="sb-nav-link-icon"><i class="ri ri-building-2-line"></i></div>
                        Empresa
                    </a>
                @endcan

                @can('CONFIGURACION - LOCALES')
                    <a class="nav-link {{ request()->is("locales") || request()->is("locales/*") ? "active" : ""}}" href="{{ route('locales.index') }}">
                        <div class="sb-nav-link-icon"><i class="ri ri-building-line"></i></div>
                        Locales
                    </a>
                @endcan

                @can('CONFIGURACION - PERMISOS')
                    <a class="nav-link {{ request()->is("permisos") || request()->is("permisos/*") ? "active" : ""}}" href="{{ route('permisos.index') }}">
                        <div class="sb-nav-link-icon"><i class="ri ri-shield-user-line"></i></div>
                        Permisos
                    </a>
                @endcan

                @can('CONFIGURACION - ROLES')
                    <a class="nav-link {{ request()->is("roles") || request()->is("roles/*") ? "active" : ""}}" href="{{ route('roles.index') }}">
                        <div class="sb-nav-link-icon"><i class="ri ri-shield-star-line"></i></div>
                        Roles de Usuarios
                    </a>
                @endcan

                @can('CONFIGURACION - USUARIOS')
                    <a class="nav-link {{ request()->is("usuarios") || request()->is("usuarios/*") ? "active" : ""}}" href="{{ route('usuarios.index') }}">
                        <div class="sb-nav-link-icon"><i class="bi bi-people"></i></div>
                        Usuarios
                    </a>
                @endcan

                @can('CONFIGURACION - MANTENIMIENTO')
                    <a class="nav-link {{ request()->is("sistema") || request()->is("sistema/*") ? "active" : ""}}" href="{{ route('sistema.mantenimiento') }}">
                        <div class="sb-nav-link-icon"><i class="bi bi-wrench"></i></div>
                        Mantenimiento
                    </a>
                @endcan

                @can('PRODUCTOS - CLASIFICADORES')
                    <a class="nav-link {{ request()->is("clasificadores") || request()->is("clasificadores/*") ? "active" : ""}}" href="{{ route('clasificadores.index') }}">
                        <div class="sb-nav-link-icon"><i class="ri ri-chat-check-line"></i></div>
                        Clasificadores
                    </a>
                @endcan

                @can('PRODUCTOS - MOSTRAR DATOS')
                    <a class="nav-link {{ request()->is("productos") || request()->is("productos/*") ? "active" : ""}}" href="{{ route('productos.index') }}">
                        <div class="sb-nav-link-icon"><i class="bi bi-box-seam"></i></div>
                        Productos
                    </a>
                @endcan

                @can('PERSONAS - MOSTRAR DATOS')
                    <a class="nav-link {{ request()->is("personas") || request()->is("personas/*") ? "active" : ""}}" href="{{ route('personas.index') }}">
                        <div class="sb-nav-link-icon"><i class="bi bi-people-fill"></i></div>
                            Clientes y Proveedores
                    </a>
                @endcan

                @can('COMPRAS - MOSTRAR DATOS')
                    <a class="nav-link {{ request()->is("compras") || request()->is("compras/*") ? "active" : ""}}" href="{{ route('compras.index') }}">
                        <div class="sb-nav-link-icon"><i class="bi bi-cart3"></i></div>
                            Compras
                    </a>
                @endcan

                @can('INVENTARIOS - DATOS GENERALES')
                    <a class="nav-link {{ request()->is("inventarios") || request()->is("inventarios/*") ? "active" : ""}}" href="{{ route('inventarios.index') }}">
                        <div class="sb-nav-link-icon"><i class="bi bi-arrow-right-square"></i></div>
                            Asignaciones
                    </a>
                @endcan

                @can('INVENTARIOS - DATOS EN LOCALES')
                    <a class="nav-link {{ request()->is("inventarios") || request()->is("inventarios/*") ? "active" : ""}}" href="{{ route('locales.inventarios') }}">
                        <div class="sb-nav-link-icon"><i class="bi bi-list-check"></i></div>
                            Inventario
                    </a>
                @endcan

                @can('VENTAS - MOSTRAR DATOS')
                    <a class="nav-link {{ request()->is("ventas") || request()->is("ventas/*") ? "active" : ""}}" href="{{ route('ventas.index') }}">
                        <div class="sb-nav-link-icon"><i class="bi bi-cash-coin"></i></div>
                            Ventas
                    </a>
                @endcan

                @can('OPERACIONES - MOSTRAR TARIFAS')
                    <a class="nav-link {{ request()->is("tarifas") || request()->is("tarifas/*") ? "active" : ""}}" href="{{ route('tarifas.index') }}">
                        <div class="sb-nav-link-icon"><i class="bi bi-bookmark-star"></i></div>
                            Tarifas
                    </a>
                @endcan

                @can('OPERACIONES - MOSTRAR DATOS')
                    <a class="nav-link {{ request()->is("operaciones") || request()->is("operaciones/*") ? "active" : ""}}" href="{{ route('operaciones.index') }}">
                        <div class="sb-nav-link-icon"><i class="bi bi-printer"></i></div>
                            Impresiones
                    </a>
                @endcan

                @can('CAJAS - MOSTRAR DATOS')
                    <a class="nav-link {{ request()->is("arqueos") || request()->is("arqueos/*") ? "active" : ""}}" href="{{ route('arqueos.index') }}">
                        <div class="sb-nav-link-icon"><i class="ri ri-money-dollar-circle-fill"></i></div>
                            Arqueo de Caja
                    </a>
                @endcan

                @can('ESTADISTICAS - DATOS EN LOCALES')
                    <a class="nav-link {{ request()->is("historicos") || request()->is("historicos/*") ? "active" : ""}}" href="{{ route('registros.centros') }}">
                        <div class="sb-nav-link-icon"><i class="bi bi-bar-chart-line"></i></div>
                            Estadísticas
                    </a>
                @endcan

                @can('ESTADISTICAS - DATOS GENERALES')
                    <a class="nav-link {{ request()->is("historicos") || request()->is("historicos/*") ? "active" : ""}}" href="{{ route('historicos.index') }}">
                        <div class="sb-nav-link-icon"><i class="bi bi-hourglass"></i></div>
                        Historicos
                    </a>
                @endcan

                @can('ESTADISTICAS - LOGS DE USUARIOS')
                    <a class="nav-link {{ request()->is("logs") || request()->is("logss/*") ? "active" : ""}}" href="{{ route('logs.index') }}">
                        <div class="sb-nav-link-icon"><i class="ri ri-user-settings-line"></i></div>
                        Logs de Usuarios
                    </a>
                @endcan

                <a class="nav-link" href="" data-bs-toggle="modal" data-bs-target="#MdAbout">
                    <div class="sb-nav-link-icon"><i class="bi bi-question-circle"></i></div>
                    Acerca de ...
                </a>

            </div>
        </div>
    </nav>
</div>
