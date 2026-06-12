<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Gentle Talk - Your Mental Wellness Matters</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link href="https://fonts.googleapis.com/css2?family=DM+Sans:ital,opsz,wght@0,9..40,300;0,9..40,400;0,9..40,500;0,9..40,600;0,9..40,700;1,9..40,400&family=Playfair+Display:wght@700;800&display=swap" rel="stylesheet">
    <script>
        tailwind.config = {
            theme: {
                extend: {
                    colors: {
                        primary: '#6C9BE3',
                        'primary-dark': '#4A7DD4',
                        'primary-light': '#A8C4EE',
                        'bg-light': '#EEF0FC',
                        dark: '#0D1B3E',
                        navy: '#1A2B5F',
                    },
                    fontFamily: {
                        sans: ['DM Sans', 'sans-serif'],
                        display: ['Playfair Display', 'serif'],
                    }
                }
            }
        }
    </script>
    <style>
        * { box-sizing: border-box; }
        body { font-family: 'DM Sans', sans-serif; }

        /* Animations */
        @keyframes float {
            0%, 100% { transform: translateY(0px); }
            50% { transform: translateY(-12px); }
        }
        @keyframes floatSlow {
            0%, 100% { transform: translateY(0px) rotate(0deg); }
            50% { transform: translateY(-8px) rotate(3deg); }
        }
        @keyframes fadeInUp {
            from { opacity: 0; transform: translateY(30px); }
            to { opacity: 1; transform: translateY(0); }
        }
        @keyframes fadeIn {
            from { opacity: 0; }
            to { opacity: 1; }
        }
        @keyframes pulse-soft {
            0%, 100% { transform: scale(1); opacity: 0.7; }
            50% { transform: scale(1.05); opacity: 1; }
        }
        @keyframes slideInLeft {
            from { opacity: 0; transform: translateX(-40px); }
            to { opacity: 1; transform: translateX(0); }
        }

        .float-phone { animation: float 4s ease-in-out infinite; }
        .float-phone-2 { animation: float 4s ease-in-out infinite 0.5s; }
        .float-leaf { animation: floatSlow 5s ease-in-out infinite; }
        .float-heart { animation: pulse-soft 3s ease-in-out infinite; }

        .animated-image {
            animation: float 5.5s ease-in-out infinite;
            transform-origin: center;
        }

        .animate-fadein { animation: fadeInUp 0.7s ease-out forwards; }
        .animate-fadein-delay { animation: fadeInUp 0.7s ease-out 0.2s both; }
        .animate-fadein-delay-2 { animation: fadeInUp 0.7s ease-out 0.4s both; }
        .animate-fadein-delay-3 { animation: fadeInUp 0.7s ease-out 0.6s both; }

        /* Scrollbar */
        ::-webkit-scrollbar { width: 6px; }
        ::-webkit-scrollbar-track { background: #EEF0FC; }
        ::-webkit-scrollbar-thumb { background: #6C9BE3; border-radius: 3px; }

        /* Hero gradient bg */
        .hero-bg {
            background: linear-gradient(135deg, #EEF0FC 0%, #dce3f7 50%, #EEF0FC 100%);
        }
        .section-bg { background-color: #EEF0FC; }

        /* Nav active underline */
        .nav-link { position: relative; color: #111827 !important; transition: color 0.2s ease; }
        .nav-link.active { color: #2563eb !important; }
        .nav-link.active::after {
            content: '';
            position: absolute;
            bottom: -4px; left: 0; right: 0;
            height: 2px;
            background: #6C9BE3;
            border-radius: 2px;
        }

        /* Card hover */
        .feature-card {
            transition: transform 0.3s ease, box-shadow 0.3s ease;
        }
        .feature-card:hover {
            transform: translateY(-6px);
            box-shadow: 0 20px 40px rgba(108, 155, 227, 0.2);
        }

        /* Phone mockup */
        .phone-mockup {
            border-radius: 36px;
            border: 3px solid #1a1a2e;
            box-shadow: 0 30px 60px rgba(26, 43, 95, 0.25), 0 0 0 1px rgba(255,255,255,0.1) inset;
            overflow: hidden;
            background: #ffffff;
        }
        .phone-screen {
            background: #f8f9ff;
            border-radius: 32px;
            overflow: hidden;
        }

        /* Notch */
        .phone-notch {
            width: 80px; height: 22px;
            background: #1a1a2e;
            border-radius: 0 0 16px 16px;
            margin: 0 auto;
        }

        /* CTA section */
        .cta-bg {
            background: linear-gradient(135deg, #1A2B5F 0%, #0D1B3E 50%, #162454 100%);
        }

        /* Download bar */
        .download-bar {
            background: #162454;
        }

        /* App store buttons */
        .app-btn {
            border: 1.5px solid rgba(255,255,255,0.3);
            border-radius: 8px;
            transition: all 0.2s;
        }
        .app-btn:hover {
            border-color: rgba(255,255,255,0.7);
            background: rgba(255,255,255,0.1);
        }

        /* Blob decoration */
        .hero-blob {
            position: absolute;
            border-radius: 50%;
            filter: blur(60px);
            opacity: 0.15;
            pointer-events: none;
        }

        /* Footer */
        .footer-bg { background: #0D1B3E; }

        /* Dots indicator */
        .dot { width: 8px; height: 8px; border-radius: 50%; }
        .dot.active { background: #6C9BE3; }
        .dot.inactive { background: #c5cfe8; }

        /* Avatar stack */
        .avatar { width: 36px; height: 36px; border-radius: 50%; border: 2px solid white; margin-left: -10px; overflow: hidden; }
        .avatar:first-child { margin-left: 0; }

        /* Pill badge */
        .pill-badge {
            background: rgba(108, 155, 227, 0.12);
            border: 1px solid rgba(108, 155, 227, 0.3);
            border-radius: 20px;
            color: #6C9BE3;
            font-size: 12px;
            font-weight: 600;
            padding: 4px 14px;
            display: inline-block;
            letter-spacing: 0.02em;
        }

        /* Section labels */
        .section-label {
            color: #6C9BE3;
            font-size: 12px;
            font-weight: 700;
            letter-spacing: 0.1em;
            text-transform: uppercase;
        }

        /* Stat badge */
        .stat-badge {
            background: white;
            border-radius: 50px;
            padding: 8px 16px;
            box-shadow: 0 4px 20px rgba(108,155,227,0.15);
            display: flex;
            align-items: center;
            gap: 8px;
        }

        /* Smooth scroll */
        html { scroll-behavior: smooth; }

        /* Hero bottom waves */
        .hero-wave { position: absolute; left: 0; right: 0; bottom: 0; width: 100%; overflow: hidden; line-height: 0; z-index: 10; pointer-events: none; opacity: 0; transition: opacity 300ms ease; }
        .hero-wave.show { opacity: 1; }
        .hero-wave svg { position: relative; display: block; width: calc(100% + 0.5px); height: 260px; }
        /* darker bottom wave */
        .hero-wave .shape-fill { fill: #4A7DD4; }
        /* slightly lighter wave overlay */
        .hero-wave .shape-fill-top { fill: #A8C4EE; }

        /* About trust items */
        .trust-item {
            display: flex;
            align-items: flex-start;
            gap: 12px;
        }
        .trust-icon {
            width: 44px; height: 44px;
            background: rgba(108,155,227,0.12);
            border-radius: 12px;
            display: flex;
            align-items: center;
            justify-content: center;
            flex-shrink: 0;
        }
    </style>
</head>
<body class="bg-white text-gray-900 overflow-x-hidden">
    @include('components.page-loader')

    <!-- ============================================================
         DOWNLOAD BAR
    ============================================================ -->
    <div class="download-bar py-2.5 px-6">
        <div class="max-w-7xl mx-auto flex items-center justify-between">
            <div class="flex items-center gap-3 text-white text-sm">
                <svg class="w-4 h-4 text-primary-light" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 16v1a3 3 0 003 3h10a3 3 0 003-3v-1m-4-4l-4 4m0 0l-4-4m4 4V4"/>
                </svg>
                <span class="font-medium">Download the App</span>
                <span class="text-white/60 hidden sm:inline">|</span>
                <span class="text-white/70 text-xs hidden sm:inline">Track your mood, journal your thoughts, and get support anytime, anywhere.</span>
            </div>
            <div class="flex items-center gap-2">
                <!-- App Store -->
                <a href="#" class="app-btn flex items-center gap-2 px-3 py-1.5 bg-black/30">
                    <svg class="w-4 h-4 text-white" viewBox="0 0 24 24" fill="currentColor">
                        <path d="M18.71 19.5c-.83 1.24-1.71 2.45-3.05 2.47-1.34.03-1.77-.79-3.29-.79-1.53 0-2 .77-3.27.82-1.31.05-2.3-1.32-3.14-2.53C4.25 17 2.94 12.45 4.7 9.39c.87-1.52 2.43-2.48 4.12-2.51 1.28-.02 2.5.87 3.29.87.78 0 2.26-1.07 3.8-.91.65.03 2.47.26 3.64 1.98-.09.06-2.17 1.28-2.15 3.81.03 3.02 2.65 4.03 2.68 4.04-.03.07-.42 1.44-1.38 2.83M13 3.5c.73-.83 1.94-1.46 2.94-1.5.13 1.17-.34 2.35-1.04 3.19-.69.85-1.83 1.51-2.95 1.42-.15-1.15.41-2.35 1.05-3.11z"/>
                    </svg>
                    <div class="text-white">
                        <div class="text-[9px] leading-none opacity-70">Download on the</div>
                        <div class="text-[12px] font-semibold leading-tight">App Store</div>
                    </div>
                </a>
                <!-- Google Play -->
                <a href="#" class="app-btn flex items-center gap-2 px-3 py-1.5 bg-black/30">
                    <svg class="w-4 h-4 text-white" viewBox="0 0 24 24" fill="currentColor">
                        <path d="M3.18 23.76c.3.17.65.19.96.07L15.5 12 11.37 7.86 3.18 23.76zm18.38-11.04l-3.08-1.75-3.52 3.52 3.52 3.52 3.1-1.76c.88-.5.88-3.03-.02-3.53zM.39.36C.14.64 0 1.07 0 1.63v20.74c0 .57.14.99.4 1.27l.07.07 11.61-11.61v-.14L.46.29.39.36zm13.07 8.71L1.55.24c-.31-.12-.66-.1-.96.07l8.19 15.9 4.68-7.14z"/>
                    </svg>
                    <div class="text-white">
                        <div class="text-[9px] leading-none opacity-70">GET IT ON</div>
                        <div class="text-[12px] font-semibold leading-tight">Google Play</div>
                    </div>
                </a>
            </div>
        </div>
    </div>

    <!-- ============================================================
         NAVIGATION
    ============================================================ -->
    <nav class="bg-white sticky top-0 z-50 border-b border-gray-100 shadow-sm">
        <div class="max-w-7xl mx-auto px-6 py-4 flex items-center justify-between">
            <!-- Logo -->
            <a href="#" class="flex items-center gap-3">
                <img src="{{ asset('images/gtlogo.png') }}" alt="Gentle Talk" class="w-12 h-12 object-contain" />
                <span class="text-xl font-bold text-gray-900">Gentle <span class="text-primary">Talk</span></span>
            </a>

            <!-- Nav Links -->
            <div class="hidden md:flex items-center gap-8">
                <a href="#home" class="nav-link active text-primary font-medium text-sm">Home</a>
                <a href="#features" class="nav-link text-gray-600 hover:text-primary font-medium text-sm transition-colors">Features</a>
                <a href="#about" class="nav-link text-gray-600 hover:text-primary font-medium text-sm transition-colors">About</a>
                <a href="#contact" class="nav-link text-gray-600 hover:text-primary font-medium text-sm transition-colors">Contact</a>
            </div>

            <!-- Nav Buttons -->
                <div class="flex items-center gap-3">
                <a href="/login" class="border border-gray-300 hover:border-primary text-gray-700 hover:text-primary font-semibold text-sm px-5 py-2.5 rounded-lg transition-all duration-200">
                    Log in
                </a>
                <a href="{{ route('register') }}" class="bg-primary hover:bg-primary-dark text-white font-semibold text-sm px-6 py-2.5 rounded-lg transition-all duration-200 shadow-sm hover:shadow-md hover:shadow-primary/30">
                    Get Started
                </a>
            </div>
        </div>
    </nav>

    <!-- ============================================================
         HERO SECTION
    ============================================================ -->
    <section id="home" class="hero-bg relative overflow-hidden min-h-[85vh] flex items-center">
        <!-- Decorative blobs -->
        <div class="hero-blob w-96 h-96 bg-primary top-20 right-20" style="position:absolute;"></div>
        <div class="hero-blob w-64 h-64 bg-blue-300 bottom-20 left-10" style="position:absolute;"></div>

        <!-- Floating decorative hearts/stars -->
        <div class="absolute top-32 left-1/3 float-heart opacity-30">
            <svg width="20" height="20" viewBox="0 0 24 24" fill="#6C9BE3"><path d="M12 21.35l-1.45-1.32C5.4 15.36 2 12.28 2 8.5 2 5.42 4.42 3 7.5 3c1.74 0 3.41.81 4.5 2.09C13.09 3.81 14.76 3 16.5 3 19.58 3 22 5.42 22 8.5c0 3.78-3.4 6.86-8.55 11.54L12 21.35z"/></svg>
        </div>
        <div class="absolute top-48 right-1/3 float-leaf opacity-20">
            <svg width="16" height="16" viewBox="0 0 24 24" fill="#6C9BE3"><polygon points="12,2 15.09,8.26 22,9.27 17,14.14 18.18,21.02 12,17.77 5.82,21.02 7,14.14 2,9.27 8.91,8.26"/></svg>
        </div>
        <div class="absolute bottom-32 right-1/4 float-heart opacity-25" style="animation-delay: 1.5s;">
            <svg width="14" height="14" viewBox="0 0 24 24" fill="#6C9BE3"><path d="M12 21.35l-1.45-1.32C5.4 15.36 2 12.28 2 8.5 2 5.42 4.42 3 7.5 3c1.74 0 3.41.81 4.5 2.09C13.09 3.81 14.76 3 16.5 3 19.58 3 22 5.42 22 8.5c0 3.78-3.4 6.86-8.55 11.54L12 21.35z"/></svg>
        </div>

        <div class="max-w-7xl mx-auto px-6 py-20 grid grid-cols-1 lg:grid-cols-2 gap-12 items-center w-full relative z-20 pb-48">
            <!-- Left: Text Content -->
            <div class="animate-fadein">
                <!-- Badge -->
                <div class="pill-badge mb-6">Your Mental Wellness Matters</div>

                <!-- Headline -->
                <h1 class="text-5xl lg:text-6xl font-bold text-gray-900 leading-tight mb-6">
                    Gentle support<br>
                    <span class="text-primary">stronger</span> you.
                </h1>

                <!-- Subtext -->
                <p class="text-gray-600 text-lg leading-relaxed mb-8 max-w-md">
                    Gentle Talk helps you understand your feelings, reflect on your day, and connect with support when you need it most.
                </p>

                <!-- Buttons -->
                <div class="flex items-center gap-4 mb-10">
                    <a href="{{ route('register') }}" class="bg-primary hover:bg-primary-dark text-white font-semibold px-8 py-3.5 rounded-lg transition-all duration-200 shadow-lg shadow-primary/30 hover:shadow-primary/50 hover:-translate-y-0.5">
                        Get Started
                    </a>
                    <a href="#" class="border-2 border-gray-300 hover:border-primary text-gray-700 hover:text-primary font-semibold px-8 py-3.5 rounded-lg transition-all duration-200">
                        Learn More
                    </a>
                </div>

                <!-- Social proof -->
                <div class="flex items-center gap-3">
                    <div class="flex items-center">
                        <!-- Avatar 1 -->
                        <div class="avatar bg-rose-300 flex items-center justify-center text-white text-xs font-bold" style="z-index:3;">
                            <img src="https://randomuser.me/api/portraits/women/44.jpg" alt="user" class="w-full h-full object-cover " onerror="this.style.display='none'">
                        </div>
                        <!-- Avatar 2 -->
                        <div class="avatar bg-blue-300 flex items-center justify-center text-white text-xs font-bold" style="z-index:2;">
                            <img src="https://randomuser.me/api/portraits/women/68.jpg" alt="user" class="w-full h-full object-cover " onerror="this.style.display='none'">
                        </div>
                        <!-- Avatar 3 -->
                        <div class="avatar bg-amber-300 flex items-center justify-center text-white text-xs font-bold" style="z-index:1;">
                            <img src="https://randomuser.me/api/portraits/women/65.jpg" alt="user" class="w-full h-full object-cover " onerror="this.style.display='none'">
                        </div>
                        <!-- Count badge -->
                        <div class="avatar bg-primary flex items-center justify-center text-white text-[10px] font-bold" style="z-index:0;">1K+</div>
                    </div>
                    <p class="text-gray-600 text-sm">Joined by <strong class="text-gray-900">1,000+</strong> users who choose gentle care</p>
                </div>
            </div>

            <!-- Right: Hero Illustration -->
            <div class="relative flex items-center justify-center animate-fadein-delay">
                <!-- Blue decorative leaf/blob shapes -->
                <div class="absolute bottom-0 right-0 w-72 h-56 float-leaf" style="z-index:0;">
                    <svg viewBox="0 0 300 230" fill="none" xmlns="http://www.w3.org/2000/svg">
                        <ellipse cx="200" cy="160" rx="120" ry="80" fill="#6C9BE3" opacity="0.12"/>
                        <path d="M220 80 Q280 40 260 120 Q240 160 180 140 Q140 120 160 80 Q180 40 220 80Z" fill="#6C9BE3" opacity="0.2"/>
                        <path d="M250 60 Q290 30 270 100" stroke="#6C9BE3" stroke-width="3" stroke-linecap="round" opacity="0.4"/>
                        <path d="M240 50 Q280 20 260 90" stroke="#6C9BE3" stroke-width="2" stroke-linecap="round" opacity="0.3"/>
                    </svg>
                </div>

                <!-- Left decorative -->
                <div class="absolute left-0 top-20 opacity-30 float-leaf" style="animation-delay: 1s;">
                    <svg width="60" height="80" viewBox="0 0 60 80">
                        <path d="M30 5 Q55 20 50 45 Q45 65 30 75 Q15 65 10 45 Q5 20 30 5Z" fill="#6C9BE3" opacity="0.6"/>
                    </svg>
                </div>

                <div class="relative z-10 w-full max-w-none lg:w-[1680px] lg:-mr-32 xl:w-[1800px] xl:-mr-40 2xl:w-[1920px] 2xl:-mr-48">
                    <img src="{{ asset('images/homePageMain.png') }}" alt="Homepage main illustration" class="w-full max-w-none h-auto rounded-[32px] object-contain animated-image" />
                </div>
            </div>

        </div>

            <!-- Waves at bottom of hero (keeps within hero only) -->
            <div class="hero-wave" aria-hidden="true">
                <svg viewBox="0 0 1200 200" preserveAspectRatio="none">
                    <!-- darker base wave covering full bottom -->
                    <path d="M0,120 C200,200 400,200 600,160 C800,120 1000,120 1200,140 L1200,200 L0,200 Z" class="shape-fill" />
                    <!-- lighter overlay wave for depth -->
                    <path d="M0,140 C180,180 360,180 600,150 C840,120 1020,120 1200,130 L1200,200 L0,200 Z" class="shape-fill-top" />
                </svg>
            </div>

    </section>

    <!-- ============================================================
         FEATURES SECTION
    ============================================================ -->
    <section id="features" class="section-bg py-24">
        <div class="max-w-7xl mx-auto px-6">
            <!-- Section Header -->
            <div class="text-center mb-16">
                <p class="section-label mb-3">WHAT WE OFFER</p>
                <h2 class="text-4xl font-bold text-gray-900">Features that care for you</h2>
            </div>

            <!-- Features Grid -->
            <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-6">

                <!-- Feature 1: Mood Tracking -->
                <div class="feature-card bg-white rounded-2xl p-6 shadow-sm">
                    <!-- Illustration -->
                    <div class="w-full h-44 bg-blue-50 rounded-xl mb-5 flex items-center justify-center overflow-hidden">
                        <img src="{{ asset('images/dashOne.png') }}" alt="Mood tracking illustration" class="max-w-full max-h-full object-contain p-3 animated-image" />
                    </div>
                    <!-- Icon -->
                    <div class="w-10 h-10 bg-blue-50 rounded-xl flex items-center justify-center mb-4">
                        <svg class="w-5 h-5 text-primary" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                            <circle cx="12" cy="12" r="10"/>
                            <path d="M8 14s1.5 2 4 2 4-2 4-2"/>
                            <line x1="9" y1="9" x2="9.01" y2="9"/>
                            <line x1="15" y1="9" x2="15.01" y2="9"/>
                        </svg>
                    </div>
                    <h3 class="font-bold text-gray-900 text-lg mb-2">Mood Tracking</h3>
                    <p class="text-gray-500 text-sm leading-relaxed">Track your emotions daily and gain insights about your mental well-being.</p>
                </div>

                <!-- Feature 2: Journaling -->
                <div class="feature-card bg-white rounded-2xl p-6 shadow-sm">
                    <!-- Illustration -->
                    <div class="w-full h-44 bg-blue-50 rounded-xl mb-5 flex items-center justify-center overflow-hidden">
                        <img src="{{ asset('images/dashTwo.png') }}" alt="Journaling illustration" class="max-w-full max-h-full object-contain p-3 animated-image" />
                    </div>
                    <!-- Icon -->
                    <div class="w-10 h-10 bg-blue-50 rounded-xl flex items-center justify-center mb-4">
                        <svg class="w-5 h-5 text-primary" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                            <path d="M4 19.5A2.5 2.5 0 0 1 6.5 17H20"/>
                            <path d="M6.5 2H20v20H6.5A2.5 2.5 0 0 1 4 19.5v-15A2.5 2.5 0 0 1 6.5 2z"/>
                        </svg>
                    </div>
                    <h3 class="font-bold text-gray-900 text-lg mb-2">Journaling</h3>
                    <p class="text-gray-500 text-sm leading-relaxed">Express your thoughts freely and reflect on your everyday experiences.</p>
                </div>

                <!-- Feature 3: Wellness Reminders -->
                <div class="feature-card bg-white rounded-2xl p-6 shadow-sm">
                    <!-- Illustration -->
                    <div class="w-full h-44 bg-blue-50 rounded-xl mb-5 flex items-center justify-center overflow-hidden">
                        <img src="{{ asset('images/dashThree.png') }}" alt="Wellness reminders illustration" class="max-w-full max-h-full object-contain p-3 animated-image" />
                    </div>
                    <!-- Icon -->
                    <div class="w-10 h-10 bg-blue-50 rounded-xl flex items-center justify-center mb-4">
                        <svg class="w-5 h-5 text-primary" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                            <path d="M12 22s8-4 8-10V5l-8-3-8 3v7c0 6 8 10 8 10z"/>
                        </svg>
                    </div>
                    <h3 class="font-bold text-gray-900 text-lg mb-2">Wellness Reminders</h3>
                    <p class="text-gray-500 text-sm leading-relaxed">Receive gentle reminders to help you build healthy habits every day.</p>
                </div>

                <!-- Feature 4: Support & Resources -->
                <div class="feature-card bg-white rounded-2xl p-6 shadow-sm">
                    <!-- Illustration -->
                    <div class="w-full h-44 bg-blue-50 rounded-xl mb-5 flex items-center justify-center overflow-hidden">
                        <img src="{{ asset('images/dashFour.png') }}" alt="Support and resources illustration" class="max-w-full max-h-full object-contain p-3 animated-image" />
                    </div>
                    <!-- Icon -->
                    <div class="w-10 h-10 bg-blue-50 rounded-xl flex items-center justify-center mb-4">
                        <svg class="w-5 h-5 text-primary" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                            <path d="M17 21v-2a4 4 0 0 0-4-4H5a4 4 0 0 0-4 4v2"/>
                            <circle cx="9" cy="7" r="4"/>
                            <path d="M23 21v-2a4 4 0 0 0-3-3.87"/>
                            <path d="M16 3.13a4 4 0 0 1 0 7.75"/>
                        </svg>
                    </div>
                    <h3 class="font-bold text-gray-900 text-lg mb-2">Support & Resources</h3>
                    <p class="text-gray-500 text-sm leading-relaxed">Access helpful resources and connect with professional support when needed.</p>
                </div>

            </div>

            
        </div>
    </section>

    <!-- ============================================================
         ABOUT SECTION
    ============================================================ -->
    <section id="about" class="bg-white py-24">
        <div class="max-w-7xl mx-auto px-6">
            <div class="grid grid-cols-1 lg:grid-cols-2 gap-16 items-center">

                <!-- Left: Illustration -->
                <div class="relative flex items-center justify-center">
                    <!-- Large blue background circle -->
                    <div class="absolute w-80 h-80 bg-blue-50 rounded-full left-0" style="z-index:0;"></div>

                    <!-- Floating hearts -->
                    <div class="absolute top-10 left-16 float-heart" style="z-index:2;">
                        <svg width="28" height="28" viewBox="0 0 24 24" fill="#6C9BE3" opacity="0.6"><path d="M12 21.35l-1.45-1.32C5.4 15.36 2 12.28 2 8.5 2 5.42 4.42 3 7.5 3c1.74 0 3.41.81 4.5 2.09C13.09 3.81 14.76 3 16.5 3 19.58 3 22 5.42 22 8.5c0 3.78-3.4 6.86-8.55 11.54L12 21.35z"/></svg>
                    </div>
                    <div class="absolute top-4 left-32 float-heart" style="animation-delay: 1s; z-index:2;">
                        <svg width="18" height="18" viewBox="0 0 24 24" fill="#6C9BE3" opacity="0.4"><path d="M12 21.35l-1.45-1.32C5.4 15.36 2 12.28 2 8.5 2 5.42 4.42 3 7.5 3c1.74 0 3.41.81 4.5 2.09C13.09 3.81 14.76 3 16.5 3 19.58 3 22 5.42 22 8.5c0 3.78-3.4 6.86-8.55 11.54L12 21.35z"/></svg>
                    </div>

                    <!-- Main illustration replaced with dashOne.png -->
                    <div class="relative z-10 w-full max-w-lg">
                        <img src="{{ asset('images/dashOne.png') }}" alt="About illustration" class="w-full h-auto object-contain rounded-[32px] animated-image" />
                    </div>
                </div>

                <!-- Right: Text Content -->
                <div>
                    <p class="section-label mb-4">ABOUT GENTLE TALK</p>
                    <h2 class="text-4xl font-bold text-gray-900 leading-tight mb-6">
                        A safe space for<br>your mind and heart.
                    </h2>
                    <p class="text-gray-600 leading-relaxed mb-10">
                        Gentle Talk is a mental wellness platform designed to help you monitor, understand, and improve your emotional well-being.
                        Through mood tracking and journaling, you can build self-awareness and seek support when you need it.
                    </p>

                    <!-- Trust pillars -->
                    <div class="grid grid-cols-1 sm:grid-cols-3 gap-6">
                        <!-- Private & Secure -->
                        <div class="trust-item">
                            <div class="trust-icon">
                                <svg class="w-5 h-5 text-primary" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                                    <path d="M12 22s8-4 8-10V5l-8-3-8 3v7c0 6 8 10 8 10z"/>
                                </svg>
                            </div>
                            <div>
                                <p class="font-bold text-gray-900 text-sm mb-1">Private & Secure</p>
                                <p class="text-gray-500 text-xs leading-relaxed">Your privacy is our top priority.</p>
                            </div>
                        </div>
                        <!-- Made with Care -->
                        <div class="trust-item">
                            <div class="trust-icon">
                                <svg class="w-5 h-5 text-primary" viewBox="0 0 24 24" fill="#6C9BE3">
                                    <path d="M12 21.35l-1.45-1.32C5.4 15.36 2 12.28 2 8.5 2 5.42 4.42 3 7.5 3c1.74 0 3.41.81 4.5 2.09C13.09 3.81 14.76 3 16.5 3 19.58 3 22 5.42 22 8.5c0 3.78-3.4 6.86-8.55 11.54L12 21.35z"/>
                                </svg>
                            </div>
                            <div>
                                <p class="font-bold text-gray-900 text-sm mb-1">Made with Care</p>
                                <p class="text-gray-500 text-xs leading-relaxed">Designed to support your unique journey.</p>
                            </div>
                        </div>
                        <!-- You're Not Alone -->
                        <div class="trust-item">
                            <div class="trust-icon">
                                <svg class="w-5 h-5 text-primary" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                                    <path d="M17 21v-2a4 4 0 0 0-4-4H5a4 4 0 0 0-4 4v2"/>
                                    <circle cx="9" cy="7" r="4"/>
                                    <path d="M23 21v-2a4 4 0 0 0-3-3.87"/>
                                    <path d="M16 3.13a4 4 0 0 1 0 7.75"/>
                                </svg>
                            </div>
                            <div>
                                <p class="font-bold text-gray-900 text-sm mb-1">You're Not Alone</p>
                                <p class="text-gray-500 text-xs leading-relaxed">Support is always within reach.</p>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- ============================================================
         CTA SECTION
    ============================================================ -->
    <section class="cta-bg relative overflow-hidden py-20">
        <!-- Decorative circles -->
        <div class="absolute inset-0 overflow-hidden pointer-events-none">
            <div class="absolute top-10 right-1/3 w-3 h-3 rounded-full bg-primary-light opacity-40"></div>
            <div class="absolute bottom-20 left-1/4 w-2 h-2 rounded-full bg-white opacity-20"></div>
            <div class="absolute top-1/2 right-20 w-4 h-4 rounded-full bg-primary opacity-30 float-heart"></div>
        </div>

        <div class="max-w-7xl mx-auto px-6 grid grid-cols-1 lg:grid-cols-2 gap-12 items-center">
            <!-- Left: Text + Buttons -->
            <div>
                <h2 class="text-4xl lg:text-5xl font-bold text-white leading-tight mb-5">
                    Take the first step toward feeling better.
                </h2>
                <p class="text-white/70 text-lg mb-10">
                    Join Gentle Talk today and start your journey to a healthier, happier you.
                </p>
                <div class="flex items-center gap-4">
                    <a href="{{ route('register') }}" class="bg-primary hover:bg-primary-dark text-white font-semibold px-8 py-3.5 rounded-lg transition-all duration-200 shadow-lg hover:shadow-xl">
                        Get Started
                    </a>
                    <a href="#" class="border-2 border-white/40 hover:border-white text-white font-semibold px-8 py-3.5 rounded-lg transition-all duration-200">
                        Learn More
                    </a>
                </div>
            </div>

            <!-- Right: Decorative phone illustration -->
            <div class="relative flex items-center justify-end h-72 lg:h-[460px]">
                <!-- Decorative elements -->
                <div class="absolute right-20 top-0 float-heart">
                    <div class="w-16 h-16 rounded-full border-2 border-primary/40 flex items-center justify-center">
                        <svg class="w-8 h-8 text-primary" viewBox="0 0 24 24" fill="currentColor">
                            <path d="M12 21.35l-1.45-1.32C5.4 15.36 2 12.28 2 8.5 2 5.42 4.42 3 7.5 3c1.74 0 3.41.81 4.5 2.09C13.09 3.81 14.76 3 16.5 3 19.58 3 22 5.42 22 8.5c0 3.78-3.4 6.86-8.55 11.54L12 21.35z"/>
                        </svg>
                    </div>
                </div>

                <!-- Main bot illustration -->
                <div class="relative w-full max-w-[520px]">
                    <img src="{{ asset('images/mainBot.png') }}" alt="Main bot illustration" class="w-full h-auto object-contain rounded-[32px] animated-image" />
                </div>
            </div>
        </div>
    </section>

    <!-- ============================================================
         FOOTER
    ============================================================ -->
    <footer id="contact" class="footer-bg text-white pt-16 pb-8">
        <div class="max-w-7xl mx-auto px-6">
            <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-10 mb-12">

                <!-- Brand column -->
                <div>
                    <!-- Logo -->
                    <a href="#" class="flex items-center gap-2.5 mb-4">
                        <img src="{{ asset('images/gtlogo.png') }}" alt="Gentle Talk" class="w-8 h-8 object-contain" />
                        <span class="text-lg font-bold">Gentle <span class="text-primary">Talk</span></span>
                    </a>
                    <p class="text-white/60 text-sm leading-relaxed">
                        Gentle support for your mind.<br>A safe space to reflect, heal, and grow.
                    </p>
                </div>

                <!-- Quick Links -->
                <div>
                    <h4 class="font-bold text-sm mb-5 text-white/90">Quick Links</h4>
                    <ul class="space-y-3">
                        <li><a href="#home" class="text-white/60 text-sm hover:text-white transition-colors">Home</a></li>
                        <li><a href="#features" class="text-white/60 text-sm hover:text-white transition-colors">Features</a></li>
                        <li><a href="#about" class="text-white/60 text-sm hover:text-white transition-colors">About Us</a></li>
                        <li><a href="#contact" class="text-white/60 text-sm hover:text-white transition-colors">Contact</a></li>
                    </ul>
                </div>

                <!-- Support -->
                <div>
                    <h4 class="font-bold text-sm mb-5 text-white/90">Support</h4>
                    <ul class="space-y-3">
                        <li><a href="#" class="text-white/60 text-sm hover:text-white transition-colors">Help Center</a></li>
                        <li><a href="#" class="text-white/60 text-sm hover:text-white transition-colors">Privacy Policy</a></li>
                        <li><a href="#" class="text-white/60 text-sm hover:text-white transition-colors">Terms of Service</a></li>
                        <li><a href="#" class="text-white/60 text-sm hover:text-white transition-colors">Community Guidelines</a></li>
                    </ul>
                </div>

                <!-- We're Here for You -->
                <div>
                    <h4 class="font-bold text-sm mb-5 text-white/90">We're Here for You</h4>
                    <p class="text-white/60 text-sm mb-4">Need support? Explore resources or reach out whenever you need someone to listen.</p>
                    <!-- Headphone icon -->
                    <div class="flex items-center gap-3">
                        <div class="w-12 h-12 rounded-full bg-primary/20 border border-primary/30 flex items-center justify-center">
                            <svg class="w-6 h-6 text-primary" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                                <path d="M3 18v-6a9 9 0 0 1 18 0v6"/>
                                <path d="M21 19a2 2 0 0 1-2 2h-1a2 2 0 0 1-2-2v-3a2 2 0 0 1 2-2h3zM3 19a2 2 0 0 0 2 2h1a2 2 0 0 0 2-2v-3a2 2 0 0 0-2-2H3z"/>
                            </svg>
                        </div>
                        <div>
                            <div class="w-5 h-5 rounded-full bg-primary flex items-center justify-center">
                                <svg class="w-3 h-3 text-white" viewBox="0 0 24 24" fill="currentColor"><path d="M20 2H4c-1.1 0-2 .9-2 2v18l4-4h14c1.1 0 2-.9 2-2V4c0-1.1-.9-2-2-2z"/></svg>
                            </div>
                        </div>
                    </div>
                </div>

            </div>

            <!-- Bottom bar -->
            <div class="border-t border-white/10 pt-6 text-center">
                <p class="text-white/40 text-sm">© 2025 Gentle Talk. All rights reserved.</p>
            </div>
        </div>
    </footer>

    <!-- Smooth scroll & active nav script -->
    <script>
        const navLinks = document.querySelectorAll('.nav-link');
        const navSections = Array.from(navLinks)
            .map(link => {
                const target = document.querySelector(link.getAttribute('href'));
                return target ? { id: link.getAttribute('href'), target } : null;
            })
            .filter(Boolean);

        function getActiveSection() {
            const scrollPosition = window.pageYOffset + window.innerHeight * 0.32;
            let current = navSections[0] ? navSections[0].id : '';

            navSections.forEach(section => {
                const sectionTop = section.target.offsetTop;
                if (scrollPosition >= sectionTop) {
                    current = section.id;
                }
            });

            if ((window.innerHeight + window.pageYOffset) >= document.body.offsetHeight - 20) {
                current = navSections[navSections.length - 1]?.id || current;
            }

            return current;
        }

        function updateActiveNav() {
            const current = getActiveSection();
            navLinks.forEach(link => {
                link.classList.toggle('active', link.getAttribute('href') === current);
            });
        }

        navLinks.forEach(link => {
            link.addEventListener('click', event => {
                event.preventDefault();
                const target = document.querySelector(link.getAttribute('href'));
                if (!target) return;
                const offset = 100;
                const top = target.getBoundingClientRect().top + window.pageYOffset - offset;
                window.scrollTo({ top, behavior: 'smooth' });
                navLinks.forEach(nav => nav.classList.remove('active'));
                link.classList.add('active');
            });
        });

        window.addEventListener('scroll', updateActiveNav, { passive: true });
        window.addEventListener('resize', updateActiveNav);
        window.addEventListener('load', updateActiveNav);

        // Intersection Observer for fade-in animations
        const observer = new IntersectionObserver((entries) => {
            entries.forEach(entry => {
                if (entry.isIntersecting) {
                    entry.target.style.opacity = '1';
                    entry.target.style.transform = 'translateY(0)';
                }
            });
        }, { threshold: 0.15 });

        document.querySelectorAll('.feature-card').forEach((card, i) => {
            card.style.opacity = '0';
            card.style.transform = 'translateY(30px)';
            card.style.transition = `opacity 0.6s ease ${i * 0.1}s, transform 0.6s ease ${i * 0.1}s`;
            observer.observe(card);
        });
    </script>
    <script>
        // Show hero waves only when #home is visible (hide on Features and other sections)
        (function(){
            const hero = document.getElementById('home');
            const waves = document.querySelector('.hero-wave');
            if(!hero || !waves) return;

            const io = new IntersectionObserver((entries) => {
                entries.forEach(entry => {
                    if(entry.isIntersecting && entry.intersectionRatio > 0.15) {
                        waves.classList.add('show');
                    } else {
                        waves.classList.remove('show');
                    }
                });
            }, { threshold: [0, 0.15, 0.5] });

            io.observe(hero);
            // ensure initial state
            if(document.readyState === 'complete') {
                const rect = hero.getBoundingClientRect();
                if(rect.top < window.innerHeight && rect.bottom > 0) waves.classList.add('show');
            }
        })();
    </script>
</body>
</html>