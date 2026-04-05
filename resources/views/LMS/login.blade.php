<!DOCTYPE html>

<html lang="en">

<head>

  <meta charset="utf-8">

  <meta name="viewport" content="width=device-width, initial-scale=1">

  <title>Peerless Hospitals | Login</title>

<link rel="icon" type="image/jpg" href="{{ asset('dist/img/favicon.png?v=3')}}">

  <!-- Google Font: Source Sans Pro -->

  <link rel="stylesheet" href="https://fonts.googleapis.com/css?family=Source+Sans+Pro:300,400,400i,700&display=fallback">

  <!-- Font Awesome -->

  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.2/css/all.min.css"/>

  <!-- icheck bootstrap -->

  <link rel="stylesheet" href="{{ asset('plugins/icheck-bootstrap/icheck-bootstrap.min.css')}}">

  <!-- Theme style -->

  <link rel="stylesheet" href="{{ asset('dist/css/adminlte.min.css')}}">

  <link rel="stylesheet" href="{{ asset('dist/css/custom.css')}}">

  <style type="text/css">

  

  html { 

background: url('{{asset('dist/img/banner-1.jpg?v=2')}}') no-repeat center center fixed;

-webkit-background-size: cover;

-moz-background-size: cover;

-o-background-size: cover;

background-size: cover;

min-height: 100%;

}

  </style>
 
  
</head>

	

<body class="hold-transition login-page" style="background-color:transparent;">

<div class="login-box" style="background-color:transparent;">

  <!-- /.login-logo -->

  <div class="card card-outline card-primary">

    <div class="card-header text-center">

     <img src="{{ asset('dist/img/logo.webp')}}" width="180">

    </div>

    <div class="card-body">
		
@if (session('Error'))
<p class="login-box-msg text text-danger"  style="font-weight: 600;">{{ session('Error') }}</p>
    
@endif
      

      <form action="{{ url('/login')}}" method="POST">
        @csrf

        <div class="input-group mb-3">

          <input type="text" name="uname" class="form-control" placeholder="User Name" autocomplete="off">

          <div class="input-group-append">

            <div class="input-group-text">

              <span class="fas fa-user"></span>

            </div>

          </div>

        </div>

        <div class="input-group mb-3">

          <input type="password" name="pass" id="passInput" class="form-control" placeholder="Password" autocomplete="off">

           <div class="input-group-append">

            <div class="input-group-text">

              <span id="showdiv" class="fa-solid fa-eye showpass" style="cursor: pointer;" title="Show Password"></span>

              <span id="hidediv" class="fa-solid fa-eye-slash hidepass" style="cursor: pointer; display:none;" title="Hide Password"></span>

            </div>

          </div> 

        </div>


        {{-- <div class="input-group mb-3">

          {!! NoCaptcha::renderJs() !!}
          {!! NoCaptcha::display() !!}

          @error('g-recaptcha-response')
          <div class="text text-danger">{{$message}}</div>  
          @enderror
        </div> --}}



        <div class="row">

          

          <!-- /.col -->

          <div class="col-12">

            <button type="submit" name="login" class="btn btn-custom btn-block" style="border:0px;">Log In</button>

          </div>

          <!-- /.col -->

        </div>

      </form>

      

      <!-- /.social-auth-links -->

      <!--<p class="mb-1">

        <a href="forgot-password.php"> Forgot Password?</a>

      </p>-->

      

    </div>

    <!-- /.card-body -->

  </div>

  <!-- /.card -->

</div>

<!-- /.login-box -->

<!-- jQuery -->

<script src="{{ asset('plugins/jquery/jquery.min.js')}}"></script>

<!-- Bootstrap 4 -->

<script src="{{ asset('plugins/bootstrap/js/bootstrap.bundle.min.js')}}"></script>

<!-- AdminLTE App -->

<script src="{{ asset('dist/js/adminlte.min.js')}}"></script>

</body>

</html>

<script nonce="{{ csp_nonce() }}">

  $(document).ready(function(){
    $(".showpass").click(function(){
      show_pass();
    });
  
    $(".hidepass").click(function(){
      hide_pass();
    });
  
  });
  
    function show_pass()
    {
      $('#showdiv').hide();
      $('#hidediv').show();
      var passInput=$("#passInput").attr('type','text');
    }
    function hide_pass()
    {
      $('#showdiv').show();
      $('#hidediv').hide();
      var passInput=$("#passInput").attr('type','password');
    }
    </script>