@extends('layouts.admin')
@section('title', 'Dashboard')
@section('page-title', 'Dashboard')
@section('page-subtitle', 'Assessment overview')

@section('content')
    <section class="cards two-cards">
        <div class="stat"><div class="stat-icon-app green"><i class="fa-solid fa-user-check"></i></div><div class="stat-info-app"><span>Active Doctors</span><strong>{{ $activeDoctorCount }}</strong></div></div>
        <div class="stat"><div class="stat-icon-app dark"><i class="fa-solid fa-comments"></i></div><div class="stat-info-app"><span>Total Responses</span><strong>{{ $totalResponseUsersCount }}</strong></div></div>
    </section>
@endsection
