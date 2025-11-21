<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Admin Dashboard - HRMS</title>

  <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;500;600&display=swap" rel="stylesheet">
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.2/css/all.min.css">
  <link rel="stylesheet" href="{{ asset('css/hrms.css') }}">

</head>
<body>

  <!-- Header -->
  <header>
    <div class="title">Web-Based HRMS</div>
    <div class="user-info"><i class="fa-regular fa-bell"></i> &nbsp; HR Admin</div>
  </header>

  <div class="container">

   @include('admin.layout.sidebar')

    <!-- Main Content -->
    <main>
  <div class="breadcrumb">Home > Dashboard</div>
  <h2>Admin Dashboard</h2>
  <p class="subtitle">Summary of HRMS operations and key metrics.</p>

  <!-- Dashboard Summary Cards -->
  <div class="dashboard-cards">

    <div class="dashboard-card">
      <i class="fa-solid fa-diagram-project"></i>
      <div class="info">
        <h3>12</h3>
        <p>Total Projects</p>
      </div>
    </div>

    <div class="dashboard-card">
      <i class="fa-solid fa-people-group"></i>
      <div class="info">
        <h3>58</h3>
        <p>Total Workers</p>
      </div>
    </div>

    <div class="dashboard-card">
      <i class="fa-solid fa-user-shield"></i>
      <div class="info">
        <h3>4</h3>
        <p>Total Admins</p>
      </div>
    </div>

    <div class="dashboard-card">
      <i class="fa-solid fa-book-open-reader"></i>
      <div class="info">
        <h3>7</h3>
        <p>Total Trainings</p>
      </div>
    </div>

  </div>

  <!-- Main layout: charts + right sidebar (announcement + AI assistant) -->
  <div class="dashboard-layout">

    <!-- LEFT: Charts -->
    <section class="dashboard-left">

      <div class="panel chart-card">
        <div class="panel-header">
          <h3><i class="fa-solid fa-chart-column"></i> Project Status Overview</h3>
        </div>
        <div class="chart-placeholder">
          <span>Bar Chart Placeholder</span>
        </div>
      </div>

      <div class="panel chart-card">
        <div class="panel-header">
          <h3><i class="fa-solid fa-chart-line"></i> Training Participation Trend</h3>
        </div>
        <div class="chart-placeholder">
          <span>Line Chart Placeholder</span>
        </div>
      </div>

    </section>

    <!-- RIGHT: Announcement + AI Assistant -->
    <aside class="dashboard-right">

      <!-- Announcement (recommended position: top-right of dashboard) -->
      <div class="panel announcement-panel">
        <div class="panel-header">
          <h3><i class="fa-solid fa-bullhorn"></i> Announcements</h3>
        </div>
        <ul class="announcement-list">
          <li>
            <strong>System Maintenance</strong>
            <p>HRMS will be offline on 25 Nov, 10:00 PM – 12:00 AM for scheduled maintenance.</p>
          </li>
          <li>
            <strong>New Training Module</strong>
            <p>“Advanced Excel for Reporting” is now open for registration.</p>
          </li>
          <li>
            <strong>Policy Update</strong>
            <p>Updated WFH policy effective from 1 Dec. Please review in the HR portal.</p>
          </li>
        </ul>
      </div>

      <!-- AI Assistant -->
      <div class="panel ai-assistant">
        <div class="panel-header">
          <h3><i class="fa-solid fa-robot"></i> HRMS AI Assistant</h3>
        </div>

        <div class="ai-chat-window">
          <div class="ai-message ai-system">
            <p>Hi Admin 👋<br>How can I assist you today?</p>
          </div>
          <div class="ai-message ai-user">
            <p>Show me employees with pending performance reviews.</p>
          </div>
          <div class="ai-message ai-system">
            <p>Sure. You currently have <strong>8</strong> employees with pending reviews this month.</p>
          </div>
        </div>

        <div class="ai-input-area">
          <input type="text" placeholder="Ask the AI Assistant..." />
          <button type="button"><i class="fa-solid fa-paper-plane"></i></button>
        </div>
      </div>

    </aside>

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
