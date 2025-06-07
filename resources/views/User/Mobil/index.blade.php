@extends('User.Layout.index')
@section('title', 'Mobil')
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

<section class="ftco-section bg-light">
    <div class="container">
        <div class="row">
            @foreach ($mobils as $data)
            <div class="col-md-4">
                <div class="car-wrap rounded ftco-animate">
                    <div class="img rounded d-flex align-items-end" style="background-image: url({{ url('foto/', $data->gambar) }});">
                    </div>
                    <div class="text">
                        <h2 class="mb-0"><a href="car-single.html">{{ $data->merek }}</a></h2>
                        <div class="d-flex mb-3">
                            <span class="cat" style="color: black;">{{ $data->model }}</span>
                            <p class="price ml-auto">Rp. {{  number_format($data->tarif_sewa,0,",",".") }} <span><font color="black">/day</font></span></p>
                        </div>
                        @if ($data->ketersediaan == 'Ada')
                        <p class="d-flex mb-0 d-block"><a class="btn btn-primary py-2 mr-1">Book now</a>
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
</section>
	
@endsection