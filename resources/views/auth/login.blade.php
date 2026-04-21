@extends('layouts.guest')

@section('title', 'Login')

@section('content')
<div class="auth-card p-8 md:p-10">
    <!-- Logo -->
    <div class="text-center mb-8">
        <div class="w-12 h-12 bg-gradient-to-r from-blue-600 to-indigo-600 rounded-xl flex items-center justify-center mx-auto mb-4">
            <i class="fas fa-database text-white text-xl"></i>
        </div>
        <h2 class="text-2xl font-bold text-gray-800">Hello! Welcome!</h2>
        <p class="text-gray-500 text-sm mt-1">Please login to admin Odoo Integration</p>
    </div>
    
    <!-- Form -->
    <form method="POST" action="{{ route('login') }}">
        @csrf
        
        <!-- Email -->
        <div class="mb-5">
            <label class="block text-sm font-medium text-gray-700 mb-2">Email / Username *</label>
            <input type="email" name="email" value="{{ old('email') }}" required autofocus
                class="auth-input w-full px-4 py-3 rounded-xl bg-gray-50 @error('email') border-red-400 @enderror"
                placeholder="Admin@gmail.com">
            @error('email')
                <p class="text-red-500 text-xs mt-1">{{ $message }}</p>
            @enderror
        </div>
        
        <!-- Password -->
        <div class="mb-5">
            <label class="block text-sm font-medium text-gray-700 mb-2">Password *</label>
            <input type="password" name="password" required
                class="auth-input w-full px-4 py-3 rounded-xl bg-gray-50 @error('password') border-red-400 @enderror"
                placeholder="••••••••">
            @error('password')
                <p class="text-red-500 text-xs mt-1">{{ $message }}</p>
            @enderror
        </div>
        
        <!-- Remember Me & Forgot Password -->
        <div class="flex items-center justify-between mb-6">
            <label class="flex items-center cursor-pointer">
                <input type="checkbox" name="remember" class="w-4 h-4 text-blue-600 border-gray-300 rounded focus:ring-blue-500">
                <span class="ml-2 text-sm text-gray-600">Remember me</span>
            </label>
            @if (Route::has('password.request'))
                <a href="{{ route('password.request') }}" class="text-sm text-blue-600 hover:text-blue-700 font-medium">
                    Forgot password?
                </a>
            @endif
        </div>
        
        <!-- Login Button -->
        <button type="submit" class="auth-btn w-full text-white font-semibold py-3 rounded-xl transition duration-200 flex items-center justify-center gap-2">
            <i class="fas fa-sign-in-alt"></i>
            <span>Login</span>
        </button>
    </form>
    
    <!-- Register Link -->
    @if (Route::has('register'))
    <div class="text-center mt-6">
        <p class="text-sm text-gray-600">
            Don't have an account?
            <a href="{{ route('register') }}" class="text-blue-600 hover:text-blue-700 font-medium ml-1">
                Sign up
            </a>
        </p>
    </div>
    @endif
</div>

@endsection