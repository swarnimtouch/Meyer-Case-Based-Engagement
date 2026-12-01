<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    @php($siteTitle = \App\Models\SiteSetting::valueFor('project_title', 'Doctor Assessment'))
    @php($siteFavicon = \App\Models\SiteSetting::valueFor('favicon'))
    <title>@yield('title') | {{ $siteTitle }}</title>
    @if($siteFavicon)<link rel="icon" href="{{ asset('storage/'.$siteFavicon) }}">@endif
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600&family=Montserrat:ital,wght@0,700;0,800;1,800&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/sweetalert2@11/dist/sweetalert2.min.css">
    <link rel="stylesheet" href="https://cdn.datatables.net/1.13.8/css/jquery.dataTables.min.css">
    <link rel="stylesheet" href="https://cdn.datatables.net/responsive/2.5.0/css/responsive.dataTables.min.css">
    <link rel="stylesheet" href="{{ asset('meyer/style.css') }}">
    <style>
        .admin-main{padding:18px 24px 28px}.admin-topbar{min-height:70px}.topbar-actions{display:flex;align-items:center}.admin-profile{display:flex;align-items:center;gap:10px;padding:6px 10px 6px 7px;border:1px solid var(--border-color);border-radius:11px;background:#fff}.admin-profile-logo{width:42px;height:35px;display:grid;place-items:center;border-radius:7px;background:#fff7f7;overflow:hidden}.admin-profile-logo img{max-width:38px;max-height:31px;object-fit:contain}.admin-profile-meta{line-height:1.2}.admin-profile-meta strong{display:block;font-size:12px;color:var(--brand-black)}.admin-profile-meta span{font-size:10px;color:var(--brand-red);font-weight:700;text-transform:uppercase;letter-spacing:.5px}.nav-item{display:flex}.nav-item.active{background:linear-gradient(135deg,var(--brand-red),var(--brand-red-dark))}.sidebar-footer form{margin:0}.btn-logout{width:100%}
        .content{display:flex;flex-direction:column;gap:18px}.alert{padding:12px 15px;border:1px solid #b8dfc9;border-radius:9px;background:#effbf4;color:#146b45;font-size:13px}.cards{display:grid;grid-template-columns:repeat(5,minmax(0,1fr));gap:14px}.cards.three-cards{grid-template-columns:repeat(3,minmax(0,1fr))}.stat{min-width:0;background:#fff;border:1px solid rgba(220,225,231,.9);border-radius:13px;padding:15px;display:flex;align-items:center;gap:11px;box-shadow:0 4px 14px rgba(26,26,26,.04)}.stat-icon-app{width:42px;height:42px;display:grid;place-items:center;flex:0 0 auto;border-radius:11px;background:var(--brand-red-light);color:var(--brand-red);font-size:17px}.stat-icon-app.dark{background:rgba(26,26,26,.08);color:var(--brand-black)}.stat-icon-app.green{background:rgba(21,128,61,.1);color:var(--success-color)}.stat-info-app{min-width:0}.stat span{display:block;color:var(--text-muted);font-size:10.5px;font-weight:600;white-space:nowrap;overflow:hidden;text-overflow:ellipsis}.stat strong{font-family:'Montserrat',sans-serif;font-size:21px;color:var(--brand-black)}
        .panel{background:#fff;border:1px solid rgba(220,225,231,.9);border-top:3.5px solid var(--brand-red);border-radius:14px;padding:18px;box-shadow:0 10px 28px rgba(26,26,26,.05)}.panel-head{display:flex;align-items:center;justify-content:space-between;gap:12px;flex-wrap:wrap;padding-bottom:11px;margin-bottom:12px;border-bottom:1.5px solid #f0f2f5}.panel-head h2{margin:0;font-family:'Montserrat',sans-serif;font-size:15px}.button{display:inline-flex;align-items:center;justify-content:center;height:38px;padding:0 15px;border:0;border-radius:8px;background:linear-gradient(135deg,var(--brand-red),var(--brand-red-dark));color:#fff;text-decoration:none;font-family:'Montserrat',sans-serif;font-size:11px;font-weight:700;cursor:pointer;white-space:nowrap}.button.secondary{background:#f4f5f7;color:var(--brand-black);border:1px solid var(--border-color)}.button.danger{background:#fff0f0;color:var(--brand-red);border:1px solid #f3c7ca}.button.small{height:31px;padding:0 10px}.table-wrap{width:100%;overflow-x:hidden}table{width:100%;border-collapse:collapse;font-size:12px}th{padding:10px 11px;text-align:left;background:#f8f9fb;border-bottom:2px solid #e5e7eb;color:var(--brand-black);font-family:'Montserrat',sans-serif;font-size:10.5px;text-transform:uppercase}td{padding:10px 11px;border-bottom:1px solid #f0f2f4;vertical-align:top}tbody tr:hover{background:#fff9f9}.badge{display:inline-block;padding:4px 8px;border-radius:50px;font-size:10px;font-weight:700}.active,.correct{background:#e7f7ee;color:#15754e}.inactive,.incorrect{background:#fdebec;color:#b8333e}.neutral{background:#edf1f5;color:#657484}.muted,.hint{color:var(--text-muted);font-size:11px}.search{display:flex;gap:8px;flex-wrap:wrap;align-items:center}.search input,.control,textarea,select{border:1.5px solid var(--border-color);border-radius:8px;padding:0 11px;font-family:'Inter',sans-serif;outline:none;background:#fafbfc}.search input,.control,select{height:38px}.search input:focus,.control:focus,textarea:focus,select:focus{border-color:var(--brand-red);box-shadow:0 0 0 3px var(--brand-red-light);background:#fff}.form-grid{display:grid;grid-template-columns:1fr 1fr;gap:18px}.field.full{grid-column:1/-1}.field label{display:block;font-size:12px;font-weight:700;margin-bottom:6px}.field .control,.field textarea,.field select{width:100%}.field textarea{min-height:115px;padding:11px}.error{color:var(--error-color);font-size:11px;margin-top:4px}.pager{display:flex;gap:7px;margin-top:15px}.pager a,.pager span{padding:6px 10px;border:1px solid var(--border-color);border-radius:6px;color:var(--brand-black);font-size:11px;text-decoration:none}.pager .current{background:var(--brand-red);border-color:var(--brand-red);color:#fff}.image-preview{display:block;max-width:220px;max-height:130px;margin:7px 0;border:1px solid var(--border-color);border-radius:8px}
        table.dataTable.dtr-inline.collapsed>tbody>tr>td.dtr-control:before,table.dataTable.dtr-inline.collapsed>tbody>tr>th.dtr-control:before,table.dataTable.dtr-inline.collapsed>tbody>tr.parent>td.dtr-control:before,table.dataTable.dtr-inline.collapsed>tbody>tr.parent>th.dtr-control:before{color:var(--brand-red)!important;background:transparent!important;border:0!important;box-shadow:none!important}table.dataTable>tbody>tr.child ul.dtr-details{width:100%;display:block}table.dataTable>tbody>tr.child ul.dtr-details>li{display:flex;justify-content:space-between;align-items:flex-start;gap:12px;padding:8px 4px;border-bottom:1px solid #eef0f3;flex-wrap:wrap}table.dataTable>tbody>tr.child span.dtr-title{font-family:'Montserrat',sans-serif;font-size:11px;font-weight:700;color:var(--text-muted);min-width:110px}table.dataTable>tbody>tr.child span.dtr-data{flex:1;text-align:right;word-break:break-word}.dataTables_wrapper .dataTables_length,.dataTables_wrapper .dataTables_filter{margin-bottom:10px}.dataTables_wrapper .dataTables_info{font-size:11.5px;color:var(--text-muted);padding-top:12px}.dataTables_wrapper .dataTables_paginate{padding-top:8px}.dataTables_wrapper .dataTables_paginate .paginate_button{border-radius:6px!important;font-size:11.5px;padding:4px 10px!important}.dt-ssr-summary{margin-top:10px}.dataTables_wrapper+.dt-ssr-summary,.table-wrap:has(.dataTables_wrapper)+.dt-ssr-summary{display:none}.success-banner.visible{display:flex}
        @media(max-width:1200px){.cards{grid-template-columns:repeat(3,1fr)}}@media(max-width:900px){.admin-main{padding:14px 14px 24px}.cards,.cards.three-cards{grid-template-columns:repeat(2,1fr)}.admin-profile-meta{display:none}}@media(max-width:600px){.panel{padding:13px}.cards,.cards.three-cards{grid-template-columns:1fr}.form-grid{grid-template-columns:1fr}.field.full{grid-column:auto}.panel-head{align-items:flex-start;flex-direction:column}.search{width:100%}.search input,.search select{flex:1;min-width:140px}.admin-profile-logo{width:37px}}
    </style>
</head>
<body class="admin-body">
<div class="admin-layout">
    <div class="sidebar-backdrop" id="sidebarBackdrop"></div>
    <aside class="admin-sidebar" id="adminSidebar">
        <div class="sidebar-top">
            <div class="sidebar-brand"><img src="{{ asset('meyer/logo.png') }}" alt="Meyer Vitabiotics" class="logo-img"><span class="admin-badge">{{ auth()->user()->isAdmin() ? 'Admin Portal' : 'Sub Admin Portal' }}</span></div>
            <nav class="sidebar-nav">
                <a class="nav-item {{ request()->routeIs('admin.dashboard') ? 'active' : '' }}" href="{{ route('admin.dashboard') }}"><i class="fa-solid fa-chart-line"></i><span>Dashboard</span></a>
                <a class="nav-item {{ request()->routeIs('admin.doctors.*') ? 'active' : '' }}" href="{{ route('admin.doctors.index') }}"><i class="fa-solid fa-users"></i><span>Users &amp; Responses</span></a>
                @if(auth()->user()->isAdmin())
                    <a class="nav-item {{ request()->routeIs('admin.questions.*') ? 'active' : '' }}" href="{{ route('admin.questions.index') }}"><i class="fa-solid fa-clipboard-question"></i><span>Questions &amp; Answers</span></a>
                    <a class="nav-item {{ request()->routeIs('admin.settings.*') ? 'active' : '' }}" href="{{ route('admin.settings.edit') }}"><i class="fa-solid fa-gear"></i><span>Site Settings</span></a>
                @endif
            </nav>
        </div>
        <div class="sidebar-footer"><form method="POST" action="{{ route('admin.logout') }}">@csrf<button type="submit" class="btn-logout"><i class="fa-solid fa-right-from-bracket"></i><span>Logout</span></button></form></div>
    </aside>
    <div class="admin-main">
        <header class="admin-topbar">
            <div class="topbar-left"><button type="button" class="sidebar-toggle" id="sidebarToggle" aria-label="Toggle Menu"><i class="fa-solid fa-bars"></i></button><div><h1>@yield('page-title')</h1><p>@yield('page-subtitle', 'Meyer Vitabiotics administration portal')</p></div></div>
            <div class="topbar-actions"><div class="admin-profile"><div class="admin-profile-logo"><img src="{{ asset('meyer/logo.png') }}" alt="Meyer"></div><div class="admin-profile-meta"><strong>{{ auth()->user()->name }}</strong><span>{{ str_replace('_', ' ', auth()->user()->role) }}</span></div></div></div>
        </header>
        <main class="content">@if(session('success'))<div class="alert">{{ session('success') }}</div>@endif @yield('content')</main>
    </div>
</div>
<script src="https://code.jquery.com/jquery-3.7.1.min.js"></script>
<script src="https://cdn.datatables.net/1.13.8/js/jquery.dataTables.min.js"></script>
<script src="https://cdn.datatables.net/responsive/2.5.0/js/dataTables.responsive.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
<script>
const sidebar=document.getElementById('adminSidebar'),backdrop=document.getElementById('sidebarBackdrop'),toggle=document.getElementById('sidebarToggle');
if(toggle){toggle.addEventListener('click',()=>{sidebar.classList.toggle('open');backdrop.style.display=sidebar.classList.contains('open')?'block':'none'});backdrop.addEventListener('click',()=>{sidebar.classList.remove('open');backdrop.style.display='none'})}
document.addEventListener('submit',event=>{
    const form=event.target.closest('.delete-form');
    if(!form||form.dataset.confirmed==='true')return;
    event.preventDefault();
    Swal.fire({title:form.dataset.title||'Are you sure?',text:form.dataset.message||'This action cannot be undone.',icon:'warning',showCancelButton:true,confirmButtonText:'Yes, delete it',cancelButtonText:'Cancel',confirmButtonColor:'#c81e2b',cancelButtonColor:'#5a6270',reverseButtons:true}).then(result=>{if(result.isConfirmed){form.dataset.confirmed='true';form.submit()}});
});
@if(session('swal_success'))Swal.fire({title:'Deleted!',text:@json(session('swal_success')),icon:'success',confirmButtonColor:'#c81e2b'});@endif
</script>
@stack('scripts')
</body>
</html>
