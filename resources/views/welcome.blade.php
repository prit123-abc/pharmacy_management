@extends('layout.main')
@push('title')Pharmacy Home @endpush



@section('main-content')
@if(session('error'))
<div class="alert alert-danger">
    {{ session('error') }}
</div>
@elseif (session('msg'))
<div class="alert alert-success">
  {{ session('msg') }}
</div>
@endif
<div id="carouselExampleInterval" class="carousel slide" data-bs-ride="carousel">
    <div class="carousel-inner">
      <div class="carousel-item active" data-bs-interval="10000">
        <img style="height:700px;width:100%;" src="{{ asset('storage/images/ban2.webp') }}" class="d-block w-100" alt="...">
      </div>
      <div class="carousel-item" data-bs-interval="2000">
        <img style="height:700px;width:100%;" src="{{ asset('storage/images/ban1.webp') }}" class="d-block w-100" alt="...">
      </div>
      <div class="carousel-item">
        <img style="height:700px;width:100%;" src="{{ asset('storage/images/ban3.webp') }}" class="d-block w-100" alt="...">
      </div>
    </div>
    <button class="carousel-control-prev" type="button" data-bs-target="#carouselExampleInterval" data-bs-slide="prev">
      <span class="carousel-control-prev-icon" aria-hidden="true"></span>
      <span class="visually-hidden">Previous</span>
    </button>
    <button class="carousel-control-next" type="button" data-bs-target="#carouselExampleInterval" data-bs-slide="next">
      <span class="carousel-control-next-icon" aria-hidden="true"></span>
      <span class="visually-hidden">Next</span>
    </button>
  </div>





<div class="container mt-5">

<div class="row text-center mb-5"><h2>Login</h2></div>

<div class="row">
    <div class="col-md-4 col-12">
        <div class="card" style="width: 100%">
            <img style="height: 250px;width:100%;" src="{{ asset('storage/images/pat.png') }}" class="card-img-top" alt="...">
            <div class="card-body text-center">
              <h5 class="card-title">Pharmacy User</h5>
              <a href="{{ route('pharmacyuserloginpage') }}" class="btn btn-primary">Login</a>
            </div>
          </div>
    </div>
    <div class="col-md-4 col-12">
        <div class="card" style="width: 100%">
            <img style="height: 250px;width:100%;"  src="{{ asset('storage/images/admin.png') }}" class="card-img-top" alt="...">
            <div class="card-body text-center">
              <h5 class="card-title">Admin</h5>
              <a href="/adminlogin" class="btn btn-primary">Login</a>
            </div>
          </div>
    </div>
    <div class="col-md-4 col-12">
        <div class="card" style="width: 100%">
            <img style="height: 250px;width:100%;"  src="{{ asset('storage/images/delivery.webp') }}" class="card-img-top" alt="...">
            <div class="card-body text-center">
              <h5 class="card-title">Delivery Man</h5>
              <a href="#" class="btn btn-primary">Login</a>
            </div>
          </div>
    </div>
</div>
</div>

















  @endsection