@extends('layouts.lms-master')

@section('title', 'Peerless Hospitals | Dashboard')

@section('content')

  <section class="content">
    <div class="container-fluid">
      <div class="dashboard-header">
        <h2>System Overview</h2>
        <p>Welcome back! Here's what's happening today.</p>
      </div>

      <div class="row">
        <!-- Contact Us Card -->
        <div class="col-xl-4 col-md-6 mb-4">
          <div class="stat-card">
            <div class="stat-card-header">
              <div class="stat-card-icon icon-contact">
                <i class="fa-solid fa-envelope-circle-check"></i>
              </div>
              <h3 class="stat-card-title">Contact Us</h3>
            </div>
            <ul class="stat-list">
              <li class="stat-list-item">
                <span class="stat-label">Total Volume (Year)</span>
                <span class="stat-count-badge count-primary">{{$Total_Con}}</span>
              </li>
              <li class="stat-list-item">
                <span class="stat-label">Monthly Traffic</span>
                <span class="stat-count-badge count-soft">{{$Total_Con_Month}}</span>
              </li>
              <li class="stat-list-item">
                <span class="stat-label">New Today</span>
                <span class="stat-count-badge count-soft">{{$Total_Con_day}}</span>
              </li>
            </ul>
            <a href="{{url('/View-Contact')}}" class="stat-card-link">
              View Detailed Leads <i class="fa-solid fa-arrow-right"></i>
            </a>
          </div>
        </div>

        <!-- General Enquiry Card -->
        <div class="col-xl-4 col-md-6 mb-4">
          <div class="stat-card">
            <div class="stat-card-header">
              <div class="stat-card-icon icon-enquiry">
                <i class="fa-solid fa-envelope-open-text"></i>
              </div>
              <h3 class="stat-card-title">General Enquiry</h3>
            </div>
            <ul class="stat-list">
              <li class="stat-list-item">
                <span class="stat-label">Total Volume (Year)</span>
                <span class="stat-count-badge count-primary">{{$Total_Enq}}</span>
              </li>
              <li class="stat-list-item">
                <span class="stat-label">Monthly Traffic</span>
                <span class="stat-count-badge count-soft">{{$Total_Enq_Month}}</span>
              </li>
              <li class="stat-list-item">
                <span class="stat-label">New Today</span>
                <span class="stat-count-badge count-soft">{{$Total_Enq_day}}</span>
              </li>
            </ul>
            <a href="{{url('/View-Enquiry')}}" class="stat-card-link">
              View Detailed Leads <i class="fa-solid fa-arrow-right"></i>
            </a>
          </div>
        </div>

        <!-- International Enquiry Card -->
        <div class="col-xl-4 col-md-6 mb-4">
          <div class="stat-card">
            <div class="stat-card-header">
              <div class="stat-card-icon icon-intl">
                <i class="fa-solid fa-envelopes-bulk"></i>
              </div>
              <h3 class="stat-card-title">International Enquiry</h3>
            </div>
            <ul class="stat-list">
              <li class="stat-list-item">
                <span class="stat-label">Total Volume (Year)</span>
                <span class="stat-count-badge count-primary">{{$Total_Intl}}</span>
              </li>
              <li class="stat-list-item">
                <span class="stat-label">Monthly Traffic</span>
                <span class="stat-count-badge count-soft">{{$Total_Intl_Month}}</span>
              </li>
              <li class="stat-list-item">
                <span class="stat-label">New Today</span>
                <span class="stat-count-badge count-soft">{{$Total_Intl_day}}</span>
              </li>
            </ul>
            <a href="{{url('/View-International')}}" class="stat-card-link">
              View Detailed Leads <i class="fa-solid fa-arrow-right"></i>
            </a>
          </div>
        </div>

        <!-- Feedback Card -->
        <div class="col-xl-4 col-md-6 mb-4">
          <div class="stat-card">
            <div class="stat-card-header">
              <div class="stat-card-icon icon-feedback">
                <i class="fa-solid fa-comments"></i>
              </div>
              <h3 class="stat-card-title">Feedback</h3>
            </div>
            <ul class="stat-list">
              <li class="stat-list-item">
                <span class="stat-label">Total Received (Year)</span>
                <span class="stat-count-badge count-primary">{{$Total_Feed}}</span>
              </li>
              <li class="stat-list-item">
                <span class="stat-label">Monthly Performance</span>
                <span class="stat-count-badge count-soft">{{$Total_Feed_Month}}</span>
              </li>
              <li class="stat-list-item">
                <span class="stat-label">New Today</span>
                <span class="stat-count-badge count-soft">{{$Total_Feed_Day}}</span>
              </li>
            </ul>
            <a href="{{url('/View-Feedback')}}" class="stat-card-link">
              Analyze Feedback <i class="fa-solid fa-arrow-right"></i>
            </a>
          </div>
        </div>

        <!-- Tie-ups Card -->
        <div class="col-xl-4 col-md-6 mb-4">
          <div class="stat-card">
            <div class="stat-card-header">
              <div class="stat-card-icon icon-tieup">
                <i class="fa-solid fa-users-between-lines"></i>
              </div>
              <h3 class="stat-card-title">Corporate Tie-ups</h3>
            </div>
            <ul class="stat-list">
              <li class="stat-list-item">
                <span class="stat-label">Total Partners (Year)</span>
                <span class="stat-count-badge count-primary">{{$Total_Tieup}}</span>
              </li>
              <li class="stat-list-item">
                <span class="stat-label">Monthly Onboarding</span>
                <span class="stat-count-badge count-soft">{{$Total_Tieup_Month}}</span>
              </li>
              <li class="stat-list-item">
                <span class="stat-label">New Today</span>
                <span class="stat-count-badge count-soft">{{$Total_Tieup_Day}}</span>
              </li>
            </ul>
            <a href="{{url('/View-Tieup')}}" class="stat-card-link">
              Manage Tie-ups <i class="fa-solid fa-arrow-right"></i>
            </a>
          </div>
        </div>

        <!-- Appointment Request Card -->
        <div class="col-xl-4 col-md-6 mb-4">
          <div class="stat-card">
            <div class="stat-card-header">
              <div class="stat-card-icon icon-appointment">
                <i class="fa-regular fa-comment-dots"></i>
              </div>
              <h3 class="stat-card-title">Appointment Request</h3>
            </div>
            <ul class="stat-list">
              <li class="stat-list-item">
                <span class="stat-label">Total Requests (Year)</span>
                <span class="stat-count-badge count-primary">{{$Total_Request}}</span>
              </li>
              <li class="stat-list-item">
                <span class="stat-label">Monthly Volume</span>
                <span class="stat-count-badge count-soft">{{$Total_Request_Month}}</span>
              </li>
              <li class="stat-list-item">
                <span class="stat-label">New Today</span>
                <span class="stat-count-badge count-soft">{{$Total_Request_Day}}</span>
              </li>
            </ul>
            <a href="{{url('/View-Appointment-Request')}}" class="stat-card-link">
              Process Requests <i class="fa-solid fa-arrow-right"></i>
            </a>
          </div>
        </div>
      </div>
    </div>
  </section>

@endsection