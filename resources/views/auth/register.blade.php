@extends('layouts.app')

@section('title', 'Register - DASAR SALUYU')

@section('content')
<style>
    .modal-card {
        background: white;
        border-radius: 18px;
        padding: 45px 50px;
        box-shadow: 0 18px 40px rgba(0,0,0,0.12);
        max-width: 450px;
        margin: 70px auto;
    }
    .input-style {
        width: 100%;
        padding: 12px 15px;
        border: 1px solid #d4d4d4;
        border-radius: 8px;
        outline: none;
        transition: .2s;
    }
    .input-style:focus {
        border-color: #b38750;
        box-shadow: 0 0 0 2px rgba(179,135,80,0.2);
    }
    .btn-main {
        background: #b38750;
        color: white;
        font-weight: 600;
        border-radius: 8px;
        width: 100%;
        border: none;
        padding: 12px;
        cursor: pointer;
        transition: .25s;
    }
    .btn-main:hover {
        background: #9c7345;
    }
</style>

<div class="modal-card">
    <h2 class="text-center text-2xl font-bold mb-6" style="color:#6b4e31;">Sign Up</h2>

    <form method="POST" action="{{ route('register') }}">
        @csrf

        {{-- Nama --}}
        <label for="name" class="font-semibold text-gray-700">Nama</label>
        <input type="text" id="name" name="name" class="input-style mt-1" value="{{ old('name') }}" required>

        {{-- Nomor Telepon --}}
        <label for="phone" class="font-semibold text-gray-700 mt-4 block">Nomor Telepon</label>
        <input type="text" id="phone" name="phone" class="input-style mt-1" value="{{ old('phone') }}" required>

        {{-- Alamat --}}
        <label for="address" class="font-semibold text-gray-700 mt-4 block">Alamat</label>
        <textarea id="address" name="address" class="input-style mt-1" rows="2" required>{{ old('address') }}</textarea>

        {{-- Email --}}
        <label for="email" class="font-semibold text-gray-700 mt-4 block">Email</label>
        <input type="email" id="email" name="email" class="input-style mt-1" value="{{ old('email') }}" required>

        {{-- Password --}}
        <label for="password" class="font-semibold text-gray-700 mt-4 block">Password</label>
        <input type="password" id="password" name="password" class="input-style mt-1" required>

        <button type="submit" class="btn-main mt-6">Register</button>

        <p class="mt-5 text-center text-sm">
            Already have an account?
            <a href="{{ route('login') }}" style="color:#6b4e31; font-weight:600;">Login here!</a>
        </p>
    </form>
</div>
@endsection
