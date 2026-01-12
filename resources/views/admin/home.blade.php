<!DOCTYPE html>
<html lang="en">

<head>
  <!-- Required meta tags -->
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no">
  <title>Rapor Siswa</title>
  <!-- plugins:css -->
  <link rel="stylesheet" href={{ asset("vendors/feather/feather.css") }}>
  <link rel="stylesheet" href={{ asset("vendors/mdi/css/materialdesignicons.min.css") }}>
  <link rel="stylesheet" href={{ asset("vendors/ti-icons/css/themify-icons.css") }}>
  <link rel="stylesheet" href={{ asset("vendors/typicons/typicons.css") }}>
  <link rel="stylesheet" href={{ asset("vendors/simple-line-icons/css/simple-line-icons.css") }}>
  <link rel="stylesheet" href={{ asset("vendors/css/vendor.bundle.base.css") }}>
  
  {{-- <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@4.0.0/dist/css/bootstrap.min.css"> --}}
  <!-- endinject -->
  <!-- Plugin css for this page -->
  <link rel="stylesheet" href={{ asset("vendors/datatables.net-bs4/dataTables.bootstrap4.css") }}>
  <link rel="stylesheet" href={{ asset("js/select.dataTables.min.css") }}>
  <!-- End plugin css for this page -->
  <!-- inject:css -->
  <link rel="stylesheet" href={{ asset("css/vertical-layout-light/style.css") }}>
  <!-- endinject -->
  <link rel="shortcut icon" href="{{ asset('images/logo_rasi-removebg.png') }}" />
  {{-- <script src="https://ajax.googleapis.com/ajax/libs/jquery/3.6.0/jquery.min.js"></script> --}}
  <script src="https://code.jquery.com/jquery-3.2.1.slim.min.js" ></script>
  <script src="https://cdn.jsdelivr.net/npm/popper.js@1.12.9/dist/umd/popper.min.js" ></script>
  <script src="https://cdn.jsdelivr.net/npm/bootstrap@4.0.0/dist/js/bootstrap.min.js" ></script>
</head>
<body>
  <div class="container-scroller">
    @include('partials._navbar')
    <!-- partial -->
    <div class="container-fluid page-body-wrapper">
      
      <!-- partial -->
      <!-- partial:partials/_sidebar.html -->
      <nav class="sidebar sidebar-offcanvas" id="sidebar" style="border-right:1px solid rgba(153, 153, 153, .1)">
        <ul class="nav">
          <li class="nav-item">
            <a class="nav-link" href="/home-admin">
              <i class="mdi mdi-grid-large menu-icon"></i>
              <span class="menu-title">Dashboard</span>
            </a>
          </li>
          <li class="nav-item nav-category">Menu</li>
          <li class="nav-item {{ Request::is('home/data-siswa*') ? 'active' : '' }} {{ Request::is('home/tambah-siswa*') ? 'active' : '' }} {{ Request::is('home/edit-siswa*') ? 'active' : '' }}">
            <a class="nav-link" data-bs-toggle="collapse" href="#form-elements" aria-expanded="false" aria-controls="form-elements">
              <i class="menu-icon mdi mdi-card-text-outline"></i>
              <span class="menu-title">Data Siswa</span>
              <i class="menu-arrow"></i>
            </a>
            {{-- <div class="collapse" id="form-elements">
              <a class="nav-link" data-bs-toggle="collapse" href="#kelas-x" aria-expanded="false" aria-controls="kelas-x">
                <i class="menu-icon mdi mdi-card-text-outline"></i>
                <span class="menu-title">Kelas X</span>
                <i class="menu-arrow"></i>
              </a>
            </div>

            <div class="collapse" id="form-elements">
              <a class="nav-link" data-bs-toggle="collapse" href="#kelas-xi" aria-expanded="false" aria-controls="form-element">
                <i class="menu-icon mdi mdi-card-text-outline"></i>
                <span class="menu-title">Kelas XI</span>
                <i class="menu-arrow"></i>
              </a>
            </div> --}}

            <div class="collapse" id="form-elements">
              <a class="nav-link" data-bs-toggle="collapse" href="#kelas-xii" aria-expanded="false" aria-controls="form-element">
                <i class="menu-icon mdi mdi-card-text-outline"></i>
                <span class="menu-title">Kelas XII</span>
                <i class="menu-arrow"></i>
              </a>
            </div>

            {{-- <div class="collapse" id="form-elements">
              <a class="nav-link" data-bs-toggle="collapse" href="#kelas-xiii" aria-expanded="false" aria-controls="form-element">
                <i class="menu-icon mdi mdi-card-text-outline"></i>
                <span class="menu-title">Kelas XIII</span>
                <i class="menu-arrow"></i>
              </a>
            </div> --}}

            @include('partials.kelas-x-data-siswa')
            @include('partials.kelas-xi-data-siswa')
            @include('partials.kelas-xii-data-siswa')
            @include('partials.kelas-xiii-data-siswa')

          </li>

            <li class="nav-item {{ Request::is('home/data-wakel') ? 'active' : '' }} {{ Request::is('home/tambah-wakel') ? 'active' : '' }} {{ Request::is('home/edit-wakel*') ? 'active' : '' }}">
              <a class="nav-link" href="/home/data-wakel">
                <i class="menu-icon mdi mdi-account"></i>
                <span class="menu-title">Data Wali Kelas</span>
              </a>
            </li>
          
            <li class="nav-item {{ Request::is('home/data-guru') ? 'active' : '' }} {{ Request::is('home/tambah-guru') ? 'active' : '' }} {{ Request::is('home/edit-guru*') ? 'active' : '' }}">
              <a class="nav-link" href="/home/data-guru">
                <i class="menu-icon mdi mdi-account-multiple"></i>
                <span class="menu-title">Data Guru</span>
              </a>
            </li>

            <li class="nav-item {{ Request::is('home/data-rapor*') ? 'active' : '' }} {{ Request::is('home/lihat-rapor*') ? 'active' : '' }}">
              <a class="nav-link" data-bs-toggle="collapse" href="#rapor-siswa" aria-expanded="false" aria-controls="form-elements">
                <i class="menu-icon mdi mdi-table"></i>
                <span class="menu-title">Rapor Siswa</span>
                <i class="menu-arrow"></i>
              </a>

              {{-- <div class="collapse" id="rapor-siswa">
                <a class="nav-link" data-bs-toggle="collapse" href="#kelas-x-rapor" aria-expanded="false" aria-controls="kelas-x">
                  <i class="menu-icon mdi mdi-card-text-outline"></i>
                  <span class="menu-title">Kelas X</span>
                  <i class="menu-arrow"></i>
                </a>
              </div>

              <div class="collapse" id="rapor-siswa">
                <a class="nav-link" data-bs-toggle="collapse" href="#kelas-xi-rapor" aria-expanded="false" aria-controls="form-element">
                  <i class="menu-icon mdi mdi-card-text-outline"></i>
                  <span class="menu-title">Kelas XI</span>
                  <i class="menu-arrow"></i>
                </a>
              </div> --}}

              <div class="collapse" id="rapor-siswa">
                <a class="nav-link" data-bs-toggle="collapse" href="#kelas-xii-rapor" aria-expanded="false" aria-controls="form-element">
                  <i class="menu-icon mdi mdi-card-text-outline"></i>
                  <span class="menu-title">Kelas XII</span>
                  <i class="menu-arrow"></i>
                </a>
              </div>

              {{-- <div class="collapse" id="rapor-siswa">
                <a class="nav-link" data-bs-toggle="collapse" href="#kelas-xiii-rapor" aria-expanded="false" aria-controls="form-element">
                  <i class="menu-icon mdi mdi-card-text-outline"></i>
                  <span class="menu-title">Kelas XIII</span>
                  <i class="menu-arrow"></i>
                </a>
              </div> --}}

              @include('partials.kelas-x-rapor-siswa')
              @include('partials.kelas-xi-rapor-siswa')
              @include('partials.kelas-xii-rapor-siswa')
              @include('partials.kelas-xiii-rapor-siswa')

          </li>
        </ul>
      </nav>
      <!-- partial -->
      <div class="main-panel">
        <div class="content-wrapper">
            <div class="col-sm-12">
              <h3 class="mb-3">@yield('judul')</h3>
              @yield('konten')
            </div>
        </div>
        <!-- content-wrapper ends -->
        <!-- partial:partials/_footer.html -->
        @include('partials._footer')
        @include('sweetalert::alert')
        <!-- partial -->
      </div>
      <!-- main-panel ends -->
    </div>
    <!-- page-body-wrapper ends -->
  </div>
  <!-- container-scroller -->

  <!-- plugins:js -->
  <script src="{{ asset('vendors/js/vendor.bundle.base.js') }}"></script>
  <!-- endinject -->
  <!-- Plugin js for this page -->
  <script src="{{ asset('vendors/chart.js/Chart.min.js') }}"></script>
  <script src="{{ asset('vendors/bootstrap-datepicker/bootstrap-datepicker.min.js') }}"></script>
  <script src="{{ asset('vendors/progressbar.js/progressbar.min.js') }}"></script>

  <!-- End plugin js for this page -->
  <!-- inject:js -->
  <script src="{{ asset('js/off-canvas.js') }}"></script>
  <script src="{{ asset('js/hoverable-collapse.js') }}"></script>
  <script src="{{ asset('js/template.js') }}"></script>
  <script src="{{ asset('js/settings.js') }}"></script>
  <script src="{{ asset('js/todolist.js') }}"></script>
  <!-- endinject -->
  <!-- Custom js for this page-->
  <script src="{{ asset('js/jquery.cookie.js') }}" type="text/javascript"></script>
  <script src="{{ asset('js/dashboard.js') }}"></script>
  <script src="{{ asset('js/Chart.roundedBarCharts.js') }}"></script>
  <!-- End custom js for this page-->
</body>

</html>

