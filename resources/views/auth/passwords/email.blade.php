@extends('layouts.guest')

@section('title', 'Forgot Password')

@section('content')
<div class="auth-card p-8 md:p-10">
    <!-- Logo -->
    <div class="text-center mb-8">
        <div class="w-12 h-12 bg-gradient-to-r from-amber-500 to-orange-600 rounded-xl flex items-center justify-center mx-auto mb-4">
            <i class="fas fa-key text-white text-xl"></i>
        </div>
        <h2 class="text-2xl font-bold text-gray-800">Forgot Password?</h2>
        <p class="text-gray-500 text-sm mt-1">Enter your email to reset password</p>
    </div>
    
    <!-- Session Status -->
    @if (session('status'))
        <div class="mb-4 p-3 bg-green-50 border border-green-200 rounded-xl text-green-700 text-sm text-center">
            <i class="fas fa-check-circle mr-2"></i>{{ session('status') }}
        </div>
    @endif
    
    <!-- Form -->
    <form method="POST" action="{{ route('password.email') }}">
        @csrf
        
        <!-- Email -->
        <div class="mb-6">
            <label class="block text-sm font-medium text-gray-700 mb-2">Email Address *</label>
            <input type="email" name="email" value="{{ old('email') }}" required autofocus
                class="auth-input w-full px-4 py-3 rounded-xl bg-gray-50 @error('email') border-red-400 @enderror"
                placeholder="you@example.com">
            @error('email')
                <p class="text-red-500 text-xs mt-1">{{ $message }}</p>
            @enderror
        </div>
        
        <!-- Send Button -->
        <button type="submit" class="auth-btn w-full text-white font-semibold py-3 rounded-xl transition duration-200 flex items-center justify-center gap-2">
            <i class="fas fa-paper-plane"></i>
            <span>Send Reset Link</span>
        </button>
    </form>
    
    <!-- Back to Login -->
    <div class="text-center mt-6">
        <p class="text-sm text-gray-600">
            <a href="{{ route('login') }}" class="text-amber-600 hover:text-amber-700 font-medium inline-flex items-center gap-1">
                <i class="fas fa-arrow-left text-xs"></i>
                Back to Sign In
            </a>
        </p>
    </div>
</div>
@endsection