<!DOCTYPE html>
<html>
<head>
    <meta charset="UTF-8">
    <title>Forgot Password</title>
    @vite(['resources/css/app.css','resources/js/app.js'])
    <script src="https://cdn.tailwindcss.com"></script>
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.7.2/css/all.min.css" rel="stylesheet">
</head>
<body class="bg-gradient-to-r from-indigo-600 via-blue-500 to-cyan-500 min-h-screen flex items-center justify-center">
    <div class="w-full max-w-md">
        <div class="bg-white rounded-2xl shadow-2xl p-8">
            <div class="text-center">
                <div class="w-20 h-20 mx-auto mb-4 bg-indigo-100 rounded-full flex items-center justify-center text-indigo-600">
                    <i class="fa-solid fa-lock text-4xl"></i>
                </div>
                <h1 class="text-3xl font-bold text-gray-800">
                    Reset Password
                </h1>
                <p class="text-gray-500 mt-2">
                    Enter your email to receive a reset link
                </p>
            </div>

            @if(session('status'))
                <div class="bg-emerald-100 text-emerald-700 p-3 rounded-lg mt-5 flex items-center gap-2">
                    <i class="fa-solid fa-circle-check"></i>
                    {{ session('status') }}
                </div>
            @endif

            @if(session('error'))
                <div class="bg-red-100 text-red-700 p-3 rounded-lg mt-5 flex items-center gap-2">
                    <i class="fa-solid fa-circle-exclamation"></i>
                    {{ session('error') }}
                </div>
            @endif

            <form action="{{ route('password.email') }}" method="POST" class="mt-6 space-y-5">
                @csrf
                <div>
                    <label class="font-medium"> Email Address </label>
                    <input type="email" name="email" value="{{ old('email') }}" class="w-full mt-2 border rounded-lg p-3 focus:ring-2 focus:ring-indigo-500">
                    @error('email')
                        <p class="text-red-500 text-sm mt-1">
                            {{ $message }}
                        </p>
                    @enderror
                </div>
                
                <div class="pt-2">
                    <button type="submit" class="w-full bg-indigo-600 hover:bg-indigo-700 text-white py-3 rounded-lg font-semibold">
                        Send Password Reset Link
                    </button>
                </div>
            </form>

            <div class="mt-6 text-center text-sm text-gray-600">
                <a href="{{ route('login') }}" class="text-indigo-600 font-bold hover:underline">
                    <i class="fa-solid fa-arrow-left mr-1"></i> Back to Login
                </a>
            </div>
        </div>
    </div>
</body>
</html>
