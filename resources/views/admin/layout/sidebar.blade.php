<aside class="sidebar">

    {{-- DASHBOARD --}}
    <div class="sidebar-group {{ request()->is('admin/dashboard*') || request()->is('admin/assistant') ? 'open' : '' }}">
        <a href="#" class="sidebar-toggle">
            <div class="left">
                <i class="fa-solid fa-chart-pie"></i>
                <span>Dashboard</span>
            </div>
            <i class="fa-solid fa-chevron-right arrow"></i>
        </a>
        <ul class="submenu">
            <li><a href="{{ route('admin.dashboard') }}">Dashboard Overview</a></li>
            <li><a href="{{ route('admin.dashboard.announcement.add') }}">Add Announcement</a></li>
            <li><a href="{{ route('admin.dashboard.announcement.view') }}">View Announcement</a></li>
            <li><a href="{{ route('admin.assistant') }}">AI Assistant</a></li>
        </ul>
    </div>

    {{-- RECRUITMENT --}}
    <div class="sidebar-group {{ request()->is('admin/recruitment*') ? 'open' : '' }}">
        <a href="#" class="sidebar-toggle">
            <div class="left">
                <i class="fa-solid fa-briefcase"></i>
                <span>Recruitment</span>
            </div>
            <i class="fa-solid fa-chevron-right arrow"></i>
        </a>
        <ul class="submenu">
            <li><a href="{{ route('admin.recruitment') }}">Overview</a></li>
            <li><a href="{{ url('/admin/recruitment/add') }}">Add Job Posting</a></li>
            <li><a href="{{ url('/admin/recruitment/applicants') }}">View Applicants</a></li>
        </ul>
    </div>

    {{-- APPRAISAL --}}
    <div class="sidebar-group {{ request()->is('admin/appraisal*') ? 'open' : '' }}">
        <a href="#" class="sidebar-toggle">
            <div class="left">
                <i class="fa-solid fa-chart-line"></i>
                <span>Appraisal</span>
            </div>
            <i class="fa-solid fa-chevron-right arrow"></i>
        </a>
        <ul class="submenu">
            <li><a href="{{ route('admin.appraisal') }}">KPI Overview</a></li>
            <li><a href="{{ url('/admin/appraisal/add-kpi') }}">Add KPI Goals</a></li>
            <li><a href="{{ url('/admin/appraisal/reviews') }}">Performance Reviews</a></li>
            <li><a href="{{ url('/admin/appraisal/employee-kpi-list') }}">Employee KPI List</a></li>
        </ul>
    </div>

    {{-- TRAINING --}}
    <div class="sidebar-group {{ request()->is('admin/training*') ? 'open' : '' }}">
        <a href="#" class="sidebar-toggle">
            <div class="left">
                <i class="fa-solid fa-calendar-days"></i>
                <span>Training</span>
            </div>
            <i class="fa-solid fa-chevron-right arrow"></i>
        </a>
        <ul class="submenu">
            <li><a href="{{ route('admin.training') }}">Training Overview</a></li>
            <li><a href="{{ url('/admin/training/add') }}">Add Training Program</a></li>
        </ul>
    </div>

    {{-- ONBOARDING --}}
    <div class="sidebar-group {{ request()->is('admin/onboarding*') ? 'open' : '' }}">
        <a href="#" class="sidebar-toggle">
            <div class="left">
                <i class="fa-solid fa-user-check"></i>
                <span>Onboarding</span>
            </div>
            <i class="fa-solid fa-chevron-right arrow"></i>
        </a>
        <ul class="submenu">
            <li><a href="{{ route('admin.onboarding') }}">Onboarding Overview</a></li>
            <li><a href="{{ url('/admin/onboarding/add') }}">Add New Onboarding</a></li>
        </ul>
    </div>

    {{-- REPORTS (NEW) --}}
    <div class="sidebar-group {{ request()->is('admin/reports') ? 'open' : '' }}">
        <a href="#" class="sidebar-toggle">
            <div class="left">
                <i class="fa-solid fa-file-contract"></i>
                <span>Reports</span>
            </div>
            <i class="fa-solid fa-chevron-right arrow"></i>
        </a>

        <ul class="submenu">
            <li><a href="{{ route('admin.reports.dashboard') }}">Central Report Dashboard</a></li>
        </ul>
    </div>

    <hr class="sidebar-divider">

    {{-- PROFILE --}}
    <div class="sidebar-group {{ request()->is('admin/profile') ? 'open' : '' }}">
        <a href="#" class="sidebar-toggle">
            <div class="left">
                <i class="fa-solid fa-user"></i>
                <span>My Profile</span>
            </div>
        </a>
        <ul class="submenu">
            <li><a href="{{ route('admin.profile') }}">Profile Page</a></li>
        </ul>
    </div>

    {{-- LOGOUT --}}
    <div class="sidebar-main-item">
        <a href="#" class="logout-link" onclick="event.preventDefault(); document.getElementById('logout-form').submit();">
            <div class="left">
                <i class="fa-solid fa-right-from-bracket"></i>
                <span>Logout</span>
            </div>
        </a>
    </div>

    <form id="logout-form" action="{{ route('logout') }}" method="POST" style="display:none;">
        @csrf
    </form>

</aside>

<script>
document.addEventListener("DOMContentLoaded", function () {

    const groups = document.querySelectorAll(".sidebar-group");

    groups.forEach(group => {
        const toggle = group.querySelector(".sidebar-toggle");

        if (toggle) {
            toggle.addEventListener("click", function(e) {
                e.preventDefault();

                groups.forEach(g => {
                    if (g !== group) g.classList.remove("open");
                });

                group.classList.toggle("open");
            });
        }
    });

});
</script>
