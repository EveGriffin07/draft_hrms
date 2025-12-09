<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Reports Dashboard - HRMS</title>

    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;500;600&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.2/css/all.min.css">
    <link rel="stylesheet" href="{{ asset('css/hrms.css') }}">

    {{-- Chart.js CDN --}}
    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>

    <style>
        /* ======== TABS HEADER ======== */
        .report-tabs {
            display: flex;
            gap: 15px;
            margin-bottom: 25px;
            border-bottom: 2px solid #e5e7eb;
            padding-bottom: 10px;
        }

        .tab-btn {
            padding: 10px 18px;
            background: #f3f4f6;
            border-radius: 6px;
            cursor: pointer;
            font-weight: 600;
            color: #374151;
            transition: 0.2s;
        }

        .tab-btn.active {
            background: #2563eb;
            color: white;
        }

        .tab-btn:hover {
            background: #e5e7eb;
        }

        /* ======== TAB CONTENT ======== */
        .tab-content {
            display: none;
        }

        .tab-content.active {
            display: block;
        }

        /* General card style for reports */
        .report-card {
            background: #ffffff;
            padding: 20px;
            border-radius: 12px;
            margin-bottom: 25px;
            border: 1px solid #e5e7eb;
            box-shadow: 0 4px 10px rgba(0,0,0,0.05);
        }

        .report-card h3 {
            margin-bottom: 15px;
            font-size: 18px;
            font-weight: 600;
            color: #1e3a8a;
        }

        /* Summary cards */
        .summary-grid {
            display: grid;
            grid-template-columns: repeat(auto-fill, minmax(160px, 1fr));
            gap: 14px;
            margin-bottom: 20px;
        }

        .summary-item {
            background: #f9fafb;
            border-radius: 10px;
            padding: 12px 14px;
            border: 1px solid #e5e7eb;
        }

        .summary-label {
            font-size: 12px;
            color: #6b7280;
        }

        .summary-value {
            font-size: 18px;
            font-weight: 600;
            color: #111827;
        }

        /* Filter bar */
        .filter-bar {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(180px, 1fr));
            gap: 12px;
            margin-bottom: 15px;
        }

        .filter-group label {
            display: block;
            font-size: 12px;
            margin-bottom: 3px;
            color: #4b5563;
        }

        .filter-group input,
        .filter-group select {
            width: 100%;
            border-radius: 8px;
            border: 1px solid #d1d5db;
            padding: 7px 10px;
            font-size: 13px;
        }

        .filter-group-button {
            display: flex;
            align-items: flex-end;
        }

        .filter-apply-btn {
            background: #2563eb;
            color: white;
            padding: 8px 14px;
            border-radius: 8px;
            border: none;
            cursor: pointer;
            font-size: 13px;
        }

        /* Table styling */
        .report-table {
            width: 100%;
            border-collapse: collapse;
            font-size: 13px;
        }

        .report-table th,
        .report-table td {
            border: 1px solid #e5e7eb;
            padding: 8px 10px;
            text-align: left;
        }

        .report-table th {
            background: #f1f5f9;
            font-weight: 600;
        }

        .table-title {
            margin: 18px 0 8px;
            font-size: 15px;
            font-weight: 600;
        }

        .pie-chart canvas {
    width: 230px 
    height: 230px 
    margin: 0 auto;
    display: block;
}

        /* Chart container */
        .chart-container {
    width: 60%;           
    margin: 0 auto;       
    padding: 20px 0;
}

.chart-container.pie-chart {
            width: 300px;
            height: 300px;
            margin: 0 auto;
        }

        .pie-chart canvas {
            max-width: 300px;
            max-height: 300px;
        }


canvas {
    width: 100%;
    height: 300px;
}
        /* Export button */
        .export-area {
            margin-bottom: 10px;
            display: flex;
            justify-content: flex-end;
        }

        .btn-export {
            background: #2563eb;
            color: white;
            padding: 8px 14px;
            border-radius: 6px;
            cursor: pointer;
            border: none;
            font-size: 14px;
            display: inline-flex;
            align-items: center;
            gap: 6px;
        }
    </style>
</head>

<body>

<header>
    <div class="title">Web-Based HRMS</div>
    <div class="user-info"><i class="fa-regular fa-bell"></i> &nbsp; HR Admin</div>
</header>

