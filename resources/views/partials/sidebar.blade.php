<aside class="sidebar">
  <div class="sidebar-brand">
    <span class="brand-name">Web-Based HRMS</span>
    <span class="brand-tag">Admin</span>
  </div>

  {{-- Dashboard group --}}
  <div class="sidebar-group open">
    <a href="{{ route('admin.dashboard') }}" class="sidebar-toggle">
      <div class="left">
        <i class="fa-solid fa-gauge"></i>
        <span>Dashboard</span>
      </div>
      <i class="fa-solid fa-chevron-right arrow"></i>
    </a>
    <ul class="submenu">
      <li><a href="{{ route('admin.dashboard') }}">Dashboard Overview</a></li>
      <li><a href="{{ route('admin.dashboard.announcement.add') }}">Add Announcement</a></li>
      <li><a href="{{ route('admin.dashboard.announcement.view') }}">View Announcements</a></li>
    </ul>
  </div>

  <div class="sidebar-section-title">Modules</div>

  {{-- Recruitment group --}}
  <div class="sidebar-group open">
    <a href="{{ route('admin.recruitment') }}" class="sidebar-toggle">
      <div class="left">
        <i class="fa-solid fa-briefcase"></i>
        <span>Recruitment</span>
      </div>
      <i class="fa-solid fa-chevron-right arrow"></i>
    </a>
    <ul class="submenu">
      <li><a href="{{ route('admin.recruitment') }}" class="active">Overview</a></li>
      <li><a href="{{ route('admin.recruitment.add') }}">Add Job Posting</a></li>
      <li><a href="{{ route('admin.recruitment.applicants') }}">View Applicants</a></li>
    </ul>
  </div>

  {{-- Appraisal group --}}
  <div class="sidebar-group">
    <a href="{{ route('admin.appraisal') }}" class="sidebar-toggle">
      <div class="left">
        <i class="fa-solid fa-chart-line"></i>
        <span>Appraisal</span>
      </div>
      <i class="fa-solid fa-chevron-right arrow"></i>
    </a>
    <ul class="submenu">
      <li><a href="{{ route('admin.appraisal') }}">KPI Overview</a></li>
      <li><a href="{{ route('admin.appraisal.add-kpi') }}">Add KPI Goals</a></li>
      <li><a href="{{ route('admin.appraisal.reviews') }}">Performance Reviews</a></li>
    </ul>
  </div>

  {{-- Training group --}}
  <div class="sidebar-group">
    <a href="{{ route('admin.training') }}" class="sidebar-toggle">
      <div class="left">
        <i class="fa-solid fa-calendar-days"></i>
        <span>Training</span>
      </div>
      <i class="fa-solid fa-chevron-right arrow"></i>
    </a>
    <ul class="submenu">
      <li><a href="{{ route('admin.training') }}">Training Overview</a></li>
      <li><a href="{{ route('admin.training.add') }}">Add Training Program</a></li>
    </ul>
  </div>

  {{-- Onboarding group --}}
  <div class="sidebar-group">
    <a href="{{ route('admin.onboarding') }}" class="sidebar-toggle">
      <div class="left">
        <i class="fa-solid fa-user-check"></i>
        <span>Onboarding</span>
      </div>
      <i class="fa-solid fa-chevron-right arrow"></i>
    </a>
    <ul class="submenu">
      <li><a href="{{ route('admin.onboarding') }}">Onboarding Overview</a></li>
      <li><a href="{{ route('admin.onboarding.add') }}">Add New Onboarding</a></li>
    </ul>
  </div>

  {{-- Employee Management --}}
  <div class="sidebar-group">
    <a href="{{ route('admin.employee.list') }}" class="sidebar-toggle">
      <div class="left"><i class="fa-solid fa-users"></i><span>Employee Management</span></div>
      <i class="fa-solid fa-chevron-right arrow"></i>
    </a>
    <ul class="submenu">
      <li><a href="{{ url('/admin/employee/list') }}">Employee Overview</a></li>
      <li><a href="{{ url('/admin/employee/add') }}">Add Employee</a></li>
    </ul>
  </div>

  {{-- Attendance Management --}}
  <div class="sidebar-group">
    <a href="{{ route('admin.attendance.tracking') }}" class="sidebar-toggle">
      <div class="left">
        <i class="fa-solid fa-user-clock"></i>
        <span>Attendance Management</span>
      </div>
      <i class="fa-solid fa-chevron-right arrow"></i>
    </a>
    <ul class="submenu">
      <li><a href="{{ url('/admin/attendance/tracking') }}">Attendance Tracking</a></li>
      <li><a href="{{ url('/admin/attendance/penalty') }}">Penalty Removal & Tracking</a></li>
    </ul>
  </div>

  {{-- Payroll Management --}}
  <div class="sidebar-group">
    <a href="{{ route('admin.payroll.overtime') }}" class="sidebar-toggle">
      <div class="left">
        <i class="fa-solid fa-file-invoice-dollar"></i>
        <span>Payroll Management</span>
      </div>
      <i class="fa-solid fa-chevron-right arrow"></i>
    </a>
    <ul class="submenu">
      <li><a href="{{ route('admin.payroll.overtime') }}">Claim Overtime</a></li>
      <li><a href="{{ route('admin.payroll.salary') }}">Salary Calculation</a></li>
    </ul>
  </div>

  {{-- Leave Management --}}
  <div class="sidebar-group">
    <a href="{{ route('admin.leave.request') }}" class="sidebar-toggle">
      <div class="left">
        <i class="fa-solid fa-plane-departure"></i>
        <span>Leave Management</span>
      </div>
      <i class="fa-solid fa-chevron-right arrow"></i>
    </a>
    <ul class="submenu">
      <li><a href="{{ route('admin.leave.request') }}">Leave Request</a></li>
      <li><a href="{{ route('admin.leave.balance') }}">Leave Balance Tracking</a></li>
    </ul>
  </div>

  <div class="sidebar-divider"></div>
  <a class="sidebar-quick" href="{{ route('admin.dashboard') }}">
    <i class="fa-solid fa-house"></i>
    <span>My Home</span>
  </a>

  {{-- Logout --}}
  <div class="sidebar-main-item">
    <a href="#" class="logout-link" onclick="event.preventDefault(); document.getElementById('logout-form').submit();">
      <div class="left">
        <i class="fa-solid fa-arrow-right-from-bracket"></i>
        <span>Logout</span>
      </div>
    </a>
  </div>
  <form id="logout-form" action="{{ route('logout') }}" method="POST" style="display:none;">
    @csrf
  </form>
