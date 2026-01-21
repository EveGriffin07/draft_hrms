<?php

use Illuminate\Support\Facades\Route;

// Default redirect
Route::get('/', function () {
    return redirect()->route('employee.dashboard');
});

// ===========================
// EMPLOYEE ROUTES
// ===========================
Route::prefix('employee')->group(function () {
    Route::get('/dashboard', function () {
        return view('employee.dashboard');
    })->name('employee.dashboard');
});

// ===========================
// Applicant portal (public demo pages)
// ===========================
Route::prefix('applicant')->name('applicant.')->group(function () {
    Route::get('/jobs', function () {
        return view('applicant.jobs');
    })->name('jobs');

    Route::get('/jobs/details', function () {
        return view('applicant.job_details');
    })->name('job.details');

    Route::get('/jobs/apply', function () {
        return view('applicant.job_apply');
    })->name('apply');

    Route::get('/applications', function () {
        return view('applicant.applications');
    })->name('applications');

    Route::get('/profile', function () {
        return view('applicant.profile');
    })->name('profile');
});

// ===========================
// Auth pages (static/demo)
// ===========================
Route::get('/login', function () {
    return view('auth.login');
})->name('login');

Route::post('/login', function () {
    return back()->with('success', 'Logged in (demo only).');
})->name('login.submit');

Route::get('/register', function () {
    return view('auth.register');
})->name('register');

Route::post('/register', function () {
    return back()->with('success', 'Registered (demo only).');
})->name('register.submit');

Route::get('/forgot', function () {
    return view('auth.forgot');
})->name('forgot');

Route::post('/forgot', function () {
    return back()->with('success', 'Password reset link sent (demo only).');
})->name('forgot.submit');

Route::post('/logout', function () {
    // Demo logout: you can wire real auth later
    return redirect()->route('login');
})->name('logout');

// ===========================
// HRMS ADMIN ROUTES
// ===========================
Route::prefix('admin')->group(function () {

    // ----------------------------
    // Dashboard
    // ----------------------------
    Route::get('/dashboard', function () {
        return view('admin.dashboard_dashboard');
    })->name('admin.dashboard');

    Route::prefix('/dashboard')->group(function () {
        Route::get('/announcement', function () {
            return view('admin.dashboard_detail');
        })->name('admin.dashboard.announcement.view');

        Route::get('/announcement/add', function () {
            return view('admin.dashboard_add');
        })->name('admin.dashboard.announcement.add');
    });

    // ----------------------------
    // Recruitment Module
    // ----------------------------
    Route::get('/recruitment', function () {
        return view('admin.recruitment_admin');
    })->name('admin.recruitment');

    Route::get('/recruitment/add', function () {
        return view('admin.recruitment_add');
    })->name('admin.recruitment.add');

    Route::get('/recruitment/applicants', function () {
        return view('admin.recruitment_applicants');
    })->name('admin.recruitment.applicants');

    Route::get('/recruitment/applicants/show', function () {
        return view('admin.applicants_show');
    })->name('admin.recruitment.applicants.show');


    // ----------------------------
    // Performance Appraisal Module
    // ----------------------------
    Route::get('/appraisal', function () {
        return view('admin.appraisal_admin');
    })->name('admin.appraisal');

    Route::get('/appraisal/add-kpi', function () {
        return view('admin.appraisal_add_kpi');
    })->name('admin.appraisal.add-kpi');

    Route::get('/appraisal/department-kpi', function () {
        return view('admin.appraisal_department_kpi');
    })->name('admin.appraisal.department-kpi');

    Route::get('/appraisal/kpi/employees', function () {
        return view('admin.appraisal_kpi_employee_list');
    })->name('admin.appraisal.kpi.employees');

    Route::get('/appraisal/kpi/employee', function () {
        return view('admin.appraisal_kpi_employee');
    })->name('admin.appraisal.kpi.employee');

    Route::get('/appraisal/reviews', function () {
        return view('admin.appraisal_reviews');
    })->name('admin.appraisal.reviews');


    // ----------------------------
    // Training & Learning Module
    // ----------------------------
    Route::get('/training', function () {
        return view('admin.training_admin');
    })->name('admin.training');

    Route::get('/training/add', function () {
        return view('admin.training_add');
    })->name('admin.training.add');

    Route::get('/training/show', function () {
        return view('admin.training_show');
    })->name('admin.training.show');


    // ----------------------------
    // Onboarding Module
    // ----------------------------
    Route::get('/onboarding', function () {
        return view('admin.onboarding_admin');
    })->name('admin.onboarding');

    Route::get('/onboarding/add', function () {
        return view('admin.onboarding_add');
    })->name('admin.onboarding.add');

    Route::get('/onboarding/checklist', function () {
        return view('admin.onboarding_checklist');
    })->name('admin.onboarding.checklist');

    // ----------------------------
    // Employee Management Module
    // ----------------------------
    Route::get('/employee/list', function () {
        return view('admin.employee_list');
    })->name('admin.employee.list');

    Route::get('/employee/add', function () {
        return view('admin.employee_add');
    })->name('admin.employee.add');

    Route::get('/profile', function () {
        return view('admin.profile');
    })->name('admin.profile');


    // ----------------------------
    // Attendance Management Module
    // ----------------------------
    Route::get('/attendance/tracking', function () {
        return view('admin.attendance_tracking');
    })->name('admin.attendance.tracking');

    Route::get('/attendance/penalty', function () {
        return view('admin.attendance_penalty');
    })->name('admin.attendance.penalty');

    // ----------------------------
    // Payroll Management Module
    // ----------------------------
    Route::prefix('/payroll')->group(function () {
        Route::get('/overtime', function () {
            return view('admin.payroll_overtime');
        })->name('admin.payroll.overtime');

        Route::get('/salary', function () {
            return view('admin.payroll_salary');
        })->name('admin.payroll.salary');

        Route::get('/attendance', function () {
            return view('admin.payroll_attendance');
        })->name('admin.payroll.attendance');

        Route::get('/payslip', function () {
            return view('admin.payroll_payslip');
        })->name('admin.payroll.payslip');
    });


    // ----------------------------
    // Leave Management Module
    // ----------------------------
    Route::prefix('/leave')->group(function () {
        Route::get('/request', function () {
            return view('admin.leave_request');
        })->name('admin.leave.request');

        Route::get('/balance', function () {
            return view('admin.leave_balance');
        })->name('admin.leave.balance');
    });

    // ----------------------------
    // Assistant & Reports
    // ----------------------------
    Route::get('/assistant', function () {
        return view('admin.assistant');
    })->name('admin.assistant');

    Route::get('/reports', function () {
        return view('admin.reports');
    })->name('admin.reports');

    // Dashboard alt view
    Route::get('/dashboard/view', function () {
        return view('admin.dashboard_view');
    })->name('admin.dashboard.view');

});
