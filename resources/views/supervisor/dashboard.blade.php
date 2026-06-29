@extends('layouts.app')

@section('content')

<!-- HEADER -->
<div class="mb-6">
    <h1 class="text-2xl font-bold flex items-center gap-2">
        <i class="fa-solid fa-shield-halved text-indigo-600"></i>
        Supervisor Dashboard
    </h1>
    <p class="text-gray-500 text-sm">
        System monitoring overview
    </p>
</div>

<!-- STATS ROW -->
<div class="grid grid-cols-4 gap-4 mb-6">

    <div class="bg-white p-4 rounded-xl shadow hover:shadow-md transition">
        <p class="text-gray-500 text-sm">Users</p>
        <h1 class="text-2xl font-bold text-indigo-600">25</h1>
    </div>

    <div class="bg-white p-4 rounded-xl shadow hover:shadow-md transition">
        <p class="text-gray-500 text-sm">Active</p>
        <h1 class="text-2xl font-bold text-green-600">18</h1>
    </div>

    <div class="bg-white p-4 rounded-xl shadow hover:shadow-md transition">
        <p class="text-gray-500 text-sm">Roles</p>
        <h1 class="text-2xl font-bold text-yellow-600">2</h1>
    </div>

    <div class="bg-white p-4 rounded-xl shadow hover:shadow-md transition">
        <p class="text-gray-500 text-sm">System</p>
        <h1 class="text-green-600 font-bold">
            <i class="fa-solid fa-lock"></i> Secure
        </h1>
    </div>

</div>

<!-- ACTIVITY SECTION -->
<div class="bg-white p-5 rounded-xl shadow mb-6">

    <h2 class="font-bold mb-4 flex items-center gap-2">
        <i class="fa-solid fa-list text-purple-500"></i>
        All Member Activities
    </h2>

    <!-- DATA LOOP -->
    @forelse($activities as $a)

        <div class="border-b py-2 flex justify-between">

            <div>
                <b class="text-indigo-600">{{ $a->user->name }}</b>
                - {{ $a->type }}
                - {{ $a->description }}
            </div>

            <span class="text-gray-400 text-sm">
                {{ $a->created_at->format('d M') }}
            </span>

        </div>

    @empty

        <div class="text-gray-500 text-center py-4">
            No activity found
        </div>

    @endforelse

</div>

<!-- MAIN GRID -->
<div class="grid grid-cols-3 gap-4">

    <!-- CHART -->
    <div class="col-span-2 bg-white p-6 rounded-xl shadow">

        <h2 class="font-bold mb-4 flex items-center gap-2">
            <i class="fa-solid fa-chart-line text-blue-500"></i>
            Activity Flow
        </h2>

        <div class="flex items-end gap-3 h-40">

            <div class="w-6 bg-indigo-500 h-10 rounded"></div>
            <div class="w-6 bg-indigo-500 h-24 rounded"></div>
            <div class="w-6 bg-indigo-500 h-16 rounded"></div>
            <div class="w-6 bg-indigo-500 h-32 rounded"></div>
            <div class="w-6 bg-indigo-500 h-20 rounded"></div>

        </div>

    </div>

    <!-- SYSTEM STATUS -->
    <div class="bg-white p-6 rounded-xl shadow">

        <h2 class="font-bold mb-4 flex items-center gap-2">
            <i class="fa-solid fa-circle-info text-green-500"></i>
            System Status
        </h2>

        <p class="text-sm mb-2">
            <i class="fa-solid fa-check text-green-500"></i> Authentication OK
        </p>

        <p class="text-sm mb-2">
            <i class="fa-solid fa-check text-green-500"></i> Authorization Active
        </p>

        <p class="text-sm mb-2">
            <i class="fa-solid fa-database text-blue-500"></i> Database Connected
        </p>

        <div class="mt-4 p-3 bg-green-100 text-green-700 rounded">
            System Running Stable
        </div>

    </div>

</div>

@endsection