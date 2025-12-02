@extends('layouts.app')

@section('title', 'Profile')

@section('content')
<div class="container mx-auto p-6">
    <h1 class="text-2xl font-bold mb-4">Profile</h1>
    <p><strong>Name:</strong> {{ Auth::user()->name }}</p>
    <p><strong>Email:</strong> {{ Auth::user()->email }}</p>
    <p><strong>Role:</strong> {{ Auth::user()->role }}</p>
    <p><strong>Phone:</strong> {{ Auth::user()->phone ?? '-' }}</p>
</div>
@endsection
