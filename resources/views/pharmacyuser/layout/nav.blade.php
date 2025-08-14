<nav class="navbar default-layout-navbar col-lg-12 col-12 p-0 fixed-top d-flex flex-row">
    <div class="text-center navbar-brand-wrapper d-flex align-items-center justify-content-start">
      <a class="navbar-brand brand-logo" href="/admindashboard"><img style="width: 100px;height: 80px;margin-top:15px;margin-bottom:20px;margin-left:30px;" src="{{asset('images/logo.webp')}}" alt="logo" /></a>
      <a class="navbar-brand brand-logo-mini" href="/admindashboard"><img src="{{asset('images/logo-mini.svg')}}" alt="logo" /></a>
    </div>
    <div style="height: 100px;" class="navbar-menu-wrapper d-flex align-items-stretch">
      <button class="navbar-toggler navbar-toggler align-self-center" type="button" data-toggle="minimize">
        <span class="mdi mdi-menu"></span>
      </button>
      <style>
        .gradient-text {
          margin-left: 10px;
          margin-top: 33px;
          font-size: 24px;
          font-weight: bold;
          background: linear-gradient(270deg, #1de9b6, #1dc4e9, #5c6bc0, #ab47bc);
          background-size: 600% 600%;
          -webkit-background-clip: text;
          -webkit-text-fill-color: transparent;
          animation: gradientShift 6s ease infinite;
        }
    
        @media(max-width:992px){
            .gradient-text{   
            display: none;
        }}
    
        @keyframes gradientShift {
          0% {
            background-position: 0% 50%;
          }
          50% {
            background-position: 100% 50%;
          }
          100% {
            background-position: 0% 50%;
          }
        }
      </style>
     <h3 style="margin-left: 80px;margin-top: 33px;" class="gradient-text">Pharmacy Management System</h3>
      <ul class="navbar-nav navbar-nav-right">
        <li class="nav-item nav-profile dropdown">
          <a class="nav-link dropdown-toggle" id="profileDropdown" href="#" data-bs-toggle="dropdown" aria-expanded="false">
            <div class="nav-profile-img">
              <img src="{{asset('images/faces/face1.jpg')}}" alt="image">
              <span class="availability-status online"></span>
            </div>
            <div class="nav-profile-text">
              <p class="mb-1 text-black">Mr. {{  strtoupper(Auth::guard('pharmacyuser')->user()->name) }}</p>
            </div>
          </a>
          <div class="dropdown-menu navbar-dropdown" aria-labelledby="profileDropdown">
            {{-- <a class="dropdown-item" href="#">
              <i class="mdi mdi-cached me-2 text-success"></i> Activity Log </a>
            <div class="dropdown-divider"></div> --}}
            
            <form class="dropdown-item " method="post" action="{{route('userlogout')}}">
              @csrf
       <button name="submit" class="btn btn-danger" type="submit"> Signout </button>
            </form>
          </div>
        </li>
        
      </ul>
      <button class="navbar-toggler navbar-toggler-right d-lg-none align-self-center" type="button" data-toggle="offcanvas">
        <span class="mdi mdi-menu"></span>
      </button>
    </div>
  </nav>