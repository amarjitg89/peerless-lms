<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  
  <title>404 ERROR</title>
  <link rel="icon" type="image/jpg" href="{{ asset('dist/img/favicon.png?v=3') }}">
  <!-- Google Font: Source Sans Pro -->
  <link rel="stylesheet" href="https://fonts.googleapis.com/css?family=Source+Sans+Pro:300,400,400i,700&display=fallback">
  
  <!-- DataTables -->
  <link rel="stylesheet" href="{{ asset('plugins/datatables-bs4/css/dataTables.bootstrap4.min.css') }}">
  <link rel="stylesheet" href="{{ asset('plugins/datatables-responsive/css/responsive.bootstrap4.min.css') }}">
  <link rel="stylesheet" href="{{ asset('plugins/datatables-buttons/css/buttons.bootstrap4.min.css') }}">
  <!-- Theme style -->
  <link rel="stylesheet" href="{{ asset('dist/css/adminlte.min.css') }}">
	<link rel="stylesheet" href="{{ asset('dist/css/custom.css') }}">
    <style>
body{margin-top:20px;}
.cover-background {
    position: relative !important;
    background-size: cover !important;
    overflow: hidden !important;
    background-position: center !important;
    background-repeat: no-repeat !important;
}
.p-0 {
    padding: 0!important;
}
section {
    padding: 120px 0;
    overflow: hidden;
    background: #fff;
}

.error-page {
    background-color: #BABABA4A;
    -webkit-backdrop-filter: blur(9px);
    backdrop-filter: blur(15px);
    border: 1px solid rgba(234,234,235,0.2);
    padding: 80px 20px;
}
.text-center {
    text-align: center!important;
}
.error-page h1 {
    font-size: 200px;
    line-height: 1;
    font-weight: 600;
}
.text-secondary {
    color: #15395A !important;
}
.text-black {
    color: #000407 !important;
}
.mb-4 {
    margin-bottom: 1.5rem!important;
}

    </style>
</head>

<body class="hold-transition sidebar-mini">
    <div class="wrapper">

        <section class="p-0 bg-img cover-background" style="background: url('{{asset('dist/img/banner-1.jpg?v=2')}}')">
            <div class="container-fluid d-flex flex-column">
                <div class="row align-items-center justify-content-center min-vh-100">
                    <div class="col-md-9 col-lg-6 my-5">
                        <div class="text-center error-page">
                            <h1 class="mb-0 text-secondary">404</h1>
                            <h2 class="mb-4 text-black">Sorry, something went wrong!</h2>
                            
                            <div>
                                <a href="{{url('LMS/Home')}}" class="btn btn-info btn-lg me-sm-2 mb-2 mb-sm-0">Return Home</a>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </section>
</div>
<!-- ./wrapper -->
<!-- Bootstrap 4 -->
<script src="{{ asset('plugins/bootstrap/js/bootstrap.bundle.min.js') }}"></script>
</body>
</html>