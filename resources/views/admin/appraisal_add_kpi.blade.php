<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Add KPI Goals - HRMS</title>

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
      <div class="breadcrumb">Home > Appraisal > Add KPI Goals</div>
      <h2>Add KPI Goals</h2>
      <p class="subtitle">Define measurable performance objectives for departments or employees.</p>

      <div class="form-container">
        <form action="#" method="POST" class="form-card">
          <h3><i class="fa-solid fa-bullseye"></i> KPI Information</h3>

          <div class="form-group">
            <label for="kpiTitle">KPI Title <span>*</span></label>
            <input type="text" id="kpiTitle" name="kpiTitle" placeholder="e.g., Improve System Efficiency" required>
          </div>

          <div class="form-group full-width">
            <label for="kpiDescription">KPI Description</label>
            <textarea id="kpiDescription" name="kpiDescription" rows="4" placeholder="Describe the KPI objectives and expected outcomes"></textarea>
          </div>

          <div class="form-group">
            <label for="assignedTo">Assigned To <span>*</span></label>
            <select id="assignedTo" name="assignedTo" required>
              <option value="" disabled selected>Select Target</option>
              <option value="Department">Department</option>
              <option value="Employee">Specific Employee</option>
            </select>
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
            <label for="kpiType">KPI Type <span>*</span></label>
            <select id="kpiType" name="kpiType" required>
              <option value="" disabled selected>Select Type</option>
              <option value="Quantitative">Quantitative (Numeric)</option>
              <option value="Qualitative">Qualitative (Descriptive)</option>
            </select>
          </div>

          <div class="form-group">
            <label for="targetValue">Target Value <span>*</span></label>
            <input type="text" id="targetValue" name="targetValue" placeholder="e.g., 90% project completion" required>
          </div>

          <div class="form-row">
            <div class="form-group half">
              <label for="startDate">Start Date</label>
              <input type="date" id="startDate" name="startDate">
            </div>
            <div class="form-group half">
              <label for="endDate">End Date</label>
              <input type="date" id="endDate" name="endDate">
            </div>
          </div>

          <div class="form-group full-width">
            <label for="remarks">Remarks</label>
            <textarea id="remarks" name="remarks" rows="3" placeholder="Additional notes or references for this KPI"></textarea>
          </div>

          <div class="form-actions">
            <button type="submit" class="btn btn-primary"><i class="fa-solid fa-floppy-disk"></i> Save KPI Goal</button>
            <a href="{{ route('admin.appraisal') }}" class="btn btn-secondary"><i class="fa-solid fa-arrow-left"></i> Back to Appraisal</a>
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
