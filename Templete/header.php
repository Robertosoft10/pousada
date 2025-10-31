<?php session_start(); ?>
<!DOCTYPE html>
<html lang="pt-br">
  <head>
    <meta http-equiv="X-UA-Compatible" content="IE=edge" />
    <title>Sistema Pousada</title>
    <meta
      content="width=device-width, initial-scale=1.0, shrink-to-fit=no"
      name="viewport"
    />
    <link
      rel="icon"
      href="../Bootstrap/assets/img/kaiadmin/favicon.ico"
      type="image/x-icon"
    />

    <!-- Fonts and icons -->
    <script src="../Bootstrap/assets/js/plugin/webfont/webfont.min.js"></script>
    <script>
      WebFont.load({
        google: { families: ["Public Sans:300,400,500,600,700"] },
        custom: {
          families: [
            "Font Awesome 5 Solid",
            "Font Awesome 5 Regular",
            "Font Awesome 5 Brands",
            "simple-line-icons",
          ],
          urls: ["../Bootstrap/assets/css/fonts.min.css"],
        },
        active: function () {
          sessionStorage.fonts = true;
        },
      });
    </script>

    <!-- CSS Files -->
    <link rel="stylesheet" href="../Bootstrap/assets/css/bootstrap.min.css" />
    <link rel="stylesheet" href="../Bootstrap/assets/css/plugins.min.css" />
    <link rel="stylesheet" href="../Bootstrap/assets/css/kaiadmin.min.css" />

    <!-- CSS Just for demo purpose, don't include it in your project -->
    <link rel="stylesheet" href="../Bootstrap/assets/css/demo.css" />
       <link rel="stylesheet" href="../Bootstrap/style.css" />
  </head>
  <body>
    <div class="wrapper">
      <!-- Sidebar -->
      <div class="sidebar" data-background-color="dark">
        <div class="sidebar-logo">
          <!-- Logo Header -->
          <div class="logo-header" data-background-color="dark">
            <a href="" class="logo" id="logo-pagina">
              Sistema Pousada
            </a>
            <div class="nav-toggle">
              <button class="btn btn-toggle toggle-sidebar">
                <i class="gg-menu-right"></i>
              </button>
              <button class="btn btn-toggle sidenav-toggler">
                <i class="gg-menu-left"></i>
              </button>
            </div>
            <button class="topbar-toggler more">
              <i class="gg-more-vertical-alt"></i>
            </button>
          </div>
          <!-- End Logo Header -->
        </div>
        <div class="sidebar-wrapper scrollbar scrollbar-inner">
          <div class="sidebar-content">
            <ul class="nav nav-secondary">
              <li class="nav-item active">
                <a href="reservas.php" class="collapsed" aria-expanded="false">
                  <i class="fas fa-tags"></i>
                  <p>Reservas</p>
                </a>
              </li>
               <li class="nav-item active">
                <a href="clientes.php" class="collapsed" aria-expanded="false">
                  <i class="fas fa-users"></i>
                  <p>Clientes</p>
                </a>
              </li>
               <li class="nav-item active">
                <a href="quartos.php" class="collapsed" aria-expanded="false">
                  <i class="fas fa-home"></i>
                  <p>Quartos</p>
                </a>
              </li>
               <li class="nav-item active">
                <a href="usuarios.php" class="collapsed" aria-expanded="false">
                  <i class="fas fa-user"></i>
                  <p>Usuários</p>
                </a>
              </li>
               <li class="nav-item active">
                <a href="../App/backup.php" class="collapsed" aria-expanded="false">
                  <i class="fas fa-database"></i>
                  <p>Backup</p>
                </a>
              </li>
            </ul>
          </div>
        </div>
      </div>
      <!-- End Sidebar -->

      <div class="main-panel">
        <div class="main-header">
          <div class="main-header-logo">
            <!-- Logo Header -->
            <div class="logo-header" data-background-color="dark">
              <a href="" class="logo">
              
              </a>
              <div class="nav-toggle">
                <button class="btn btn-toggle toggle-sidebar">
                  <i class="gg-menu-right"></i>
                </button>
                <button class="btn btn-toggle sidenav-toggler">
                  <i class="gg-menu-left"></i>
                </button>
              </div>
              <button class="topbar-toggler more">
                <i class="gg-more-vertical-alt"></i>
              </button>
            </div>
            <!-- End Logo Header -->
          </div>
          <!-- Navbar Header -->
          <nav
            class="navbar navbar-header navbar-header-transparent navbar-expand-lg border-bottom"
          >
            <div class="container-fluid">
              <nav
                class="navbar navbar-header-left navbar-expand-lg navbar-form nav-search p-0 d-none d-lg-flex"
              >
                <div class="input-group">
                  <div class="input-group-prepend">
                  </div>
                </div>
              </nav>
              <ul class="navbar-nav topbar-nav ms-md-auto align-items-center">
                <li class="nav-item topbar-icon dropdown hidden-caret">
                </li>
                <li class="nav-item topbar-icon dropdown hidden-caret">
                </li>
                <li class="nav-item topbar-icon dropdown hidden-caret">
                  <div class="dropdown-menu quick-actions animated fadeIn">
                    <div class="quick-actions-header">
                    </div>
                    <div class="quick-actions-scroll scrollbar-outer">
                      <div class="quick-actions-items">
                        <div class="row m-0">
                        </div>
                      </div>
                    </div>
                  </div>
                </li>

                <li class="nav-item topbar-user dropdown hidden-caret">
                  <a
                    class="dropdown-toggle profile-pic"
                    data-bs-toggle="dropdown"
                    href=""
                    aria-expanded="false"
                  >
                    <div class="avatar-sm">
                      <?= $_SESSION['nome_usuario'];?>
                    </div>
                    <span class="profile-username">
                    </span>
                  </a>
                </li>
                <li class="nav-item topbar-user dropdown hidden-caret">
                  <a class="dropdown-toggle profile-pic " href="../App/logout.php">
                    <div class="avatar-sm" >
                   <button class="btn btn-danger btn-sm">Sair</button>
                    </div>
                    <span class="profile-username">
                    </span>
                  </a>
                </li>
              </ul>
            </div>
          </nav>
          <!-- End Navbar -->
        </div>
        
                
