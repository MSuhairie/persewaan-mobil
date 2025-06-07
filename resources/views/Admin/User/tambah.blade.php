@extends('Admin.Layout.index')
@section('title', 'Tambah Pengguna')
@section('content')

<div class="container-fluid" id="container-wrapper">
    <div class="row">
    <div class="col-lg-12">
        <div class="card mb-4">
          <div class="card-header py-3 d-flex flex-row align-items-center justify-content-between">
            <h6 class="m-0 font-weight-bold text-primary">@yield('title')</h6>
            <a href="{{ route('user') }}" class="btn btn-danger">Kembali</a>
          </div>
          <div class="card-body">
            <form action="{{ route('user-insert') }}" method="post" enctype="multipart/form-data">
              @csrf
                @include('Admin.Components.Input.text', [
                  'label' => 'Nama',
                  'placeholder' => 'Massukkan Nama...',
                  'name' => 'name',
                  'value' => old('name'),
                ])
                @include('Admin.Components.Input.number', [
                  'label' => 'No SIM',
                  'placeholder' => 'Massukkan No SIM...',
                  'name' => 'sim',
                  'value' => old('sim'),
                ])
                @include('Admin.Components.Input.number', [
                  'label' => 'No Telp',
                  'placeholder' => 'Massukkan No Telp...',
                  'name' => 'telp',
                  'value' => old('telp'),
                ])
                @include('Admin.Components.Input.text', [
                  'label' => 'Alamat',
                  'placeholder' => 'Massukkan Alamat...',
                  'name' => 'alamat',
                  'value' => old('alamat'),
                ])
                @include('Admin.Components.Input.text', [
                  'label' => 'Username',
                  'placeholder' => 'Massukkan Username...',
                  'name' => 'username',
                  'value' => old('username'),
                ])
                @include('Admin.Components.Input.password', [
                  'label' => 'Password',
                  'placeholder' => 'Massukkan Password...',
                  'name' => 'password',
                  'value' => old('password'),
                ])
              <button type="submit" class="btn btn-success">Simpan</button>
            </form>
          </div>
        </div>
    </div>
    </div>

@endsection