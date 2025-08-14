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
            <div class="row ">

                <div class="table table-responsive"> 
                <table class="table table-responsive">
                    <tr>
<th>Id</th>
<th>Brand</th>
<th>Med-Name</th>
<th>BatchNo.</th>
<th>Qty</th>
<th>Category</th>
<th>Purchase Price</th>
<th>Sell Price</th>
<th>Exp Date</th>
<th>Created At</th>
<th colspan='2' class="text-center">Action</th>
                    </tr>
<tdata>
    <tr>
@foreach ($datas as $data)
    <td>{{$data->id}}</td>
    <td>{{$data->brand}}</td>
    <td>{{$data->med_name}}</td>
    <td>{{$data->batch_num}}</td>
    <td>{{$data->qty}}</td>
    <td>{{$data->category}}</td>
    <td>{{$data->purchase_price}}</td>
    <td>{{$data->sell_price}}</td>
    <td>{{$data->exp_date}}</td>
    <td>{{$data->created_at}}</td>
    <td><a href="{{ route('editmed',['id'=> $data->id]) }}" class="btn btn-success">Edit</a></td>
    <td><a href="{{ route('delmed',['id' => $data->id]) }}" class="btn btn-danger">Delete</a></td>

@endforeach
</tdata>
</tr>
                </table>
            </div>
            </div>
          </div>
      
    

@endsection