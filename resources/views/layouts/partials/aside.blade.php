    <ul class="sidebar-nav" id="sidebar-nav">

      <li class="nav-item">
        <a class="nav-link " href="{{ route('home') }}">
          <i class="bi bi-house"></i>
          <span>Inicio</span>
        </a>
      </li><!-- End Dashboard Nav -->

      <li class="nav-item">
        <a class="nav-link collapsed" data-bs-target="#components-nav" data-bs-toggle="collapse" href="#">
          <i class="bi bi-gear"></i><span>Configuraciones</span><i class="bi bi-chevron-down ms-auto"></i>
        </a>
        <ul id="components-nav" class="nav-content collapse " data-bs-parent="#sidebar-nav">
          <li>
            <a href="{{ route('empresa.index') }}">
              <i class="bi bi-circle"></i><span>Empresa</span>
            </a>
          </li>
          <li>
            <a href="{{ route('locales.index') }}">
              <i class="bi bi-circle"></i><span>Locales</span>
            </a>
          </li>
          <li>
            <a href="{{ route('usuarios.index') }}">
              <i class="bi bi-circle"></i><span>Usuarios</span>
            </a>
          </li>
          <li>
            <a href="{{ route('permisos.index') }}">
              <i class="bi bi-circle"></i><span>Permisos de Usuarios</span>
            </a>
          </li>
          <li>
            <a href="{{ route('roles.index') }}">
              <i class="bi bi-circle"></i><span>Roles de Usuarios</span>
            </a>
          </li>
        </ul>
      </li><!-- End Components Nav -->

      <li class="nav-item">
        <a class="nav-link collapsed" href="{{ route('logs.index') }}">
          <i class="ri ri-user-settings-line"></i>
          <span>Logs de Usuarios</span>
        </a>
      </li><!-- End Profile Page Nav -->

    </ul>
