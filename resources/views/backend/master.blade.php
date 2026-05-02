
<!DOCTYPE html>
<html>
<head>
  <meta charset="utf-8">
  <meta http-equiv="X-UA-Compatible" content="IE=edge">
  <meta name="csrf-token" content="{{ csrf_token() }}">
  <title>Admin Dashboard</title>
  <!-- Tell the browser to be responsive to screen width -->
  @include('backend.includes.style')
  @stack('style')
  @toastifyCss

  @vite(['resources/js/app.js'])

  <style>
    .ck-editor__editable[role="textbox"] {
        min-height: 200px;
    }
    .ck-content .image {
        max-width: 80%;
        margin: 20px auto;
    }
</style>

</head>
<body class="hold-transition sidebar-mini layout-fixed">
<div class="wrapper" id="app">

  <!-- Navbar -->
  @include('backend.includes.header')
  <!-- /.navbar -->

  <!-- Main Sidebar Container -->
  @include('backend.includes.sidebar')

  <!-- Content Wrapper. Contains page content -->
  <div class="content-wrapper">
    @yield('content')
  </div>
  <!-- /.content-wrapper -->
  <footer class="main-footer">
    <strong>Copyright &copy; {{ date('Y') }} <a href="https://deen-it.com/">Deen-IT</a>.</strong>
    All rights reserved.
    <div class="float-right d-none d-sm-inline-block">
      <b>Version</b> 1.0
    </div>
  </footer>

  <!-- Control Sidebar -->
  <aside class="control-sidebar control-sidebar-dark">
    <!-- Control sidebar content goes here -->
  </aside>
  <!-- /.control-sidebar -->
</div>
<!-- ./wrapper -->

@include('backend.includes.script')
@stack('script')
<script type="text/javascript">
  $(document).ready(function() {
    $('.summernote').summernote({
      height: 500
    });
  });

  $(document).ready(function() {
      $('.skills').select2();
  });

  $(document).ready(function() {
      $('.trainer').select2();
  });

  $(document).ready(function() {
      $('.support-trainer').select2();
  });

  // Handle flash messages
  document.addEventListener("DOMContentLoaded", function() {
      @if (session('success'))
          Toastify({
              text: "{{ session('success') }}",
              duration: 3000,
              gravity: "top",
              position: "right",
              style: {
                  background: "linear-gradient(to right, #00b09b, #96c93d)"
              }
          }).showToast();
      @endif

      @if (session('error'))
          Toastify({
              text: "{{ session('error') }}",
              duration: 3000,
              gravity: "top",
              position: "right",
              style: {
                  background: "linear-gradient(to right, #FF512F, #DD2476, #FF512F)"
              }
          }).showToast();
      @endif
  });

</script>
@toastifyJs
</body>
</html>
