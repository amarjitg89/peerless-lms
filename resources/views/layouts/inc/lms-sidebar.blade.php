<aside class="main-sidebar sidebar-dark-primary elevation-4">
  <!-- Sidebar -->
  <div class="sidebar">
    <!-- Sidebar user (optional) -->
    <div class="user-panel mt-3 pb-3 mb-3 d-flex">

      <div class="info" style="color:#FFFFFF;">
        Welcome {{ ucwords(Cookie::get('Unamelms'))}}
      </div>
    </div>
    <!-- SidebarSearch Form -->

    <!-- Sidebar Menu -->
    <nav class="mt-2">
      <ul class="nav nav-pills nav-sidebar flex-column" data-widget="treeview" role="menu" data-accordion="false">

        <li class="nav-item">
          <a href="{{url('/Home')}}" class="nav-link {{Request::is('Home') ? 'active' : ''}}">
            <i class="nav-icon fa-solid fa-house {{Request::is('Home') ? 'fa-beat' : ''}}"></i>
            <p>Home</p>
          </a>
        </li>

        @if(Cookie::get('Utypelms') == 1)

          <li class="nav-item">
            <a href="{{url('/Dashboard')}}" class="nav-link {{Request::is('Dashboard') ? 'active' : ''}}">
              <i class="nav-icon fa-solid fa-gauge {{Request::is('Dashboard') ? 'fa-beat' : ''}}"></i>
              <p>Dashboard</p>
            </a>
          </li>


          <li
            class="nav-item {{Request::is('View-Contact') || Request::is('View-Enquiry') || Request::is('View-International') || Request::is('View-Feedback') || Request::is('View-Tieup') ? 'menu-open' : ''}}">
            <a href="#"
              class="nav-link {{Request::is('View-Contact') || Request::is('View-Enquiry') || Request::is('View-International') || Request::is('View-Feedback') || Request::is('View-Tieup') ? 'active' : ''}}">
              <i
                class="nav-icon fa-solid fa-users {{Request::is('View-Contact') || Request::is('View-Enquiry') || Request::is('View-International') || Request::is('View-Feedback') || Request::is('View-Tieup') ? 'fa-beat' : ''}}"></i>
              <p>
                Leads
                <i class="fas fa-angle-left right"></i>
              </p>
            </a>
            <ul class="nav nav-treeview">

              <li class="nav-item">
                <a href="{{url('/View-Contact')}}" class="nav-link {{Request::is('View-Contact') ? 'active' : ''}}">
                  <i class="nav-icon far fa-circle"></i>
                  <p>Contact Us Form</p>
                </a>
              </li>

              <li class="nav-item">
                <a href="{{url('/View-Enquiry')}}" class="nav-link {{Request::is('View-Enquiry') ? 'active' : ''}}">
                  <i class="nav-icon far fa-circle"></i>
                  <p>General Enquiry</p>
                </a>
              </li>
              <li class="nav-item">
                <a href="{{url('/View-International')}}"
                  class="nav-link {{Request::is('View-International') ? 'active' : ''}}">
                  <i class="nav-icon far fa-circle"></i>
                  <p>International Enquiry</p>
                </a>
              </li>
              <li class="nav-item">
                <a href="{{url('/View-Feedback')}}" class="nav-link {{Request::is('View-Feedback') ? 'active' : ''}}">
                  <i class="nav-icon far fa-circle"></i>
                  <p>Feedback</p>
                </a>
              </li>
              <li class="nav-item">
                <a href="{{url('/View-Tieup')}}" class="nav-link {{Request::is('View-Tieup') ? 'active' : ''}}">
                  <i class="nav-icon far fa-circle"></i>
                  <p>Corporate Tie-ups</p>
                </a>
              </li>

            </ul>
          </li>




          <li
            class="nav-item {{Request::is('View-Complete-Booking') || Request::is('View-Pending-Booking') || Request::is('View-Appointment-Request') || Request::is('CMS/Primary-Implant-Edit/*') || Request::is('CMS/Revision-Implant-Add') || Request::is('CMS/Revision-Implant-Edit/*') ? 'menu-open' : ''}}">
            <a href="#"
              class="nav-link {{Request::is('View-Complete-Booking') || Request::is('View-Pending-Booking') || Request::is('View-Appointment-Request') ? 'active' : ''}}">
              <i
                class="nav-icon fa-solid fa-calendar-check {{Request::is('View-Complete-Booking') || Request::is('View-Pending-Booking') || Request::is('View-Appointment-Request') ? 'fa-beat' : ''}}"></i>
              <p>
                Appointments
                <i class="fas fa-angle-left right"></i>
              </p>
            </a>
            <ul class="nav nav-treeview">

              <li class="nav-item">
                <a href="{{url('/View-Complete-Booking')}}"
                  class="nav-link {{Request::is('View-Complete-Booking') ? 'active' : ''}}">
                  <i class="nav-icon far fa-circle"></i>
                  <p>Completed</p>
                </a>
              </li>

              <li class="nav-item">
                <a href="{{url('/View-Pending-Booking')}}"
                  class="nav-link {{Request::is('View-Pending-Booking') ? 'active' : ''}}">
                  <i class="nav-icon far fa-circle"></i>
                  <p>Pending</p>
                </a>
              </li>

              <li class="nav-item">
                <a href="{{url('/View-Appointment-Request')}}"
                  class="nav-link {{Request::is('View-Appointment-Request') ? 'active' : ''}}">
                  <i class="nav-icon far fa-circle"></i>
                  <p>Appointment Request</p>
                </a>
              </li>

            </ul>
          </li>



          <li class="nav-item">
            <a href="{{url('/View-Inpatient')}}" class="nav-link {{Request::is('View-Inpatient') ? 'active' : ''}}">
              <i class="nav-icon fa-solid fa-person-cane {{Request::is('View-Inpatient') ? 'fa-beat' : ''}}"></i>
              <p>Inpatient</p>
            </a>
          </li>

        @elseif (Cookie::get('Utypelms') == 2)

          <li class="nav-item">
            <a href="{{url('/View-Landing')}}" class="nav-link {{Request::is('View-Landing') ? 'active' : ''}}">
              <i class="nav-icon fa-solid fa-message {{Request::is('View-Landing') ? 'fa-beat' : ''}}"></i>
              <p>Landing Page Enquiry</p>
            </a>
          </li>

        @endif


        <li class="nav-item">
          <a href="{{url('/logout')}}" class="nav-link">
            <i class="nav-icon fas fa-power-off"></i>
            <p>
              Logout

            </p>
          </a>
        </li>




      </ul>
    </nav>
    <!-- /.sidebar-menu -->
  </div>
  <!-- /.sidebar -->
</aside>