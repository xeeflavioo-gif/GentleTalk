<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Sign In — Gentle Talk System</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link href="https://fonts.googleapis.com/css2?family=DM+Sans:opsz,wght@9..40,300;9..40,400;9..40,500;9..40,600;9..40,700&display=swap" rel="stylesheet">
    <script>
        tailwind.config = {
            theme: {
                extend: {
                    colors: {
                        primary: '#6C9BE3',
                        'primary-dark': '#3B6FD4',
                        'primary-deep': '#2952B3',
                        'bg-page': '#EEF0FC',
                    },
                    fontFamily: { sans: ['DM Sans', 'sans-serif'] }
                }
            }
        }
    </script>
    <style>
        * { box-sizing: border-box; }
        body { font-family: 'DM Sans', sans-serif; }

        .page-bg {
            background: linear-gradient(150deg, #EEF0FC 0%, #dde4f5 40%, #e8ecf8 100%);
            min-height: 100vh;
        }

        @keyframes float {
            0%, 100% { transform: translateY(0px); }
            50% { transform: translateY(-10px); }
        }
        @keyframes floatSlow {
            0%, 100% { transform: translateY(0px) rotate(0deg); }
            50% { transform: translateY(-6px) rotate(2deg); }
        }
        @keyframes fadeInLeft {
            from { opacity: 0; transform: translateX(-30px); }
            to { opacity: 1; transform: translateX(0); }
        }
        @keyframes fadeInRight {
            from { opacity: 0; transform: translateX(30px); }
            to { opacity: 1; transform: translateX(0); }
        }
        @keyframes twinkle {
            0%, 100% { opacity: 0.25; transform: scale(1); }
            50% { opacity: 0.9; transform: scale(1.4); }
        }

        .float-anim  { animation: float 6s ease-in-out infinite; }
        .float-slow  { animation: floatSlow 7s ease-in-out infinite; }
        .twinkle     { animation: twinkle 3s ease-in-out infinite; }
        .twinkle-2   { animation: twinkle 3s ease-in-out infinite 1.5s; }
        .animate-left  { animation: fadeInLeft  0.7s ease-out both; }
        .animate-right { animation: fadeInRight 0.7s ease-out 0.15s both; }

        /* ---------- inputs ---------- */
        .form-input {
            width: 100%;
            padding: 13px 16px 13px 44px;
            border: 1.5px solid #E2E8F5;
            border-radius: 10px;
            font-size: 14px;
            color: #374151;
            background: #FAFBFF;
            outline: none;
            transition: border-color .2s, box-shadow .2s;
            font-family: 'DM Sans', sans-serif;
        }
        .form-input:focus {
            border-color: #3B6FD4;
            box-shadow: 0 0 0 3px rgba(59,111,212,.1);
            background: #fff;
        }
        .form-input::placeholder { color: #B0B8CC; }
        .input-wrap { position: relative; }
        .input-icon {
            position: absolute; left: 14px; top: 50%;
            transform: translateY(-50%); color: #9CA3AF; pointer-events: none;
        }
        .input-icon-right {
            position: absolute; right: 14px; top: 50%;
            transform: translateY(-50%); color: #9CA3AF; cursor: pointer;
            transition: color .2s;
        }
        .input-icon-right:hover { color: #3B6FD4; }

        /* ---------- role toggle ---------- */
        .role-btn {
            flex: 1; padding: 12px; border-radius: 10px;
            font-size: 15px; font-weight: 600; cursor: pointer;
            transition: all .2s; border: 1.5px solid #E2E8F5;
            background: white; color: #3B6FD4;
            font-family: 'DM Sans', sans-serif;
        }
        .role-btn.active {
            background: #3B6FD4; color: white;
            border-color: #3B6FD4;
            box-shadow: 0 4px 14px rgba(59,111,212,.3);
        }
        .role-btn:not(.active):hover {
            border-color: #3B6FD4;
            box-shadow: 0 2px 8px rgba(59,111,212,.1);
        }

        /* ---------- sign-in button ---------- */
        .signin-btn {
            width: 100%; background: #3B6FD4; color: white;
            font-weight: 700; font-size: 16px; padding: 15px;
            border-radius: 12px; border: none; cursor: pointer;
            transition: all .2s; font-family: 'DM Sans', sans-serif;
        }
        .signin-btn {
            width: 100%; background: #3B6FD4; color: white;
            font-weight: 700; font-size: 16px; padding: 14px;
            border-radius: 12px; border: none; cursor: pointer;
            transition: all .2s; font-family: 'DM Sans', sans-serif;
        }
        .signin-btn:hover {
            background: #2952B3;
            box-shadow: 0 8px 24px rgba(59,111,212,.4);
            transform: translateY(-1px);
        }
        .signin-btn:active { transform: translateY(0); }

        /* ---------- social buttons ---------- */
        .social-btn {
            width: 100%; display: flex; align-items: center; justify-content: center;
            gap: 10px; padding: 13px 20px;
            border: 1.5px solid #E2E8F5; border-radius: 12px;
            background: white; font-size: 15px; font-weight: 600; color: #374151;
            cursor: pointer; transition: all .2s;
            font-family: 'DM Sans', sans-serif; text-decoration: none;
        }
        .social-btn:hover {
            border-color: #3B6FD4;
            box-shadow: 0 4px 12px rgba(59,111,212,.12);
            transform: translateY(-1px);
        }

        /* ---------- pill badge ---------- */
        .pill-badge {
            background: rgba(108,155,227,.12);
            border: 1px solid rgba(108,155,227,.3);
            border-radius: 20px; color: #3B6FD4;
            font-size: 13px; font-weight: 500;
            padding: 5px 16px; display: inline-block;
        }

        /* ---------- privacy bar ---------- */
        .privacy-bar {
            background: rgba(255,255,255,.6);
            border: 1px solid rgba(108,155,227,.2);
            border-radius: 12px; backdrop-filter: blur(4px);
        }

        ::-webkit-scrollbar { width: 5px; }
        ::-webkit-scrollbar-thumb { background: #6C9BE3; border-radius: 3px; }
    </style>
</head>
<body class="page-bg flex min-h-screen items-center justify-center px-4 py-6 overflow-x-hidden">
    @include('components.page-loader')
<div class="w-full max-w-[1280px] flex flex-col lg:flex-row items-center justify-center gap-10">

<!-- ================================================================
     LEFT PANEL
================================================================ -->
<div class="hidden lg:flex flex-col w-[480px] min-w-[360px] max-w-[480px] px-6 py-8 relative overflow-hidden animate-left">

    <!-- Hero text -->
    <div class="mb-6">
        <div class="pill-badge mb-5">Create Your Account</div>
        <h1 class="text-3xl font-bold text-gray-900 leading-snug mb-4">
            Join Gentle Talk<br>
            <span class="text-primary">System</span> today.
        </h1>
        <p class="text-gray-500 text-base leading-relaxed">
            Create an account to access personalized<br>mental wellness support and tools.
        </p>
    </div>

    <!-- Sparkles -->
    <div class="absolute top-56 right-10 twinkle   text-primary text-xl">✦</div>
    <div class="absolute top-72 left-14 twinkle-2  text-primary text-sm">✦</div>
    <div class="absolute top-64 right-24 twinkle   text-primary/30 text-xs">✦</div>

    <!-- Illustration -->
    <div class="relative flex-1 flex flex-col justify-end">

        <!-- Background circle -->
        <div class="absolute bottom-24 left-1/2 -translate-x-1/2 w-64 h-64 bg-blue-100/50 rounded-full" style="z-index:0;"></div>

        <!-- Chat bubbles -->
        
        <!-- Heart bubble -->
        <div class="absolute top-10 right-14 float-anim" style="animation-duration:4s; z-index:3;">
            <div class="w-14 h-14 bg-white rounded-full shadow-md flex items-center justify-center border-2 border-blue-100" style="margin-top:-8px;">
                <svg class="w-7 h-7 text-primary" viewBox="0 0 24 24" fill="currentColor">
                    <path d="M12 21.35l-1.45-1.32C5.4 15.36 2 12.28 2 8.5 2 5.42 4.42 3 7.5 3c1.74 0 3.41.81 4.5 2.09C13.09 3.81 14.76 3 16.5 3 19.58 3 22 5.42 22 8.5c0 3.78-3.4 6.86-8.55 11.54L12 21.35z"/>
                </svg>
            </div>
        </div>
        <!-- Person bubble -->
        <div class="absolute top-28 right-4 float-anim" style="animation-duration:5s; animation-delay:.8s; z-index:2;">
            <div class="w-14 h-14 bg-white rounded-full shadow-md flex items-center justify-center border-2 border-blue-100">
                <svg class="w-7 h-7 text-primary" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8">
                    <path d="M20 21v-2a4 4 0 0 0-4-4H8a4 4 0 0 0-4 4v2"/>
                    <circle cx="12" cy="7" r="4"/>
                </svg>
            </div>
        </div>

        <!-- Leaves -->
        <div class="absolute bottom-0 left-0 float-slow" style="z-index:0;">
            <svg width="140" height="260" viewBox="0 0 140 260" fill="none">
                <path d="M30 250 Q10 200 20 145 Q50 195 30 250Z" fill="#6C9BE3" opacity="0.15"/>
                <path d="M25 190 Q5 150 15 105" stroke="#6C9BE3" stroke-width="1.5" stroke-linecap="round" opacity="0.2"/>
                <path d="M50 245 Q25 195 38 138 Q65 188 50 245Z" fill="#6C9BE3" opacity="0.1"/>
            </svg>
        </div>
        <div class="absolute bottom-0 right-0 float-slow" style="z-index:0; animation-delay:1.5s;">
            <svg width="110" height="230" viewBox="0 0 110 230" fill="none">
                <path d="M85 220 Q110 175 103 125 Q75 170 85 220Z" fill="#6C9BE3" opacity="0.15"/>
                <path d="M91 165 Q112 130 106 90" stroke="#6C9BE3" stroke-width="1.5" stroke-linecap="round" opacity="0.2"/>
            </svg>
        </div>

        <!-- Doctor illustration -->
        <div class="relative float-anim" style="z-index:1; animation-duration:6s;">
            <img src="{{ asset('images/loginDoctor.png') }}" alt="Doctor Illustration" class="w-full max-w-[520px] h-auto mx-auto" />
        </div>

        <!-- Privacy badge -->
        <div class="privacy-bar flex items-center gap-3 px-4 py-3 mt-4 relative" style="z-index:3;">
            <div class="w-9 h-9 bg-primary/10 rounded-full flex items-center justify-center flex-shrink-0">
                <svg class="w-5 h-5 text-primary" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                    <path d="M12 22s8-4 8-10V5l-8-3-8 3v7c0 6 8 10 8 10z"/>
                </svg>
            </div>
            <div>
                <p class="text-sm font-bold text-gray-800">Your Privacy Matters</p>
                <p class="text-xs text-gray-500">We keep your information safe and secure.</p>
            </div>
        </div>
    </div>
</div>

<!-- ================================================================
     RIGHT PANEL — Login Form
================================================================ -->
<div class="flex-1 flex items-center justify-center px-0 md:px-4 py-5 animate-right">
    <div class="w-full max-w-[760px] bg-white rounded-[32px] shadow-2xl p-5 md:p-6 lg:p-8">

        <!-- Logo (centered, right panel) -->
        <div class="flex flex-col items-center mb-6">
            <div class="flex items-center gap-3 mb-6">
                <a href="/" aria-label="Go to homepage" class="inline-flex items-center justify-center w-14 h-14 rounded-2xl bg-white hover:bg-slate-50 focus:outline-none focus:ring-2 focus:ring-primary">
                    <img src="{{ asset('images/gtlogo.png') }}" alt="Gentle Talk" class="w-full h-full object-contain rounded-2xl" />
                </a>
                <span class="text-2xl font-bold text-gray-900">Gentle<span class="text-primary">Talk</span></span>
            </div>
            <h2 class="text-3xl font-bold text-gray-900 mb-1">Welcome Back</h2>
            <p class="text-gray-400 text-sm">Sign in to continue to your account</p>
        </div>

        <!-- Form -->
        <form method="POST" action="/login" class="space-y-4">
            @csrf
            @if(session('error'))
                <div class="rounded-2xl border border-red-200 bg-red-50 px-4 py-3 text-sm text-red-700">
                    {{ session('error') }}
                </div>
            @endif

            <!-- Role toggle -->
            <div>
                <p class="text-gray-700 font-semibold text-sm mb-3">I am a:</p>
                <div class="flex gap-3">
                    <button type="button" id="btn-patient" class="role-btn" onclick="setRole('patient')">Patient</button>
                    <button type="button" id="btn-doctor"  class="role-btn" onclick="setRole('doctor')">Doctor</button>
                </div>
                <input type="hidden" name="role" id="role-input" value="">
            <!-- Email -->
            <div>
                <label class="block text-sm font-semibold text-gray-700 mb-2">Email Address</label>
                <div class="input-wrap">
                    <span class="input-icon">
                        <svg class="w-4 h-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8">
                            <path d="M4 4h16c1.1 0 2 .9 2 2v12c0 1.1-.9 2-2 2H4c-1.1 0-2-.9-2-2V6c0-1.1.9-2 2-2z"/>
                            <polyline points="22,6 12,13 2,6"/>
                        </svg>
                    </span>
                    <input type="email" name="email" placeholder="Enter your email" class="form-input" required autocomplete="email"/>
                </div>
            </div>

            <!-- Password -->
            <div>
                <label class="block text-sm font-semibold text-gray-700 mb-2">Password</label>
                <div class="input-wrap">
                    <span class="input-icon">
                        <svg class="w-4 h-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8">
                            <rect x="3" y="11" width="18" height="11" rx="2" ry="2"/>
                            <path d="M7 11V7a5 5 0 0 1 10 0v4"/>
                        </svg>
                    </span>
                    <input type="password" name="password" id="pw-field" placeholder="Enter your password" class="form-input" required style="padding-right:44px;" autocomplete="current-password"/>
                    <span class="input-icon-right" onclick="togglePw()">
                        <svg id="eye-icon" class="w-4 h-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8">
                            <path d="M17.94 17.94A10.07 10.07 0 0 1 12 20c-7 0-11-8-11-8a18.45 18.45 0 0 1 5.06-5.94"/>
                            <path d="M9.9 4.24A9.12 9.12 0 0 1 12 4c7 0 11 8 11 8a18.5 18.5 0 0 1-2.16 3.19"/>
                            <line x1="1" y1="1" x2="23" y2="23"/>
                        </svg>
                    </span>
                </div>
            </div>

            <!-- Forgot password -->
            <div class="text-right">
                <a href="{{ route('forgot-password') }}" class="text-primary-dark font-semibold text-sm hover:underline">Forgot Password?</a>
            </div>

            <!-- Sign In -->
            <button type="submit" class="signin-btn">Sign In</button>

            <!-- Divider -->
            <div class="flex items-center gap-3 text-gray-400 text-sm">
                <div class="flex-1 h-px bg-gray-100"></div>
                <span>or</span>
                <div class="flex-1 h-px bg-gray-100"></div>
            </div>

            <!-- Google -->
            <a href="#" class="social-btn">
                <svg class="w-5 h-5" viewBox="0 0 24 24">
                    <path d="M22.56 12.25c0-.78-.07-1.53-.2-2.25H12v4.26h5.92c-.26 1.37-1.04 2.53-2.21 3.31v2.77h3.57c2.08-1.92 3.28-4.74 3.28-8.09z" fill="#4285F4"/>
                    <path d="M12 23c2.97 0 5.46-.98 7.28-2.66l-3.57-2.77c-.98.66-2.23 1.06-3.71 1.06-2.86 0-5.29-1.93-6.16-4.53H2.18v2.84C3.99 20.53 7.7 23 12 23z" fill="#34A853"/>
                    <path d="M5.84 14.09c-.22-.66-.35-1.36-.35-2.09s.13-1.43.35-2.09V7.07H2.18C1.43 8.55 1 10.22 1 12s.43 3.45 1.18 4.93l2.85-2.22.81-.62z" fill="#FBBC05"/>
                    <path d="M12 5.38c1.62 0 3.06.56 4.21 1.64l3.15-3.15C17.45 2.09 14.97 1 12 1 7.7 1 3.99 3.47 2.18 7.07l3.66 2.84c.87-2.6 3.3-4.53 6.16-4.53z" fill="#EA4335"/>
                </svg>
                Continue with Google
            </a>

            <!-- Apple -->
            <a href="#" class="social-btn">
                <svg class="w-5 h-5 text-gray-900" viewBox="0 0 24 24" fill="currentColor">
                    <path d="M18.71 19.5c-.83 1.24-1.71 2.45-3.05 2.47-1.34.03-1.77-.79-3.29-.79-1.53 0-2 .77-3.27.82-1.31.05-2.3-1.32-3.14-2.53C4.25 17 2.94 12.45 4.7 9.39c.87-1.52 2.43-2.48 4.12-2.51 1.28-.02 2.5.87 3.29.87.78 0 2.26-1.07 3.8-.91.65.03 2.47.26 3.64 1.98-.09.06-2.17 1.28-2.15 3.81.03 3.02 2.65 4.03 2.68 4.04-.03.07-.42 1.44-1.38 2.83M13 3.5c.73-.83 1.94-1.46 2.94-1.5.13 1.17-.34 2.35-1.04 3.19-.69.85-1.83 1.51-2.95 1.42-.15-1.15.41-2.35 1.05-3.11z"/>
                </svg>
                Continue with Apple
            </a>

            <!-- Sign up link -->
            <p class="text-center text-gray-400 text-sm pt-1">
                Don't have an account?
                <a href="/register" class="text-primary-dark font-bold hover:underline ml-1">Sign Up</a>
            </p>

        </form>
    </div>
</div>
</div>

<script>
    function setRole(role) {
        const roleInput = document.getElementById('role-input');
        const button = document.getElementById('btn-' + role);

        if (button.classList.contains('active')) {
            button.classList.remove('active');
            roleInput.value = '';
            return;
        }

        ['patient','doctor'].forEach(r => {
            document.getElementById('btn-' + r).classList.remove('active');
        });
        button.classList.add('active');
        roleInput.value = role;
    }

    function togglePw() {
        const f = document.getElementById('pw-field');
        const i = document.getElementById('eye-icon');
        if (f.type === 'password') {
            f.type = 'text';
            i.innerHTML = `<path d="M1 12s4-8 11-8 11 8 11 8-4 8-11 8-11-8-11-8z"/><circle cx="12" cy="12" r="3"/>`;
        } else {
            f.type = 'password';
            i.innerHTML = `<path d="M17.94 17.94A10.07 10.07 0 0 1 12 20c-7 0-11-8-11-8a18.45 18.45 0 0 1 5.06-5.94"/><path d="M9.9 4.24A9.12 9.12 0 0 1 12 4c7 0 11 8 11 8a18.5 18.5 0 0 1-2.16 3.19"/><line x1="1" y1="1" x2="23" y2="23"/>`;
        }
    }
</script>

</body>
</html>