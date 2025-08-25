@extends('layouts.app')

@section('title', 'Login')

@section('content')
<div class="min-h-screen flex items-center justify-center bg-gray-100 px-4 py-8">
    <div class="flex flex-col lg:flex-row bg-white rounded-3xl shadow-lg overflow-hidden max-w-4xl w-full">

        <div class="left-panel-bg p-8 flex-1 flex items-center justify-center relative overflow-hidden rounded-l-3xl">
            <img src="https://rb.gy/kce9b0" alt="3D Illustration" class="w-full h-full object-cover rounded-lg">
        </div>

        <div class="flex-1 p-8 md:p-12 lg:p-16 flex flex-col justify-center">
            <h2 class="text-3xl font-bold text-gray-800 mb-2">Hello Admin!</h2>
            <p class="text-gray-500 mb-8">Welcome back, you've been missed!</p>

            <form action="{{ route('userlogin') }}" method="POST" class="space-y-6">
                @csrf

                <div>
                    <label for="email" class="sr-only">Email</label>
                    <input type="email" id="email" name="email" placeholder="Enter email"
                        value="{{ old('email') }}"
                        class="w-full px-5 py-3 border border-gray-300 rounded-xl focus:outline-none focus:ring-2 focus:ring-purple-500 transition duration-200 ease-in-out">
                    @error('email')
                        <div class="text-red-600 text-sm mt-1">{{ $message }}</div>
                    @enderror
                </div>

                <div class="relative">
                    <label for="password" class="sr-only">Password</label>
                    <input type="password" name="password" id="password" placeholder="Password"
                        class="w-full px-5 py-3 border border-gray-300 rounded-xl focus:outline-none focus:ring-2 focus:ring-purple-500 transition duration-200 ease-in-out pr-10">
                    <span class="absolute inset-y-0 right-0 pr-3 flex items-center text-gray-400">
                        <svg class="h-5 w-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"
                            xmlns="http://www.w3.org/2000/svg">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                d="M15 12a3 3 0 11-6 0 3 3 0 016 0z" />
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z" />
                        </svg>
                    </span>
                    @error('password')
                        <div class="text-red-600 text-sm mt-1">{{ $message }}</div>
                    @enderror
                </div>

                <div class="text-right">
                    <a href="#" class="text-sm text-purple-600 hover:underline font-medium">Forgot Password?</a>
                </div>

                <button type="submit"
                    class="w-full bg-red-500 text-white py-3 rounded-xl font-semibold text-lg hover:bg-red-600 transition duration-200 ease-in-out shadow-md">
                    Sign In
                </button>
            </form>

            <div class="text-center text-gray-500 mt-8 mb-6">Or continue with</div>

            <div class="flex justify-center space-x-6">
                <a href="#" class="flex items-center justify-center w-14 h-14 bg-gray-100 rounded-full hover:bg-gray-200 transition duration-200 ease-in-out shadow-sm">
                    <img src="https://img.icons8.com/color/48/000000/google-logo.png" alt="Google" class="w-8 h-8">
                </a>
                <a href="#" class="flex items-center justify-center w-14 h-14 bg-gray-100 rounded-full hover:bg-gray-200 transition duration-200 ease-in-out shadow-sm">
                    <img src="https://img.icons8.com/ios-filled/50/000000/mac-os.png" alt="Apple" class="w-8 h-8">
                </a>
                <a href="#" class="flex items-center justify-center w-14 h-14 bg-gray-100 rounded-full hover:bg-gray-200 transition duration-200 ease-in-out shadow-sm">
                    <img src="https://img.icons8.com/color/48/000000/facebook-new.png" alt="Facebook" class="w-8 h-8">
                </a>
            </div>
        </div>
    </div>
</div>
@endsection
