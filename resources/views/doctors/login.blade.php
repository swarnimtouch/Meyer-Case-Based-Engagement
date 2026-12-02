<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0, maximum-scale=1.0, user-scalable=no">
    <title>Doctor Login | {{ $projectTitle }}</title>
    @if($favicon)<link rel="icon" href="{{ asset('storage/'.$favicon) }}">@endif
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600&family=Montserrat:ital,wght@0,700;0,800;1,800&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css">
    <link rel="stylesheet" href="{{ asset('meyer/style.css') }}">
    <style>
        #doctorLoginForm{display:flex;flex-direction:column;gap:clamp(8px,1.4dvh,14px);padding-top:clamp(14px,2.2dvh,24px)}
        .doctor-login-card{max-width:470px}
        .doctor-login-card .form-list{gap:8px}
        .login-notice{padding:10px 12px;border:1px solid rgba(200,30,43,.24);border-radius:8px;background:var(--brand-red-light);color:var(--brand-red-dark);font-size:12px;font-weight:600;line-height:1.45}
        .login-error{display:flex;align-items:flex-start;gap:8px;padding:10px 12px;border:1px solid #ef9aa1;border-radius:8px;background:#fff0f1;color:#a30f1b;font-size:12px;font-weight:700;line-height:1.45}
        .login-error i{margin-top:2px;flex:0 0 auto}
    </style>
</head>
<body class="auth-bg-page">
<div class="page-wrapper">
    <main class="register-card doctor-login-card">
        <header class="form-header">
            @include('doctor.partials.top-logos')
            <div class="header-title-group"><h1>Doctor Login</h1><p>Continue your case-based assessment</p></div>
        </header>
        <form id="doctorLoginForm" method="POST" action="{{ route('doctor.login.store') }}" novalidate>
            @csrf
            @if(session('login_message'))
                <div class="login-notice" role="status">{{ session('login_message') }}</div>
            @endif
            @error('email')
                <div class="login-error" role="alert"><i class="fa-solid fa-circle-exclamation"></i><span>{{ $message }}</span></div>
            @enderror
            <div class="form-list">
                <div class="form-group">
                    <label for="email">Doctor Email ID <span class="req">*</span></label>
                    <div class="input-wrapper"><input class="form-control @error('email') has-server-error @enderror" id="email" name="email" type="email" value="{{ old('email') }}" placeholder="doctor@hospital.com" maxlength="255" autocomplete="email" autofocus required><i class="fa-solid fa-envelope field-icon"></i></div>
                    <div class="error-slot"></div>
                </div>
            </div>
            <div class="form-footer">
                <button type="submit" class="btn-submit"><span>Login</span><i class="fa-solid fa-right-to-bracket"></i></button>
                <div class="auth-switch">New doctor? <a href="{{ route('doctors.create') }}">Register here</a></div>
                <div class="footer-note"><i class="fa-solid fa-lock"></i> Access is limited to registered, active doctors.</div>
                @include('doctor.partials.bottom-logo')
            </div>
        </form>
    </main>
</div>
</body>
</html>
