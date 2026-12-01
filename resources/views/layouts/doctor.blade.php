<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0, maximum-scale=1.0, user-scalable=no">
    <title>@yield('title') | {{ $projectTitle }}</title>
    @if($favicon)<link rel="icon" href="{{ asset('storage/'.$favicon) }}">@endif
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600&family=Montserrat:ital,wght@0,700;0,800;1,800&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css">
    <link rel="stylesheet" href="{{ asset('meyer/style.css') }}">
    <link rel="preload" as="image" href="{{ asset('meyer/inside_bg_desktop.png') }}" media="(min-width: 769px)">
    <link rel="preload" as="image" href="{{ asset('meyer/inside_bg_mobile.png') }}" media="(max-width: 768px)">
    <style>
        .register-card.case-card{display:flex;max-width:min(960px,90vw);height:min(780px,92dvh);max-height:92dvh}.case-card #caseStudyForm{display:flex;flex:1;min-height:0;overflow:hidden}.case-card .case-body{flex:1;min-height:0;overflow-y:auto;padding-right:8px}.case-card .form-footer{position:relative;z-index:5;flex:0 0 auto;margin-top:8px;padding-top:8px;background:#fff}.case-card .btn-submit{display:flex!important;flex:0 0 auto;visibility:visible!important;opacity:1!important}.case-answer-control{padding:11px 14px;height:44px}.answer-options{display:grid;gap:9px;padding-bottom:4px}.answer-option{display:flex;align-items:flex-start;gap:10px;padding:11px 13px;border:1.5px solid var(--border-color);border-radius:9px;background:#fafbfc;cursor:pointer;font-size:13px;transition:.2s}.answer-option:hover{border-color:var(--brand-red);background:#fff8f8}.answer-option input{margin-top:2px;accent-color:var(--brand-red)}.assessment-error{font-size:11px;color:var(--error-color);margin-top:5px}.feedback-box{border:1px solid var(--border-color);border-left:3.5px solid var(--brand-red);border-radius:9px;background:#fafbfc;padding:11px 14px}.feedback-box+.feedback-box{margin-top:9px}.feedback-box strong{display:block;font-size:10px;text-transform:uppercase;letter-spacing:.5px;color:var(--text-muted);margin-bottom:4px}.feedback-box p{font-size:13px;line-height:1.5}.feedback-status{display:flex;align-items:center;gap:9px;font-family:'Montserrat',sans-serif;font-weight:800;font-size:16px;margin-bottom:10px}.feedback-status.correct{color:var(--success-color)}.feedback-status.incorrect{color:var(--error-color)}.feedback-status.recorded{color:#476477}.explanation-box{margin-top:10px;padding:11px 14px;background:var(--brand-red-light);border-radius:9px;font-size:12.5px;line-height:1.55}.success-banner.visible{display:flex}.btn-submit{text-decoration:none}.btn-close-modal{display:inline-flex;align-items:center;justify-content:center;text-decoration:none}.empty-state{display:grid;place-items:center;text-align:center;flex:1;color:var(--text-muted)}@media(max-width:480px){.register-card.case-card{height:97dvh;max-height:97dvh}}@media(min-width:1200px){.register-card.case-card{max-width:min(1020px,88vw);height:min(810px,91dvh);max-height:91dvh;padding:22px 42px}.case-answer-control{height:48px;font-size:15px}.answer-option{font-size:15px;padding:13px 15px}.assessment-error{font-size:13px}textarea.form-control.case-textarea{font-size:15px;line-height:1.6}}@media(min-width:1600px){.register-card.case-card{max-width:min(1140px,86vw);height:min(880px,91dvh);max-height:91dvh;padding:28px 48px}.answer-option{font-size:16px}textarea.form-control.case-textarea{font-size:16px}}
    </style>
    @stack('styles')
</head>
<body class="doctor-inside-bg">@yield('content')@stack('scripts')</body>
</html>
