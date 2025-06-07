@extends('Admin.Layout.index')
@section('title', 'Data Pengguna')
@section('content')

<div class="container-fluid" id="container-wrapper">
    <div class="row">
    <div class="col-lg-12">
        <div class="card mb-4">
        <div class="card-header py-3 d-flex flex-row align-items-center justify-content-between">
            <h6 class="m-0 font-weight-bold text-primary">@yield('title')</h6>
            <div class="d-flex justify-content-end">
                <a href="{{ route('user-tambah') }}" class="btn btn-primary mb-1"><i class="fas fa-fw fa-plus"></i> Tambah Data</a>
            </div>
        </div>
        <div class="table-responsive p-3">
            <table class="table align-items-center table-flush" id="dataTable">
            <thead class="thead-light">
                <tr>
                    <th>No</th>
                    <th>Nama</th>
                    <th>Username</th>
                    <th>No Telp</th>
                    <th>Alamat</th>
                    <th>No SIM</th> 
                    <th>Aksi</th>
                </tr>
            </thead>
            <tbody>
                @foreach ($users as $no => $data)
                <tr>
                    <td>{{ $no+1 }}</td>
                    <td>{{ $data->name }}</td>
                    <td>{{ $data->username }}</td>
                    <td>{{ $data->telp }}</td>
                    <td>{{ $data->alamat }}</td>
                    <td>{{ $data->sim }}</td>
                    <td>
                        <div class="d-flex justify-content-start">
                            <a href="{{ route('user-edit', $data->id) }}" class="btn btn-warning btn-sm"><i class="fas fa-edit"></i></a>
                            <a href="{{ route('user-delete', $data->id) }}" class="btn btn-danger btn-sm ml-1" onclick="return confirm('Anda Yakin Ingin Hapus ?')"><i class="fas fa-trash"></i></a>
                        </div>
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