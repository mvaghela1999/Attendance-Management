@extends('layouts.app')

@section('title', 'Notification')

@section('content')
<main class="flex-1 p-6 overflow-y-auto">
    <div class="bg-white shadow-lg rounded-xl w-full p-6 md:p-8">
       @livewire('notification')
    </div>
</main>
@endsection
