<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Onboarding Management - HRMS</title>

  <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;500;600&display=swap" rel="stylesheet">
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.2/css/all.min.css">
  <link rel="stylesheet" href="{{ asset('css/hrms.css') }}">

</head>
<body>
  <header>
    <div class="title">Web-Based HRMS</div>
    <div class="user-info"><i class="fa-regular fa-bell"></i> &nbsp; HR Admin</div>
  </header>

  <div class="container">
   @include('admin.layout.sidebar')
    <main>
      <div class="breadcrumb">Home > Onboarding > Overview</div>
      <h2>Onboarding Management</h2>
      <p class="subtitle">Monitor onboarding progress and manage new employee checklist activities.</p>

      <div class="summary">
        <div class="card"><h3>New Hires</h3><p>6</p></div>
        <div class="card"><h3>In Progress</h3><p>3</p></div>
        <div class="card"><h3>Completed</h3><p>2</p></div>
        <div class="card"><h3>Pending</h3><p>1</p></div>
      </div>

      <div class="onboarding-progress">
        <h3>Employee Onboarding Progress</h3>
        <table>
          <thead>
            <tr>
              <th>Employee Name</th>
              <th>Department</th>
              <th>Start Date</th>
              <th>Deadline</th>
              <th>Progress</th>
              <th>Checklist</th>
            </tr>
          </thead>
          <tbody>
            <tr>
              <td>Nur Aisyah</td>
              <td>Finance</td>
              <td>2025-11-01</td>
              <td>2025-11-10</td>
              <td><progress value="80" max="100"></progress> 80%</td>
              <td><button class="btn btn-primary">View Checklist</button></td>
            </tr>
            <tr>
              <td>Daniel Tan</td>
              <td>Marketing</td>
              <td>2025-11-03</td>
              <td>2025-11-12</td>
              <td><progress value="50" max="100"></progress> 50%</td>
              <td><button class="btn btn-primary">View Checklist</button></td>
            </tr>
          </tbody>
        </table>
      </div>

      <footer>© 2025 Web-Based HRMS. All Rights Reserved.</footer>
    </main>
  </div>

  <script>
  document.addEventListener('DOMContentLoaded', function () {
    const groups = document.querySelectorAll('.sidebar-group');
    groups.forEach(group => {
      const toggle = group.querySelector('.sidebar-toggle');
      if (!toggle) return;
      toggle.addEventListener('click', function (e) {
        e.preventDefault();
        groups.forEach(g => { if (g !== group) g.classList.remove('open'); });
        group.classList.toggle('open');
      });
    });
  });
  </script>
</body>
</html>
