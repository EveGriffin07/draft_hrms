<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Performance Appraisal - HRMS</title>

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
      <div class="breadcrumb">Home > Appraisal > KPI Overview</div>
      <h2>Performance Appraisal</h2>
      <p class="subtitle">Monitor and evaluate employee performance based on department KPIs.</p>

      <div class="summary">
        <div class="card"><h3>Total Employees</h3><p>25</p></div>
        <div class="card"><h3>KPIs Assigned</h3><p>18</p></div>
        <div class="card"><h3>Under Review</h3><p>7</p></div>
        <div class="card"><h3>Completed</h3><p>4</p></div>
      </div>

      <div class="open-positions">
        <h3>Current KPI Goals</h3>
        <table>
          <thead>
            <tr>
              <th>Department</th>
              <th>KPI Description</th>
              <th>Target</th>
              <th>Progress</th>
              <th>Action</th>
            </tr>
          </thead>
          <tbody>
            <tr><td>IT</td><td>Develop internal HR portal</td><td>100%</td><td>70%</td><td><button class="btn btn-primary">Review</button></td></tr>
            <tr><td>Sales</td><td>Achieve monthly revenue of RM 50,000</td><td>100%</td><td>60%</td><td><button class="btn btn-primary">Review</button></td></tr>
          </tbody>
        </table>
      </div>

      <footer>© 2025 Web-Based HRMS. All Rights Reserved.</footer>
    </main>
  </div>

  {{-- Dropdown script --}}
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
