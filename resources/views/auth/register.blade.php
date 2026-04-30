@extends('layouts.app')

@section('content')
<div class="relative min-h-[calc(100vh-72px)] overflow-hidden">
    <!-- Background Image Layer -->
    <div class="absolute inset-0 z-0">
        <img src="{{ asset('images/log/regis/backround log_regis.png') }}" class="w-full h-full object-cover" alt="Background">
        <div class="absolute inset-0 bg-white/5"></div>
    </div>
</div>
@endsection
