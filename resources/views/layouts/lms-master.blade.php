<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">

  <!---CSRF TOKEN------>
  <meta name="csrf-token" content="{{ csrf_token() }}">
  <title>@yield('title')</title>

<link rel="icon" type="image/jpg" href="{{ asset('dist/img/favicon.png?v=3') }}">
  <!-- Google Font: Source Sans Pro -->
  <link rel="stylesheet" href="https://fonts.googleapis.com/css?family=Source+Sans+Pro:300,400,400i,700&display=fallback" nonce="{{ csp_nonce() }}">
  
  <!-- DataTables -->
  <link rel="stylesheet" href="{{ asset('plugins/datatables-bs4/css/dataTables.bootstrap4.min.css') }}" nonce="{{ csp_nonce() }}">
  <link rel="stylesheet" href="{{ asset('plugins/datatables-responsive/css/responsive.bootstrap4.min.css') }}" nonce="{{ csp_nonce() }}">
  <link rel="stylesheet" href="{{ asset('plugins/datatables-buttons/css/buttons.bootstrap4.min.css') }}" nonce="{{ csp_nonce() }}">
  <!-- Theme style -->
  <link rel="stylesheet" href="{{ asset('dist/css/adminlte.min.css') }}" nonce="{{ csp_nonce() }}">
	<link rel="stylesheet" href="{{ asset('dist/css/custom.css') }}" nonce="{{ csp_nonce() }}">

    <!-- Font Awesome -->  
	<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.6.0/css/all.min.css" nonce="{{ csp_nonce() }}"/>
    <!-----SweetAlert 2----->
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11" nonce="{{ csp_nonce() }}"></script>

    <!---Summernote Editer CSS----->
<link href="https://cdn.jsdelivr.net/npm/summernote@0.8.18/dist/summernote.min.css" rel="stylesheet" nonce="{{ csp_nonce() }}">
<link href="https://cdn.jsdelivr.net/npm/summernote@0.8.18/dist/summernote-lite.min.css" rel="stylesheet" nonce="{{ csp_nonce() }}">
  
<!-------------Fancybox---------------->
<link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/@fancyapps/ui/dist/fancybox.css" nonce="{{ csp_nonce() }}"/>
<!-------------Dropzone---------------->
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/dropzone/5.7.0/min/dropzone.min.css" nonce="{{ csp_nonce() }}">
  


</head>

<body class="hold-transition sidebar-mini">
    <div class="wrapper">
      <!-- Navbar -->
      @include('layouts.inc.lms-header')
      <!---Navbar--->

      <!----Sidemenu---->
      @include('layouts.inc.lms-sidebar')
      <!----Sidemenu---->

      <div class="content-wrapper">
        @yield('content')
      </div>

      <!----footer---->
      @include('layouts.inc.lms-footer')
      <!----footer---->

      <aside class="control-sidebar control-sidebar-dark">
        <!-- Control sidebar content goes here -->
      </aside>
      <!-- /.control-sidebar -->
    </div>
    <!-- ./wrapper -->
    <!-- jQuery -->
    <script src="https://cdnjs.cloudflare.com/ajax/libs/jquery/3.7.1/jquery.min.js" nonce="{{ csp_nonce() }}"></script>
    <!-- Bootstrap 4 -->
    <script src="{{ asset('plugins/bootstrap/js/bootstrap.bundle.min.js') }}" nonce="{{ csp_nonce() }}"></script>
    <!-- DataTables  & Plugins -->
    {{-- <script src="{{ asset('plugins/datatables/jquery.dataTables.min.js') }}"></script> --}}
    <script src="https://cdn.datatables.net/1.13.7/js/jquery.dataTables.min.js" nonce="{{ csp_nonce() }}"></script>
    <script src="{{ asset('plugins/datatables-bs4/js/dataTables.bootstrap4.min.js') }}" nonce="{{ csp_nonce() }}"></script>
    <script src="{{ asset('plugins/datatables-responsive/js/dataTables.responsive.min.js') }}" nonce="{{ csp_nonce() }}"></script>
    <script src="{{ asset('plugins/datatables-responsive/js/responsive.bootstrap4.min.js') }}" nonce="{{ csp_nonce() }}"></script>
    <script src="{{ asset('plugins/datatables-buttons/js/dataTables.buttons.min.js') }}" nonce="{{ csp_nonce() }}"></script>
    <script src="{{ asset('plugins/datatables-buttons/js/buttons.bootstrap4.min.js') }}" nonce="{{ csp_nonce() }}"></script>
    <script src="{{ asset('plugins/jszip/jszip.min.js') }}" nonce="{{ csp_nonce() }}"></script>
    <script src="{{ asset('plugins/pdfmake/pdfmake.min.js') }}" nonce="{{ csp_nonce() }}"></script>
    <script src="{{ asset('plugins/pdfmake/vfs_fonts.js') }}" nonce="{{ csp_nonce() }}"></script>
    <script src="{{ asset('plugins/datatables-buttons/js/buttons.html5.min.js') }}" nonce="{{ csp_nonce() }}"></script>
    <script src="{{ asset('plugins/datatables-buttons/js/buttons.print.min.js') }}" nonce="{{ csp_nonce() }}"></script>
    <script src="{{ asset('plugins/datatables-buttons/js/buttons.colVis.min.js') }}" nonce="{{ csp_nonce() }}"></script>
    <!-- AdminLTE App -->
    <script src="{{ asset('dist/js/adminlte.min.js') }}" nonce="{{ csp_nonce() }}"></script>
    <!-- AdminLTE for demo purposes -->
    <script src="{{ asset('dist/js/demo.js') }}" nonce="{{ csp_nonce() }}"></script>
<!-------Datepicker------->
    <link rel="stylesheet" href="https://code.jquery.com/ui/1.13.2/themes/base/jquery-ui.css" nonce="{{ csp_nonce() }}">
 <script src="https://code.jquery.com/ui/1.13.2/jquery-ui.js" nonce="{{ csp_nonce() }}"></script>
<!---Summernote Editer JS----->
<script src="https://cdn.jsdelivr.net/npm/summernote@0.8.18/dist/summernote-lite.min.js" nonce="{{ csp_nonce() }}"></script>
    @yield('script')

</body>
</html>