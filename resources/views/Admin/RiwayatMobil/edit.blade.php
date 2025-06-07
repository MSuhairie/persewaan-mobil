@extends('Admin.Layout.index')
@section('title', 'Edit Pengguna')
@section('content')

<div class="container-fluid" id="container-wrapper">
    <div class="row">
    <div class="col-lg-12">
        <div class="card mb-4">
          <div class="card-header py-3 d-flex flex-row align-items-center justify-content-between">
            <h6 class="m-0 font-weight-bold text-primary">@yield('title')</h6>
            <a href="{{ route('riwayat-mobil') }}" class="btn btn-danger">Kembali</a>
          </div>
          <div class="card-body">
            @if ($riwayatmobils->verifikasi == NULL)
              <form action="{{ route('riwayat-mobil-update', $riwayatmobils->id) }}" method="post" enctype="multipart/form-data">
                @csrf
                  <div class="form-group">
                    <label>Merek Mobil</label>
                    <input type="text" class="form-control" value="{{ $riwayatmobils->merek }} - {{ $riwayatmobils->model }}" readonly>
                  </div>

                  <div class="form-group">
                    <label>Nama Peminjam</label>
                    <input type="text" class="form-control" value="{{ $riwayatmobils->name }}" readonly>
                  </div>

                  <div class="form-group">
                    <label>Tgl Mulai - Tgl Selesai</label>
                    <input type="text" class="form-control" value="{{ $riwayatmobils->tgl_mulai }} dan {{ $riwayatmobils->tgl_selesai }}" readonly>
                  </div>

                  <div class="form-group">
                    <label>Tarif Sewa</label>
                    <input type="text" class="form-control" value="{{ $riwayatmobils->tarif_sewa }}" readonly>
                  </div>

                  <div class="form-group">
                    <label>Biaya Sewa</label>
                    <input type="text" class="form-control" value="{{ $riwayatmobils->biaya_sewa }}" readonly>
                  </div>
                  
                  <div class="form-group">
                    <label>Verifikasi</label>
                    <select class="select2-single form-control" name="verifikasi">
                      <option value="">- Pilih Verifikasi -</option>
                      <option value="diterima">diterima</option>
                      <option value="ditolak">ditolak</option>
                    </select>
                  </div>
                <button type="submit" class="btn btn-success">Simpan</button>
              </form>
            @elseif ($riwayatmobils->verifikasi == 'diterima')
              <form action="{{ route('riwayat-mobil-update1', $riwayatmobils->id) }}" method="post" enctype="multipart/form-data">
                @csrf
                  <div class="form-group">
                    <label>Merek Mobil</label>
                    <input type="text" class="form-control" value="{{ $riwayatmobils->merek }} - {{ $riwayatmobils->model }}" readonly>
                  </div>

                  <div class="form-group">
                    <label>Nama Peminjam</label>
                    <input type="text" class="form-control" value="{{ $riwayatmobils->name }}" readonly>
                  </div>

                  <div class="form-group">
                    <label>Tgl Mulai - Tgl Selesai</label>
                    <input type="text" class="form-control" value="{{ $riwayatmobils->tgl_mulai }} dan {{ $riwayatmobils->tgl_selesai }}" readonly>
                    <input type="hidden" class="form-control" value="{{ $riwayatmobils->tgl_mulai }}">
                  </div>

                  <div class="form-group">
                    <label>Tarif Sewa</label>
                    <input type="text" class="form-control" value="{{ $riwayatmobils->tarif_sewa }}" readonly>
                  </div>

                  <div class="form-group">
                    <label>Biaya Sewa</label>
                    <input type="text" class="form-control" value="{{ $riwayatmobils->biaya_sewa }}" readonly>
                  </div>

                  <div class="form-group">
                    <label>Tgl Selesai</label>
                    <input type="date" class="form-control" name="tgl_selesai">
                    @error('tgl_selesai')
                    <div class="invalid-feedback d-block">
                        {{$message}}
                    </div>
                    @enderror
                  </div>
                
                <button type="submit" class="btn btn-success">Simpan</button>
              </form> 
            @endif
          </div>
        </div>
    </div>
    </div>
    
@endsection