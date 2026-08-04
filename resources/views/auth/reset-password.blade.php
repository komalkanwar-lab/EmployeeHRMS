<!DOCTYPE html>
<html>
<head>
    <meta charset="UTF-8">
    <title>Reset Password</title>
    @vite(['resources/css/app.css','resources/js/app.js'])
    <script src="https://cdn.tailwindcss.com"></script>
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.7.2/css/all.min.css" rel="stylesheet">
</head>
<body class="bg-gradient-to-r from-indigo-600 via-blue-500 to-cyan-500 min-h-screen flex items-center justify-center">
    <div class="w-full max-w-md">
        <div class="bg-white rounded-2xl shadow-2xl p-8">
            <div class="text-center">
                <div class="w-20 h-20 mx-auto mb-4 bg-indigo-100 rounded-full flex items-center justify-center text-indigo-600">
                    <i class="fa-solid fa-key text-4xl"></i>
                </div>
                <h1 class="text-3xl font-bold text-gray-800">
                    Set New Password
                </h1>
                <p class="text-gray-500 mt-2">
                    Enter your new password below
                </p>
            </div>

            @if(session('error'))
                <div class="bg-red-100 text-red-700 p-3 rounded-lg mt-5 flex items-center gap-2">
                    <i class="fa-solid fa-circle-exclamation"></i>
                    {{ session('error') }}
                </div>
            @endif

            <form action="{{ route('password.reset.update') }}" method="POST" class="mt-6 space-y-5">
                @csrf
                <input type="hidden" name="token" value="{{ $token }}">
                
                <div>
                    <label class="font-medium"> Email Address </label>
                    <input type="email" name="email" value="{{ request('email') ?? old('email') }}" readonly class="w-full mt-2 bg-gray-50 border rounded-lg p-3 text-gray-500 cursor-not-allowed">
                    @error('email')
                        <p class="text-red-500 text-sm mt-1">
                            {{ $message }}
                        </p>
                    @enderror
                </div>

                <div>
                    <label class="font-medium"> New Password </label>
                    <input type="password" name="password" class="w-full mt-2 border rounded-lg p-3 focus:ring-2 focus:ring-indigo-500">
                    @error('password')
                        <p class="text-red-500 text-sm mt-1">
                            {{ $message }}
                        </p>
                    @enderror
                </div>
                
                <div>
                    <label class="font-medium"> Confirm Password </label>
                    <input type="password" name="password_confirmation" class="w-full mt-2 border rounded-lg p-3 focus:ring-2 focus:ring-indigo-500">
                </div>
                
                <div class="pt-2">
                    <button type="submit" class="w-full bg-indigo-600 hover:bg-indigo-700 text-white py-3 rounded-lg font-semibold">
                        Reset Password
                    </button>
                </div>
            </form>
        </div>
    </div>
</body>
</html>
