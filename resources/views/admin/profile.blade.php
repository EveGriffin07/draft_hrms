<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>HR Profile - HRMS</title>

  <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;500;600&display=swap" rel="stylesheet">
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.2/css/all.min.css">
  <link rel="stylesheet" href="{{ asset('css/hrms.css') }}">

<body>

  <!-- Header -->
  <header>
    <div class="title">Web-Based HRMS</div>
    <div class="user-info"><i class="fa-regular fa-bell"></i> &nbsp; HR Admin</div>
  </header>

  <div class="container">

    @include('admin.layout.sidebar')

    <main>

      <div class="breadcrumb">Home > My Profile</div>
      <h2>My Profile</h2>
      <p class="subtitle">View and update your personal information.</p>

      <div class="profile-wrapper">

        <!-- LEFT: Basic Info -->
        <div class="profile-left">
          <div class="profile-card">

            <div class="avatar-box">
              <img src="https://via.placeholder.com/120" class="avatar" alt="Profile Picture">
              <button class="btn btn-primary btn-small mt-2">
                <i class="fa-solid fa-image"></i> Change Photo
              </button>
            </div>

            <h3 class="profile-name">HR Admin</h3>
            <p class="profile-role">Human Resources</p>

            <div class="profile-stats">
              <div class="stat">
                <span class="num">12</span>
                <span class="label">Announcements</span>
              </div>
              <div class="stat">
                <span class="num">48</span>
                <span class="label">Employees</span>
              </div>
              <div class="stat">
                <span class="num">126</span>
                <span class="label">Logins</span>
              </div>
            </div>

          </div>
        </div>

        <!-- RIGHT: Editable Forms -->
        <div class="profile-right">

          <!-- Personal Information -->
          <div class="form-card">
            <h3><i class="fa-solid fa-user"></i> Personal Information</h3>

            <div class="form-group">
              <label>Full Name</label>
              <input type="text" value="HR Admin">
            </div>

            <div class="form-group">
              <label>Email Address</label>
              <input type="email" value="hradmin@example.com">
            </div>

            <div class="form-group">
              <label>Phone Number</label>
              <input type="text" value="+60 12-345 6789">
            </div>

            <div class="form-group">
              <label>Department</label>
              <input type="text" value="Human Resources">
            </div>
          </div>

          <!-- Account Security -->
          <div class="form-card">
            <h3><i class="fa-solid fa-lock"></i> Account Security</h3>

            <div class="form-group">
              <label>Username</label>
              <input type="text" value="hr_admin">
            </div>

            <div class="form-group">
              <label>New Password</label>
              <input type="password" placeholder="Leave blank to keep current password">
            </div>

            <div class="form-group">
              <label>Confirm Password</label>
              <input type="password">
            </div>

          </div>

          <div class="form-actions">
            <button class="btn btn-primary"><i class="fa-solid fa-save"></i> Save Changes</button>
          </div>

        </div>

      </div>

      <footer>© 2025 Web-Based HRMS. All Rights Reserved.</footer>

    </main>
  </div>

</body>
</html>
