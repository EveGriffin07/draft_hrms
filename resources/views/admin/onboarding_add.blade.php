<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Add New Onboarding - HRMS</title>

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
      <div class="breadcrumb">Home > Onboarding > Add New Onboarding</div>
      <h2>Add New Onboarding</h2>
      <p class="subtitle">Register a new employee onboarding process and assign tasks or checklists.</p>

      <div class="form-container">
        <form action="#" method="POST" class="form-card">
          <h3><i class="fa-solid fa-user-plus"></i> Employee Information</h3>

          <div class="form-group">
            <label for="employeeName">Employee Name <span>*</span></label>
            <input type="text" id="employeeName" name="employeeName" placeholder="Enter employee full name" required>
          </div>

          <div class="form-group">
            <label for="department">Department <span>*</span></label>
            <select id="department" name="department" required>
              <option value="" disabled selected>Select Department</option>
              <option value="Human Resources">Human Resources</option>
              <option value="Finance">Finance</option>
              <option value="IT">Information Technology</option>
              <option value="Sales">Sales</option>
              <option value="Marketing">Marketing</option>
            </select>
          </div>

          <div class="form-group">
            <label for="role">Assigned Role <span>*</span></label>
            <input type="text" id="role" name="role" placeholder="e.g., Junior Accountant" required>
          </div>

          <div class="form-group">
            <label for="manager">Reporting Manager</label>
            <input type="text" id="manager" name="manager" placeholder="e.g., Mr. Daniel Tan">
          </div>

          <div class="form-row">
            <div class="form-group half">
              <label for="startDate">Start Date <span>*</span></label>
              <input type="date" id="startDate" name="startDate" required>
            </div>
            <div class="form-group half">
              <label for="deadline">Deadline</label>
              <input type="date" id="deadline" name="deadline">
            </div>
          </div>

          <h3><i class="fa-solid fa-list-check"></i> Welcome Checklist</h3>
          <div class="form-group">
            <label>Default Tasks</label>
            <ul class="checklist">
              <li><input type="checkbox" checked disabled> Submit required documents</li>
              <li><input type="checkbox" checked disabled> Attend company orientation</li>
              <li><input type="checkbox" checked disabled> Setup system credentials</li>
            </ul>
          </div>

          <div class="form-group full-width">
            <label for="customTask">Custom Task (Optional)</label>
            <input type="text" id="customTask" name="customTask" placeholder="e.g., Attend department briefing">
          </div>

          <div class="form-actions">
            <button type="submit" class="btn btn-primary"><i class="fa-solid fa-floppy-disk"></i> Save Onboarding</button>
            <a href="{{ route('admin.onboarding') }}" class="btn btn-secondary"><i class="fa-solid fa-arrow-left"></i> Back to Onboarding</a>
          </div>
        </form>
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