<div class="container">

    {{-- SIDEBAR --}}
    @include('admin.layout.sidebar')

    <main>

        <div class="breadcrumb">Home > Reports</div>
        <h2>Central Report Dashboard</h2>
        <p class="subtitle">View consolidated reports from all HR modules. Filters and charts can be connected to live data in the backend.</p>

        {{-- =======================
             TABS
        ======================== --}}
        <div class="report-tabs">
            <div class="tab-btn active" data-tab="recruitment">Recruitment</div>
            <div class="tab-btn" data-tab="employees">Employees</div>
            <div class="tab-btn" data-tab="training">Training</div>
            <div class="tab-btn" data-tab="appraisal">Appraisal</div>
            <div class="tab-btn" data-tab="onboarding">Onboarding</div>
        </div>


        {{-- =======================
             TAB: RECRUITMENT
        ======================== --}}
        <div id="tab-recruitment" class="tab-content active">
            <div class="report-card">

                <div class="export-area">
                    <button class="btn-export">
                        <i class="fa-solid fa-file-pdf"></i> Export PDF
                    </button>
                </div>

                {{-- Filters --}}
                <form class="filter-bar" onsubmit="event.preventDefault(); /* hook to backend later */">
                    <div class="filter-group">
                        <label>Job Position</label>
                        <select>
                            <option value="">All Positions</option>
                            <option>Software Engineer</option>
                            <option>HR Executive</option>
                            <option>Marketing Assistant</option>
                        </select>
                    </div>
                    <div class="filter-group">
                        <label>Status</label>
                        <select>
                            <option value="">All Status</option>
                            <option>Applied</option>
                            <option>Screening</option>
                            <option>Interviewing</option>
                            <option>Hired</option>
                        </select>
                    </div>
                    <div class="filter-group">
                        <label>Date From</label>
                        <input type="date">
                    </div>
                    <div class="filter-group">
                        <label>Date To</label>
                        <input type="date">
                    </div>
                    <div class="filter-group filter-group-button">
                        <button class="filter-apply-btn">Apply Filters</button>
                    </div>
                </form>

                {{-- Summary --}}
                <div class="summary-grid">
                    <div class="summary-item">
                        <div class="summary-label">Total Job Posts</div>
                        <div class="summary-value" id="rec-total-jobs">6</div>
                    </div>
                    <div class="summary-item">
                        <div class="summary-label">Total Applicants</div>
                        <div class="summary-value" id="rec-total-applicants">32</div>
                    </div>
                    <div class="summary-item">
                        <div class="summary-label">Interviews Scheduled</div>
                        <div class="summary-value" id="rec-interviews">8</div>
                    </div>
                    <div class="summary-item">
                        <div class="summary-label">Hires Completed</div>
                        <div class="summary-value" id="rec-hires">4</div>
                    </div>
                </div>

                {{-- Chart --}}
                <h3>Applicants by Job Position</h3>
                <div class="chart-container">
                    <canvas id="recruitmentChart"></canvas>
                </div>

                {{-- Table --}}
                <div class="table-title">Detailed Applicant Records</div>
                <table class="report-table">
                    <thead>
                        <tr>
                            <th>Job Title</th>
                            <th>Applicant</th>
                            <th>Status</th>
                            <th>Date Applied</th>
                        </tr>
                    </thead>
                    <tbody>
                        <tr>
                            <td>Software Engineer</td>
                            <td>Ali</td>
                            <td>Interviewing</td>
                            <td>2025-11-20</td>
                        </tr>
                        <tr>
                            <td>HR Executive</td>
                            <td>Aisyah</td>
                            <td>Screening</td>
                            <td>2025-11-18</td>
                        </tr>
                    </tbody>
                </table>
            </div>
        </div>


        {{-- =======================
             TAB: EMPLOYEES
        ======================== --}}
        <div id="tab-employees" class="tab-content">
            <div class="report-card">

                <div class="export-area">
                    <button class="btn-export">
                        <i class="fa-solid fa-file-pdf"></i> Export PDF
                    </button>
                </div>

                <form class="filter-bar" onsubmit="event.preventDefault();">
                    <div class="filter-group">
                        <label>Department</label>
                        <select>
                            <option value="">All Departments</option>
                            <option>IT</option>
                            <option>Human Resources</option>
                            <option>Finance</option>
                        </select>
                    </div>
                    <div class="filter-group">
                        <label>Employment Status</label>
                        <select>
                            <option value="">All Status</option>
                            <option>Active</option>
                            <option>Probation</option>
                            <option>Resigned</option>
                        </select>
                    </div>
                    <div class="filter-group filter-group-button">
                        <button class="filter-apply-btn">Apply Filters</button>
                    </div>
                </form>

                <div class="summary-grid">
                    <div class="summary-item">
                        <div class="summary-label">Total Employees</div>
                        <div class="summary-value">48</div>
                    </div>
                    <div class="summary-item">
                        <div class="summary-label">Departments</div>
                        <div class="summary-value">6</div>
                    </div>
                    <div class="summary-item">
                        <div class="summary-label">New Hires (This Year)</div>
                        <div class="summary-value">12</div>
                    </div>
                </div>

                <h3>Employees by Department</h3>
                <div class="chart-container pie-chart">
                    <canvas id="employeeChart"></canvas>
                </div>

                <div class="table-title">Employee Directory</div>
                <table class="report-table">
                    <thead>
                        <tr>
                            <th>Employee</th>
                            <th>Department</th>
                            <th>Position</th>
                            <th>Date Joined</th>
                        </tr>
                    </thead>
                    <tbody>
                        <tr>
                            <td>John Lim</td>
                            <td>IT</td>
                            <td>Software Engineer</td>
                            <td>2024-08-10</td>
                        </tr>
                    </tbody>
                </table>
            </div>
        </div>


        {{-- =======================
             TAB: TRAINING
        ======================== --}}
        <div id="tab-training" class="tab-content">
            <div class="report-card">

                <div class="export-area">
                    <button class="btn-export">
                        <i class="fa-solid fa-file-pdf"></i> Export PDF
                    </button>
                </div>

                <form class="filter-bar" onsubmit="event.preventDefault();">
                    <div class="filter-group">
                        <label>Date From</label>
                        <input type="date">
                    </div>
                    <div class="filter-group">
                        <label>Date To</label>
                        <input type="date">
                    </div>
                    <div class="filter-group">
                        <label>Status</label>
                        <select>
                            <option value="">All Status</option>
                            <option>Planned</option>
                            <option>Ongoing</option>
                            <option>Completed</option>
                        </select>
                    </div>
                    <div class="filter-group filter-group-button">
                        <button class="filter-apply-btn">Apply Filters</button>
                    </div>
                </form>

                <div class="summary-grid">
                    <div class="summary-item">
                        <div class="summary-label">Total Programs</div>
                        <div class="summary-value">10</div>
                    </div>
                    <div class="summary-item">
                        <div class="summary-label">Ongoing</div>
                        <div class="summary-value">3</div>
                    </div>
                    <div class="summary-item">
                        <div class="summary-label">Completed</div>
                        <div class="summary-value">7</div>
                    </div>
                </div>

                <h3>Training Participation</h3>
                <div class="chart-container">
                    <canvas id="trainingChart"></canvas>
                </div>

                <div class="table-title">Training Records</div>
                <table class="report-table">
                    <thead>
                        <tr>
                            <th>Program</th>
                            <th>Department</th>
                            <th>Date</th>
                            <th>Status</th>
                        </tr>
                    </thead>
                    <tbody>
                        <tr>
                            <td>Leadership Program</td>
                            <td>HR</td>
                            <td>2025-01-10</td>
                            <td>Completed</td>
                        </tr>
                    </tbody>
                </table>
            </div>
        </div>


        {{-- =======================
             TAB: APPRAISAL
        ======================== --}}
        <div id="tab-appraisal" class="tab-content">
            <div class="report-card">

                <div class="export-area">
                    <button class="btn-export">
                        <i class="fa-solid fa-file-pdf"></i> Export PDF
                    </button>
                </div>

                <form class="filter-bar" onsubmit="event.preventDefault();">
                    <div class="filter-group">
                        <label>Department</label>
                        <select>
                            <option value="">All Departments</option>
                            <option>IT</option>
                            <option>HR</option>
                            <option>Finance</option>
                        </select>
                    </div>
                    <div class="filter-group">
                        <label>Review Status</label>
                        <select>
                            <option value="">All</option>
                            <option>Completed</option>
                            <option>Pending</option>
                        </select>
                    </div>
                    <div class="filter-group filter-group-button">
                        <button class="filter-apply-btn">Apply Filters</button>
                    </div>
                </form>

                <div class="summary-grid">
                    <div class="summary-item">
                        <div class="summary-label">KPI Completed</div>
                        <div class="summary-value">85%</div>
                    </div>
                    <div class="summary-item">
                        <div class="summary-label">Employees Reviewed</div>
                        <div class="summary-value">40</div>
                    </div>
                    <div class="summary-item">
                        <div class="summary-label">Pending Reviews</div>
                        <div class="summary-value">8</div>
                    </div>
                </div>

                <h3>KPI Achievement Distribution</h3>
                <div class="chart-container">
                    <canvas id="appraisalChart"></canvas>
                </div>

                <div class="table-title">Appraisal Records</div>
                <table class="report-table">
                    <thead>
                        <tr>
                            <th>Employee</th>
                            <th>KPI Goal</th>
                            <th>Score</th>
                            <th>Reviewer</th>
                        </tr>
                    </thead>
                    <tbody>
                        <tr>
                            <td>Sarah Tan</td>
                            <td>Customer Handling</td>
                            <td>4.5</td>
                            <td>HR Manager</td>
                        </tr>
                    </tbody>
                </table>
            </div>
        </div>


        {{-- =======================
             TAB: ONBOARDING
        ======================== --}}
        <div id="tab-onboarding" class="tab-content">
            <div class="report-card">

                <div class="export-area">
                    <button class="btn-export">
                        <i class="fa-solid fa-file-pdf"></i> Export PDF
                    </button>
                </div>

                <form class="filter-bar" onsubmit="event.preventDefault();">
                    <div class="filter-group">
                        <label>Status</label>
                        <select>
                            <option value="">All</option>
                            <option>In Progress</option>
                            <option>Completed</option>
                        </select>
                    </div>
                    <div class="filter-group">
                        <label>Start Date From</label>
                        <input type="date">
                    </div>
                    <div class="filter-group filter-group-button">
                        <button class="filter-apply-btn">Apply Filters</button>
                    </div>
                </form>

                <div class="summary-grid">
                    <div class="summary-item">
                        <div class="summary-label">New Hires</div>
                        <div class="summary-value">6</div>
                    </div>
                    <div class="summary-item">
                        <div class="summary-label">Completed</div>
                        <div class="summary-value">4</div>
                    </div>
                    <div class="summary-item">
                        <div class="summary-label">In Progress</div>
                        <div class="summary-value">2</div>
                    </div>
                </div>

                <h3>Onboarding Completion</h3>
                <div class="chart-container pie-chart">
                    <canvas id="onboardingChart"></canvas>
                </div>

                <div class="table-title">Onboarding Detail</div>
                <table class="report-table">
                    <thead>
                        <tr>
                            <th>Employee</th>
                            <th>Department</th>
                            <th>Start Date</th>
                            <th>Status</th>
                        </tr>
                    </thead>
                    <tbody>
                        <tr>
                            <td>Adam Lee</td>
                            <td>Marketing</td>
                            <td>2025-02-01</td>
                            <td>In Progress</td>
                        </tr>
                    </tbody>
                </table>
            </div>
        </div>



        <footer>© 2025 Web-Based HRMS. All Rights Reserved.</footer>
    </main>
