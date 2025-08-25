@extends('layouts.app')

@section('title', 'Dashboard')

@section('content')
    

    <main class="flex-1 p-6 overflow-y-auto">
        <div class="mb-6">
           @livewire('report')
        </div>
    </main>
@endsection
