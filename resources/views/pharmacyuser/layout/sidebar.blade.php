<nav style="margin-top: 15px;" class="sidebar sidebar-offcanvas" id="sidebar">
    <ul class="nav">
      <li class="nav-item nav-profile">
        <a href="#" class="nav-link">
          <div class="nav-profile-image">
            <img src="{{asset('images/faces/face1.jpg')}}" alt="profile" />
            <span class="login-status online"></span>
            <!--change to offline or busy as needed-->
          </div>
          <div class="nav-profile-text d-flex flex-column">
            <span class="font-weight-bold mb-2">MR. {{  strtoupper(Auth::guard('pharmacyuser')->user()->name) }}</span>
            {{-- <span class="text-secondary text-small">Project Manager</span> --}}
          </div>
          <i class="mdi mdi-bookmark-check text-success nav-profile-badge"></i>
        </a>
      </li>
      <li class="nav-item">
        <a class="nav-link" href=" {{ route('pharmacyuserdashboard') }}">
          <span class="menu-title">Dashboard</span>
          <i class="mdi mdi-home menu-icon"></i>
        </a>
      </li>
      <li class="nav-item">
        <a class="nav-link" data-bs-toggle="collapse" href="#ui-basic" aria-expanded="false" aria-controls="ui-basic">
          <span class="menu-title">   Medicine  </span>
          <i class="menu-arrow"></i>
          {{-- <i class="mdi mdi-crosshairs-gps menu-icon"></i> --}}
        </a>
        <div class="collapse" id="ui-basic">
          <ul class="nav flex-column sub-menu">
            <li class="nav-item">
              <a class="nav-link" href="{{route('addmedbranduserpage')}}">  Medicine Brand </a>
            </li>
            <li class="nav-item">
              <a class="nav-link" href="{{route('addmeduserpage')}} ">  Add Medicine </a>
            </li>
            <li class="nav-item">
              <a class="nav-link" href=" {{ route('showallmeduser') }}">  All Medicines </a>
            </li>
          </ul>
        </div>
      </li>
      <li class="nav-item">
        <a class="nav-link" href=" {{ route('pharmacyuserprofile') }}">
          <span class="menu-title">Pharmacy User</span>
          <i class="mdi mdi-home menu-icon"></i>
        </a>
      </li>
      {{-- <li class="nav-item">
        <a class="nav-link" data-bs-toggle="collapse" href="{{ route('pharmacyuserprofile') }}" aria-expanded="false" aria-controls="icons">
          <span class="menu-title"></span>
          <i class="mdi mdi-contacts menu-icon"></i>
        </a>
       
      </li> --}}
     
      {{-- <li class="nav-item">
        <a class="nav-link" data-bs-toggle="collapse" href="#auth" aria-expanded="false" aria-controls="auth">
          <span class="menu-title">User Pages</span>
          <i class="menu-arrow"></i>
          <i class="mdi mdi-lock menu-icon"></i>
        </a>
        <div class="collapse" id="auth">
          <ul class="nav flex-column sub-menu">
            <li class="nav-item">
              <a class="nav-link" href="pages/samples/blank-page.html"> Blank Page </a>
            </li>
            <li class="nav-item">
              <a class="nav-link" href="pages/samples/login.html"> Login </a>
            </li>
            <li class="nav-item">
              <a class="nav-link" href="pages/samples/register.html"> Register </a>
            </li>
            <li class="nav-item">
              <a class="nav-link" href="pages/samples/error-404.html"> 404 </a>
            </li>
            <li class="nav-item">
              <a class="nav-link" href="pages/samples/error-500.html"> 500 </a>
            </li>
          </ul>
        </div>
      </li> --}}
      <li class="nav-item">
        <a class="nav-link" data-bs-toggle="collapse" href="#ui-basic1" aria-expanded="false" aria-controls="ui-basic">
          <span class="menu-title">   Invoice Hub  </span>
          <i class="menu-arrow"></i>
          {{-- <i class="mdi mdi-crosshairs-gps menu-icon"></i> --}}
        </a>
        <div class="collapse" id="ui-basic1">
          <ul class="nav flex-column sub-menu">
            <li class="nav-item">
              <a class="nav-link" href="{{route('pharmacyusergeninvoice')}}"> Generate Invoice </a>
            </li>
            <li class="nav-item">
              <a class="nav-link" href="{{route('allinvoice')}} ">ALL Invoices</a>
            </li>
            {{-- <li class="nav-item">
              <a class="nav-link" href=" {{ route('showallmeduser') }}">  All Medicines </a>
            </li> --}}
          </ul>
        </div>
      </li>
    </ul>
  </nav>