@extends('Admin.Layout.index')
@section('title', 'Dashboard')
@section('content')

<!-- Container Fluid-->
<div class="container-fluid" id="container-wrapper">
    <div class="row mb-3">
      <!-- Earnings (Monthly) Card Example -->
      <div class="col-xl-3 col-md-6 mb-4">
        <div class="card h-100">
          <div class="card-body">
            <div class="row align-items-center">
              <div class="col mr-2">
                <div class="text-xs font-weight-bold text-uppercase mb-1">Data Mobil</div>
                <div class="h5 mb-0 font-weight-bold text-gray-800">{{ $mobils }}</div>
              </div>
              <div class="col-auto">
                <i class="fas fa-car fa-2x text-primary"></i>
              </div>
            </div>
          </div>
        </div>
      </div>
      <div class="col-xl-3 col-md-6 mb-4">
        <div class="card h-100">
          <div class="card-body">
            <div class="row no-gutters align-items-center">
              <div class="col mr-2">
                <div class="text-xs font-weight-bold text-uppercase mb-1">Data User</div>
                <div class="h5 mb-0 mr-3 font-weight-bold text-gray-800">{{ $users }}</div>
              </div>
              <div class="col-auto">
                <i class="fas fa-users fa-2x text-info"></i>
              </div>
            </div>
          </div>
        </div>
      </div>
    </div>
    <!--Row-->

    
  <!---Container Fluid-->

@endsection