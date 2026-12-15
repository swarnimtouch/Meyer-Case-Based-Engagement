<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>@yield('title') | {{ $projectTitle }}</title>
    <link rel="icon" type="image/png" href="{{ $favicon ? asset('storage/'.$favicon) : asset('meyer/favicon.png') }}">
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=DM+Sans:wght@400;500;600;700&display=swap" rel="stylesheet">
    <style>
        *{box-sizing:border-box}body{margin:0;min-height:100vh;font-family:"DM Sans",sans-serif;color:#173330;background:#f1f8f7;display:grid;place-items:center;padding:24px}.shell{width:min(900px,100%);display:grid;grid-template-columns:1.05fr .95fr;background:#fff;border-radius:24px;overflow:hidden;box-shadow:0 25px 70px rgba(25,79,72,.14)}.visual{min-height:590px;padding:48px;color:#fff;background:linear-gradient(150deg,rgba(9,81,74,.93),rgba(20,126,113,.88)),var(--login-bg,none);background-size:cover;background-position:center;display:flex;flex-direction:column;justify-content:flex-end}.visual .cross{width:54px;height:54px;display:grid;place-items:center;border:1px solid rgba(255,255,255,.3);border-radius:16px;background:rgba(255,255,255,.12);font-size:34px;margin-bottom:auto}.visual h1{font-size:34px;margin:0 0 12px}.visual p{margin:0;color:rgba(255,255,255,.78);line-height:1.7}.panel{padding:58px 48px;display:flex;flex-direction:column;justify-content:center}.eyebrow{color:#157a6e;font-size:12px;text-transform:uppercase;font-weight:700;letter-spacing:1.4px;margin:0 0 8px}h2{font-size:28px;margin:0 0 8px}.sub{color:#70817f;margin:0 0 30px;font-size:14px}.field{margin-bottom:19px}label{display:block;font-size:13px;font-weight:600;margin-bottom:8px}input[type=email],input[type=password]{width:100%;height:49px;border:1px solid #d8e5e2;border-radius:10px;padding:0 14px;outline:none;font:inherit}input:focus{border-color:#157a6e;box-shadow:0 0 0 4px rgba(21,122,110,.1)}.error{color:#c13d3d;font-size:12px;margin-top:6px}.success{padding:12px 14px;background:#edf9f4;color:#17704c;border:1px solid #b8dfcd;border-radius:9px;margin-bottom:20px;font-size:13px}.row{display:flex;align-items:center;justify-content:space-between;font-size:13px;color:#617572;margin:2px 0 24px}.row label{display:flex;align-items:center;gap:7px;margin:0;font-weight:500}.row input{accent-color:#157a6e}button{height:50px;border:0;border-radius:10px;background:#157a6e;color:white;font:inherit;font-weight:700;cursor:pointer}button:hover{background:#0e5f56}.switch{text-align:center;color:#71827f;font-size:13px;margin:22px 0 0}.switch a{color:#157a6e;font-weight:700;text-decoration:none}@media(max-width:700px){.shell{grid-template-columns:1fr}.visual{min-height:240px;padding:28px}.visual .cross{margin-bottom:45px}.visual h1{font-size:27px}.panel{padding:35px 25px}}
    </style>
</head>
<body>
    <main class="shell">
        <section class="visual" @if($loginImage) style="--login-bg:url('{{ asset('storage/'.$loginImage) }}')" @endif>
            <div class="cross">+</div>
            <h1>{{ $projectTitle }}</h1>
            <p>@yield('visual-copy')</p>
        </section>
        <section class="panel">@yield('content')</section>
    </main>
</body>
</html>
