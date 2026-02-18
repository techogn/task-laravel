@extends('layouts.app')

@section('content')
<div class="card p-4">
    <h2>Dashboard</h2>
    <p>Welcome, {{ auth()->user()->name }}</p>

    @if(auth()->user()->isSuperAdmin())
        <div class="alert alert-primary">You are Super Admin. Manage system and users.</div>
    @elseif(auth()->user()->isAdmin())
        <div class="alert alert-success">You are Admin. Manage employees and tasks.</div>
    @elseif(auth()->user()->isEmployee())
        <div class="alert alert-warning">You are Employee. See your assigned tasks.</div>
    @endif
</div>
@endsection