@extends('pharmacyuser.layout.main')
@section('main-section')
@if(session('error'))
<div class="alert alert-danger">
  {{ session('error') }}
</div>
@endif
@if(session('msg'))
<div class="alert alert-success">
  {{ session('msg') }}
</div>
@endif



  
            <div class="page-header">
              <h3 class="page-title">
                <span class="page-title-icon bg-gradient-primary text-white me-2">
                  <i class="mdi mdi-home"></i>
                </span> Edit User {{ Strtoupper(Auth::guard('pharmacyuser')->user()->name) }} Profile
              </h3>
              <nav aria-label="breadcrumb">
                <ul class="breadcrumb">
                  <li class="breadcrumb-item active" aria-current="page">
                    <span></span>Overview <i class="mdi mdi-alert-circle-outline icon-sm text-primary align-middle"></i>
                  </li>
                </ul>
              </nav>
            </div>
            <div class="row">
                <form action="{{ route('pharmacyuserprofileupdate') }}" method="post">
                    @csrf
                      <div class="mb-3">

                      <label for="exampleInputEmail1" class="form-label">Name</label>
                      <input type="text" name="name" class="form-control" id="exampleInputEmail1" value="{{ $datas->name }}" aria-describedby="emailHelp">
                      {{-- <div id="emailHelp" class="form-text">We'll never share your email with anyone else.</div> --}}
                    </div>
                    <div class="mb-3">

                      <label for="exampleInputEmail1" class="form-label">Email</label>
                      <input type="text" name="email" class="form-control" id="exampleInputEmail1" value="{{ $datas->email }}" aria-describedby="emailHelp">
                      {{-- <div id="emailHelp" class="form-text">We'll never share your email with anyone else.</div> --}}
                    </div>
                    <div class="mb-3">

                      <label for="exampleInputEmail1" class="form-label">Old Password</label>
                      <input type="text" name="oldpassword" class="form-control" id="exampleInputEmail1" value="" aria-describedby="emailHelp">
                      {{-- <div id="emailHelp" class="form-text">We'll never share your email with anyone else.</div> --}}
                    </div>
                    <div class="mb-3">

                      <label for="exampleInputEmail1" class="form-label">New Password</label>
                      <input type="text" name="password" class="form-control" id="exampleInputEmail1" placeholder="New Password" aria-describedby="emailHelp">
                      {{-- <div id="emailHelp" class="form-text">We'll never share your email with anyone else.</div> --}}
                    </div>
                  
                    <div class="mb-3">

                      <label for="exampleInputEmail1" class="form-label">Mobile</label>
                      <input type="text" name="mobile" class="form-control" id="exampleInputEmail1" value="{{ $datas->mobile }}" aria-describedby="emailHelp">
                      {{-- <div id="emailHelp" class="form-text">We'll never share your email with anyone else.</div> --}}
                    </div>
                   
                    <button type="submit"  class="btn btn-primary">Submit</button>
                  </form>
            </div>
          </div>
      
    

@endsection