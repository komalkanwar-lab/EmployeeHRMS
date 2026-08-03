<!DOCTYPE html>
<html>
<head>
    <meta charset="UTF-8">
    <title>Register - Employee HRMS</title>
    @vite(['resources/css/app.css','resources/js/app.js'])
    <script src="https://cdn.tailwindcss.com"></script>
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.7.2/css/all.min.css" rel="stylesheet">
</head>
<body class="bg-gradient-to-r from-indigo-600 via-blue-500 to-cyan-500 min-h-screen flex items-center justify-center p-4">
    <div class="w-full max-w-md">
        <div class="bg-white rounded-2xl shadow-2xl p-8">
            <div class="text-center">
                <div class="w-16 h-16 mx-auto mb-4 bg-indigo-100 rounded-full flex items-center justify-center">
                    <span class="text-3xl text-indigo-600"><i class="fa-solid fa-user-plus"></i></span>
                </div>
                <h1 class="text-3xl font-bold text-gray-800">
                    Create Account
                </h1>
                <p class="text-gray-500 mt-2">
                    Join the Employee HRMS
                </p>
            </div>

            @if(session('error'))
                <div class="bg-red-100 text-red-700 p-3 rounded-lg mt-5">
                    {{ session('error') }}
                </div>
            @endif

            <form action="{{ route('register.submit') }}" method="POST" class="mt-6 space-y-4">
                @csrf
                <div>
                    <label class="font-medium text-sm text-gray-700"> Full Name </label>
                    <input type="text" name="full_name" value="{{ old('full_name') }}" class="w-full mt-1 border rounded-lg p-3 focus:ring-2 focus:ring-indigo-500 text-sm">
                    @error('full_name')
                        <p class="text-red-500 text-xs mt-1">{{ $message }}</p>
                    @enderror
                </div>
                <div>
                    <label class="font-medium text-sm text-gray-700"> Email Address </label>
                    <input type="email" name="email" value="{{ old('email') }}" class="w-full mt-1 border rounded-lg p-3 focus:ring-2 focus:ring-indigo-500 text-sm">
                    @error('email')
                        <p class="text-red-500 text-xs mt-1">{{ $message }}</p>
                    @enderror
                </div>
                <div>
                    <label class="font-medium text-sm text-gray-700"> Username </label>
                    <input type="text" name="username" value="{{ old('username') }}" class="w-full mt-1 border rounded-lg p-3 focus:ring-2 focus:ring-indigo-500 text-sm">
                    @error('username')
                        <p class="text-red-500 text-xs mt-1">{{ $message }}</p>
                    @enderror
                </div>
                <div>
                    <label class="font-medium text-sm text-gray-700"> Password </label>
                    <input type="password" name="password" class="w-full mt-1 border rounded-lg p-3 focus:ring-2 focus:ring-indigo-500 text-sm">
                    @error('password')
                        <p class="text-red-500 text-xs mt-1">{{ $message }}</p>
                    @enderror
                </div>
                <div>
                    <label class="font-medium text-sm text-gray-700"> Confirm Password </label>
                    <input type="password" name="password_confirmation" class="w-full mt-1 border rounded-lg p-3 focus:ring-2 focus:ring-indigo-500 text-sm">
                </div>
                <div class="pt-2">
                    <button type="submit" class="w-full bg-indigo-600 hover:bg-indigo-700 text-white py-3 rounded-lg font-semibold transition-colors">
                        Register
                    </button>
                </div>
            </form>

            <div class="mt-6 text-center text-sm text-gray-600">
                Already have an account? <a href="{{ route('login') }}" class="text-indigo-600 font-bold hover:underline">Login here</a>
            </div>
        </div>
    </div>
</body>
</html>
