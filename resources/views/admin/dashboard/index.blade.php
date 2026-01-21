@extends('admin.layouts.app')

@section('content')

<div class="bg-white rounded-2xl shadow p-8">

    <h1 class="text-3xl font-black mb-4">
        Dashboard
    </h1>

    <p class="text-gray-600 text-lg">
        Selamat datang,
        <span class="font-bold text-maroon-950">
            {{ auth()->guard('admin')->user()->name }}
        </span>
    </p>

</div>

@endsection
