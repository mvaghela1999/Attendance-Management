@extends('layouts.app')

@section('title', 'Workdetail')

@section('content')
<main class="flex-1 p-6 overflow-y-auto">
    <div class="content-section p-6 bg-white rounded-xl shadow-md"> 
       @livewire('workdetail')
    </div>
    @livewire('work-detail-modal')

</main>
@endsection
