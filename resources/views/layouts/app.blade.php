<!DOCTYPE html>
<html>
<head>
    <title>Access System</title>

    <script src="https://cdn.tailwindcss.com"></script>

    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">

</head>

<body class="bg-gray-100">

<!-- NAVBAR (GLOBAL + CLEAN) -->
<div class="bg-white shadow p-4 flex justify-between items-center">

    <h1 class="font-bold text-blue-600">
        <i class="fa-solid fa-shield"></i> Access System
    </h1>

    <div class="flex items-center gap-4">

        <span class="text-sm text-gray-600">
            {{ Auth::user()->name }}
        </span>

        <form method="POST" action="/logout">
            @csrf
            <button class="text-red-500">
                <i class="fa-solid fa-right-from-bracket"></i>
            </button>
        </form>

    </div>

</div>

<!-- CONTENT -->
<div class="p-6">
    @yield('content')
</div>

</body>
</html>