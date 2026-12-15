<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0, maximum-scale=1.0, user-scalable=no">
    <title>Admin Login | {{ $projectTitle }}</title>
    <link rel="icon" type="image/png" href="{{ $favicon ? asset('storage/'.$favicon) : asset('meyer/favicon.png') }}">
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600&family=Montserrat:ital,wght@0,700;0,800;1,800&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css">
    <link rel="stylesheet" href="{{ asset('meyer/style.css') }}">
    <link rel="preload" as="image" href="{{ asset('meyer/desktop_bg.png') }}" media="(min-width: 769px)">
    <link rel="preload" as="image" href="{{ asset('meyer/mobile_bg.png') }}" media="(max-width: 768px)">
</head>
<body class="auth-bg-page">
<div class="page-wrapper">
    <main class="register-card login-card">
        <header class="form-header">
            <div class="logo-box"><img src="{{ asset('meyer/logo.png') }}" alt="Meyer Vitabiotics" class="logo-img"></div>
            <div class="header-title-group"><h1>Admin Portal Login</h1><p>Sign in to manage doctor registrations &amp; cases</p></div>
        </header>
        <form id="adminLoginForm" method="POST" action="{{ route('admin.login.store') }}" novalidate>
            @csrf
            <div class="form-list login-fields">
                <div class="form-group">
                    <label for="email">Admin Email ID <span class="req">*</span></label>
                    <div class="input-wrapper"><input type="email" id="email" name="email" class="form-control @error('email') error @enderror" value="{{ old('email') }}" placeholder="admin@meyervitabiotics.com" autocomplete="email" required autofocus><i class="fa-solid fa-envelope field-icon"></i></div>
                    <div class="error-slot">@error('email')<label class="error">{{ $message }}</label>@enderror</div>
                </div>
                <div class="form-group">
                    <label for="password">Password <span class="req">*</span></label>
                    <div class="input-wrapper"><input type="password" id="password" name="password" class="form-control password-input" placeholder="Enter your password" autocomplete="current-password" required><i class="fa-solid fa-lock field-icon"></i><button type="button" class="toggle-password-btn" id="togglePassword" aria-label="Show Password"><i class="fa-solid fa-eye"></i></button></div>
                    <div class="error-slot">@error('password')<label class="error">{{ $message }}</label>@enderror</div>
                </div>
            </div>
            <label style="display:flex;align-items:center;gap:7px;font-size:11px;color:var(--text-muted);margin-top:2px"><input type="checkbox" name="remember" value="1" style="accent-color:var(--brand-red)"> Remember me</label>
            <div class="form-footer"><button type="submit" class="btn-submit"><span>Login to Dashboard</span><i class="fa-solid fa-right-to-bracket"></i></button><div class="footer-note"><i class="fa-solid fa-shield-halved"></i> Authorized Meyer Vitabiotics Personnel Only</div></div>
        </form>
    </main>
</div>
<script>document.getElementById('togglePassword').addEventListener('click',function(){const input=document.getElementById('password');const icon=this.querySelector('i');input.type=input.type==='password'?'text':'password';icon.className=input.type==='password'?'fa-solid fa-eye':'fa-solid fa-eye-slash'});</script>
</body>
</html>
