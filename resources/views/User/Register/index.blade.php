@extends('User.Layout.index')
@section('title', 'Register')
@section('content')

<section class="hero-wrap hero-wrap-2 js-fullheight" style="background-image: url('{{ asset('assets/template-user') }}/images/bg_1.jpg');" data-stellar-background-ratio="0.5">
    <div class="overlay"></div>
    <div class="container">
    <div class="row no-gutters slider-text js-fullheight align-items-end justify-content-start">
        <div class="col-md-9 ftco-animate pb-5">
        <h1 class="mb-3 bread">@yield('title')</h1>
        </div>
    </div>
    </div>
</section>

<section class="ftco-section contact-section">
    <div class="container">
    <div class="row d-flex mb-5 contact-info">
        <div class="col-md-12 block-9 mb-md-5">
        <form action="{{ route('register-insert') }}" method="post" class="bg-light p-5 contact-form">
            @csrf
            <div class="form-group">
                <input type="text" name="name" class="form-control" placeholder="Masukkan Nama Lengkap..">
                @error('name')
                <div class="invalid-feedback d-block">
                    {{$message}}
                </div>
                @enderror
            </div>
            <div class="form-group">
                <input type="number" name="telp" class="form-control" placeholder="Masukkan No Telp..">
                @error('telp')
                <div class="invalid-feedback d-block">
                    {{$message}}
                </div>
                @enderror
            </div>
            <div class="form-group">
                <textarea name="alamat" id="" cols="30" rows="7" class="form-control" placeholder="Masukkan Alamat.."></textarea>
                @error('alamat')
                <div class="invalid-feedback d-block">
                    {{$message}}
                </div>
                @enderror
            </div>
            <div class="form-group">
                <input type="number" name="sim" class="form-control" placeholder="Masukkan Nombor SIM..">
                @error('sim')
                <div class="invalid-feedback d-block">
                    {{$message}}
                </div>
                @enderror
            </div>
            <div class="form-group">
                <input type="text" name="username" class="form-control" placeholder="Masukkan Username..">
                @error('username')
                <div class="invalid-feedback d-block">
                    {{$message}}
                </div>
                @enderror
            </div>
            <div class="form-group">
                <input type="password" name="password" class="form-control" placeholder="Masukkan Password..">
                @error('password')
                <div class="invalid-feedback d-block">
                    {{$message}}
                </div>
                @enderror
            </div>
            <div class="form-group">
                <input type="submit" value="Register" class="btn btn-primary py-3 px-5">
            </div>
        </form>
        </div>
    </div>
    </div>
</section>
	
@endsection