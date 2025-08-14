@extends('admin.layouts.main')
@section('main-section')

<div class="page-header">
  <h3 class="page-title">
    <span class="page-title-icon bg-gradient-primary text-white me-2">
      <i class="mdi mdi-home"></i>
    </span> Add Medicines
  </h3>
</div>

<div class="row">
  <form action="{{ route('generateinvoice') }}" method="post">
    @csrf

    <div id="medicine-container">
      <div class="medicine-row border p-3 mb-3">
        <div class="mb-3">
          <label class="form-label">Brand Name</label>
          <select class="form-control px-5" name="brand[]">
            <option selected disabled>--Select Brand--</option>
            @foreach ($datas as $data)
              <option value="{{ $data->brand }}">{{ $data->brand }}</option>
            @endforeach
          </select>
        </div>

        <div class="mb-3">
          <label class="form-label">Med Name</label>
          <input type="text" name="med_name[]" class="form-control">
        </div>

        <div class="mb-3">
          <label class="form-label">Batch Number</label>
          <input type="text" name="batch_num[]" class="form-control">
        </div>

        <div class="mb-3">
          <label class="form-label">Med Qty</label>
          <input type="text" name="med_qty[]" class="form-control">
        </div>

        <div class="mb-3">
          <label class="form-label">Category</label>
          <select class="form-control px-5" name="category[]">
            <option selected disabled>--Select Category--</option>
            <option value="tablet">Tablet</option>
            <option value="syrup">Syrup</option>
            <option value="injection">Injection</option>
            <option value="tube">Tube</option>
          </select>
        </div>

        <div class="mb-3">
          <label class="form-label">Purchase Price</label>
          <input type="text" name="purchase_price[]" class="form-control">
        </div>

        <div class="mb-3">
          <label class="form-label">Selling Price</label>
          <input type="text" name="sell_price[]" class="form-control">
        </div>

        <div class="mb-3">
          <label class="form-label">Expiry Date</label>
          <input type="text" name="exp_date[]" class="form-control">
        </div>

        <button type="button" class="btn btn-danger remove-row">Remove</button>
      </div>
    </div>

    <button type="button" id="add-btn" class="btn btn-success mt-3">Add</button>
    <button type="submit" class="btn btn-primary mt-3">Submit</button>

  </form>
</div>

{{-- Script to duplicate medicine rows --}}
<script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
<script>
$(document).ready(function(){

    // Add new medicine row
    $("#add-btn").click(function(){
        let clone = $(".medicine-row").first().clone();
        clone.find("input").val(""); // clear all inputs
        clone.find("select").prop('selectedIndex',0); // reset selects
        $("#medicine-container").append(clone);
    });

    // Remove a medicine row
    $(document).on("click", ".remove-row", function(){
        if ($(".medicine-row").length > 1) {
            $(this).closest(".medicine-row").remove();
        } else {
            alert("At least one medicine form must remain.");
        }
    });

});
</script>

@endsection
