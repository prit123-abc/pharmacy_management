@extends('layout.main')

@section('main-content')

@if(session('error'))
<div class="alert alert-danger">
    {{ session('error') }}
</div>
@endif

<style> 
  .login-card {
      width: 100%;
      max-width: 400px;
      padding: 2rem;
      box-shadow: 0 0 20px rgba(0, 0, 0, 0.05);
      border-radius: 12px;
      background-color: white;
  }
</style>

<div class="d-flex justify-content-center align-items-center vh-100">
  <div class="login-card">
    <h4 class="text-center mb-4">Login to Your Account</h4>
    <form method="post" action="{{ route('pharmacyuserlogin') }}">
      @csrf
      <div class="mb-3">
        <label for="email" class="form-label">Email address</label>
        <input type="email" name="email" id="email" class="form-control" required autofocus>
      </div>
      <div class="mb-3">
        <label for="password" class="form-label">Password</label>
        <input type="password" name="password" id="password" class="form-control" required>
      </div>
      <button type="submit" class="btn btn-primary w-100">Login</button>
    </form>
  </div>
</div>

@endsection
