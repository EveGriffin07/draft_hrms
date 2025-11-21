<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Admin\AdminDashboardController;

// Default redirect
Route::get('/', function () {
    return redirect('/dashboard');
});

// ===========================
// HRMS ADMIN ROUTES
// ===========================
Route::prefix('admin')->group(function () {

     Route::get('/dashboard', function () {
        return view('admin.dashboard_dashboard');
    })->name('admin.dashboard');

    // Dashboard > Announcements (List)
    Route::get('/dashboard/announcement/view', function () {
        return view('admin.dashboard_view');
    })->name('admin.dashboard.announcement.view');

    // Add Announcement Form
    Route::get('/dashboard/announcement/add', function () {
        return view('admin.dashboard_add');
    })->name('admin.dashboard.announcement.add');

    Route::get('/admin/dashboard/announcement/detail', function () {
    return view('admin.dashboard_detail');
})->name('admin.dashboard.announcement.detail');

Route::get('/admin/profile', function () {
    return view('admin.profile');
})->name('admin.profile');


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


    // ----------------------------
    // Performance Appraisal Module
    // ----------------------------
    Route::get('/appraisal', function () {
        return view('admin.appraisal_admin');
    })->name('admin.appraisal');

    Route::get('/appraisal/add-kpi', function () {
        return view('admin.appraisal_add_kpi');
    })->name('admin.appraisal.add-kpi');

    Route::get('/appraisal/reviews', function () {
        return view('admin.appraisal_reviews');
    })->name('admin.appraisal.reviews');

    Route::get('/appraisal/employee-kpis', function () {
    return view('admin.appraisal_kpi_employee');
});

Route::get('/appraisal_employee-kpi-list', function () {
    return view('admin.appraisal_kpi_employee_list');
});






    // ----------------------------
    // Training & Learning Module
    // ----------------------------
    Route::get('/training', function () {
        return view('admin.training_admin');
    })->name('admin.training');

    Route::get('/training/add', function () {
        return view('admin.training_add');
    })->name('admin.training.add');


    // ----------------------------
    // Onboarding Module
    // ----------------------------
    Route::get('/onboarding', function () {
        return view('admin.onboarding_admin');
    })->name('admin.onboarding');

    Route::get('/onboarding/add', function () {
        return view('admin.onboarding_add');
    })->name('admin.onboarding.add');
});

Route::get('/login', function () {
    return view('auth.login');
})->name('login');

Route::get('/register', function () {
    return view('auth.register');
})->name('register');

Route::get('/forgot-password', function () {
    return view('auth.forgot');
})->name('forgot');



// Route::prefix('admin')->middleware(['auth', 'isAdmin'])->group(function () {
  //  Route::get('/dashboard', [AdminDashboardController::class, 'index'])
    //    ->name('admin.dashboard');
//}); 