<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Forgot Password — Gentle Talk System</title>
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
        @keyframes planeFly {
            0%   { transform: translate(0, 0) rotate(-10deg); opacity: 1; }
            60%  { transform: translate(60px, -40px) rotate(-15deg); opacity: 1; }
            100% { transform: translate(90px, -60px) rotate(-15deg); opacity: 0; }
        }

        .float-anim  { animation: float 6s ease-in-out infinite; }
        .float-slow  { animation: floatSlow 7s ease-in-out infinite; }
        .twinkle     { animation: twinkle 3s ease-in-out infinite; }
        .twinkle-2   { animation: twinkle 3s ease-in-out infinite 1.5s; }
        .twinkle-3   { animation: twinkle 4s ease-in-out infinite 0.8s; }
        .animate-left  { animation: fadeInLeft  0.7s ease-out both; }
        .animate-right { animation: fadeInRight 0.7s ease-out 0.15s both; }
        .plane-fly { animation: planeFly 3s ease-in-out infinite alternate; }

        /* ---------- inputs ---------- */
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
        .input-wrap { position: relative; }
        .input-icon {
            position: absolute; left: 18px; top: 50%;
            transform: translateY(-50%); color: #9CA3AF; pointer-events: none;
        }

        /* ---------- submit button ---------- */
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

        /* ---------- pill badge ---------- */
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

        /* ---------- icon circle ---------- */
        .icon-circle {
            width: 100px; height: 100px;
            background: #EEF2FB;
            border-radius: 50%;
            display: flex; align-items: center; justify-content: center;
            margin: 0 auto 24px;
        }

        ::-webkit-scrollbar { width: 5px; }
        ::-webkit-scrollbar-thumb { background: #6C9BE3; border-radius: 3px; }
    </style>
</head>
<body class="page-bg flex min-h-screen items-center justify-center px-4 py-6 overflow-x-hidden">

<div class="w-full max-w-[1440px] flex flex-col lg:flex-row items-center justify-center gap-12">

<!-- ================================================================
     LEFT PANEL
================================================================ -->
<div class="hidden lg:flex flex-col w-[640px] min-w-[520px] max-w-[640px] px-8 py-10 relative overflow-hidden animate-left">

    <!-- Back arrow + logo -->
    <div class="flex items-center gap-3 mb-8">
        <a href="/login" class="w-9 h-9 flex items-center justify-center rounded-full hover:bg-white/60 transition-colors">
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

    <!-- Hero text (left-aligned) -->
        <div class="mb-8 text-left">
        <div class="pill-badge mb-5 inline-block">Forgot Password</div>
        <h1 class="text-5xl font-bold text-gray-900 leading-tight mb-5">
            No worries,<br>
            <span class="text-primary">we're here to help.</span>
        </h1>
        <p class="text-gray-500 text-xl leading-relaxed max-w-[580px]">
            Enter your email address and we'll send you instructions to reset your password.
        </p>
    </div>

    <!-- Sparkles -->
    <div class="absolute top-52 right-10 twinkle   text-primary text-xl">✦</div>
    <div class="absolute top-68 left-12 twinkle-2  text-primary text-sm">✦</div>
    <div class="absolute top-60 right-24 twinkle-3 text-primary/30 text-xs">✦</div>
    <div class="absolute top-80 left-6  twinkle    text-primary/20 text-xs">✦</div>

    <!-- Illustration area -->
    <div class="relative flex-1 flex items-center justify-center">
        <img src="{{ asset('images/forgotPass.png') }}" alt="Forgot Password Illustration" class="w-[920px] max-w-full h-auto rounded-[32px] object-contain" />
    </div>
    </div>

<!-- ================================================================
     RIGHT PANEL — Forgot Password Form
================================================================ -->
<div class="flex-1 flex items-center justify-center px-0 md:px-4 py-6 animate-right">
    <div class="w-full max-w-[580px] bg-white rounded-[32px] shadow-2xl p-10 md:p-12">

        <!-- Mobile back link (visible only on small screens) -->
        <div class="flex items-center gap-2 mb-6 lg:hidden">
            <a href="/login" class="flex items-center gap-2 text-gray-500 hover:text-primary-dark text-base font-semibold transition-colors">
                <svg class="w-4 h-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round"><polyline points="15 18 9 12 15 6"/></svg>
                Back to Login
            </a>
        </div>

        <!-- Icon -->
        <div class="icon-circle">
            <svg class="w-12 h-12 text-primary" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.6">
                <path d="M4 4h16c1.1 0 2 .9 2 2v12c0 1.1-.9 2-2 2H4c-1.1 0-2-.9-2-2V6c0-1.1.9-2 2-2z"/>
                <polyline points="22,6 12,13 2,6"/>
                <!-- Question mark badge -->
            </svg>
            <!-- Overlapping question circle (badge) -->
            <span class="absolute" style="margin-left:32px; margin-top:32px;">
                <span class="flex items-center justify-center w-8 h-8 bg-primary rounded-full text-white font-bold text-sm shadow">?</span>
            </span>
        </div>

        <!-- Heading (left-aligned) -->
        <div class="text-left mb-10">
            <h2 class="text-4xl font-bold text-gray-900 mb-3">Forgot Password?</h2>
            <p class="text-gray-500 text-lg leading-relaxed max-w-[420px]">
                Enter your email address and we'll send you instructions to reset your password.
            </p>
        </div>

        <!-- Form -->
        <form id="forgotForm" method="GET" action="/reset-password" class="space-y-4">

            <!-- Email -->
            <div>
                <div class="input-wrap">
                    <span class="input-icon">
                        <svg class="w-4 h-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8">
                            <path d="M4 4h16c1.1 0 2 .9 2 2v12c0 1.1-.9 2-2 2H4c-1.1 0-2-.9-2-2V6c0-1.1.9-2 2-2z"/>
                            <polyline points="22,6 12,13 2,6"/>
                        </svg>
                    </span>
                    <input
                        type="email"
                        name="email"
                        placeholder="Email Address"
                        class="form-input"
                        required
                        autocomplete="email"
                        value="{{ old('email') }}"
                    />
                </div>
                @error('email')
                    <p class="text-red-500 text-xs mt-1.5 ml-1">{{ $message }}</p>
                @enderror
            </div>

            <!-- Success message (server-side) -->
            @if (session('status'))
                <div class="flex items-center gap-3 bg-green-50 border border-green-200 rounded-2xl px-5 py-4">
                    <svg class="w-6 h-6 text-green-500 flex-shrink-0" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                        <path d="M22 11.08V12a10 10 0 1 1-5.93-9.14"/>
                        <polyline points="22 4 12 14.01 9 11.01"/>
                    </svg>
                    <p class="text-green-700 text-sm font-medium">{{ session('status') }}</p>
                </div>
            @endif

            <!-- Send button -->
            <button type="submit" class="submit-btn">Send Reset Link</button>

            <!-- Divider -->
            <div class="flex items-center gap-3 text-gray-400 text-sm">
                <div class="flex-1 h-px bg-gray-100"></div>
                <span>or</span>
                <div class="flex-1 h-px bg-gray-100"></div>
            </div>

        </form>

        <script>
            // When the form is submitted, append a demo token to the query string
            (function(){
                const form = document.getElementById('forgotForm');
                if (!form) return;
                form.addEventListener('submit', function(e){
                    e.preventDefault();
                    const emailInput = form.querySelector('input[name="email"]');
                    const email = emailInput ? emailInput.value : '';
                    const token = Math.random().toString(36).slice(2, 12);
                    const url = new URL(form.action, window.location.origin);
                    if (email) url.searchParams.set('email', email);
                    url.searchParams.set('token', token);
                    window.location.href = url.toString();
                });
            })();
        </script>

        <!-- Back to login -->
        <p class="text-center text-gray-500 text-base pt-3">
            Remember your password?
            <a href="/login" class="text-primary-dark font-bold hover:underline ml-1">Log in</a>
        </p>

    </div>
</div>

</div>
</body>
</html>