@extends('layouts.app')

@section('content')

<!-- TOP INFO -->
<div class="bg-white p-6 rounded-xl shadow mb-6">

    <div class="flex items-center gap-3 mb-3">
        <i class="fa-solid fa-circle-user text-blue-500 text-3xl"></i>

        <div>
            <p class="text-gray-500 text-sm">Welcome</p>
            <h2 class="text-xl font-bold">{{ Auth::user()->name }}</h2>
        </div>
    </div>

    <p class="text-gray-500 text-sm">
        Role: {{ Auth::user()->role }}
    </p>

</div>

<!-- QUICK INFO -->
<div class="grid grid-cols-3 gap-4 mb-6">

    <div class="bg-white p-5 rounded-xl shadow">
        <i class="fa-solid fa-shield-halved text-green-500 text-2xl"></i>
        <p class="text-sm text-gray-500">Account Status</p>
        <h2 class="font-bold text-green-600">Active</h2>
    </div>

    <div class="bg-white p-5 rounded-xl shadow">
        <i class="fa-solid fa-bolt text-yellow-500 text-2xl"></i>
        <p class="text-sm text-gray-500">Access Level</p>
        <h2 class="font-bold">Member</h2>
    </div>

    <div class="bg-white p-5 rounded-xl shadow">
        <i class="fa-solid fa-clock text-purple-500 text-2xl"></i>
        <p class="text-sm text-gray-500">Last Login</p>
        <h2 class="font-bold">Today</h2>
    </div>

</div>

<!-- ADD ACTIVITY -->
<div class="bg-white p-6 rounded-xl shadow mb-6">

    <h2 class="font-bold mb-4">
        <i class="fa-solid fa-plus text-blue-500"></i> Add Activity
    </h2>

    <form method="POST" action="/member/activity" class="space-y-3">
        @csrf

        <input type="text" name="type"
        class="w-full border p-2 rounded"
        placeholder="Type">

        <input type="text" name="description"
        class="w-full border p-2 rounded"
        placeholder="Description">

        <button class="bg-blue-500 text-white px-4 py-2 rounded">
            Save
        </button>

    </form>

</div>

<!-- MY ACTIVITIES -->
<div class="bg-white p-6 rounded-xl shadow">

    <h2 class="font-bold mb-4">
        <i class="fa-solid fa-list text-purple-500"></i> My Activities
    </h2>

    @forelse($activities as $a)
        <div class="border-b py-2 flex justify-between">
            <div>
                <b>{{ $a->type }}</b> - {{ $a->description }}
            </div>
            <span class="text-gray-400 text-sm">
                {{ $a->created_at->format('d M') }}
            </span>
        </div>
    @empty
        <p class="text-gray-500">No activity yet</p>
    @endforelse

</div>

@endsection