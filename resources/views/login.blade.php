@section('main-content')
    <!DOCTYPE html>
    <html lang="id">

    <head>
        <meta charset="UTF-8">
        <meta name="viewport" content="width=device-width, initial-scale=1.0">
        <title>Login - AgraFlight</title>
        <script src="https://cdn.tailwindcss.com"></script>
        <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    </head>

    <body class="bg-gradient-to-br from-cyan-50 via-teal-50 to-blue-100 min-h-screen flex items-center justify-center p-4">

        <!-- Decorative airplane -->
        <div class="absolute top-8 left-8 opacity-20">
            <i class="fas fa-plane text-teal-600 text-9xl transform -rotate-45"></i>
        </div>

        <div class="w-full max-w-6xl flex gap-8 items-center">

            <!-- Left side illustration -->
            <div class="hidden lg:flex flex-1 relative">
                <div
                    class="bg-gradient-to-br from-teal-600 to-cyan-700 rounded-3xl p-12 shadow-2xl relative overflow-hidden w-full min-h-[500px]">
                    <div class="absolute inset-0 bg-black opacity-10"></div>
                    <div class="relative z-10 flex flex-col items-center justify-center h-full">
                        <div class="bg-white bg-opacity-20 rounded-full p-8 mb-6 backdrop-blur-sm">
                            <i class="fas fa-plane text-white text-6xl"></i>
                        </div>
                        <h2 class="text-4xl font-bold text-white mb-4">Welcome</h2>
                        <p class="text-teal-50 text-center text-lg">
                            Make your dream comes true with <span class="font-semibold">Agra<span
                                    class="text-red-400">Flight</span></span>.
                        </p>
                    </div>
                    <div class="absolute bottom-0 left-0 w-full h-32 bg-gradient-to-t from-black opacity-10"></div>
                </div>
            </div>

            <!-- Right side form -->
            <div class="flex-1 max-w-md w-full">
                <div class="bg-white rounded-3xl shadow-2xl p-8 md:p-10">
                    <div class="text-center mb-8">
                        <div class="inline-flex items-center justify-center w-16 h-16 bg-teal-100 rounded-full mb-4">
                            <i class="fas fa-plane text-teal-600 text-2xl"></i>
                        </div>
                        <h1 class="text-3xl font-bold text-gray-800 mb-2">Login</h1>
                        <p class="text-gray-500">Agra<span class="text-red-500">Flight</span> — make your dream comes true
                        </p>
                    </div>

                    {{-- Alert jika gagal --}}
                    @if (session('gagal'))
                        <div class="bg-red-100 border border-red-400 text-red-700 px-4 py-3 rounded mb-4 text-sm">
                            {{ session('gagal') }}
                        </div>
                    @endif

                    {{-- Laravel Form --}}
                    <form method="POST" action="{{ route('login.store') }}" class="space-y-5">
                        @csrf
                        @method('POST')

                        {{-- Email Input --}}
                        <div>
                            <label for="email" class="block text-sm font-medium text-gray-700 mb-2">Email</label>
                            <div class="relative">
                                <i
                                    class="fas fa-envelope absolute left-3 top-1/2 transform -translate-y-1/2 text-gray-400"></i>
                                <input type="email" name="email" id="email"
                                    class="w-full pl-10 pr-4 py-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-teal-500 focus:border-transparent outline-none transition @error('email') border-red-500 @enderror"
                                    placeholder="Enter your email" value="{{ old('email') }}" required autofocus>
                            </div>
                            @error('email')
                                <p class="text-red-500 text-sm mt-1">{{ $message }}</p>
                            @enderror
                        </div>

                        {{-- Password Input --}}
                        <div>
                            <label for="pw" class="block text-sm font-medium text-gray-700 mb-2">Password</label>
                            <div class="relative">
                                <i class="fas fa-lock absolute left-3 top-1/2 transform -translate-y-1/2 text-gray-400"></i>
                                <input type="password" name="pw" id="pw"
                                    class="w-full pl-10 pr-12 py-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-teal-500 focus:border-transparent outline-none transition @error('pw') border-red-500 @enderror"
                                    placeholder="Enter your password" required>
                                <button type="button" onclick="togglePassword()"
                                    class="absolute right-3 top-1/2 transform -translate-y-1/2 text-gray-400 hover:text-gray-600">
                                    <i id="eyeIcon" class="fas fa-eye"></i>
                                </button>
                            </div>
                            @error('pw')
                                <p class="text-red-500 text-sm mt-1">{{ $message }}</p>
                            @enderror
                        </div>

                        {{-- Submit Button --}}
                        <button type="submit"
                            class="w-full bg-gradient-to-r from-teal-600 to-cyan-600 text-white py-3 rounded-lg font-semibold hover:from-teal-700 hover:to-cyan-700 transition duration-300 shadow-lg hover:shadow-xl">
                            Login
                        </button>
                    </form>

                    {{-- Divider --}}
                    <div class="relative my-6">
                        <div class="absolute inset-0 flex items-center">
                            <div class="w-full border-t border-gray-300"></div>
                        </div>
                        <div class="relative flex justify-center text-sm">
                            <span class="px-4 bg-white text-gray-500">Or</span>
                        </div>
                    </div>

                    {{-- Sign up link --}}
                    <p class="text-center text-sm text-gray-600 mt-4">
                        Don’t have an account?
                        <a href="{{ route('regis.index') }}" class="text-teal-600 hover:text-teal-700 font-semibold">
                            Register here
                        </a>
                    </p>
                </div>
            </div>
        </div>

        <!-- Decorative airplane for mobile -->
        <div class="absolute bottom-8 right-8 opacity-10 lg:hidden">
            <i class="fas fa-plane text-teal-600 text-7xl transform rotate-45"></i>
        </div>

        <script>
            function togglePassword() {
                const input = document.getElementById('pw');
                const icon = document.getElementById('eyeIcon');
                if (input.type === 'password') {
                    input.type = 'text';
                    icon.classList.replace('fa-eye', 'fa-eye-slash');
                } else {
                    input.type = 'password';
                    icon.classList.replace('fa-eye-slash', 'fa-eye');
                }
            }
        </script>

    </body>

    </html>
