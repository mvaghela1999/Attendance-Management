@extends('layouts.app')

@section('title', 'Dashboard')

@section('content')
    <main class="flex-1 p-6 overflow-y-auto">
        <div id="attendance-content" class="content-section bg-white rounded-xl shadow-md active">
            @livewire('setting-page')
        </div>
    </main>
@endsection