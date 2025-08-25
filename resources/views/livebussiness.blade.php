@extends('layouts.app')

@section('title', 'Business Report')

@section('content')
    <main class="flex-1 p-6 overflow-y-auto">
        <div class="content-section bg-white rounded-xl shadow-md">

            @livewire('live-bussines')

        </div>
    </main>
@endsection