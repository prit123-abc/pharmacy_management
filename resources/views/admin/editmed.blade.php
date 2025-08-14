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

@push('name')
  {{ Auth::guard('admin')->name }}
@endpush
@push('adminhome')
  {{ route('admin.admindashboard') }}
@endpush

{{-- medicine sidebar --}}
@push('nav2h')
   Medicine  
@endpush


{{--  --}}
@push('nav2h1')
   Medicine Brand 
@endpush
@push('nav2l1')
{{route('addmedbrand')}}
@endpush
{{--  --}}

@push('nav2h2')
  Add Medicine  
@endpush
@push('nav2l2')
{{route('addmedpage')}}
@endpush
{{--  --}}




@push('nav2h3')
  All Medicines  
@endpush
@push('nav2l3')
{{ route('showallmed') }}
@endpush

{{-- patient related sidebar --}}
@push('nav3h')
Pharmacy User
@endpush
{{-- delivery related sidebar --}}
@push('nav4h')
Delivery Boy Hub
@endpush


  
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
                <form action="{{ route('updatemed',['id'=>$data->id ])}}" method="post">
                    @csrf
                    <div class="mb-3">
                      <label for="exampleInputEmail1" class="form-label">Brand Name</label>
                      <select class="form-control px-5" name="brand">
                        <option  disabled>--Select Brand--</option>
                        {{-- <option selected value="{{ $data->brand }}">{{$data->brand}}</option> --}}
                        @foreach ($brands as $brand)
                        <option selected value="{{ $brand->brand }}">{{$data->brand}}</option>

@endforeach


                      </select>
                      {{-- <div id="emailHelp" class="form-text">We'll never share your email with anyone else.</div> --}}
                    </div>


                    <div class="mb-3">

                      <label for="exampleInputEmail1" class="form-label">Med Name</label>
                      <input type="text" name="med_name" class="form-control" value="{{ $data->med_name }}" id="exampleInputEmail1" aria-describedby="emailHelp">
                      {{-- <div id="emailHelp" class="form-text">We'll never share your email with anyone else.</div> --}}
                    </div>
                    <div class="mb-3">

                      <label for="exampleInputEmail1" class="form-label">Batch Number</label>
                      <input type="text" name="batch_num" class="form-control" value="{{ $data->batch_num }}" id="exampleInputEmail1" aria-describedby="emailHelp">
                      {{-- <div id="emailHelp" class="form-text">We'll never share your email with anyone else.</div> --}}
                    </div>
                    <div class="mb-3">

                      <label for="exampleInputEmail1" class="form-label">Med Qty</label>
                      <input type="text" name="med_qty" class="form-control" value="{{ $data->qty }}" id="exampleInputEmail1" aria-describedby="emailHelp">
                      {{-- <div id="emailHelp" class="form-text">We'll never share your email with anyone else.</div> --}}
                    </div>
                    <div class="mb-3">

                      <label for="exampleInputEmail1" class="form-label">Category</label>
                      <select class="form-control px-5" name="category">
                        <option selected >{{ $data->category }}</option>
    <option value="tablet">Tablet</option>
    <option value="syrup">Syrup</option>
    <option value="injection">Injection</option>
    <option value="tube">Tube</option>
                      </select>                      {{-- <div id="emailHelp" class="form-text">We'll never share your email with anyone else.</div> --}}
                    </div>
                    <div class="mb-3">

                      <label for="exampleInputEmail1" class="form-label">Purchase Price</label>
                      <input type="text" name="purchase_price" class="form-control" value="{{ $data->purchase_price }}" id="exampleInputEmail1" aria-describedby="emailHelp">
                      {{-- <div id="emailHelp" class="form-text">We'll never share your email with anyone else.</div> --}}
                    </div>
                    <div class="mb-3">

                      <label for="exampleInputEmail1" class="form-label">Selling Price</label>
                      <input type="text" name="sell_price" class="form-control" value="{{ $data->sell_price }}" id="exampleInputEmail1" aria-describedby="emailHelp">
                      {{-- <div id="emailHelp" class="form-text">We'll never share your email with anyone else.</div> --}}
                    </div>
                    <div class="mb-3">

                      <label for="exampleInputEmail1" class="form-label">Expiry Date</label>
                      <input type="text" name="exp_date" class="form-control" value="{{ $data->exp_date }}" id="exampleInputEmail1" aria-describedby="emailHelp">
                      {{-- <div id="emailHelp" class="form-text">We'll never share your email with anyone else.</div> --}}
                    </div>
                    <button type="submit"  class="btn btn-primary">Submit</button>
                  </form>
            </div>
          </div>
      
    

@endsection