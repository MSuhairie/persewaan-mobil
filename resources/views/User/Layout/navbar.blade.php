<nav class="navbar navbar-expand-lg navbar-dark ftco_navbar bg-dark ftco-navbar-light" id="ftco-navbar">
  <div class="container">
    <a class="navbar-brand" href="./">Car<span> Rental</span></a>
    <button class="navbar-toggler" type="button" data-toggle="collapse" data-target="#ftco-nav" aria-controls="ftco-nav" aria-expanded="false" aria-label="Toggle navigation">
      <span class="oi oi-menu"></span> Menu
    </button>
  
    <div class="collapse navbar-collapse" id="ftco-nav">
      <ul class="navbar-nav ml-auto">
        <li class="nav-item active"><a href="./" class="nav-link">Home</a></li>
        <li class="nav-item"><a href="{{ route('mobil-user') }}" class="nav-link">Mobil</a></li>
        @if (Auth::user() != NULL)
          @if (Auth::user()->id > 0)
            {{-- <li class="nav-item"><a href="" class="nav-link">{{ Auth::user()->name }}</a></li> --}}
            <li class="nav-item">
              <form action="{{ route('logout-user') }}" method="post">
                @csrf
                <button type="submit" class="nav-link btn btn-sm btn-danger text-white" onclick="return confirm('Anda Yakin Ingin Logout ?')">{{ Auth::user()->name }} - Logout</button>
              </form>
            </li>
          @endif
        @endif
        @if (Auth::user() == NULL)
          <li class="nav-item"><a href="{{ route('register-user') }}" class="nav-link">Register</a></li>
          <li class="nav-item"><a href="{{ route('login-user') }}" class="nav-link btn btn-success">Login</a></li>
        @endif
      </ul>
    </div>
  </div>
</nav>
<!-- END nav -->