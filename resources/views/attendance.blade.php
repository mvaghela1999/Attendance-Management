@extends('layouts.app')

@section('title', 'Attendance')

@section('content')
    <main class="flex-1 p-6 overflow-y-auto">
        <div id="attendance-content" class="content-section p-6 bg-white rounded-xl shadow-md active">
           
            <livewire:attendance/>
        </div>
        <livewire:attendance-pop-modal />
    </main>
@endsection