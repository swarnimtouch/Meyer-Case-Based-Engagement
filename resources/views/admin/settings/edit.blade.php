@extends('layouts.admin')
@section('title', 'Site Settings')
@section('page-title', 'Site Settings')

@section('content')
    <form class="panel" method="POST" action="{{ route('admin.settings.update') }}" enctype="multipart/form-data">
        @csrf @method('PUT')
        <div class="panel-head"><div><h2>Brand settings</h2><div class="hint">Changes apply to doctor registration, login and both portals.</div></div></div>
        <div class="form-grid">
            <div class="field full"><label for="project_title">Project title</label><input class="control" id="project_title" name="project_title" value="{{ old('project_title', $projectTitle) }}" required>@error('project_title')<div class="error">{{ $message }}</div>@enderror</div>
            <div class="field"><label for="favicon">Favicon</label><img class="image-preview" src="{{ $favicon ? asset('storage/'.$favicon) : asset('meyer/favicon.png') }}" alt="Current favicon"><input class="control" id="favicon" name="favicon" type="file" accept=".ico,.png,.jpg,.jpeg,.webp"><div class="hint">ICO, PNG, JPG or WebP. Maximum 2 MB.</div>@error('favicon')<div class="error">{{ $message }}</div>@enderror</div>
            <div class="field"><label for="login_image">Login image</label>@if($loginImage)<img class="image-preview" src="{{ asset('storage/'.$loginImage) }}" alt="Current login image">@endif<input class="control" id="login_image" name="login_image" type="file" accept=".png,.jpg,.jpeg,.webp"><div class="hint">PNG, JPG or WebP. Maximum 4 MB.</div>@error('login_image')<div class="error">{{ $message }}</div>@enderror</div>
        </div>
        <div style="text-align:right;margin-top:25px"><button class="button" type="submit">Save Settings</button></div>
    </form>
@endsection
