<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0, maximum-scale=1.0, user-scalable=no">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>Doctor Registration | {{ $projectTitle }}</title>
    @if($favicon)<link rel="icon" href="{{ asset('storage/'.$favicon) }}">@endif
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600&family=Montserrat:ital,wght@0,700;0,800;1,800&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/css/select2.min.css">
    <link rel="stylesheet" href="{{ asset('meyer/style.css') }}">
    <link rel="preload" as="image" href="{{ asset('meyer/desktop_bg.png') }}" media="(min-width: 769px)">
    <link rel="preload" as="image" href="{{ asset('meyer/mobile_bg.png') }}" media="(max-width: 768px)">
    <style>.server-error{font-size:clamp(9.5px,1.2dvh,10.5px);font-weight:500;color:var(--error-color);line-height:1}.form-control.has-server-error{border-color:var(--error-color);background:#fff8f8}.select2-container{width:100%!important}.select2-container .select2-selection--single{height:clamp(34px,4.4dvh,40px);border:1.5px solid var(--border-color);border-radius:8px;background:#fafbfc}.select2-container .select2-selection--single .select2-selection__rendered{height:100%;padding-left:34px;padding-right:30px;line-height:clamp(31px,4.2dvh,37px);font-size:clamp(12px,1.55dvh,13.5px);color:var(--brand-black)}.select2-container .select2-selection--single .select2-selection__arrow{height:100%;right:7px}.select2-container--default.select2-container--open .select2-selection--single{border-color:var(--brand-red);box-shadow:0 0 0 3px var(--brand-red-light)}.select2-container--default.select2-container--focus .select2-selection--single{border-color:var(--border-color);box-shadow:none}.form-control.error+.select2-container .select2-selection--single,.form-control.has-server-error+.select2-container .select2-selection--single{border-color:var(--error-color)!important;background:#fff8f8}.form-control.valid+.select2-container .select2-selection--single{border-color:#22c55e!important;box-shadow:none!important}.select2-dropdown{border-color:var(--brand-red);font-size:13px}.select2-results__option--highlighted.select2-results__option--selectable{background:var(--brand-red)!important}.select2-container--disabled .select2-selection--single{background:#f1f3f6}.input-wrapper .select2-container+ .field-icon{z-index:2}@media(max-height:760px) and (min-width:769px){.select2-container .select2-selection--single{height:39px}.select2-container .select2-selection--single .select2-selection__rendered{line-height:36px;font-size:14px}}@media(min-width:769px){.server-error{font-size:12px}.select2-container .select2-selection--single{height:41px}.select2-container .select2-selection--single .select2-selection__rendered{line-height:38px;font-size:14.5px}.select2-dropdown{font-size:14.5px}}@media(min-width:1600px) and (min-height:900px){.select2-container .select2-selection--single{height:46px}.select2-container .select2-selection--single .select2-selection__rendered{line-height:43px;font-size:15.5px}.select2-dropdown{font-size:15.5px}}</style>
</head>
<body class="auth-bg-page">
<div class="page-wrapper">
    <main class="register-card register-form-card">
        <header class="form-header">
            @include('doctor.partials.top-logos')
            <div class="header-title-group"><h1>Doctor Registration</h1><p>Complete your clinical profile below</p></div>
        </header>
        <form id="doctorRegisterForm" action="{{ route('doctors.store') }}" method="POST" novalidate>
            @csrf
            <div class="form-list">
                <div class="form-group">
                    <label for="name">Doctor Name <span class="req">*</span></label>
                    <div class="input-wrapper"><input class="form-control @error('name') has-server-error @enderror" id="name" name="name" type="text" value="{{ old('name') }}" placeholder="Dr. Full Name" maxlength="100" autocomplete="name" autofocus><i class="fa-solid fa-user-doctor field-icon"></i></div>
                    <div class="error-slot">@error('name')<span class="server-error">{{ $message }}</span>@enderror</div>
                </div>
                <div class="form-group">
                    <label for="degree">Specialty / Degree <span class="req">*</span></label>
                    <div class="input-wrapper"><input class="form-control @error('degree') has-server-error @enderror" id="degree" name="degree" type="text" value="{{ old('degree') }}" placeholder="e.g. Cardiology, MBBS, MD" maxlength="100"><i class="fa-solid fa-graduation-cap field-icon"></i></div>
                    <div class="error-slot">@error('degree')<span class="server-error">{{ $message }}</span>@enderror</div>
                </div>
                <div class="form-group">
                    <label for="mobile_number">Mobile Number <span class="req">*</span></label>
                    <div class="input-wrapper"><input class="form-control @error('mobile_number') has-server-error @enderror" id="mobile_number" name="mobile_number" type="tel" value="{{ old('mobile_number') }}" placeholder="10-digit mobile number" maxlength="10" pattern="\d{10}" inputmode="numeric" autocomplete="tel"><i class="fa-solid fa-phone field-icon"></i></div>
                    <div class="error-slot">@error('mobile_number')<span class="server-error">{{ $message }}</span>@enderror</div>
                </div>
                <div class="form-group">
                    <label for="email">Doctor Email ID <span class="req">*</span></label>
                    <div class="input-wrapper"><input class="form-control @error('email') has-server-error @enderror" id="email" name="email" type="email" value="{{ old('email') }}" placeholder="doctor@hospital.com" maxlength="255" autocomplete="email"><i class="fa-solid fa-envelope field-icon"></i></div>
                    <div class="error-slot">@error('email')<span class="server-error">{{ $message }}</span>@enderror</div>
                </div>
                <div class="form-group">
                    <label for="state">State <span class="req">*</span></label>
                    <div class="input-wrapper"><select class="form-control @error('state') has-server-error @enderror" id="state" name="state" autocomplete="address-level1"><option value="">Select State</option>@foreach($states as $state)<option value="{{ $state }}" @selected(old('state') === $state)>{{ $state }}</option>@endforeach</select><i class="fa-solid fa-map-location-dot field-icon"></i></div>
                    <div class="error-slot">@error('state')<span class="server-error">{{ $message }}</span>@enderror</div>
                </div>
                <div class="form-group">
                    <label for="city">City <span class="req">*</span></label>
                    <div class="input-wrapper"><input class="form-control @error('city') has-server-error @enderror" id="city" name="city" type="text" value="{{ old('city') }}" placeholder="Enter city" maxlength="100" autocomplete="address-level2"><i class="fa-solid fa-city field-icon"></i></div>
                    <div class="error-slot">@error('city')<span class="server-error">{{ $message }}</span>@enderror</div>
                </div>
            </div>
            <div class="form-footer">
                <button type="submit" class="btn-submit"><span>Start Case-Based Assessment</span><i class="fa-solid fa-arrow-right"></i></button>
                <div class="auth-switch">Already registered? <a href="{{ route('doctor.login') }}">Login Here</a></div>
                <div class="footer-note"><i class="fa-solid fa-lock"></i> Your information is encrypted and strictly confidential.</div>
                @include('doctor.partials.bottom-logo')
            </div>
        </form>
    </main>
</div>
<script src="https://code.jquery.com/jquery-3.7.1.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/js/select2.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/jquery-validation@1.21.0/dist/jquery.validate.min.js"></script>
<script>
$(function(){
    const $state=$('#state'),$mobile=$('#mobile_number');
    $state.select2({placeholder:'Select State',allowClear:true});
    $state.on('change select2:select select2:clear',function(){
        $(this).closest('.form-group').find('.server-error').remove();
        if($('#doctorRegisterForm').data('validator')){$state.valid()}
    });
    $mobile.on('keypress',function(e){
        if(e.key&&e.key.length===1&&!/\d/.test(e.key)){e.preventDefault()}
    }).on('input',function(){
        const digits=this.value.replace(/\D/g,'').slice(0,10);
        if(this.value!==digits){this.value=digits}
    });
    $.validator.addMethod('personName',function(value,element){return this.optional(element)||/^[\p{L}\s.'-]+$/u.test(value)},'Please use letters, spaces, apostrophes, dots, or hyphens only.');
    $.validator.addMethod('indianMobile',function(value,element){return this.optional(element)||/^[6-9]\d{9}$/.test(value)},'Please enter a valid 10-digit Indian mobile number.');
    $('#doctorRegisterForm').validate({ignore:':hidden:not(.select2-hidden-accessible)',rules:{name:{required:true,minlength:3,maxlength:100,personName:true},degree:{required:true,minlength:2,maxlength:100},mobile_number:{required:true,indianMobile:true},email:{required:true,email:true,maxlength:255},state:{required:true},city:{required:true,minlength:2,maxlength:100,personName:true}},messages:{name:{required:'Please enter the doctor name.'},degree:{required:'Please enter the specialty.'},mobile_number:{required:'Please enter the mobile number.'},email:{required:'Please enter the doctor email ID.',email:'Please enter a valid email address.'},state:{required:'Please select a state.'},city:{required:'Please enter the city.'}},errorPlacement:function(error,element){element.closest('.form-group').find('.server-error').remove();element.closest('.form-group').find('.error-slot').html(error)},highlight:function(element){$(element).addClass('error').removeClass('valid');$(element).next('.select2').find('.select2-selection').css('border-color','var(--error-color)')},unhighlight:function(element){$(element).removeClass('error has-server-error').addClass('valid');$(element).next('.select2').find('.select2-selection').css('border-color','')},submitHandler:function(form){$mobile.val($mobile.val().replace(/\D/g,'').slice(0,10));form.submit()}});
});
</script>
</body>
</html>
