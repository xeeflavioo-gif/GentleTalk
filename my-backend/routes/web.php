<?php
 
use Illuminate\Support\Facades\Route;
use Illuminate\Http\Request;
use Illuminate\Support\Str;
 
Route::get('/', function () {
    return view('pages.home');
});
 
Route::get('/login', function () {
    return view('pages.login');
})->name('login');

Route::get('/register', function () {
    return view('pages.register');
})->name('register');

Route::get('/forgot-password', function () {
    return view('pages.forgot-password');
})->name('forgot-password');

Route::post('/forgot-password', function (Request $request) {
    // TODO: Add forgot password email sending logic
    // For demo purposes: redirect to the reset form with a temporary token and email in query
    $token = Str::random(60);
    return redirect()->route('reset-password', ['token' => $token, 'email' => $request->input('email')]);
});

Route::get('/reset-password/{token?}', function (Request $request, $token = null) {
    // Pass the current request to the view so the blade can read token and email
    return view('pages.reset-password', ['request' => $request]);
})->name('reset-password');
 
// Placeholder POST route (wire up your AuthController here later)
Route::post('/login', function (Request $request) {
    $role = $request->input('role');
    $email = $request->input('email');
    $password = $request->input('password');

    if (!$role) {
        if ($email === 'admin123@gmail.com' && $password === 'Asdasd123.') {
            return redirect()->route('admin');
        }

        return back()->with('error', 'No role selected. Enter the admin credentials to access the admin portal.')->withInput();
    }

    if ($role === 'doctor') {
        return redirect()->route('doctor');
    }

    if ($role === 'patient') {
        return redirect()->route('patient');
    }

    return back()->with('error', 'Invalid role selected.')->withInput();
});
 
// Placeholder POST route (wire up your AuthController here later)
Route::post('/register', function (Request $request) {
    // TODO: Add registration logic
    $role = $request->input('role');
    if ($role === 'doctor') {
        return redirect()->route('doctor');
    }
    return redirect('/patient');
});

Route::get('/admin', function () {
    return view('pages.admin');
})->name('admin');

Route::get('/logout', function () {
    return redirect('/login');
})->name('logout');

// Doctor dashboard (shown to psychiatrists / doctors)
Route::get('/doctor', function () {
    // serve the psychiatrist/doctor dashboard view with default doctor dashboard
    return view('pages.psychiatrist', [
        'doctor' => (object) ['first_name' => 'Tom Oliver'],
    ]);
})->name('doctor');

Route::get('/doctor/verification', function () {
    return view('pages.psychiatrist', [
        'verificationStatus' => 'unverified',
        'verificationStep' => 1,
        'doctor' => (object) ['first_name' => 'Tom Oliver'],
    ]);
})->name('doctor.verification');

Route::get('/doctor/verificationcenter', function () {
    return redirect()->route('doctor.verification');
});

// Patient dashboard (shown to patients after login or registration)
Route::get('/patient', function () {
    return view('pages.patient');
})->name('patient');

Route::get('/doctor/schedule', function () {
    return view('pages.doc_schedule');
})->name('doctor.schedule');

// Doctor patient records (Patient Records module)
Route::get('/doctor/patients', function () {
    return view('pages.doc_patients');
})->name('doctor.patients');

Route::get('/doctor/earnings', function () {
    return view('pages.doc_earnings');
})->name('doctor.earnings');

Route::get('/doctor/video-consult', function () {
    return view('pages.doc_vconsult');
})->name('doctor.vconsult');