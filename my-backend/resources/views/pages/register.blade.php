<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Create Account — GentleTalk</title>
    <link href="https://fonts.googleapis.com/css2?family=Sora:wght@300;400;500;600;700;800&family=Lora:ital,wght@0,400;0,600;1,400&display=swap" rel="stylesheet">
    <style>
        *, *::before, *::after { margin: 0; padding: 0; box-sizing: border-box; }

        :root {
            --ink: #1E4075;
            --ink-soft: #4A6A99;
            --ink-muted: #7D95BE;
            --mist: #f0f4f9;
            --mist-deep: #e4ecf5;
            --blue: #6C9BE9;
            --blue-light: #dde9ff;
            --blue-glow: rgba(108,155,233,0.18);
            --white: #ffffff;
            --border: #d7e2f7;
        }

        body {
            font-family: 'Sora', sans-serif;
            background: linear-gradient(180deg, #f8fbff 0%, #eef4fc 100%);
            min-height: 100vh;
            display: flex;
            align-items: center;
            justify-content: center;
            padding: 40px 20px;
        }

        .container {
            width: 100%;
            max-width: 900px;
        }

        /* ── CENTERED HEADER ── */
        .header {
            text-align: center;
            margin-bottom: 18px;
        }

        .logo-wrap {
            display: inline-flex;
            align-items: center;
            gap: 12px;
            margin-bottom: 20px;
        }

        .logo-icon {
            width: 48px;
            height: 48px;
            border-radius: 16px;
            background: linear-gradient(135deg, #3b82f6, #2563eb);
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 24px;
            box-shadow: 0 4px 14px rgba(37,99,235,0.35);
        }

        .logo-text {
            font-size: 24px;
            font-weight: 700;
            color: var(--ink);
            letter-spacing: -0.3px;
        }

        .logo-text em {
            font-style: normal;
            color: var(--blue);
        }

        .header h1 {
            font-family: 'Lora', serif;
            font-size: 36px;
            font-weight: 600;
            color: var(--ink);
            margin-bottom: 10px;
            letter-spacing: -0.4px;
        }

        .header p {
            font-size: 15px;
            color: var(--ink-muted);
        }

        /* ── CARD ── */
        .form-panel {
            background: transparent;
            border: none;
            border-radius: 28px;
            padding: 48px;
            box-shadow: none;
        }

        /* ── ROLE SELECTION ── */
        .section-label,
        .section-desc {
            width: 95%;
            max-width: 660px;
            margin: 0 auto;
            text-align: left;
        }

        .section-label {
            font-size: 13px;
            font-weight: 700;
            color: var(--ink);
            margin-bottom: 4px;
            letter-spacing: 0.2px;
        }

        .section-desc {
            font-size: 14px;
            color: var(--ink-muted);
            margin-bottom: 20px;
        }

        .role-cards {
            display: flex;
            flex-direction: column;
            gap: 18px;
            align-items: center;
        }

        .role-card {
            display: flex;
            align-items: center;
            gap: 20px;
            width: 95%;
            max-width: 660px;
            min-height: 220px;
            padding: 28px 24px;
            border: 2px solid var(--border);
            border-radius: 20px;
            background: var(--white);
            cursor: pointer;
            transition: all 0.22s ease;
            text-align: left;
            position: relative;
            overflow: hidden;
        }

        .role-card::before {
            content: '';
            position: absolute;
            inset: 0;
            background: linear-gradient(135deg, var(--blue-light) 0%, transparent 60%);
            opacity: 0;
            transition: opacity 0.22s;
        }

        .role-card:hover { border-color: var(--blue); box-shadow: 0 4px 20px var(--blue-glow); }
        .role-card:hover::before { opacity: 0.6; }

        .role-card.selected {
            border-color: var(--blue);
            background: #eff6ff;
            box-shadow: 0 0 0 3px rgba(37,99,235,0.1);
        }

        .role-card.selected::before { opacity: 1; }

        .role-icon {
            width: 120px;
            height: 120px;
            min-width: 120px;
            border-radius: 24px;
            object-fit: contain;
            flex-shrink: 0;
            transform: scale(1.8);
            transform-origin: center;
            transition: transform 0.22s ease, opacity 0.22s ease;
        }

        .role-card.selected .role-icon {
            transform: scale(1.85);
            opacity: 0.95;
        }

        .role-info {
            flex: 1;
            position: relative;
            z-index: 1;
        }

        .role-title {
            font-size: 15px;
            font-weight: 700;
            color: var(--ink);
            margin-bottom: 5px;
        }

        .role-desc {
            font-size: 13px;
            color: var(--ink-muted);
            line-height: 1.55;
        }

        .role-check {
            width: 28px;
            height: 28px;
            border-radius: 50%;
            border: 2px solid var(--border);
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 13px;
            color: transparent;
            flex-shrink: 0;
            transition: all 0.22s;
            position: relative;
            z-index: 1;
        }

        .role-card.selected .role-check {
            background: var(--blue);
            border-color: var(--blue);
            color: white;
        }

        /* ── STEPPER ── */
        .steps {
            display: flex;
            align-items: center;
            justify-content: center;
            gap: 0;
            margin-bottom: 28px;
            padding-bottom: 20px;
            border-bottom: 1px solid var(--border);
        }

        .step {
            display: flex;
            flex-direction: column;
            align-items: center;
            gap: 7px;
        }

        .step-line {
            flex: 1;
            height: 2px;
            background: var(--border);
            max-width: 80px;
            margin: 0 8px;
            margin-bottom: 20px;
            transition: background 0.3s;
        }

        .step-line.filled { background: var(--blue); }

        .step-num {
            width: 36px;
            height: 36px;
            border-radius: 50%;
            background: var(--mist);
            border: 2px solid var(--border);
            color: var(--ink-muted);
            display: flex;
            align-items: center;
            justify-content: center;
            font-weight: 700;
            font-size: 13px;
            transition: all 0.25s;
        }

        .step.active .step-num {
            background: var(--blue);
            border-color: var(--blue);
            color: white;
            box-shadow: 0 0 0 5px rgba(37,99,235,0.15);
        }

        .step-label {
            font-size: 11px;
            font-weight: 600;
            color: var(--ink-muted);
            text-align: center;
            letter-spacing: 0.2px;
            white-space: nowrap;
        }

        .step.active .step-label { color: var(--blue); }

        /* ── SECTION HEADING ── */
        .section-heading {
            font-family: 'Lora', serif;
            font-size: 20px;
            font-weight: 600;
            color: var(--ink);
            margin-bottom: 24px;
            letter-spacing: -0.3px;
        }

        /* ── FIELD GROUP TITLE ── */
        .field-group-title {
            font-size: 12px;
            font-weight: 700;
            color: var(--ink-muted);
            text-transform: uppercase;
            letter-spacing: 0.8px;
            margin-bottom: 12px;
            margin-top: 6px;
            display: flex;
            align-items: center;
            gap: 8px;
        }

        .field-group-title::after {
            content: '';
            flex: 1;
            height: 1px;
            background: var(--border);
        }

        /* ── FORM ELEMENTS ── */
        .form-field { margin-bottom: 18px; }

        .form-row { display: grid; gap: 14px; }
        .col-2 { grid-template-columns: 1fr 1fr; }
        .col-4 { grid-template-columns: repeat(4, 1fr); }
        .col-3 { grid-template-columns: 2fr 1fr 1fr; }

        .form-label {
            display: block;
            font-size: 12px;
            font-weight: 600;
            color: var(--ink-soft);
            margin-bottom: 7px;
            letter-spacing: 0.2px;
            text-transform: uppercase;
        }

        .form-input, .form-select {
            width: 100%;
            padding: 11px 14px;
            border: 1.5px solid var(--border);
            border-radius: 12px;
            background: var(--mist);
            font-family: 'Sora', sans-serif;
            font-size: 13.5px;
            color: var(--ink);
            outline: none;
            transition: all 0.18s;
            -webkit-appearance: none;
        }

        .form-input::placeholder { color: var(--ink-muted); font-size: 13px; }

        .form-input:focus, .form-select:focus {
            border-color: var(--blue);
            background: var(--white);
            box-shadow: 0 0 0 3px rgba(37,99,235,0.1);
        }

        .input-with-icon { position: relative; }
        .input-with-icon .form-input { padding-left: 40px; }
        .input-icon {
            position: absolute;
            left: 13px;
            top: 50%;
            transform: translateY(-50%);
            color: var(--ink-muted);
            font-size: 15px;
            pointer-events: none;
        }

        /* ── CHECKBOX ── */
        .form-checkbox {
            display: flex;
            align-items: center;
            gap: 10px;
            font-size: 13.5px;
            color: var(--ink-soft);
            margin: 22px 0;
            cursor: pointer;
        }

        .form-checkbox input[type="checkbox"] {
            width: 17px;
            height: 17px;
            accent-color: var(--blue);
            cursor: pointer;
            flex-shrink: 0;
        }

        .form-checkbox a { color: var(--blue); text-decoration: none; font-weight: 600; }
        .form-checkbox a:hover { text-decoration: underline; }

        .modal-overlay { position: fixed; inset: 0; background: rgba(15, 23, 42, 0.65); backdrop-filter: blur(4px); display: none; align-items: center; justify-content: center; z-index: 2000; }
        .modal-overlay.open { display: flex; }
        .modal-panel { width: min(860px, calc(100% - 40px)); max-height: calc(100vh - 60px); overflow-y: auto; background: white; border-radius: 24px; box-shadow: 0 30px 80px rgba(15, 23, 42, 0.18); }
        .modal-header { display: flex; align-items: flex-start; justify-content: space-between; gap: 16px; padding: 28px 28px 0; }
        .modal-title { font-family: 'Lora', serif; font-size: 22px; font-weight: 700; color: var(--ink); margin-bottom: 4px; }
        .modal-subtitle { font-size: 14px; color: var(--ink-soft); max-width: 620px; }
        .modal-close-btn { border: none; background: var(--mist); color: var(--ink); width: 38px; height: 38px; border-radius: 12px; cursor: pointer; display: inline-flex; align-items: center; justify-content: center; }
        .modal-body { padding: 0 28px 28px; color: var(--ink-soft); line-height: 1.75; }
        .modal-body h3 { font-size: 16px; font-weight: 700; color: var(--ink); margin-top: 24px; margin-bottom: 12px; }
        .modal-body p, .modal-body li { font-size: 14px; color: var(--ink-soft); }
        .modal-body ul { margin: 0; padding-left: 20px; }
        .modal-footer { padding: 0 28px 28px; display: flex; justify-content: flex-end; }
        .modal-footer .button { width: auto; min-width: 140px; }

        /* ── BUTTON ── */
        .button {
            width: 100%;
            padding: 13px 24px;
            border: none;
            border-radius: 14px;
            font-family: 'Sora', sans-serif;
            font-size: 14px;
            font-weight: 700;
            cursor: pointer;
            transition: all 0.2s;
            letter-spacing: 0.2px;
        }

        .button-primary {
            background: var(--blue);
            color: white;
            box-shadow: 0 4px 16px rgba(37,99,235,0.3);
        }

        .button-primary:hover {
            background: #1d4ed8;
            transform: translateY(-1px);
            box-shadow: 0 6px 20px rgba(37,99,235,0.4);
        }

        .button-primary:active { transform: translateY(0); }

        /* ── OTP ── */
        .otp-inputs {
            display: flex;
            gap: 10px;
            justify-content: center;
            margin: 28px 0;
        }

        .otp-input {
            width: 52px;
            height: 56px;
            border: 2px solid var(--border);
            border-radius: 13px;
            background: var(--mist);
            text-align: center;
            font-size: 22px;
            font-weight: 700;
            color: var(--ink);
            font-family: 'Sora', sans-serif;
            outline: none;
            transition: all 0.18s;
        }

        .otp-input:focus {
            border-color: var(--blue);
            background: white;
            box-shadow: 0 0 0 4px rgba(37,99,235,0.12);
        }

        /* ── VERIFY PAGE ── */
        .verify-center { text-align: center; }

        .verify-icon-wrap {
            width: 72px;
            height: 72px;
            border-radius: 20px;
            background: var(--blue-light);
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 36px;
            margin: 0 auto 20px;
        }

        .spam-note {
            margin-top: 16px;
            background: var(--mist);
            border-radius: 10px;
            padding: 12px 16px;
            font-size: 13px;
            color: var(--ink-soft);
            text-align: left;
            display: flex;
            gap: 10px;
            align-items: flex-start;
        }

        /* ── SUCCESS PAGE ── */
        .success-content { text-align: center; }

        .success-orb {
            width: 140px;
            height: 140px;
            border-radius: 50%;
            background: transparent;
            display: flex;
            align-items: center;
            justify-content: center;
            margin: 0 auto 8px;
            box-shadow: none;
            position: relative;
            animation: none;
        }

        .success-logo {
            width: 88px;
            height: 88px;
            object-fit: contain;
        }

        @keyframes float {
            0%, 100% { transform: translateY(0); }
            50% { transform: translateY(-7px); }
        }

        .success-check-badge {
            position: absolute;
            bottom: -2px;
            right: -2px;
            width: 36px;
            height: 36px;
            background: white;
            border-radius: 50%;
            border: 3px solid #eef4fc;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 15px;
            color: var(--blue);
            font-weight: 700;
        }

        .success-title {
            font-family: 'Lora', serif;
            font-size: 28px;
            font-weight: 600;
            color: var(--ink);
            margin-bottom: 10px;
            margin-top: 20px;
        }

        .success-desc {
            font-size: 14px;
            color: var(--ink-muted);
            margin-bottom: 28px;
        }

        .next-steps {
            background: var(--mist);
            border: 1px solid var(--border);
            border-radius: 16px;
            padding: 20px 24px;
            text-align: left;
            margin-bottom: 24px;
        }

        .next-steps-title {
            font-size: 12px;
            font-weight: 700;
            color: var(--ink);
            margin-bottom: 14px;
            text-transform: uppercase;
            letter-spacing: 0.6px;
        }

        .next-steps-item {
            display: flex;
            align-items: center;
            gap: 12px;
            font-size: 14px;
            color: var(--ink-soft);
            padding: 7px 0;
        }

        .next-steps-item + .next-steps-item { border-top: 1px solid var(--border); }

        .next-steps-check {
            width: 26px;
            height: 26px;
            border-radius: 50%;
            background: var(--blue-light);
            color: var(--blue);
            display: flex;
            align-items: center;
            justify-content: center;
            flex-shrink: 0;
            font-size: 12px;
            font-weight: 700;
        }

        /* ── FOOTER LINK ── */
        .footer-link {
            text-align: center;
            margin-top: 24px;
            padding-top: 24px;
            border-top: 1px solid var(--border);
            font-size: 13.5px;
            color: var(--ink-muted);
        }

        .footer-link a { color: var(--blue); text-decoration: none; font-weight: 600; }
        .footer-link a:hover { text-decoration: underline; }

        /* ── HIDDEN ── */
        .hidden { display: none !important; }

        @media (max-width: 640px) {
            .form-panel { padding: 28px 20px; }
            .col-2 { grid-template-columns: 1fr; }
            .col-4 { grid-template-columns: 1fr 1fr; }
            .col-3 { grid-template-columns: 1fr; }
            .step-line { max-width: 40px; }
            .header h1 { font-size: 28px; }
        }
    </style>
</head>
<body>
    @include('components.page-loader')

<div class="container">

    <!-- CENTERED HEADER -->
    <div class="header">
        <div class="logo-wrap">
            <img src="{{ asset('images/gtlogo.png') }}" alt="Gentle Talk" style="width:120px; height:90px;" class="object-contain mx-auto mb-4" />
        </div>
        <h1 id="header-title">Create Your Account</h1>
        <p id="header-desc">Choose how you want to continue</p>
    </div>

    <div class="form-panel">

        <!-- ═══ STEP 1: ROLE SELECTION ═══ -->
        <div id="step-1" class="step-section">
            <p class="section-label">I am a:</p>

            <div class="role-cards">
                <button class="role-card selected" onclick="selectRole(event, 'patient')" type="button">
                    <img src="{{ asset('images/userIcon.png') }}" alt="Patient icon" class="role-icon" />
                    <div class="role-info">
                        <div class="role-title">I'm a Patient</div>
                        <div class="role-desc">Book appointments, consult with doctors, and manage your mental wellness.</div>
                    </div>
                    <div class="role-check">✓</div>
                </button>

                <button class="role-card" onclick="selectRole(event, 'doctor')" type="button">
                    <img src="{{ asset('images/doctorIcon.png') }}" alt="Doctor icon" class="role-icon" />
                    <div class="role-info">
                        <div class="role-title">I'm a Psychiatrist / Doctor</div>
                        <div class="role-desc">Provide care, manage patients, and grow your practice.</div>
                    </div>
                    <div class="role-check">→</div>
                </button>
            </div>

            <div class="footer-link">
                Already have an account? <a href="/login">Sign In</a>
            </div>
        </div>

        <!-- ═══ PATIENT FLOW ═══ -->
        <div id="patient-flow" class="hidden">

            <div class="steps">
                <div class="step active" id="step-personal">
                    <div class="step-num">1</div>
                    <div class="step-label">Personal Info</div>
                </div>
                <div class="step-line" id="line-1"></div>
                <div class="step active" id="step-verification" style="opacity:0.4;">
                    <div class="step-num">2</div>
                    <div class="step-label">Verification</div>
                </div>
                <div class="step-line" id="line-2"></div>
                <div class="step" id="step-complete" style="opacity:0.4;">
                    <div class="step-num">3</div>
                    <div class="step-label">Complete</div>
                </div>
            </div>

            <!-- PERSONAL INFO FORM -->
            <form id="personal-form" class="step-content" onsubmit="nextStep(event, 'verification')">
                <div class="section-heading">Personal Information</div>

                <div class="field-group-title">Full Name</div>
                <div class="form-field">
                    <div class="form-row col-2">
                        <div>
                            <label class="form-label">Last Name</label>
                            <input type="text" class="form-input" placeholder="Last Name" required>
                        </div>
                        <div>
                            <label class="form-label">First Name</label>
                            <input type="text" class="form-input" placeholder="First Name" required>
                        </div>
                    </div>
                    <div class="form-row col-2" style="margin-top:12px;">
                        <div>
                            <label class="form-label">Suffix</label>
                            <input type="text" class="form-input" placeholder="Jr., Sr., etc.">
                        </div>
                        <div>
                            <label class="form-label">Middle Name (Optional)</label>
                            <input type="text" class="form-input" placeholder="Middle Name">
                        </div>
                    </div>
                </div>

                <div class="field-group-title">Home Address</div>
                <div class="form-field">
                    <div class="form-row col-2">
                        <div>
                            <label class="form-label">Unit/Room No./Floor</label>
                            <input type="text" class="form-input" placeholder="Unit/Room No./Floor">
                        </div>
                        <div>
                            <label class="form-label">Bldg Name/Lot/Block/Phase/Street/House No.</label>
                            <input type="text" class="form-input" placeholder="Address" required>
                        </div>
                    </div>
                    <div class="form-row col-4" style="margin-top:12px;">
                        <div>
                            <label class="form-label">Barangay</label>
                            <input type="text" class="form-input" placeholder="Barangay">
                        </div>
                        <div>
                            <label class="form-label">Municipality/City</label>
                            <input type="text" class="form-input" placeholder="Municipality/City">
                        </div>
                        <div>
                            <label class="form-label">Province/State/Country</label>
                            <input type="text" class="form-input" placeholder="Province">
                        </div>
                        <div>
                            <label class="form-label">Postal Code</label>
                            <input type="text" class="form-input" placeholder="Postal Code">
                        </div>
                    </div>
                </div>

                <div class="field-group-title">Basic Details</div>
                <div class="form-field">
                    <div class="form-row col-2">
                        <div>
                            <label class="form-label">Date of Birth</label>
                            <input type="date" class="form-input" required>
                        </div>
                        <div>
                            <label class="form-label">Age</label>
                            <input type="number" class="form-input" placeholder="Age" required>
                        </div>
                    </div>
                    <div class="form-row col-2" style="margin-top:12px;">
                        <div>
                            <label class="form-label">Citizenship</label>
                            <input type="text" class="form-input" placeholder="Citizenship" required>
                        </div>
                        <div>
                            <label class="form-label">Gender</label>
                            <select class="form-select" required>
                                <option value="">Select Gender</option>
                                <option value="male">Male</option>
                                <option value="female">Female</option>
                                <option value="other">Other</option>
                                <option value="prefer-not">Prefer not to say</option>
                            </select>
                        </div>
                    </div>
                </div>

                <div class="field-group-title">Contact</div>
                <div class="form-field">
                    <label class="form-label">Email Address</label>
                    <div class="input-with-icon">
                        <span class="input-icon">✉</span>
                        <input type="email" class="form-input" id="patient-email" placeholder="Enter your email address" required>
                    </div>
                </div>

                <div class="form-checkbox">
                    <input type="checkbox" id="terms-check" required>
                    <label for="terms-check">I agree to the <a href="#" onclick="openTerms(event)">Terms and Conditions</a> and <a href="#" onclick="openTerms(event)">Privacy Policy</a></label>
                </div>

                <button type="submit" class="button button-primary">Next</button>
            </form>

            <!-- VERIFICATION -->
            <div id="verification-step" class="step-content hidden">
                <div class="verify-center">
                    <div class="verify-icon-wrap">
                        <svg width="28" height="22" viewBox="0 0 28 22" fill="none" xmlns="http://www.w3.org/2000/svg">
                            <path d="M2 4.5C2 3.11929 3.11929 2 4.5 2H23.5C24.8807 2 26 3.11929 26 4.5V17.5C26 18.8807 24.8807 20 23.5 20H4.5C3.11929 20 2 18.8807 2 17.5V4.5Z" stroke="#2563EB" stroke-width="2"/>
                            <path d="M3.5 4.5L13.75 11.25L24.5 4.5" stroke="#2563EB" stroke-width="2"/>
                        </svg>
                    </div>
                    <h2 style="font-family:'Lora',serif;font-size:22px;font-weight:600;color:var(--ink);margin-bottom:8px;">Verify Your Email</h2>
                    <p style="color:var(--ink-muted);font-size:14px;margin-bottom:4px;">We've sent a 6-digit verification code to</p>
                    <p style="font-weight:700;font-size:14px;color:var(--blue);margin-bottom:6px;" id="verify-email">johndoe@gmail.com</p>
                    <p style="color:var(--ink-soft);font-weight:600;font-size:13.5px;">Please enter the code below to verify your email address</p>
                </div>

                <div class="otp-inputs">
                    <input type="text" class="otp-input" maxlength="1" placeholder="0" onkeyup="nextOTPField(this)">
                    <input type="text" class="otp-input" maxlength="1" placeholder="0" onkeyup="nextOTPField(this)">
                    <input type="text" class="otp-input" maxlength="1" placeholder="0" onkeyup="nextOTPField(this)">
                    <input type="text" class="otp-input" maxlength="1" placeholder="0" onkeyup="nextOTPField(this)">
                    <input type="text" class="otp-input" maxlength="1" placeholder="0" onkeyup="nextOTPField(this)">
                    <input type="text" class="otp-input" maxlength="1" placeholder="0" onkeyup="nextOTPField(this)">
                </div>

                <p style="text-align:center;color:var(--blue);font-weight:600;font-size:14px;margin-bottom:16px;">Resend code in <strong>00:45</strong></p>

                <div class="spam-note">
                    <span style="flex-shrink:0;display:inline-flex;align-items:center;justify-content:center;width:24px;height:24px;">
                        <svg width="18" height="18" viewBox="0 0 18 18" fill="none" xmlns="http://www.w3.org/2000/svg">
                            <path d="M9 2.25C6.65279 2.25 4.75 4.15279 4.75 6.5C4.75 7.80633 5.37527 8.99695 6.36105 9.80077C6.52489 10.9445 7.19748 11.9536 8.23357 12.6057L8.5 12.8V14.25C8.5 14.6642 8.83579 15 9.25 15C9.66421 15 10 14.6642 10 14.25V12.8L10.2664 12.6057C11.3025 11.9536 11.9751 10.9445 12.1389 9.80077C13.1247 8.99695 13.75 7.80633 13.75 6.5C13.75 4.15279 11.8472 2.25 9.5 2.25H9Z" stroke="#1E4075" stroke-width="1.5"/>
                            <path d="M8.5 15.75H9.5" stroke="#1E4075" stroke-width="1.5" stroke-linecap="round"/>
                        </svg>
                    </span>
                    <span><strong>Didn't receive the code?</strong> Check your spam or junk folder.</span>
                </div>

                <button onclick="nextStep(event, 'complete')" class="button button-primary" style="margin-top:28px;">Next</button>
            </div>

            <!-- SUCCESS -->
            <div id="complete-step" class="step-content hidden success-content">
                <div class="success-orb">
                    <img src="{{ asset('images/gtlogo.png') }}" alt="GentleTalk logo" class="success-logo" />
                    <div class="success-check-badge">✓</div>
                </div>
                <h2 class="success-title">Account Created!</h2>
                <p class="success-desc">Welcome to GentleTalk. Your account has been successfully created.</p>

                <div class="next-steps">
                    <div class="next-steps-title">What's Next?</div>
                    <div class="next-steps-item"><div class="next-steps-check">✓</div> Complete your profile</div>
                    <div class="next-steps-item"><div class="next-steps-check">✓</div> Book your first appointment</div>
                    <div class="next-steps-item"><div class="next-steps-check">✓</div> Start your mental wellness journey</div>
                </div>

                <a href="/patient" class="button button-primary" style="display:block;text-decoration:none;">Go to Dashboard</a>
            </div>

        </div>

        <!-- ═══ DOCTOR FLOW ═══ -->
        <div id="doctor-flow" class="hidden">

            <div class="steps">
                <div class="step active" id="doc-step-personal">
                    <div class="step-num">1</div>
                    <div class="step-label">Personal Info</div>
                </div>
                <div class="step-line" id="doc-line-1"></div>
                <div class="step" id="doc-step-work" style="opacity:0.4;">
                    <div class="step-num">2</div>
                    <div class="step-label">Work Information</div>
                </div>
                <div class="step-line" id="doc-line-2"></div>
                <div class="step" id="doc-step-verify" style="opacity:0.4;">
                    <div class="step-num">3</div>
                    <div class="step-label">Verify Email</div>
                </div>
            </div>

            <!-- DOCTOR: Personal Info -->
            <form id="doc-personal-form" class="step-content" onsubmit="doctorNextStep(event, 'work')">
                <div class="section-heading">Personal Information</div>

                <div class="field-group-title">Full Name</div>
                <div class="form-field">
                    <div class="form-row col-2">
                        <div>
                            <label class="form-label">Last Name</label>
                            <input type="text" class="form-input" placeholder="Last Name" required>
                        </div>
                        <div>
                            <label class="form-label">First Name</label>
                            <input type="text" class="form-input" placeholder="First Name" required>
                        </div>
                    </div>
                    <div class="form-row col-2" style="margin-top:12px;">
                        <div>
                            <label class="form-label">Suffix</label>
                            <input type="text" class="form-input" placeholder="Jr., Sr., etc.">
                        </div>
                        <div>
                            <label class="form-label">Middle Name (Optional)</label>
                            <input type="text" class="form-input" placeholder="Middle Name">
                        </div>
                    </div>
                </div>

                <div class="field-group-title">Home Address</div>
                <div class="form-field">
                    <div class="form-row col-2">
                        <div>
                            <label class="form-label">Unit/Room No./Floor</label>
                            <input type="text" class="form-input" placeholder="Unit/Room No./Floor">
                        </div>
                        <div>
                            <label class="form-label">Bldg Name/Lot/Block/Phase/Street/House No.</label>
                            <input type="text" class="form-input" placeholder="Address" required>
                        </div>
                    </div>
                    <div class="form-row col-4" style="margin-top:12px;">
                        <div>
                            <label class="form-label">Barangay</label>
                            <input type="text" class="form-input" placeholder="Barangay">
                        </div>
                        <div>
                            <label class="form-label">Municipality/City</label>
                            <input type="text" class="form-input" placeholder="Municipality/City">
                        </div>
                        <div>
                            <label class="form-label">Province/State/Country</label>
                            <input type="text" class="form-input" placeholder="Province">
                        </div>
                        <div>
                            <label class="form-label">Postal Code</label>
                            <input type="text" class="form-input" placeholder="Postal Code">
                        </div>
                    </div>
                </div>

                <div class="field-group-title">Basic Details</div>
                <div class="form-field">
                    <div class="form-row col-2">
                        <div>
                            <label class="form-label">Date of Birth</label>
                            <input type="date" class="form-input" required>
                        </div>
                        <div>
                            <label class="form-label">Age</label>
                            <input type="number" class="form-input" placeholder="Age" required>
                        </div>
                    </div>
                    <div class="form-row col-2" style="margin-top:12px;">
                        <div>
                            <label class="form-label">Citizenship</label>
                            <input type="text" class="form-input" placeholder="Citizenship" required>
                        </div>
                        <div>
                            <label class="form-label">Gender</label>
                            <select class="form-select" required>
                                <option value="">Select Gender</option>
                                <option value="male">Male</option>
                                <option value="female">Female</option>
                                <option value="other">Other</option>
                                <option value="prefer-not">Prefer not to say</option>
                            </select>
                        </div>
                    </div>
                </div>

                <div class="field-group-title">Contact</div>
                <div class="form-field">
                    <label class="form-label">Email Address</label>
                    <div class="input-with-icon">
                        <span class="input-icon">✉</span>
                        <input type="email" class="form-input" id="doc-email" placeholder="Enter your email address" required>
                    </div>
                </div>

                <div class="form-checkbox">
                    <input type="checkbox" id="doc-terms-check" required>
                    <label for="doc-terms-check">I agree to the <a href="#" onclick="openTerms(event)">Terms and Conditions</a> and <a href="#" onclick="openTerms(event)">Privacy Policy</a></label>
                </div>

                <button type="submit" class="button button-primary">Next</button>
            </form>

            <!-- DOCTOR: Work Info -->
            <div id="doc-work-step" class="step-content hidden">
                <div class="section-heading">Practice Information</div>

                <div class="field-group-title">Role & Experience</div>
                <div class="form-field">
                    <div class="form-row col-2">
                        <div>
                            <label class="form-label">What is your role?</label>
                            <select class="form-select">
                                <option value="">Select your role</option>
                                <option>Psychiatrist</option>
                                <option>Psychologist</option>
                                <option>Therapist</option>
                            </select>
                        </div>
                        <div>
                            <label class="form-label">Years of Experience</label>
                            <input type="text" class="form-input" placeholder="Years of experience">
                        </div>
                    </div>
                    <div class="form-row col-2" style="margin-top:12px;">
                        <div>
                            <label class="form-label">Where do you offer your services?</label>
                            <input type="text" class="form-input" placeholder="Clinic or online platform">
                        </div>
                        <div>
                            <label class="form-label">License ID (PRC ID)</label>
                            <input type="text" class="form-input" placeholder="License ID">
                        </div>
                    </div>
                </div>

                <div class="field-group-title">Clinic / Hospital Address</div>
                <div class="form-field">
                    <div class="form-row col-2">
                        <div>
                            <label class="form-label">Unit/Room No./Floor</label>
                            <input type="text" class="form-input" placeholder="Unit/Room No./Floor">
                        </div>
                        <div>
                            <label class="form-label">Bldg Name/Street/House No.</label>
                            <input type="text" class="form-input" placeholder="Bldg Name/Street/House No.">
                        </div>
                    </div>
                    <div class="form-row col-4" style="margin-top:12px;">
                        <div>
                            <label class="form-label">Barangay</label>
                            <input type="text" class="form-input" placeholder="Barangay">
                        </div>
                        <div>
                            <label class="form-label">Municipality/City</label>
                            <input type="text" class="form-input" placeholder="Municipality/City">
                        </div>
                        <div>
                            <label class="form-label">Province/State/Country</label>
                            <input type="text" class="form-input" placeholder="Province/State/Country">
                        </div>
                        <div>
                            <label class="form-label">Postal Code</label>
                            <input type="text" class="form-input" placeholder="Postal Code">
                        </div>
                    </div>
                </div>

                <div class="field-group-title">Availability</div>
                <div class="form-field">
                    <div class="form-row col-3">
                        <div>
                            <label class="form-label">Available Days</label>
                            <input type="text" class="form-input" placeholder="Select days">
                        </div>
                        <div>
                            <label class="form-label">Start Time</label>
                            <input type="time" class="form-input">
                        </div>
                        <div>
                            <label class="form-label">End Time</label>
                            <input type="time" class="form-input">
                        </div>
                    </div>
                </div>

                <button onclick="doctorNextStep(event, 'verify')" class="button button-primary" style="margin-top:8px;">Next</button>
            </div>

            <!-- DOCTOR: Verification -->
            <div id="doc-verify-step" class="step-content hidden">
                <div class="verify-center">
                    <div class="verify-icon-wrap">
                        <svg width="28" height="22" viewBox="0 0 28 22" fill="none" xmlns="http://www.w3.org/2000/svg">
                            <path d="M2 4.5C2 3.11929 3.11929 2 4.5 2H23.5C24.8807 2 26 3.11929 26 4.5V17.5C26 18.8807 24.8807 20 23.5 20H4.5C3.11929 20 2 18.8807 2 17.5V4.5Z" stroke="#2563EB" stroke-width="2"/>
                            <path d="M3.5 4.5L13.75 11.25L24.5 4.5" stroke="#2563EB" stroke-width="2"/>
                        </svg>
                    </div>
                    <h2 style="font-family:'Lora',serif;font-size:22px;font-weight:600;color:var(--ink);margin-bottom:8px;">Verify Your Email</h2>
                    <p style="color:var(--ink-muted);font-size:14px;margin-bottom:4px;">We've sent a 6-digit verification code to</p>
                    <p style="font-weight:700;font-size:14px;color:var(--blue);" id="doc-verify-email">doctor@example.com</p>
                </div>

                <div class="otp-inputs">
                    <input type="text" class="otp-input" maxlength="1" placeholder="0" onkeyup="nextOTPField(this)">
                    <input type="text" class="otp-input" maxlength="1" placeholder="0" onkeyup="nextOTPField(this)">
                    <input type="text" class="otp-input" maxlength="1" placeholder="0" onkeyup="nextOTPField(this)">
                    <input type="text" class="otp-input" maxlength="1" placeholder="0" onkeyup="nextOTPField(this)">
                    <input type="text" class="otp-input" maxlength="1" placeholder="0" onkeyup="nextOTPField(this)">
                    <input type="text" class="otp-input" maxlength="1" placeholder="0" onkeyup="nextOTPField(this)">
                </div>

                <p style="text-align:center;color:var(--blue);font-weight:600;font-size:14px;margin-bottom:16px;">Resend code in <strong>00:45</strong></p>

                <div class="spam-note">
                    <span style="flex-shrink:0;display:inline-flex;align-items:center;justify-content:center;width:24px;height:24px;">
                        <svg width="18" height="18" viewBox="0 0 18 18" fill="none" xmlns="http://www.w3.org/2000/svg">
                            <path d="M9 2.25C6.65279 2.25 4.75 4.15279 4.75 6.5C4.75 7.80633 5.37527 8.99695 6.36105 9.80077C6.52489 10.9445 7.19748 11.9536 8.23357 12.6057L8.5 12.8V14.25C8.5 14.6642 8.83579 15 9.25 15C9.66421 15 10 14.6642 10 14.25V12.8L10.2664 12.6057C11.3025 11.9536 11.9751 10.9445 12.1389 9.80077C13.1247 8.99695 13.75 7.80633 13.75 6.5C13.75 4.15279 11.8472 2.25 9.5 2.25H9Z" stroke="#1E4075" stroke-width="1.5"/>
                            <path d="M8.5 15.75H9.5" stroke="#1E4075" stroke-width="1.5" stroke-linecap="round"/>
                        </svg>
                    </span>
                    <span><strong>Didn't receive the code?</strong> Check your spam or junk folder.</span>
                </div>

                <button onclick="doctorNextStep(event, 'complete')" class="button button-primary" style="margin-top:28px;">Next</button>
            </div>

            <!-- DOCTOR: Complete -->
            <div id="doc-complete-step" class="step-content hidden success-content">
                <div class="success-orb">
                    <img src="{{ asset('images/gtlogo.png') }}" alt="GentleTalk logo" class="success-logo" />
                    <div class="success-check-badge">✓</div>
                </div>
                <h2 class="success-title">Account Created!</h2>
                <p class="success-desc">Welcome to GentleTalk. Your doctor account has been successfully created.</p>

                <div class="next-steps">
                    <div class="next-steps-title">What's Next?</div>
                    <div class="next-steps-item"><div class="next-steps-check">✓</div> Complete your profile</div>
                    <div class="next-steps-item"><div class="next-steps-check">✓</div> Set your availability</div>
                    <div class="next-steps-item"><div class="next-steps-check">✓</div> Start helping more patients</div>
                </div>

                <a href="/doctor" class="button button-primary" style="display:block;text-decoration:none;">Go to Dashboard</a>
            </div>

        </div>

    </div>
</div>

<script>
    let roleSelectionClick = null;

    function selectRole(e, role) {
        e.preventDefault();
        const clickedCard = e.target.closest('.role-card');
        const cards = document.querySelectorAll('.role-card');
        roleSelectionClick = role;

        cards.forEach(card => {
            const isSelected = card === clickedCard;
            card.classList.toggle('selected', isSelected);
            card.querySelector('.role-check').textContent = isSelected ? '✓' : '→';
        });

        document.getElementById('step-1').classList.add('hidden');
        document.getElementById('patient-flow').classList.add('hidden');
        document.getElementById('doctor-flow').classList.add('hidden');

        if (role === 'patient') {
            document.querySelector('.logo-wrap')?.classList.add('hidden');
            document.getElementById('patient-flow').classList.remove('hidden');
            document.getElementById('header-title').textContent = 'Sign Up as Patient';
            document.getElementById('header-desc').textContent = '';
        } else if (role === 'doctor') {
            document.querySelector('.logo-wrap')?.classList.add('hidden');
            document.getElementById('doctor-flow').classList.remove('hidden');
            document.getElementById('header-title').textContent = 'Sign Up as Doctor';
            document.getElementById('header-desc').textContent = '';
        }
    }

    function nextStep(e, step) {
        e.preventDefault();
        ['step-personal','step-verification','step-complete'].forEach(s => {
            const el = document.getElementById(s);
            el.classList.remove('active');
            el.style.opacity = '0.4';
        });

        if (step === 'verification') {
            const sv = document.getElementById('step-verification');
            sv.classList.add('active');
            sv.style.opacity = '1';
            document.getElementById('line-1').classList.add('filled');
            document.getElementById('personal-form').classList.add('hidden');
            const email = document.getElementById('patient-email').value;
            document.getElementById('verify-email').textContent = email || 'johndoe@gmail.com';
            document.getElementById('verification-step').classList.remove('hidden');
            document.getElementById('complete-step').classList.add('hidden');
        } else if (step === 'complete') {
            const sc = document.getElementById('step-complete');
            sc.classList.add('active');
            sc.style.opacity = '1';
            document.getElementById('line-2').classList.add('filled');
            document.getElementById('verification-step').classList.add('hidden');
            document.getElementById('complete-step').classList.remove('hidden');
        }
    }

    function nextOTPField(input) {
        if (input.value.length === 1) {
            const next = input.nextElementSibling;
            if (next && next.classList.contains('otp-input')) next.focus();
        }
    }

    function doctorNextStep(e, step) {
        if (e) e.preventDefault();
        ['doc-step-personal','doc-step-work','doc-step-verify'].forEach(s => {
            const el = document.getElementById(s);
            el.classList.remove('active');
            el.style.opacity = '0.4';
        });

        if (step === 'work') {
            const sw = document.getElementById('doc-step-work');
            sw.classList.add('active');
            sw.style.opacity = '1';
            document.getElementById('doc-line-1').classList.add('filled');
            document.getElementById('doc-personal-form').classList.add('hidden');
            document.getElementById('doc-work-step').classList.remove('hidden');
        } else if (step === 'verify') {
            const sv = document.getElementById('doc-step-verify');
            sv.classList.add('active');
            sv.style.opacity = '1';
            document.getElementById('doc-line-2').classList.add('filled');
            document.getElementById('doc-work-step').classList.add('hidden');
            document.getElementById('doc-verify-step').classList.remove('hidden');
            const eaddr = document.getElementById('doc-email') ? document.getElementById('doc-email').value : '';
            const el = document.getElementById('doc-verify-email');
            if (el && eaddr) el.textContent = eaddr;
        } else if (step === 'complete') {
            document.getElementById('doc-verify-step').classList.add('hidden');
            document.getElementById('doc-complete-step').classList.remove('hidden');
            const docSteps = document.querySelector('#doctor-flow .steps');
            if (docSteps) docSteps.classList.add('hidden');
        }
    }

    function openTerms(event) {
        event.preventDefault();
        event.stopPropagation();
        document.getElementById('terms-modal').classList.add('open');
    }

    function closeTerms() {
        document.getElementById('terms-modal').classList.remove('open');
    }

    function agreeAndContinue() {
        const patientFlow = document.getElementById('patient-flow');
        const doctorFlow = document.getElementById('doctor-flow');
        
        if (!patientFlow.classList.contains('hidden')) {
            document.getElementById('terms-check').checked = true;
        } else if (!doctorFlow.classList.contains('hidden')) {
            document.getElementById('doc-terms-check').checked = true;
        }
        
        closeTerms();
    }

    document.addEventListener('keydown', function(event) {
        if (event.key === 'Escape') closeTerms();
    });

    // Init: set step-personal opacity to 1
    document.getElementById('step-personal').style.opacity = '1';
    document.getElementById('doc-step-personal').style.opacity = '1';
</script>

<div id="terms-modal" class="modal-overlay" onclick="closeTerms()">
    <div class="modal-panel" onclick="event.stopPropagation()">
        <div class="modal-header">
            <div>
                <div class="modal-title">Terms and Conditions</div>
                <div class="modal-subtitle">By using GentleTalk, you agree to the Terms of Service, Privacy Policy, and how we process your information safely.</div>
            </div>
            <button class="modal-close-btn" onclick="closeTerms()" aria-label="Close terms modal">×</button>
        </div>
        <div class="modal-body">
            <h3>1. Acceptance of Terms</h3>
            <p>By using GentleTalk, you agree to our Terms of Service, acceptable Privacy Policy, and Data Processing Agreement. Please read them carefully before creating an account.</p>

            <h3>2. User Information</h3>
            <p>You agree to provide accurate and complete information and keep your profile updated. Accurate data helps us support your mental wellness more effectively.</p>

            <h3>3. User Conduct</h3>
            <p>You agree not to use the platform for unlawful, harmful, or improper conduct. Treat other users and care providers with respect and follow our community guidelines.</p>

            <h3>4. Privacy</h3>
            <p>Your data is important to us. We collect and process information to support your journey, and we will not share personal details with third parties without your consent except as necessary to operate the service.</p>
        </div>
        <div class="modal-footer">
            <button class="button button-primary" onclick="agreeAndContinue()">Agree and Continue</button>
        </div>
    </div>
</div>

</body>
</html>