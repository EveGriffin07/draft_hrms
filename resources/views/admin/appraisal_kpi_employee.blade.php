<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Employee KPI Records - HRMS</title>

  <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;500;600&display=swap" rel="stylesheet">
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.2/css/all.min.css">

  <!-- Global HRMS CSS -->
  <link rel="stylesheet" href="{{ asset('css/hrms.css') }}">

  <!-- Page-specific CSS -->
  <link rel="stylesheet" href="{{ asset('css/kpi_employee.css') }}">
</head>

<body>

  <!-- Header -->
  <header>
    <div class="title">Web-Based HRMS</div>
    <div class="user-info"><i class="fa-regular fa-bell"></i> &nbsp; HR Admin</div>
  </header>

  <div class="container">

    @include('admin.layout.sidebar')

    <main>

      <!-- Breadcrumb -->
      <div class="breadcrumb">Home > Appraisal > Employee KPI Records</div>

      <!-- Page Title -->
      <h2>Employee KPI Records</h2>
      <p class="subtitle">List of KPI goals assigned to this employee.</p>

      <!-- Employee Header Card -->
      <div class="kpi-employee-header">

        <h3 class="detail-title">
          <i class="fa-solid fa-user"></i> John Lim (IT Department)
        </h3>

        <div class="meta-row">
          <span><i class="fa-solid fa-id-card"></i> Employee ID: EMP-0021</span>
          <span><i class="fa-solid fa-briefcase"></i> Position: Software Engineer</span>
          <span><i class="fa-solid fa-building"></i> Department: IT</span>
        </div>

      </div>

      <!-- KPI Table -->
      <div class="kpi-table-container">

        <a href="#" class="kpi-add-btn">
          <i class="fa-solid fa-plus"></i> Assign New KPI
        </a>

        <table class="kpi-table">
          <thead>
            <tr>
              <th>KPI Title</th>
              <th>Target Value</th>
              <th>Type</th>
              <th>Status</th>
              <th>Review Score</th>
              <th>Actions</th>
            </tr>
          </thead>

          <tbody>

            <!-- EXAMPLE ROW 1 -->
            <tr>
              <td>
                <a href="#" class="kpi-link">Improve System Efficiency</a>
              </td>
              <td>90% Uptime</td>
              <td>Quantitative</td>
              <td><span class="kpi-badge kpi-in-progress">In Progress</span></td>
              <td>–</td>
              <td>
                <div class="kpi-actions">
                  <button class="kpi-btn-small kpi-btn-view">
                    <i class="fa-solid fa-eye"></i> View
                  </button>
                  <button class="kpi-btn-small kpi-btn-review">
                    <i class="fa-solid fa-edit"></i> Review
                  </button>
                </div>
              </td>
            </tr>

            <!-- EXAMPLE ROW 2 -->
            <tr>
              <td>
                <a href="#" class="kpi-link">Enhance System Security</a>
              </td>
              <td>Reduce vulnerabilities 40%</td>
              <td>Qualitative</td>
              <td><span class="kpi-badge kpi-pending">Pending</span></td>
              <td>–</td>
              <td>
                <div class="kpi-actions">
                  <button class="kpi-btn-small kpi-btn-view">
                    <i class="fa-solid fa-eye"></i> View
                  </button>
                  <button class="kpi-btn-small kpi-btn-review">
                    <i class="fa-solid fa-edit"></i> Review
                  </button>
                </div>
              </td>
            </tr>

            <!-- EXAMPLE ROW 3 -->
            <tr>
              <td>
                <a href="#" class="kpi-link">Complete Module Integration</a>
              </td>
              <td>100% by Q4</td>
              <td>Quantitative</td>
              <td><span class="kpi-badge kpi-overdue">Overdue</span></td>
              <td>72%</td>
              <td>
                <div class="kpi-actions">
                  <button class="kpi-btn-small kpi-btn-view">
                    <i class="fa-solid fa-eye"></i> View
                  </button>
                  <button class="kpi-btn-small kpi-btn-review">
                    <i class="fa-solid fa-edit"></i> Review
                  </button>
                </div>
              </td>
            </tr>

          </tbody>
        </table>
      </div>

      <footer>© 2025 Web-Based HRMS. All Rights Reserved.</footer>

    </main>

  </div>

</body>
</html>
