@extends('layouts.app')

@section('title', 'Employes')

@section('content')

    <main class="flex-1 p-6 overflow-y-auto">
        <div id="employees-content" class="content-section p-6 bg-white rounded-xl shadow-md active">
            <livewire:employee />
        </div>
    </main>
@endsection