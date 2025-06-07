@extends('Admin.Layout.index')
@section('title', 'Edit Pengguna')
@section('content')

<div class="container-fluid" id="container-wrapper">
    <div class="row">
    <div class="col-lg-12">
        <div class="card mb-4">
          <div class="card-header py-3 d-flex flex-row align-items-center justify-content-between">
            <h6 class="m-0 font-weight-bold text-primary">@yield('title')</h6>
            <a href="{{ route('mobil') }}" class="btn btn-danger">Kembali</a>
          </div>
          <div class="card-body">
            <form action="{{ route('mobil-update', $mobils->id) }}" method="post" enctype="multipart/form-data">
              @csrf
                @include('Admin.Components.Input.text', [
                  'label' => 'Merek Mobil',
                  'placeholder' => 'Massukkan Merek Mobil...',
                  'name' => 'merek',
                  'value' => $mobils->merek,
                ])
                @include('Admin.Components.Input.text', [
                  'label' => 'Model Mobil',
                  'placeholder' => 'Massukkan Model Mobil...',
                  'name' => 'model',
                  'value' => $mobils->model,
                ])
                @include('Admin.Components.Input.number', [
                  'label' => 'Nomor Plat',
                  'placeholder' => 'Massukkan Nomor Plat...',
                  'name' => 'nomor_plat',
                  'value' => $mobils->nomor_plat,
                ])
                @include('Admin.Components.Input.number', [
                  'label' => 'Tarif Sewa/Hari',
                  'placeholder' => 'Massukkan Tarif Sewa/Hari...',
                  'name' => 'tarif_sewa',
                  'value' => $mobils->tarif_sewa,
                ])
                @include('Admin.Components.Input.file', [
                  'label' => 'Gambar',
                  'placeholder' => 'Massukkan Gambar...',
                  'name' => 'gambar',
                  'value' => old('gambar'),
                ])
                <div class="form-group">
                  <label>Ketersediaan</label>
                  <select class="select2-single form-control" name="ketersediaan">
                    <option value="{{ $mobils->ketersediaan }}">{{ $mobils->ketersediaan }}</option>
                    <option value="Ada">Ada</option>
                    <option value="Tidak Ada">Tidak Ada</option>
                  </select>
              </div>
              <button type="submit" class="btn btn-success">Simpan</button>
            </form>
          </div>
        </div>
    </div>
    </div>
    
@endsection