</aside>

<script>
document.addEventListener('DOMContentLoaded', () => {
  const groups  = document.querySelectorAll('.sidebar-group');
  const toggles = document.querySelectorAll('.sidebar-toggle');
  const links   = document.querySelectorAll('.submenu a');
  const STORAGE_KEY = 'hrms_sidebar_open_group';
  const profileLink = "{{ route('admin.profile') }}";

  const normPath = (u) => {
    const url = new URL(u, location.origin);
    let p = url.pathname
      .replace(/\/index\.php$/i, '')
      .replace(/\/index\.php\//i, '/')
      .replace(/\/+$/ , '');
    return p === '' ? '/' : p;
  };
  const here = normPath(location.href);

  // reset
  groups.forEach(g => {
    g.classList.remove('open');
    const t = g.querySelector('.sidebar-toggle');
    if (t) t.setAttribute('aria-expanded','false');
  });
  links.forEach(a => a.classList.remove('active'));

  // choose active link
  let activeLink = null;
  for (const a of links) {
    if (normPath(a.href) === here) { activeLink = a; break; }
  }
  if (!activeLink) {
    for (const a of links) {
      const p = normPath(a.href);
      if (p !== '/' && here.startsWith(p)) { activeLink = a; break; }
    }
  }

  let openedByActive = false;
  if (activeLink) {
    activeLink.classList.add('active');
    const g = activeLink.closest('.sidebar-group');
    if (g) {
      g.classList.add('open');
      const t = g.querySelector('.sidebar-toggle');
      if (t) t.setAttribute('aria-expanded','true');
      openedByActive = true;
      const idx = Array.from(groups).indexOf(g);
      if (idx >= 0) localStorage.setItem(STORAGE_KEY, String(idx));
    }
  }

  if (!openedByActive) {
    const idx = localStorage.getItem(STORAGE_KEY);
    if (idx !== null && groups[idx]) {
      groups[idx].classList.add('open');
      const t = groups[idx].querySelector('.sidebar-toggle');
      if (t) t.setAttribute('aria-expanded','true');
    } else if (groups[0]) {
      groups[0].classList.add('open');
      const t0 = groups[0].querySelector('.sidebar-toggle');
      if (t0) t0.setAttribute('aria-expanded','true');
    }
  }

  toggles.forEach((btn, i) => {
    const arrow = btn.querySelector('.arrow');
    const doToggle = (e) => {
      e.preventDefault();
      const group = btn.closest('.sidebar-group');
      const isOpen = group.classList.contains('open');

      groups.forEach(g => {
        g.classList.remove('open');
        const t = g.querySelector('.sidebar-toggle');
        if (t) t.setAttribute('aria-expanded','false');
      });

      if (!isOpen) {
        group.classList.add('open');
        btn.setAttribute('aria-expanded','true');
        localStorage.setItem(STORAGE_KEY, String(i));
      } else {
        btn.setAttribute('aria-expanded','false');
        localStorage.removeItem(STORAGE_KEY);
      }
    };

    // keyboard toggle from the whole row
    btn.addEventListener('keydown', (e) => {
      if (e.key === 'Enter' || e.key === ' ') doToggle(e);
    });

    // click only on arrow toggles the accordion; clicking the text navigates
    if (arrow) {
      arrow.setAttribute('role','button');
      arrow.setAttribute('tabindex','0');
      arrow.addEventListener('click', doToggle);
      arrow.addEventListener('keydown', (e) => {
        if (e.key === 'Enter' || e.key === ' ') doToggle(e);
      });
    }
  });

  // Make header user chip open profile
  const userChip = document.querySelector('.user-info');
  if (userChip && profileLink) {
    userChip.style.cursor = 'pointer';
    userChip.title = 'View profile';
    userChip.addEventListener('click', () => {
      window.location.href = profileLink;
    });
  }
});
</script>
