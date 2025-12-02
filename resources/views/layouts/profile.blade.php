@extends('layouts.app')

@section('title', 'My Profile')

@section('content')
<div class="flex justify-center mt-20">
    <div class="bg-white shadow-xl rounded-2xl p-8 w-[450px]" style="border:2px solid #e7dccb;">
        
        <h2 class="text-center text-2xl font-bold mb-6" style="color:#705c50;">
            My Profile
        </h2>

        {{-- Tampilkan Foto Profil --}}
        @if(auth()->user()->profile_photo)
            <div class="flex justify-center mb-4">
                <img src="{{ asset('storage/profile/' . auth()->user()->profile_photo) }}"
                     class="w-28 h-28 rounded-full object-cover border-4"
                     style="border-color:#c8b59d;">
            </div>
        @endif

        {{-- Form Update Profile --}}
        <form method="POST" action="{{ route('profile.update') }}" enctype="multipart/form-data">
            @csrf
            @method('PUT')

            <label class="block mb-1">Profile Photo</label>
            <input class="w-full rounded-md p-2 mb-4" type="file" name="profile_photo">

            <label class="block mb-1">Name</label>
            <input class="w-full rounded-md p-2 mb-3" type="text" name="name" value="{{ auth()->user()->name }}">

            <label class="block mb-1">Phone</label>
            <input class="w-full rounded-md p-2 mb-3" type="text" name="phone" value="{{ auth()->user()->phone }}">

            <label class="block mb-1">Address</label>
            <textarea class="w-full rounded-md p-2 mb-3" name="address">{{ auth()->user()->address }}</textarea>

            <label class="block mb-1">Email</label>
            <input class="w-full rounded-md p-2 mb-3 bg-gray-200 cursor-not-allowed"
                   type="email"
                   value="{{ auth()->user()->email }}"
                   disabled>

            <button type="submit" class="w-full py-2 rounded-md font-semibold text-white mt-2"
                    style="background:#a98664;">
                Save Changes
            </button>
        </form>

        {{-- Tombol Delete Account --}}
        <form action="{{ route('profile.delete') }}" method="POST"
              onsubmit="return confirm('Yakin ingin menghapus akun? Semua data akan hilang permanen!');">
            @csrf
            @method('DELETE')
            <button class="w-full mt-6 py-3 text-white font-semibold rounded-lg"
                    style="background:#b31919;">
                Delete My Account
            </button>
        </form>

    </div>
</div>
@endsection