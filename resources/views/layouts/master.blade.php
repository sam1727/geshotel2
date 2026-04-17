@php
    $role_id = session('role_id');
@endphp


<!DOCTYPE html>
<html lang="fr">
<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title>Gestion des hotels</title>

  <link rel="stylesheet" href="https://fonts.googleapis.com/css?family=Source+Sans+Pro:300,400,400i,700&display=fallback">
  <link rel="stylesheet" href="../../../plugins/fontawesome-free/css/all.min.css">
  <link rel="stylesheet" href="https://code.ionicframework.com/ionicons/2.0.1/css/ionicons.min.css">
  <link rel="stylesheet" href="../../../plugins/tempusdominus-bootstrap-4/css/tempusdominus-bootstrap-4.min.css">
  <link rel="stylesheet" href="../../../plugins/icheck-bootstrap/icheck-bootstrap.min.css">
  <link rel="stylesheet" href="../../../plugins/jqvmap/jqvmap.min.css">
  <link rel="stylesheet" href="../../../dist/css/adminlte.min.css">
  <link rel="stylesheet" href="../../../plugins/overlayScrollbars/css/OverlayScrollbars.min.css">
  <link rel="stylesheet" href="../../../plugins/daterangepicker/daterangepicker.css">
  <link rel="stylesheet" href="../../../plugins/summernote/summernote-bs4.min.css">
  <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css" rel="stylesheet">

  <!-- Bootstrap CSS -->
  <link rel="stylesheet" href="https://stackpath.bootstrapcdn.com/bootstrap/4.5.2/css/bootstrap.min.css">




  <style>
    body {
      background-color: #f4f6f9;
      font-family: 'Source Sans Pro', sans-serif;
    }
    .main-header.navbar {
      background: linear-gradient(to right, #0f2027, #203a43, #2c5364);
      color: white;
    }
    .main-header .nav-link,
    .main-header .nav-link i {
      color: #ffffff !important;
    }
    .main-sidebar {
      background-color: #1e1e2f;
    }
    .brand-link {
      background-color: #111827;
      color: #ffffff !important;
      text-align: center;
    }
    .nav-sidebar>.nav-item>.nav-link.active {
      background-color: #4f46e5;
      color: #fff;
    }
    .nav-sidebar .nav-link {
      color: #cbd5e0;
    }
    .nav-sidebar .nav-link:hover {
      background-color: #374151;
      color: #ffffff;
    }
    .content-wrapper {
      background: #ffffff;
      padding: 20px;
      border-radius: 8px;
    }
    .main-footer {
      background-color: #1e293b;
      color: #ffffff;
      padding: 10px 0;
    }
    .nav-icon {
      color: #60a5fa;
    }
    .nav-treeview .nav-link.active {
      background-color: #6366f1;
      color: white;
    }
    .nav-treeview .nav-link:hover {
      background-color: #4f46e5;
      color: white;
    }
  </style>
</head>
<body class="hold-transition sidebar-mini layout-fixed">
<div class="wrapper">

  <!-- Preloader -->
  <div class="preloader flex-column justify-content-center align-items-center">
    <img class="animation__shake" src="../../../dist/img/AdminLTELogo.png" alt="AdminLTELogo" height="60" width="60">
  </div>

  <!-- Navbar -->
  <nav class="main-header navbar navbar-expand navbar-white navbar-light">
    <ul class="navbar-nav">
      <li class="nav-item">
        <a class="nav-link" data-widget="pushmenu" href="#" role="button"><i class="fas fa-bars"></i></a>
      </li>
    </ul>

    <ul class="navbar-nav ml-auto">
      <li class="nav-item">
        <a class="nav-link" data-widget="fullscreen" href="#" role="button">
          <i class="fas fa-expand-arrows-alt"></i>
        </a>
      </li>
      <li class="nav-item">
        <form id="logout-form" action="{{ route('logout') }}" method="POST" style="display: none;">
          @csrf
        </form>
        <a class="nav-link" href="{{ route('logout') }}"
           onclick="event.preventDefault(); document.getElementById('logout-form').submit();">
          <i class="fas fa-sign-out-alt"></i> Déconnexion
        </a>
      </li>
    </ul>
  </nav>
  <!-- /.navbar -->

  <!-- Sidebar -->
  <aside class="main-sidebar sidebar-dark-primary elevation-4">
    <a href="#" class="brand-link">
      <span class="brand-text font-weight-light text-center">Gestion de Hotel</span>
    </a>

    <div class="sidebar">
      <nav class="mt-2">
        <ul class="nav nav-pills nav-sidebar flex-column" data-widget="treeview" role="menu" data-accordion="false">
          
          {{-- Roles (Seulement Super Admin) --}}
          @if ($role_id == 1)
          <li class="nav-item menu-open">
            <a href="#" class="nav-link active">
              <i class="nav-icon fas fa-user-shield"></i>
              <p>
                Roles 
                <i class="right fas fa-angle-left"></i>
              </p>
            </a>
            <ul class="nav nav-treeview">
              <li class="nav-item">
                <a href="{{ route('role.list') }}" class="nav-link active">
                  <i class="far fas fa-user-shield nav-icon"></i>
                  <p>Listes des roles</p>
                </a>
              </li>
            </ul>
          </li>
          @endif

          {{-- Utilisateurs (Super Admin et Admin) --}}
          @if ($role_id == 1 || $role_id == 2)
          <li class="nav-item">
            <a href="#" class="nav-link">
              <i class="nav-icon fas fa-users"></i>
              <p>
                Utilisateurs 
                <i class="fas fa-angle-left right"></i>
              </p>
            </a>
            <ul class="nav nav-treeview">
              <li class="nav-item">
                <a href="{{ route('user.list') }}" class="nav-link">
                  <i class="fas fa-user nav-icon"></i>
                  <p>Listes des utilisateurs</p>
                </a>
              </li>
            </ul>
          </li>
          @endif

          {{-- Chambres --}}
          <li class="nav-item">
            <a href="#" class="nav-link">
              <i class="nav-icon fas fa-hotel"></i>
              <p>
                Chambres
                <i class="fas fa-angle-left right"></i>
              </p>
            </a>
            <ul class="nav nav-treeview">
              <li class="nav-item">
                <a href="{{ route('rooms.listrooms') }}" class="nav-link">
                  <i class="fas fa-bed nav-icon"></i>
                  <p>Listes des chambres</p>
                </a>
              </li>
            </ul>
          </li>

          {{-- Clients --}}
          <li class="nav-item">
            <a href="#" class="nav-link">
              <i class="nav-icon fas fa-user-friends"></i>
              <p>
                Clients
                <i class="fas fa-angle-left right"></i>
              </p>
            </a>
            <ul class="nav nav-treeview">
              <li class="nav-item">
                <a href="{{ route('clients.list') }}" class="nav-link">
                  <i class="fas fa-user-friends nav-icon"></i>
                  <p>Listes des clients</p>
                </a>
              </li>
            </ul>
          </li>

          {{-- Reservations --}}
          <li class="nav-item">
            <a href="#" class="nav-link">
              <i class="nav-icon fas fa-calendar-check"></i>
              <p>
                Réservations
                <i class="fas fa-angle-left right"></i>
              </p>
            </a>
            <ul class="nav nav-treeview">
              <li class="nav-item">
                <a href="{{ route('reservations.list') }}" class="nav-link">
                  <i class="fas fa-calendar-check nav-icon"></i>
                  <p>Listes des réservations</p>
                </a>
              </li>
            </ul>
          </li>

          {{-- Paiements --}}
          <li class="nav-item">
            <a href="#" class="nav-link">
              <i class="nav-icon fas fa-money-check-alt"></i>
              <p>
                Paiements
                <i class="fas fa-angle-left right"></i>
              </p>
            </a>
            <ul class="nav nav-treeview">
              <li class="nav-item">
                <a href="{{ route('paiements.list') }}" class="nav-link">
                  <i class="fas fa-money-check-alt nav-icon"></i>
                  <p>Listes des paiements</p>
                </a>
              </li>
            </ul>
          </li>

        </ul>
      </nav>
    </div>
  </aside>
  <!-- /.sidebar -->

  <div class="content-wrapper">
    <div class="content-header">
      <div class="container-fluid">
        <div class="row mb-2">
          <div class="col-sm-6">
            <h1 class="m-0"></h1>
          </div>
        </div>
      </div>
    </div>

    <section class="content">
      @yield('content')
    </section>
  </div>

  <footer class="main-footer text-sm text-center">
    <strong>Copyright &copy; 2024-2025</strong>
    Tous droits réservés.
  </footer>

  <aside class="control-sidebar control-sidebar-dark"></aside>
</div>

<script src="../../../plugins/jquery/jquery.min.js"></script>
<script src="../../../plugins/jquery-ui/jquery-ui.min.js"></script>
<script> $.widget.bridge('uibutton', $.ui.button) </script>
<script src="../../../plugins/bootstrap/js/bootstrap.bundle.min.js"></script>
<script src="../../../plugins/chart.js/Chart.min.js"></script>
<script src="../../../plugins/sparklines/sparkline.js"></script>
<script src="../../../plugins/jqvmap/jquery.vmap.min.js"></script>
<script src="../../../plugins/jqvmap/maps/jquery.vmap.usa.js"></script>
<script src="../../../plugins/jquery-knob/jquery.knob.min.js"></script>
<script src="../../../plugins/moment/moment.min.js"></script>
<script src="../../../plugins/daterangepicker/daterangepicker.js"></script>
<script src="../../../plugins/tempusdominus-bootstrap-4/js/tempusdominus-bootstrap-4.min.js"></script>
<script src="../../../plugins/summernote/summernote-bs4.min.js"></script>
<script src="../../../plugins/overlayScrollbars/js/jquery.overlayScrollbars.min.js"></script>
<script src="../../../dist/js/adminlte.js"></script>
<!-- Bootstrap JS and dependencies -->
<script src="https://code.jquery.com/jquery-3.5.1.slim.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/@popperjs/core@2.5.4/dist/umd/popper.min.js"></script>
<script src="https://stackpath.bootstrapcdn.com/bootstrap/4.5.2/js/bootstrap.min.js"></script>

</body>
</html>
