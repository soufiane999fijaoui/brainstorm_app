<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Register</title>
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    @vite(['resources/css/app.css', 'resources/js/app.js'])
    <style>
        .animated-input {
            transition: box-shadow 0.3s ease, border-color 0.3s ease;
        }

        .animated-input:focus {
            box-shadow: 0 0 5px rgba(99, 102, 241, 0.6);
            border-color: #6366f1;
        }
    </style>
</head>
<body class="bg-gray-100 min-h-screen flex items-center justify-center">

    <div class="w-full max-w-sm bg-white p-6 rounded-lg shadow-lg">
        <div class="text-center mb-6">
            <h2 class="text-2xl font-bold text-gray-800">Create your account</h2>
        </div>

        <form method="POST" action="{{ route('register') }}" class="space-y-4">
            @csrf

            <div>
                <label for="name" class="block text-sm font-medium text-gray-700 mb-1">Name</label>
                <input id="name" name="name" type="text" required autofocus
                    class="animated-input w-full border border-gray-300 rounded-md p-2 focus:outline-none"
                    value="{{ old('name') }}">
            </div>

            <div>
                <label for="email" class="block text-sm font-medium text-gray-700 mb-1">Email</label>
                <input id="email" name="email" type="email" required
                    class="animated-input w-full border border-gray-300 rounded-md p-2 focus:outline-none"
                    value="{{ old('email') }}">
            </div>

            <div>
                <label for="password" class="block text-sm font-medium text-gray-700 mb-1">Password</label>
                <input id="password" name="password" type="password" required
                    class="animated-input w-full border border-gray-300 rounded-md p-2 focus:outline-none">
            </div>

            <div>
                <label for="password_confirmation" class="block text-sm font-medium text-gray-700 mb-1">Confirm Password</label>
                <input id="password_confirmation" name="password_confirmation" type="password" required
                    class="animated-input w-full border border-gray-300 rounded-md p-2 focus:outline-none">
            </div>

            <div>
                <button type="submit"
                    class="w-full bg-indigo-600 text-white py-2 rounded-md hover:bg-indigo-700 transition-all duration-300">
                    Register
                </button>
            </div>

            <div class="text-sm text-center text-gray-600 mt-2">
                Already registered?
                <a href="{{ route('login') }}" class="text-indigo-600 hover:underline">Sign in</a>
            </div>
        </form>
    </div>

</body>
</html>
