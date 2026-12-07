@extends('layouts.app')

@section('content')
<div class="container mt-4">
    <h4>{{ $pageTitle }}</h4>
    <hr>
    <div class="py-3 px-4 bg-light rounded-3 border">
        <div class="d-flex align-items-center mb-3">
            <div class="bi-person-circle me-3 fs-1"></div>
            <h4 class="mb-0">{{ Auth::user()->name }}</h4>
        </div>
        <div class="mb-2">
            <small class="text-muted">Email</small>
            <div class="fs-5">{{ Auth::user()->email }}</div>
        </div>
    </div>
</div>
@endsection
