@extends('layouts.guest')

@section('title', 'Reset Password')

@section('content')
<div class="auth-card p-8 md:p-10">
    <!-- Logo -->
    <div class="text-center mb-8">
        <div class="w-12 h-12 bg-gradient-to-r from-green-500 to-emerald-600 rounded-xl flex items-center justify-center mx-auto mb-4">
            <i class="fas fa-lock-open text-white text-xl"></i>
        </div>
        <h2 class="text-2xl font-bold text-gray-800">Reset Password</h2>
        <p class="text-gray-500 text-sm mt-1">Create a new password</p>
    </div>
    
    <!-- Form -->
    <form method="POST" action="{{ route('password.update') }}">
        @csrf
        <input type="hidden" name="token" value="{{ $token }}">
        
        <!-- Email -->
        <div class="mb-4">
            <label class="block text-sm font-medium text-gray-700 mb-2">Email Address *</label>
            <input type="email" name="email" value="{{ old('email', $email ?? '') }}" required autofocus
                class="auth-input w-full px-4 py-3 rounded-xl bg-gray-50 @error('email') border-red-400 @enderror"
                placeholder="you@example.com">
            @error('email')
                <p class="text-red-500 text-xs mt-1">{{ $message }}</p>
            @enderror
        </div>
        
        <!-- Password -->
        <div class="mb-4">
            <label class="block text-sm font-medium text-gray-700 mb-2">New Password *</label>
            <input type="password" name="password" required
                class="auth-input w-full px-4 py-3 rounded-xl bg-gray-50 @error('password') border-red-400 @enderror"
                placeholder="••••••••">
            @error('password')
                <p class="text-red-500 text-xs mt-1">{{ $message }}</p>
            @enderror
        </div>
        
        <!-- Confirm Password -->
        <div class="mb-6">
            <label class="block text-sm font-medium text-gray-700 mb-2">Confirm Password *</label>
            <input type="password" name="password_confirmation" required
                class="auth-input w-full px-4 py-3 rounded-xl bg-gray-50"
                placeholder="••••••••">
        </div>
        
        <!-- Reset Button -->
        <button type="submit" class="auth-btn w-full text-white font-semibold py-3 rounded-xl transition duration-200 flex items-center justify-center gap-2">
            <i class="fas fa-save"></i>
            <span>Reset Password</span>
        </button>
    </form>
    
    <!-- Back to Login -->
    <div class="text-center mt-6">
        <p class="text-sm text-gray-600">
            <a href="{{ route('login') }}" class="text-emerald-600 hover:text-emerald-700 font-medium inline-flex items-center gap-1">
                <i class="fas fa-arrow-left text-xs"></i>
                Back to Sign In
            </a>
        </p>
    </div>
</div>
@endsection