</div>


<script>
    // TAB SWITCHING
    document.querySelectorAll('.tab-btn').forEach(btn => {
        btn.addEventListener('click', function () {
            document.querySelectorAll('.tab-btn').forEach(b => b.classList.remove('active'));
            document.querySelectorAll('.tab-content').forEach(tab => tab.classList.remove('active'));

            btn.classList.add('active');
            document.getElementById('tab-' + btn.dataset.tab).classList.add('active');
        });
    });

    // ===== Chart.js dummy data (replace with live data later) =====

    // Recruitment chart
    const recruitmentCtx = document.getElementById('recruitmentChart');
    if (recruitmentCtx) {
        new Chart(recruitmentCtx, {
            type: 'bar',
            data: {
                labels: ['Software Engineer', 'HR Executive', 'Marketing Assistant'],
                datasets: [{
                    label: 'Number of Applicants',
                    data: [18, 8, 6]
                }]
            }
        });
    }

    // Employee chart
    const employeeCtx = document.getElementById('employeeChart');
    if (employeeCtx) {
        new Chart(employeeCtx, {
            type: 'doughnut',
            data: {
                labels: ['IT', 'HR', 'Finance', 'Marketing'],
                datasets: [{
                    label: 'Employees',
                    data: [15, 10, 8, 15]
                }]
            }
        });
    }

    // Training chart
    const trainingCtx = document.getElementById('trainingChart');
    if (trainingCtx) {
        new Chart(trainingCtx, {
            type: 'bar',
            data: {
                labels: ['Leadership', 'Technical', 'Soft Skills'],
                datasets: [{
                    label: 'Participants',
                    data: [18, 22, 15]
                }]
            }
        });
    }

    // Appraisal chart
    const appraisalCtx = document.getElementById('appraisalChart');
    if (appraisalCtx) {
        new Chart(appraisalCtx, {
            type: 'bar',
            data: {
                labels: ['<60%', '60–79%', '80–89%', '90–100%'],
                datasets: [{
                    label: 'Number of Employees',
                    data: [2, 10, 18, 10]
                }]
            }
        });
    }

    // Onboarding chart
    const onboardingCtx = document.getElementById('onboardingChart');
    if (onboardingCtx) {
        new Chart(onboardingCtx, {
            type: 'pie',
            data: {
                labels: ['Completed', 'In Progress'],
                datasets: [{
                    label: 'Onboarding Status',
                    data: [4, 2]
                }]
            }
        });
    }

    // Later, you can replace each dataset with AJAX calls that fetch real data
    // from Laravel controllers (e.g. /admin/reports/recruitment-data).
</script>

</body>
</html>
