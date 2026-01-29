@extends('layouts.app')

@section('title', 'Dashboard - E-Commerce Store')

@section('breadcrumb')
    <li class="breadcrumb-item"><a href="/">Home</a></li>
    <li class="breadcrumb-item active">Dashboard</li>
@endsection

@section('content')
    <div class="card">
        <div class="card-body">
            <h2>Welcome, {{ Auth::user()->name }}</h2>
            <p>You're logged in to your dashboard</p>

            <hr>

            <a href="/" class="btn btn-primary">Continue Shopping</a>
        </div>
    </div>
@endsection
