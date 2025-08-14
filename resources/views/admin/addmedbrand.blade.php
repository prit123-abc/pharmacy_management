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
                </span> Add Medicine Brands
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
                <form action="{{ route('addmedbrand') }}" method="post">
                    @csrf
                    <div class="mb-3">
                      <label for="exampleInputEmail1" class="form-label">Brand Name</label>
                      <input type="text" name="brand" class="form-control" id="exampleInputEmail1" aria-describedby="emailHelp">
                      {{-- <div id="emailHelp" class="form-text">We'll never share your email with anyone else.</div> --}}
                    </div>
                
                   
                    <button type="submit"  class="btn btn-primary">Submit</button>
                  </form>











            </div>
        
            
          </div>
      
    

@endsection