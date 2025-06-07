@extends('Admin.Layout.index')
@section('title', 'Data Riwayat Mobil')
@section('content')

<div class="container-fluid" id="container-wrapper">
    <div class="row">
    <div class="col-lg-12">
        <div class="card mb-4">
        <div class="card-header py-3 d-flex flex-row align-items-center justify-content-between">
            <h6 class="m-0 font-weight-bold text-primary">@yield('title')</h6>
            {{-- <div class="d-flex justify-content-end">
                <a href="{{ route('mobil-tambah') }}" class="btn btn-primary mb-1"><i class="fas fa-fw fa-plus"></i> Tambah Data</a>
            </div> --}}
        </div>
        <div class="table-responsive p-3">
            <table class="table align-items-center table-flush" id="dataTable">
            <thead class="thead-light">
                <tr>
                    <th>No</th>
                    <th>No Plat Mobil</th>
                    <th>Merek Mobil</th>
                    <th>Nama Peminjam</th>
                    <th>Tanggal Mulai</th>
                    <th>Tanggal Selesai</th>
                    <th>Tarif Sewa/Hari</th>
                    <th>Biaya Sewa</th> 
                    <th>Verifikasi</th>
                </tr>
            </thead>
            <tbody>
                @foreach ($riwayatmobils as $no => $data)
                <tr>
                    <td>{{ $no+1 }}</td>
                    <td>{{ $data->nomor_plat }}</td>
                    <td>{{ $data->merek }} - {{ $data->model }}</td>
                    <td>{{ $data->name }}</td>
                    <td>{{ $data->tgl_mulai }}</td>
                    <td>{{ $data->tgl_selesai }}</td>
                    <td>Rp. {{  number_format($data->tarif_sewa,0,",",".") }}</td>
                    <td>Rp. {{  number_format($data->biaya_sewa,0,",",".") }}</td>
                    <td>
                        @if ($data->status == 'Pengembalian')
                            <button class="badge bg-success">Pengembalian Selesai</button>
                        @else
                            @if ($data->verifikasi == 'diterima')
                                <button class="badge bg-primary">diterima</button>
                                <a href="{{ route('riwayat-mobil-edit', $data->id) }}" class="badge bg-success text-white">Pengembalian</a>
                            @elseif ($data->verifikasi == 'ditolak')
                                <button class="badge bg-danger">ditolak</button>
                            @elseif ($data->verifikasi == NULL)
                                <a href="{{ route('riwayat-mobil-edit', $data->id) }}" class="badge bg-secondary text-white">Verifikasi Disini</a>
                            @endif
                        @endif
                    </td>
                </tr>
                @endforeach
            </tbody>
            </table>
        </div>
        </div>
    </div>
    </div>

@endsection