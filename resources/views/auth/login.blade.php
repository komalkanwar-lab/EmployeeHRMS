<!DOCTYPE html>
<html>
<head>
    <meta charset="UTF-8">
    <title>Employee HRMS Login</title>
    @vite(['resources/css/app.css','resources/js/app.js'])
    <script src="https://cdn.tailwindcss.com"></script>
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.7.2/css/all.min.css" rel="stylesheet">
</head>
<body class="bg-gradient-to-r from-indigo-600 via-blue-500 to-cyan-500 min-h-screen flex items-center justify-center">
    <div class="w-full max-w-md">
        <div class="bg-white rounded-2xl shadow-2xl p-8">
            <div class="text-center">
                <div class="w-20 h-20 mx-auto mb-4 bg-blue-100 rounded-full flex items-center justify-center">
    <span class="text-4xl">👨‍💼</span>
</div>
                <h1 class="text-3xl font-bold text-gray-800">
                    Employee HRMS
                </h1>
                <p class="text-gray-500 mt-2">
                    Login to Continue
                </p>
            </div>

            @if(session('error'))
                <div class="bg-red-100 text-red-700 p-3 rounded-lg mt-5">
                    {{ session('error') }}
                </div>
            @endif

            <form action="{{ route('login.submit') }}" method="POST" class="mt-6 space-y-5">
                @csrf
                <div>
                    <label class="font-medium"> Username </label>
                    <input type="text" name="username" value="{{ old('username') }}" class="w-full mt-2 border rounded-lg p-3 focus:ring-2 focus:ring-indigo-500">
                    @error('username')
                        <p class="text-red-500 text-sm mt-1">
                            {{ $message }}
                        </p>
                    @enderror
                </div>
                <div>
                    <label class="font-medium"> Password </label>
                    <input type="password" name="password" class="w-full mt-2 border rounded-lg p-3 focus:ring-2 focus:ring-indigo-500">
                    @error('password')
                        <p class="text-red-500 text-sm mt-1">
                            {{ $message }}
                        </p>
                    @enderror
                </div>
                <div class="flex items-center">
                    <input type="checkbox" name="remember" class="mr-2">
                    <label> Remember Me </label>
                </div>
                <div class="flex gap-4">
                    <button type="submit" class="w-full bg-indigo-600 hover:bg-indigo-700 text-white py-3 rounded-lg font-semibold">
                        Login
                    </button>
                    <button type="reset" class="w-full bg-gray-300 hover:bg-gray-400 py-3 rounded-lg font-semibold">
                        Reset
                    </button>
                </div>
            </form>

            <div class="mt-6 text-center text-sm text-gray-600">
                Don't have an account? <a href="{{ route('register') }}" class="text-indigo-600 font-bold hover:underline">Register here</a>
                <br><br>
                <a href="{{ route('password.request') }}" class="text-indigo-600 font-bold hover:underline">Forgot Password?</a>
            </div>

            <div class="mt-6 text-center text-sm text-gray-500 border-t pt-4">
                Employee Human Resource Management System
            </div>
        </div>
    </div>
</body>
</html>
