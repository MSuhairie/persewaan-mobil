<!DOCTYPE html>
<html lang="en">

<head>
  <meta charset="utf-8">
  <meta http-equiv="X-UA-Compatible" content="IE=edge">
  <meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no">
  <meta name="description" content="">
  <meta name="author" content="">
  <link href="{{ asset('assets/template-admin') }}/img/logo/logo.png" rel="icon">
  <title>Login</title>
  <link href="{{ asset('assets/template-admin') }}/vendor/fontawesome-free/css/all.min.css" rel="stylesheet" type="text/css">
  <link href="{{ asset('assets/template-admin') }}/vendor/bootstrap/css/bootstrap.min.css" rel="stylesheet" type="text/css">
  <link href="{{ asset('assets/template-admin') }}/css/ruang-admin.min.css" rel="stylesheet">
</head>

<body class="bg-gradient-login">
  <div class="container-login">
    <div class="row justify-content-center">
      <div class="col-xl-4 col-lg-4 col-md-5">
        <div class="card shadow-sm my-5">
          <div class="card-body p-0">
            <div class="row">
              <div class="col-lg-12">
                <div class="login-form">
                  <div class="text-center">
                    <h1 class="h4 text-gray-900 mb-4">Login</h1>
                  </div>
                  <form action="{{ route('post-login') }}" method="post">
                    @csrf
                    <div class="form-group">
                      <input type="text" class="form-control" placeholder="Username" name="username" value="{{ old('username') }}">
                      @error('username')
                        <span class="invalid-feedback" role="alert">
                            <strong>{{ $message }}</strong>
                        </span>
                      @enderror
                    </div>
                    <div class="form-group">
                      <input type="password" class="form-control" placeholder="Password" name="password" value="{{ old('password') }}">
                      @error('password')
                        <span class="invalid-feedback" role="alert">
                            <strong>{{ $message }}</strong>
                        </span>
                      @enderror
                    </div>
                    <div class="form-group">
                      <button type="submit" class="btn btn-primary btn-block">Login</button>
                    </div>
                  </form>
                </div>
              </div>
            </div>
          </div>
        </div>
      </div>
    </div>
  </div>
  <script src="{{ asset('assets') }}/vendor/sweetalert2/sweetalert2@11.js"></script>
  <script src="{{ asset('assets/template-admin') }}/vendor/jquery/jquery.min.js"></script>
  <script src="{{ asset('assets/template-admin') }}/vendor/bootstrap/js/bootstrap.bundle.min.js"></script>
  <script src="{{ asset('assets/template-admin') }}/vendor/jquery-easing/jquery.easing.min.js"></script>
  <script src="{{ asset('assets/template-admin') }}/js/ruang-admin.min.js"></script>
  <script>
    document.addEventListener("DOMContentLoaded", function() {
  
      Sweetalert2
        Toast = Swal.mixin({
            toast: true,
            position: 'top-end',
            showConfirmButton: false,
            timer: 3000,
            timerProgressBar: true,
            didOpen: (toast) => {
                toast.addEventListener('mouseenter', Swal.stopTimer)
                toast.addEventListener('mouseleave', Swal.resumeTimer)
            }
        })
  
        @if (session('pesan'))
            Toast.fire({
              icon: 'success',
              title: '{{ session('pesan') }}'
          })
        @endif
  
        @if (session('error'))
              Toast.fire({
                icon: 'error',
                title: '{{ session('error') }}'
            })
        @endif
  
    });
  </script>

</body>
</html>