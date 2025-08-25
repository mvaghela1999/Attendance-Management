@extends('layouts.app')

@section('title', 'Business Report')

@section('content')
    <main class="flex-1 p-6 overflow-y-auto">
        <div class="content-section p-6 bg-white rounded-xl shadow-md">
            
            @livewire('business')

        </div>
        <livewire:business-pop-modal>
    </main>
@endsection
