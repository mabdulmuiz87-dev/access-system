<!DOCTYPE html>
<html>
<head>
    <title>Login</title>

    <script src="https://cdn.tailwindcss.com"></script>

</head>

<body class="min-h-screen flex">

<!-- LEFT PANEL (VISUAL AREA) -->
<div class="w-1/2 bg-gradient-to-br from-gray-900 via-purple-900 to-indigo-900 flex items-center justify-center">

    <div class="text-center text-white">

        <h1 class="text-3xl font-bold mb-3">Access System</h1>

        <p class="text-sm text-gray-300">
            Secure Role-Based Authentication System
        </p>

        <div class="mt-8 text-5xl">
            🔐
        </div>

    </div>

</div>

<!-- RIGHT PANEL (FORM) -->
<div class="w-1/2 flex items-center justify-center bg-gray-100">

    <div class="bg-white w-96 p-8 rounded-2xl shadow-xl">

        <h2 class="text-2xl font-bold mb-6 text-gray-800">
            Welcome Back
        </h2>

        <form method="POST" action="/login" class="space-y-4">
            @csrf

            <div>
                <label class="text-sm text-gray-600">Email</label>
                <input type="email" name="email"
                class="w-full border p-3 rounded-lg focus:outline-none focus:ring-2 focus:ring-purple-500"
                placeholder="Enter email">
            </div>

            <div>
                <label class="text-sm text-gray-600">Password</label>
                <input type="password" name="password"
                class="w-full border p-3 rounded-lg focus:outline-none focus:ring-2 focus:ring-purple-500"
                placeholder="Enter password">
            </div>

            <button class="w-full bg-purple-600 hover:bg-purple-700 text-white p-3 rounded-lg transition">
                Sign In
            </button>

        </form>

        @error('email')
            <p class="text-red-500 text-sm mt-3">{{ $message }}</p>
        @enderror

    </div>

</div>

</body>
</html>