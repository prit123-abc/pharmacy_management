@extends('admin.layouts.main')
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
                </span> Add Medicines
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
                <form action="{{ route('addmeduser') }}" method="post">
                    @csrf
                    <div class="mb-3">
                      <label for="exampleInputEmail1" class="form-label">Brand Name</label>
                      <select class="form-control px-5" name="brand">
                        <option selected disabled>--Select Brand--</option>
@foreach ($datas as $data)
    <option value="{{ $data->brand }}">{{$data->brand}}</option>
@endforeach


                      </select>
                      {{-- <div id="emailHelp" class="form-text">We'll never share your email with anyone else.</div> --}}
                    </div>


                    <div class="mb-3">

                      <label for="exampleInputEmail1" class="form-label">Med Name</label>
                      <input type="text" name="med_name" class="form-control" id="exampleInputEmail1" aria-describedby="emailHelp">
                      {{-- <div id="emailHelp" class="form-text">We'll never share your email with anyone else.</div> --}}
                    </div>
                    <div class="mb-3">

                      <label for="exampleInputEmail1" class="form-label">Batch Number</label>
                      <input type="text" name="batch_num" class="form-control" id="exampleInputEmail1" aria-describedby="emailHelp">
                      {{-- <div id="emailHelp" class="form-text">We'll never share your email with anyone else.</div> --}}
                    </div>
                    <div class="mb-3">

                      <label for="exampleInputEmail1" class="form-label">Med Qty</label>
                      <input type="text" name="med_qty" class="form-control" id="exampleInputEmail1" aria-describedby="emailHelp">
                      {{-- <div id="emailHelp" class="form-text">We'll never share your email with anyone else.</div> --}}
                    </div>
                    <div class="mb-3">

                      <label for="exampleInputEmail1" class="form-label">Category</label>
                      <select class="form-control px-5" name="category">
                        <option selected disabled>--Select Category--</option>
    <option value="tablet">Tablet</option>
    <option value="syrup">Syrup</option>
    <option value="injection">Injection</option>
    <option value="tube">Tube</option>
                      </select>                      {{-- <div id="emailHelp" class="form-text">We'll never share your email with anyone else.</div> --}}
                    </div>
                    <div class="mb-3">

                      <label for="exampleInputEmail1" class="form-label">Purchase Price</label>
                      <input type="text" name="purchase_price" class="form-control" id="exampleInputEmail1" aria-describedby="emailHelp">
                      {{-- <div id="emailHelp" class="form-text">We'll never share your email with anyone else.</div> --}}
                    </div>
                    <div class="mb-3">

                      <label for="exampleInputEmail1" class="form-label">Selling Price</label>
                      <input type="text" name="sell_price" class="form-control" id="exampleInputEmail1" aria-describedby="emailHelp">
                      {{-- <div id="emailHelp" class="form-text">We'll never share your email with anyone else.</div> --}}
                    </div>
                    <div class="mb-3">

                      <label for="exampleInputEmail1" class="form-label">Expiry Date</label>
                      <input type="text" name="exp_date" class="form-control" id="exampleInputEmail1" aria-describedby="emailHelp">
                      {{-- <div id="emailHelp" class="form-text">We'll never share your email with anyone else.</div> --}}
                    </div>
                    <button type="submit"  class="btn btn-primary">Submit</button>
                  </form>
            </div>
          </div>
      
    

@endsection