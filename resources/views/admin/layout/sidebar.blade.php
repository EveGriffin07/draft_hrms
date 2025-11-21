<aside class="sidebar">

  {{-- Dashboard --}}
  <div class="sidebar-group {{ request()->is('admin/dashboard') ? 'open' : '' }}">
    <a href="{{ url('/admin/dashboard') }}" class="sidebar-toggle {{ request()->is('admin/dashboard') ? 'active' : '' }}">
      <div class="left"><i class="fa-solid fa-chart-pie"></i><span>Dashboard</span></div>
      <i class="fa-solid fa-chevron-right arrow"></i>
    </a>
    <ul class="submenu">
          <li><a href="{{ route('admin.dashboard') }}">Dashboard Overview</a></li>

<li><a href="{{ route('admin.dashboard.announcement.add') }}">Add Announcement</a></li>

<li><a href="{{ route('admin.dashboard.announcement.view') }}">View Announcement</a></li>

        </ul>
  </div>

  {{-- Recruitment --}}
  <div class="sidebar-group">
    <a href="#" class="sidebar-toggle">
      <div class="left"><i class="fa-solid fa-briefcase"></i><span>Recruitment</span></div>
      <i class="fa-solid fa-chevron-right arrow"></i>
    </a>
    <ul class="submenu">
      <li><a href="{{ route('admin.recruitment') }}">Overview</a></li>
      <li><a href="{{ url('/admin/recruitment/add') }}">Add Job Posting</a></li>
      <li><a href="{{ url('/admin/recruitment/applicants') }}">View Applicants</a></li>
    </ul>
  </div>

  {{-- Appraisal --}}
  <div class="sidebar-group">
    <a href="#" class="sidebar-toggle">
      <div class="left"><i class="fa-solid fa-chart-line"></i><span>Appraisal</span></div>
      <i class="fa-solid fa-chevron-right arrow"></i>
    </a>
    <ul class="submenu">
      <li><a href="{{ route('admin.appraisal') }}">KPI Overview</a></li>
      <li><a href="{{ url('/admin/appraisal/add-kpi') }}">Add KPI Goals</a></li>
      <li><a href="{{ url('/admin/appraisal/reviews') }}">Performance Reviews</a></li>
      <li><a href="{{ url('/admin/appraisal_employee-kpi-list') }}">Employee KPI List</a></li>
     <!-- <li><a href="{{ url('/admin/appraisal/employee-kpis') }}">Employee KPI Records</a></li> -->
    </ul>
  </div>

  {{-- Training --}}
  <div class="sidebar-group">
    <a href="#" class="sidebar-toggle">
      <div class="left"><i class="fa-solid fa-calendar-days"></i><span>Training</span></div>
      <i class="fa-solid fa-chevron-right arrow"></i>
    </a>
    <ul class="submenu">
      <li><a href="{{ route('admin.training') }}">Training Overview</a></li>
      <li><a href="{{ url('/admin/training/add') }}">Add Training Program</a></li>
    </ul>
  </div>

  {{-- Onboarding --}}
  <div class="sidebar-group">
    <a href="#" class="sidebar-toggle">
      <div class="left"><i class="fa-solid fa-user-check"></i><span>Onboarding</span></div>
      <i class="fa-solid fa-chevron-right arrow"></i>
    </a>
    <ul class="submenu">
      <li><a href="{{ route('admin.onboarding') }}">Onboarding Overview</a></li>
      <li><a href="{{ url('/admin/onboarding/add') }}">Add New Onboarding</a></li>
    </ul>
  </div>

<hr class="sidebar-divider">

<div class="sidebar-group">
  <a href="#" class="sidebar-toggle">
    <div class="left"><i class="fa-solid fa-user"></i><span>My Profile</span></div>
  </a>
  <ul class="submenu">
      <li><a href="{{ route('admin.profile') }}">Profile Page</a></li>
    </ul>
</div>

<div class="sidebar-group">
  <a href="#" class="sidebar-toggle">
    <div class="left"><i class="fa-solid fa-right-from-brush"></i><span>Logout</span></div>
  </a>
</div>


</aside>
