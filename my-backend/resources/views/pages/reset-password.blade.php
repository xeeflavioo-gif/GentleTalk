<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Reset Password — Gentle Talk System</title>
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
        .twinkle-3   { animation: twinkle 4s ease-in-out infinite 0.8s; }
        .animate-left  { animation: fadeInLeft  0.7s ease-out both; }
        .animate-right { animation: fadeInRight 0.7s ease-out 0.15s both; }

        /* ---------- inputs — identical to forgot-password ---------- */
        .form-input {
            width: 100%;
            padding: 18px 18px 18px 50px;
            border: 1.5px solid #E2E8F5;
            border-radius: 14px;
            font-size: 16px;
            color: #374151;
            background: #FAFBFF;
            outline: none;
            transition: border-color .2s, box-shadow .2s;
            font-family: 'DM Sans', sans-serif;
        }
        .form-input:focus {
            border-color: #3B6FD4;
            box-shadow: 0 0 0 4px rgba(59,111,212,.12);
            background: #fff;
        }
        .form-input::placeholder { color: #9CA3AF; }
        .form-input.has-right-icon { padding-right: 52px; }
        .input-wrap { position: relative; }
        .input-icon {
            position: absolute; left: 18px; top: 50%;
            transform: translateY(-50%); color: #9CA3AF; pointer-events: none;
        }
        .input-icon-right {
            position: absolute; right: 18px; top: 50%;
            transform: translateY(-50%); color: #9CA3AF; cursor: pointer;
            transition: color .2s;
        }
        .input-icon-right:hover { color: #3B6FD4; }

        /* ---------- submit button — identical to forgot-password ---------- */
        .submit-btn {
            width: 100%; background: #3B6FD4; color: white;
            font-weight: 700; font-size: 18px; padding: 18px;
            border-radius: 16px; border: none; cursor: pointer;
            transition: all .2s; font-family: 'DM Sans', sans-serif;
        }
        .submit-btn:hover {
            background: #2952B3;
            box-shadow: 0 8px 24px rgba(59,111,212,.4);
            transform: translateY(-1px);
        }
        .submit-btn:active { transform: translateY(0); }

        /* ---------- pill badge — identical to forgot-password ---------- */
        .pill-badge {
            background: rgba(108,155,227,.12);
            border: 1px solid rgba(108,155,227,.3);
            border-radius: 24px; color: #3B6FD4;
            font-size: 14px; font-weight: 600;
            padding: 8px 18px; display: inline-block;
        }

        /* ---------- privacy bar ---------- */
        .privacy-bar {
            background: rgba(255,255,255,.6);
            border: 1px solid rgba(108,155,227,.2);
            border-radius: 12px; backdrop-filter: blur(4px);
        }

        /* ---------- icon circle — identical size to forgot-password ---------- */
        .icon-circle {
            width: 100px; height: 100px;
            background: #EEF2FB;
            border-radius: 50%;
            display: flex; align-items: center; justify-content: center;
            margin: 0 auto 24px;
            position: relative;
        }

        /* ---------- password requirements ---------- */
        .req-item {
            display: flex; align-items: center; gap: 6px;
            font-size: 13px; color: #9CA3AF;
            transition: color .2s;
        }
        .req-item.met { color: #22C55E; }
        .req-item svg { flex-shrink: 0; }

        ::-webkit-scrollbar { width: 5px; }
        ::-webkit-scrollbar-thumb { background: #6C9BE3; border-radius: 3px; }
    </style>
</head>
<body class="page-bg flex min-h-screen items-center justify-center px-4 py-6 overflow-x-hidden">

<div class="w-full max-w-[1440px] flex flex-col lg:flex-row items-center justify-center gap-12">

<!-- ================================================================
     LEFT PANEL — mirrors forgot-password layout exactly
================================================================ -->
<div class="hidden lg:flex flex-col w-[640px] min-w-[520px] max-w-[640px] px-8 py-10 relative overflow-hidden animate-left">

    <!-- Back arrow + logo -->
    <div class="flex items-center gap-3 mb-8">
        <a href="/forgot-password" class="w-9 h-9 flex items-center justify-center rounded-full hover:bg-white/60 transition-colors">
            <svg class="w-5 h-5 text-gray-600" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                <polyline points="15 18 9 12 15 6"/>
            </svg>
        </a>
        <div class="flex items-center gap-2">
            <div class="w-9 h-9 rounded-xl overflow-hidden">
                <img src="{{ asset('images/gtlogo.png') }}" alt="Gentle Talk" class="w-full h-full object-contain" />
            </div>
            <span class="text-xl font-bold text-gray-900">Gentle<span class="text-primary">Talk</span></span>
        </div>
    </div>

    <!-- Hero text (left-aligned, same as forgot-password) -->
    <div class="mb-8 text-left">
        <div class="pill-badge mb-5 inline-block">Reset Password</div>
        <h1 class="text-5xl font-bold text-gray-900 leading-tight mb-5">
            Create a new<br>
            <span class="text-primary">password.</span>
        </h1>
        <p class="text-gray-500 text-xl leading-relaxed max-w-[580px]">
            Enter your new password below to secure your account.
        </p>
    </div>

    <!-- Sparkles -->
    <div class="absolute top-52 right-10 twinkle   text-primary text-xl">✦</div>
    <div class="absolute top-68 left-12 twinkle-2  text-primary text-sm">✦</div>
    <div class="absolute top-60 right-24 twinkle-3 text-primary/30 text-xs">✦</div>
    <div class="absolute top-80 left-6  twinkle    text-primary/20 text-xs">✦</div>

    <!-- Illustration area — same structure as forgot-password -->
    <div class="relative flex-1 flex items-center justify-center">
        <div class="w-[920px] max-w-full h-[520px] rounded-[32px] bg-center bg-cover" style="background-image: url('{{ asset('images/resetPass.png') }}');"></div>
    </div>
</div>

<!-- ================================================================
     RIGHT PANEL — Reset Password Form
================================================================ -->
<div class="flex-1 flex items-center justify-center px-0 md:px-4 py-6 animate-right">
    <div class="w-full max-w-[580px] bg-white rounded-[32px] shadow-2xl p-10 md:p-12">

        <!-- Mobile back link -->
        <div class="flex items-center gap-2 mb-6 lg:hidden">
            <a href="/forgot-password" class="flex items-center gap-2 text-gray-500 hover:text-primary-dark text-base font-semibold transition-colors">
                <svg class="w-4 h-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round"><polyline points="15 18 9 12 15 6"/></svg>
                Back
            </a>
        </div>

        <!-- Icon — same size circle as forgot-password, lock + checkmark badge -->
        <div class="icon-circle">
            <svg class="w-12 h-12 text-primary" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.6">
                <rect x="3" y="11" width="18" height="11" rx="2" ry="2"/>
                <path d="M7 11V7a5 5 0 0 1 10 0v4"/>
            </svg>
            <span class="absolute bottom-1 right-1 flex items-center justify-center w-8 h-8 bg-primary-dark rounded-full border-2 border-white shadow">
                <svg class="w-4 h-4 text-white" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="3" stroke-linecap="round" stroke-linejoin="round">
                    <polyline points="20 6 9 17 4 12"/>
                </svg>
            </span>
        </div>

        <!-- Heading — left-aligned, same size as forgot-password -->
        <div class="text-left mb-8">
            <h2 class="text-4xl font-bold text-gray-900 mb-3">Reset Your Password</h2>
            <p class="text-gray-500 text-lg leading-relaxed max-w-[420px]">
                Enter your new password below.
            </p>
        </div>

        <!-- Form -->
        <form id="resetForm" method="POST" action="/password/store" class="space-y-5">
            @csrf
            <input type="hidden" name="token" value="{{ $request->route('token') }}">
            <input type="hidden" name="email" value="{{ $request->email }}">

            <!-- New Password -->
            <div>
                <label class="block text-sm font-semibold text-gray-700 mb-2">New Password</label>
                <div class="input-wrap">
                    <span class="input-icon">
                        <svg class="w-5 h-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8">
                            <rect x="3" y="11" width="18" height="11" rx="2" ry="2"/>
                            <path d="M7 11V7a5 5 0 0 1 10 0v4"/>
                        </svg>
                    </span>
                    <input
                        type="password"
                        name="password"
                        id="pw-new"
                        placeholder="Enter your new password"
                        class="form-input has-right-icon"
                        required
                        autocomplete="new-password"
                        oninput="checkRequirements()"
                    />
                    <span class="input-icon-right" onclick="togglePw('pw-new','eye-new')">
                        <svg id="eye-new" class="w-5 h-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8">
                            <path d="M17.94 17.94A10.07 10.07 0 0 1 12 20c-7 0-11-8-11-8a18.45 18.45 0 0 1 5.06-5.94"/>
                            <path d="M9.9 4.24A9.12 9.12 0 0 1 12 4c7 0 11 8 11 8a18.5 18.5 0 0 1-2.16 3.19"/>
                            <line x1="1" y1="1" x2="23" y2="23"/>
                        </svg>
                    </span>
                </div>
                @error('password')
                    <p class="text-red-500 text-xs mt-1.5 ml-1">{{ $message }}</p>
                @enderror

                <!-- Password requirements grid -->
                <div class="grid grid-cols-2 gap-x-4 gap-y-2 mt-3">
                    <div class="req-item" id="req-length">
                        <svg class="w-4 h-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round"><polyline points="20 6 9 17 4 12"/></svg>
                        At least 8 characters
                    </div>
                    <div class="req-item" id="req-lower">
                        <svg class="w-4 h-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round"><polyline points="20 6 9 17 4 12"/></svg>
                        One lowercase letter
                    </div>
                    <div class="req-item" id="req-upper">
                        <svg class="w-4 h-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round"><polyline points="20 6 9 17 4 12"/></svg>
                        One uppercase letter
                    </div>
                    <div class="req-item" id="req-special">
                        <svg class="w-4 h-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round"><polyline points="20 6 9 17 4 12"/></svg>
                        One number or special character
                    </div>
                </div>
            </div>

            <!-- Confirm Password -->
            <div>
                <label class="block text-sm font-semibold text-gray-700 mb-2">Confirm New Password</label>
                <div class="input-wrap">
                    <span class="input-icon">
                        <svg class="w-5 h-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8">
                            <rect x="3" y="11" width="18" height="11" rx="2" ry="2"/>
                            <path d="M7 11V7a5 5 0 0 1 10 0v4"/>
                        </svg>
                    </span>
                    <input
                        type="password"
                        name="password_confirmation"
                        id="pw-confirm"
                        placeholder="Confirm your new password"
                        class="form-input has-right-icon"
                        required
                        autocomplete="new-password"
                    />
                    <span class="input-icon-right" onclick="togglePw('pw-confirm','eye-confirm')">
                        <svg id="eye-confirm" class="w-5 h-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8">
                            <path d="M17.94 17.94A10.07 10.07 0 0 1 12 20c-7 0-11-8-11-8a18.45 18.45 0 0 1 5.06-5.94"/>
                            <path d="M9.9 4.24A9.12 9.12 0 0 1 12 4c7 0 11 8 11 8a18.5 18.5 0 0 1-2.16 3.19"/>
                            <line x1="1" y1="1" x2="23" y2="23"/>
                        </svg>
                    </span>
                </div>
                @error('password_confirmation')
                    <p class="text-red-500 text-xs mt-1.5 ml-1">{{ $message }}</p>
                @enderror
            </div>

            <!-- Reset button — same class and size as forgot-password's submit-btn -->
            <button type="submit" class="submit-btn">Reset Password</button>

        </form>

        <!-- client-side success placeholder -->
        <div id="resetSuccess" class="hidden mt-4 bg-green-50 border border-green-200 rounded-2xl px-5 py-4">
            <p class="text-green-700 text-sm font-medium">Your password has been reset (demo). You can now <a href="/login" class="font-bold text-primary-dark">log in</a>.</p>
        </div>

        <!-- Back to login — same styling as forgot-password footer -->
        <p class="text-center text-gray-500 text-base pt-4">
            Remember your password?
            <a href="/login" class="text-primary-dark font-bold hover:underline ml-1">Log in</a>
        </p>

    </div>
</div>

</div>

<script>
    function togglePw(fieldId, iconId) {
        const f = document.getElementById(fieldId);
        const i = document.getElementById(iconId);
        if (f.type === 'password') {
            f.type = 'text';
            i.innerHTML = `<path d="M1 12s4-8 11-8 11 8 11 8-4 8-11 8-11-8-11-8z"/><circle cx="12" cy="12" r="3"/>`;
        } else {
            f.type = 'password';
            i.innerHTML = `<path d="M17.94 17.94A10.07 10.07 0 0 1 12 20c-7 0-11-8-11-8a18.45 18.45 0 0 1 5.06-5.94"/><path d="M9.9 4.24A9.12 9.12 0 0 1 12 4c7 0 11 8 11 8a18.5 18.5 0 0 1-2.16 3.19"/><line x1="1" y1="1" x2="23" y2="23"/>`;
        }
    }

    function checkRequirements() {
        const pw = document.getElementById('pw-new').value;
        const toggle = (id, test) => document.getElementById(id).classList.toggle('met', test);
        toggle('req-length',  pw.length >= 8);
        toggle('req-lower',   /[a-z]/.test(pw));
        toggle('req-upper',   /[A-Z]/.test(pw));
        toggle('req-special', /[0-9!@#$%^&*()_+\-=\[\]{};':"\\|,.<>\/?]/.test(pw));
    }

    // Intercept reset form submit for demo (no backend required)
    (function(){
        const form = document.getElementById('resetForm');
        const successBox = document.getElementById('resetSuccess');
        if (!form) return;
        form.addEventListener('submit', function(e){
            e.preventDefault();
            // Show success message and redirect to login after a short delay
            if (successBox) {
                successBox.classList.remove('hidden');
            }
            setTimeout(()=> window.location.href = '/login', 1600);
        });
    })();
</script>

</body>
</html>