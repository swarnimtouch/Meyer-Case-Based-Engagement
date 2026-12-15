<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0, maximum-scale=1.0, user-scalable=no">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>@yield('title') | {{ $projectTitle }}</title>
    <link rel="icon" type="image/png" href="{{ $favicon ? asset('storage/'.$favicon) : asset('meyer/favicon.png') }}">
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600&family=Montserrat:ital,wght@0,700;0,800;1,800&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/sweetalert2@11/dist/sweetalert2.min.css">
    <link rel="stylesheet" href="{{ asset('meyer/style.css') }}">
    <link rel="preload" as="image" href="{{ asset('meyer/inside_bg_desktop.png') }}" media="(min-width: 769px)">
    <link rel="preload" as="image" href="{{ asset('meyer/inside_bg_mobile.png') }}" media="(max-width: 768px)">
    <style>
        html{height:auto;min-height:100dvh;max-height:none;overflow-x:hidden;overflow-y:auto}
        html:fullscreen{height:auto;min-height:100dvh;max-height:none;overflow-x:hidden!important;overflow-y:auto!important}
        body.doctor-inside-bg{height:auto;min-height:100dvh;max-height:none;overflow-x:hidden;overflow-y:visible;background-attachment:fixed}
        .page-wrapper{width:100%;height:auto;min-height:100dvh;display:flex;flex-direction:column;align-items:center;justify-content:flex-start;padding:clamp(10px,1.8dvh,22px) clamp(12px,3vw,24px)}
        .register-card.case-card{position:relative;display:flex;flex-direction:column;margin:auto 0;width:100%;max-width:min(1060px,92vw);min-height:min(740px,90dvh);height:auto;max-height:none;overflow:visible;background:rgba(255,255,255,.97);backdrop-filter:none}.case-card #caseStudyForm{display:flex;flex-direction:column;justify-content:space-between;flex:1 0 auto;min-height:auto;overflow:visible}.case-card .case-body{flex:0 0 auto;min-height:auto;overflow:visible;padding-right:0}.case-card .case-answer-group{display:flex;flex-direction:column;flex:0 0 auto;min-height:auto}.case-card textarea.form-control.case-textarea{height:clamp(160px,26dvh,230px);min-height:clamp(150px,24dvh,210px)}.case-card .form-footer{position:relative;z-index:5;flex:0 0 auto;margin-top:16px;padding-top:10px;background:#fff}.case-card .btn-submit{display:flex!important;flex:0 0 auto;visibility:visible!important;opacity:1!important}.case-card .btn-action-row .btn-submit{flex:1;min-width:0}.case-card .btn-prev{text-decoration:none}.case-card .btn-case-view{min-width:clamp(145px,22vw,230px);padding:0 22px}.case-answer-control{padding:11px 14px;height:44px}.answer-options{display:grid;gap:9px;padding-bottom:4px}.answer-option{display:flex;align-items:flex-start;gap:10px;padding:11px 13px;border:1.5px solid var(--border-color);border-radius:9px;background:#fafbfc;cursor:pointer;font-size:13px;transition:.2s}.answer-option:hover{border-color:var(--brand-red);background:#fff8f8}.answer-option input{margin-top:2px;accent-color:var(--brand-red)}.assessment-error{font-size:11px;color:var(--error-color);margin-top:5px}.feedback-box{border:1px solid var(--border-color);border-left:3.5px solid var(--brand-red);border-radius:9px;background:#fafbfc;padding:11px 14px}.feedback-box+.feedback-box{margin-top:9px}.feedback-box strong{display:block;font-size:10px;text-transform:uppercase;letter-spacing:.5px;color:var(--text-muted);margin-bottom:4px}.feedback-box p{font-size:13px;line-height:1.5}.feedback-status{display:flex;align-items:center;gap:9px;font-family:'Montserrat',sans-serif;font-weight:800;font-size:16px;margin-bottom:10px}.feedback-status.correct{color:var(--success-color)}.feedback-status.incorrect{color:var(--error-color)}.feedback-status.recorded{color:#476477}.explanation-box{margin-top:10px;padding:11px 14px;background:var(--brand-red-light);border-radius:9px;font-size:12.5px;line-height:1.55}.success-banner{overflow-y:auto}.success-banner.visible{display:flex}.success-modal,.instructions-modal{margin:auto}body:has(#thankYouBanner.visible) .register-card.case-card,body.has-thankyou-modal .register-card.case-card{display:none!important}.btn-submit{text-decoration:none}.btn-close-modal{display:inline-flex;align-items:center;justify-content:center;text-decoration:none}.empty-state{display:grid;place-items:center;text-align:center;flex:1;color:var(--text-muted)}
        .question-title{font-family:'Montserrat',sans-serif;font-weight:800;font-size:clamp(12.5px,1.65dvh,14.5px);color:var(--brand-red);margin-bottom:4px;line-height:1.3}
        .moderator-brief-shell{display:flex;flex-direction:column;justify-content:space-between;flex:1 0 auto;min-height:auto;padding-top:clamp(8px,1.4dvh,14px);overflow:visible}
        .moderator-brief-body{display:flex;flex-direction:column;gap:clamp(8px,1.3dvh,14px);flex:0 0 auto;min-height:auto;overflow:visible;padding-right:0}
        .moderator-brief-head{display:flex;flex-direction:column;gap:4px;flex-shrink:0}
        .moderator-brief-title{font-family:'Montserrat',sans-serif;font-weight:800;font-size:clamp(13.5px,1.85dvh,16px);color:var(--brand-black);line-height:1.3}
        .moderator-brief-card{background:#fafbfc;border:1px solid var(--border-color);border-left:3.5px solid var(--brand-red);border-radius:10px;padding:clamp(10px,1.5dvh,14px) clamp(12px,1.8vw,16px);font-size:clamp(11.5px,1.5dvh,13px);line-height:1.5;color:#242933}
        .fullscreen-fab{position:fixed;right:20px;bottom:20px;z-index:950;width:44px;height:44px;border-radius:12px;border:1.5px solid rgba(200,30,43,.28);background:rgba(255,255,255,.96);color:var(--brand-red);box-shadow:0 10px 24px rgba(26,26,26,.14);display:inline-flex;align-items:center;justify-content:center;font-size:17px;cursor:pointer;backdrop-filter:blur(6px);transition:transform .16s ease,background-color .18s ease,color .18s ease,border-color .18s ease,box-shadow .18s ease}
        .fullscreen-fab:hover,.fullscreen-fab:focus-visible{background:var(--brand-red);color:#fff;border-color:var(--brand-red);transform:translateY(-2px);box-shadow:0 12px 28px rgba(200,30,43,.32);outline:none}
        .fullscreen-fab[hidden]{display:none!important}
        @media(max-width:768px){body.doctor-inside-bg{background-attachment:scroll}}
        @media(max-width:600px){.fullscreen-fab{right:14px;bottom:14px;width:38px;height:38px;border-radius:10px;font-size:15px}.case-card .btn-case-view{min-width:122px;padding:0 14px;height:36px;font-size:12px}.moderator-brief-card{padding:8px 10px;font-size:11px;line-height:1.36}.moderator-brief-title{font-size:13px}}
        @media(max-width:480px){.page-wrapper{padding:10px 8px}.register-card.case-card{width:100%;min-height:92dvh;height:auto;max-height:none}}
        @media(min-width:769px){.register-card.case-card{width:min(1060px,92vw);max-width:min(1060px,92vw);min-height:min(780px,92dvh);height:auto;max-height:none;padding:22px 40px}.case-answer-control{height:46px;font-size:15px}.answer-option{font-size:15px;padding:13px 15px}.assessment-error{font-size:13px}textarea.form-control.case-textarea{font-size:15px;line-height:1.6}.question-title{font-size:16.5px;margin-bottom:6px}.moderator-brief-title{font-size:18.5px}.moderator-brief-card{padding:14px 18px;font-size:14.5px;line-height:1.56}}
        @media(min-width:1600px){.register-card.case-card{width:min(1160px,88vw);max-width:min(1160px,88vw);min-height:min(840px,90dvh);height:auto;max-height:none;padding:28px 48px}.answer-option{font-size:16px}textarea.form-control.case-textarea{font-size:16px}.question-title{font-size:18px}.moderator-brief-title{font-size:20px}.moderator-brief-card{padding:17px 20px;font-size:15.5px;line-height:1.62}}
    </style>
    @stack('styles')
</head>
<body class="doctor-inside-bg">
@yield('content')
@unless(request()->routeIs('doctor.cases'))
    <button type="button" class="fullscreen-fab" id="fullscreenToggleBtn" aria-label="Enter fullscreen" title="Fullscreen" aria-pressed="false">
        <i class="fa-solid fa-expand" aria-hidden="true"></i>
    </button>
@endunless
<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
<script>
(() => {
    // Cross-OS / Cross-Browser Fullscreen Toggle (only present after choosing a case)
    const fsBtn = document.getElementById('fullscreenToggleBtn');
    const rootEl = document.documentElement;

    function getFullscreenElement() {
        return document.fullscreenElement
            || document.webkitFullscreenElement
            || document.webkitCurrentFullScreenElement
            || document.mozFullScreenElement
            || document.msFullscreenElement
            || null;
    }

    function isFullscreenSupported() {
        return Boolean(
            rootEl.requestFullscreen
            || rootEl.webkitRequestFullscreen
            || rootEl.webkitRequestFullScreen
            || rootEl.mozRequestFullScreen
            || rootEl.msRequestFullscreen
        );
    }

    function enterFullscreen() {
        if (rootEl.requestFullscreen) {
            try {
                return rootEl.requestFullscreen({ navigationUI: 'hide' });
            } catch (e) {
                return rootEl.requestFullscreen();
            }
        }
        const fn = rootEl.webkitRequestFullscreen
            || rootEl.webkitRequestFullScreen
            || rootEl.mozRequestFullScreen
            || rootEl.msRequestFullscreen;
        return fn ? Promise.resolve(fn.call(rootEl)) : Promise.reject();
    }

    function exitFullscreen() {
        const fn = document.exitFullscreen
            || document.webkitExitFullscreen
            || document.webkitCancelFullScreen
            || document.mozCancelFullScreen
            || document.msExitFullscreen;
        return fn ? Promise.resolve(fn.call(document)) : Promise.resolve();
    }

    function syncFullscreenButton() {
        if (!fsBtn) return;
        const active = Boolean(getFullscreenElement());
        const icon = fsBtn.querySelector('i');
        fsBtn.setAttribute('aria-pressed', active ? 'true' : 'false');
        fsBtn.setAttribute('aria-label', active ? 'Exit fullscreen' : 'Enter fullscreen');
        fsBtn.title = active ? 'Exit Fullscreen' : 'Fullscreen';
        if (icon) {
            icon.className = active ? 'fa-solid fa-compress' : 'fa-solid fa-expand';
        }
    }

    if (fsBtn) {
        if (!isFullscreenSupported()) {
            fsBtn.hidden = true;
        } else {
            fsBtn.addEventListener('click', () => {
                if (getFullscreenElement()) {
                    exitFullscreen().catch(() => {});
                } else {
                    enterFullscreen().catch(() => {});
                }
            });

            ['fullscreenchange', 'webkitfullscreenchange', 'mozfullscreenchange', 'MSFullscreenChange']
                .forEach(evt => document.addEventListener(evt, syncFullscreenButton));
            syncFullscreenButton();
        }
    }

    document.addEventListener('click', event => {
        const switchLink = event.target.closest('a.case-switch-btn, a[data-case-switch-confirm="true"]');
        if (!switchLink) return;
        event.preventDefault();

        const caseStudyLabel = switchLink.dataset.caseNumber
            ? `Case Study ${switchLink.dataset.caseNumber}`
            : (switchLink.dataset.caseLabel || 'this Case Study');

        if (typeof Swal === 'undefined') {
            window.location.href = switchLink.href;
            return;
        }

        Swal.fire({
            target: getFullscreenElement() || document.body,
            title: `Switch to ${caseStudyLabel}?`,
            text: 'Your submitted responses are already saved.',
            icon: 'question',
            showCancelButton: true,
            confirmButtonText: 'Switch Case',
            cancelButtonText: 'Stay Here',
            confirmButtonColor: '#c81e2b',
            cancelButtonColor: '#5a6270',
            reverseButtons: true,
        }).then(result => {
            if (result.isConfirmed) {
                window.location.href = switchLink.href;
            }
        });
    });
})();
</script>
@stack('scripts')
</body>
</html>
