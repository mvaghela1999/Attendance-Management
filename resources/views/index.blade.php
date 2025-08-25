@extends('layouts.app')

@section('title', 'Dashboard')

@section('content')
    <main class="flex-1 p-6 overflow-y-auto">
        <div
            class="bg-gradient-to-r from-blue-500 to-purple-600 text-white p-6 rounded-xl shadow-lg flex justify-between items-center mb-6">
            <div>
                <h1 class="text-3xl font-bold mb-2">Hello {{ Auth::user()->name }}</h1>
                <p class="text-blue-100">We are on a mission to help developers like you build successful projects for FREE.
                </p>
            </div>
            <form method="POST" action="{{ route('logout') }}">
                @csrf
                <button
                    class="bg-white text-blue-600 px-6 py-2 rounded-full font-semibold shadow-md hover:bg-gray-100 transition-colors">
                    Log Out
                </button>
            </form>

        </div>

        <div class="grid grid-cols-1 md:grid-cols-3 gap-6 mb-6">


            @if(isset($cards))
                @foreach($cards as $card)
                    <div class="bg-white p-6 rounded-xl shadow-md flex items-center justify-between">
                        <div>
                            <p class="text-gray-500 text-sm">{{ $card['label'] }}</p>
                            <h2 class="text-2xl font-bold text-gray-800">{{ $card['value'] }}</h2>
                            <p class="text-green-500 text-xs">{{ $card['growth'] }}</p>
                        </div>
                        <div class="w-16 h-16 rounded-full bg-blue-100 flex items-center justify-center text-blue-600">
                            <i class="fas {{ $card['icon'] }} text-4xl"></i>
                        </div>
                    </div>
                @endforeach
            @endif

        </div>
    </main>
@endsection