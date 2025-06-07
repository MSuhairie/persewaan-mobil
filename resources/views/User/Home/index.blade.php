@extends('User.Layout.index')
@section('title', 'Home')
@section('content')

<div class="hero-wrap ftco-degree-bg" style="background-image: url('{{ asset('assets/template-user') }}/images/bg_1.jpg');" data-stellar-background-ratio="0.5">
  <div class="overlay"></div>
  <div class="container">
    <div class="row no-gutters slider-text justify-content-start align-items-center justify-content-center">
      <div class="col-lg-8 ftco-animate">
        <div class="text w-100 text-center mb-md-5 pb-md-5">
          <h1 class="mb-4">Fast &amp; Easy Way To Rent A Car</h1>
          <p style="font-size: 18px;">Renting Made Simple, Travel with Confidence, Flexible Wheels Your Vehicle for Any Occasion only at Car Rental Place</p>
        </div>
      </div>
    </div>
  </div>
</div>

@if (Auth::user() != NULL)    
<section class="ftco-section ftco-no-pt bg-light">
  <div class="container">
    <div class="row no-gutters">
      <div class="col-md-12	featured-top">
        <div class="row no-gutters">
          <div class="col-md-4 d-flex align-items-center">
            <form action="{{ route('riwayat-insert') }}" method="POST" class="request-form ftco-animate bg-primary">
              @csrf
              <h2>Rental Sekarang</h2>
              <div class="d-flex">
                <div class="form-group mr-2">
                  <label class="label">Tanggal Mulai</label>
                  <input type="date" name="tgl_mulai" class="form-control" required>
                </div>
                <div class="form-group ml-2">
                  <label class="label">Tanggal Selesai</label>
                  <input type="date" name="tgl_selesai" class="form-control" required>
                </div>
              </div>
              <div class="form-group">
                <label class="label">Mobil</label>
                <select name="id_mobil" class="form-control js-example-basic-single" required>
                  <option value=""></option>
                  @foreach ($mobils1 as $item)
                    <option value="{{ $item->id }}">{{ $item->merek }} - {{ $item->model }} Rp. {{ number_format($item->tarif_sewa,0,",",".") }}</option>
                  @endforeach
                </select> 
              </div>
              <div class="form-group">
                <button type="submit" class="btn btn-secondary py-3 px-4">Simpan</button>
              </div>
            </form>

          </div>
          <div class="col-md-8 d-flex align-items-center">
            <div class="services-wrap rounded-right w-100">
              <h3 class="heading-section mb-4">Klik Tombol Dibawah Melihat Status Rental Mobil</h3>
              <div class="row d-flex mb-4">
                <div class="col-md-4 d-flex align-self-stretch ftco-animate">
                  <div class="services w-100 text-center">
                    <div class="icon d-flex align-items-center justify-content-center"><span class="flaticon-route"></span></div>
                    <div class="text w-100">
                      <h3 class="heading mb-2">Choose Your Pickup Location</h3>
                    </div>
                  </div>      
                </div>
                <div class="col-md-4 d-flex align-self-stretch ftco-animate">
                  <div class="services w-100 text-center">
                    <div class="icon d-flex align-items-center justify-content-center"><span class="flaticon-handshake"></span></div>
                    <div class="text w-100">
                      <h3 class="heading mb-2">Select the Best Deal</h3>
                    </div>
                  </div>      
                </div>
                <div class="col-md-4 d-flex align-self-stretch ftco-animate">
                  <div class="services w-100 text-center">
                    <div class="icon d-flex align-items-center justify-content-center"><span class="flaticon-rent"></span></div>
                    <div class="text w-100">
                      <h3 class="heading mb-2">Reserve Your Rental Car</h3>
                    </div>
                  </div>      
                </div>
              </div>
              <p><a type="button" class="btn btn-primary py-3 px-4" data-toggle="modal" data-target="#exampleModal">Status Rental Mobil</a></p>
            </div>
          </div>
        </div>
    </div>
  </div>
</section>

<!-- Modal -->
<div class="modal fade" id="exampleModal" tabindex="-1" aria-labelledby="exampleModalLabel" aria-hidden="true">
  <div class="modal-dialog modal-xl">
    <div class="modal-content">
      <div class="modal-header">
        <h5 class="modal-title" id="exampleModalLabel">Status Rental Mobil</h5>
        <button type="button" class="close" data-dismiss="modal" aria-label="Close">
          <span aria-hidden="true">&times;</span>
        </button>
      </div>
      <div class="modal-body">
        <table class="table">
          <thead class="thead-dark">
            <tr>
              <th>No</th>
              <th>Merek Mobil</th>
              <th>Tarif Sewa/Hari</th>
              <th>Biaya Sewa</th>
              <th>Tanggal Mulai</th>
              <th>Tanggal Selesai</th>
              <th>Status Verifikasi</th>
            </tr>
          </thead>
          <tbody>
            @foreach ($riwayats as $no => $data)
            <tr>
              <td align="center">{{ $no+1 }}</td>
              <td align="center">{{ $data->merek }} - {{ $data->model }}</td>
              <td align="center">Rp. {{ number_format($data->tarif_sewa,0,",",".") }}</td>
              <td align="center">Rp. {{ number_format($data->biaya_sewa,0,",",".") }}</td>
              <td align="center">{{ date('d M Y', strtotime($data->tgl_mulai)) }}</td>
              <td align="center">{{ date('d M Y', strtotime($data->tgl_selesai)) }}</td>
              <td align="center">
                @if ($data->verifikasi == 'diterima')
                  <button class="badge badge-success">Diterima</button>
                @elseif ($data->verifikasi == 'ditolak')
                  <button class="badge badge-danger">Ditolak</button>
                @elseif ($data->verifikasi == NULL)
                  <button class="badge badge-secondary">Proses</button>
                @endif
              </td>
            </tr>
            @endforeach
          </tbody>
        </table>
      </div>
      <div class="modal-footer">
        <button type="button" class="btn btn-danger" data-dismiss="modal">Close</button>
      </div>
    </div>
  </div>
</div>
@endif

<section class="ftco-section ftco-no-pt bg-light">
  <div class="container">
    <div class="row justify-content-center">
      <div class="col-md-12 heading-section text-center ftco-animate mb-5">
        <span class="subheading">What we offer</span>
        <h2 class="mb-2">Feeatured Vehicles</h2>
      </div>
    </div>
    <div class="row">
      <div class="col-md-12">
        <div class="carousel-car owl-carousel">
          @foreach ($mobils as $data)
          <div class="item">
            <div class="car-wrap rounded ftco-animate">
              <div class="img rounded d-flex align-items-end" style="background-image: url({{ url('foto/', $data->gambar) }});">
              </div>
              <div class="text">
                <h2 class="mb-0"><a href="#">{{ $data->merek }}</a></h2>
                <div class="d-flex mb-3">
                  <span class="cat" style="color: black;">{{ $data->model }}</span>
                  <p class="price ml-auto">Rp. {{ number_format($data->tarif_sewa,0,",",".") }} <span><font color="black">/day</font></span></p>
                </div>
                @if ($data->ketersediaan == 'Ada')
                  <p class="d-flex mb-0 d-block"><a href="#" class="btn btn-primary py-2 mr-1">Book now</a>
                  <a class="btn btn-secondary py-2 ml-1">Ada</a>
                @elseif ($data->ketersediaan == 'Tidak Ada')
                  <a class="btn btn-danger py-2 ml-1" style="color: white;">Tidak Ada</a>
                @endif
                </p>
              </div>
            </div>
          </div>
          @endforeach
        </div>
      </div>
    </div>
  </div>
</section>



@endsection