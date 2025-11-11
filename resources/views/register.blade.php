@section('main-content')
    <!DOCTYPE html>
    <html lang="id">

    <head>
        <meta charset="UTF-8">
        <meta name="viewport" content="width=device-width, initial-scale=1.0">
        <title>Register - AgraFlight</title>
        <script src="https://cdn.tailwindcss.com"></script>
        <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    </head>

    <body class="bg-gradient-to-br from-cyan-50 via-teal-50 to-blue-100 min-h-screen flex items-center justify-center p-4">

        <!-- Decorative Airplane Icon -->
        <div class="absolute top-8 left-8 opacity-20">
            <i class="fas fa-plane text-teal-600 text-9xl transform -rotate-45"></i>
        </div>

        <!-- Main Container -->
        <div class="w-full max-w-6xl flex gap-8 items-center my-8">

            <!-- Left Side Illustration -->
            <div class="hidden lg:flex flex-1 relative">
                <div
                    class="bg-gradient-to-br from-teal-600 to-cyan-700 rounded-3xl p-12 shadow-2xl relative overflow-hidden w-full min-h-[600px]">
                    <div class="absolute inset-0 bg-black opacity-10"></div>
                    <div class="relative z-10 flex flex-col items-center justify-center h-full text-center">
                        <div class="bg-white bg-opacity-20 rounded-full p-8 mb-6 backdrop-blur-sm">
                            <i class="fas fa-plane-departure text-white text-6xl"></i>
                        </div>
                        <h2 class="text-4xl font-bold text-white mb-4">Join Us Today!</h2>
                        <p class="text-teal-50 text-lg">
                            Create your account and start exploring the world with <br>
                            <span class="font-semibold">Agra<span class="text-red-400">Flight</span></span>.
                        </p>
                    </div>
                </div>
            </div>

            <!-- Right Side - Register Form -->
            <div class="flex-1 max-w-md w-full">
                <div class="bg-white rounded-3xl shadow-2xl p-8 md:p-10">
                    <div class="text-center mb-8">
                        <div class="inline-flex items-center justify-center w-16 h-16 bg-teal-100 rounded-full mb-4">
                            <i class="fas fa-user-plus text-teal-600 text-2xl"></i>
                        </div>
                        <h1 class="text-3xl font-bold text-gray-800 mb-2">Register</h1>
                        <p class="text-gray-500">Join Us For More Features And Menus</p>
                    </div>

                    {{-- Laravel Register Form --}}
                    <form method="POST" action="{{ route('regis.store') }}" class="space-y-5">
                        @csrf
                        @method('POST')

                        {{-- Username --}}
                        <div>
                            <label for="nama" class="block text-sm font-medium text-gray-700 mb-2">Username</label>
                            <div class="relative">
                                <i class="fas fa-user absolute left-3 top-1/2 transform -translate-y-1/2 text-gray-400"></i>
                                <input type="text" name="nama" id="nama"
                                    class="w-full pl-10 pr-4 py-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-teal-500 focus:border-transparent outline-none transition @error('nama') border-red-500 @enderror"
                                    placeholder="Enter your username" value="{{ old('nama') }}" required autofocus>
                            </div>
                            @error('nama')
                                <p class="text-red-500 text-sm mt-1">{{ $message }}</p>
                            @enderror
                        </div>

                        {{-- Email --}}
                        <div>
                            <label for="email" class="block text-sm font-medium text-gray-700 mb-2">Email address</label>
                            <div class="relative">
                                <i
                                    class="fas fa-envelope absolute left-3 top-1/2 transform -translate-y-1/2 text-gray-400"></i>
                                <input type="email" name="email" id="email"
                                    class="w-full pl-10 pr-4 py-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-teal-500 focus:border-transparent outline-none transition @error('email') border-red-500 @enderror"
                                    placeholder="Enter your email" value="{{ old('email') }}" required>
                            </div>
                            @error('email')
                                <p class="text-red-500 text-sm mt-1">{{ $message }}</p>
                            @enderror
                        </div>

                        {{-- Password --}}
                        <div>
                            <label for="pw" class="block text-sm font-medium text-gray-700 mb-2">Password</label>
                            <div class="relative">
                                <i class="fas fa-lock absolute left-3 top-1/2 transform -translate-y-1/2 text-gray-400"></i>
                                <input type="password" name="pw" id="pw"
                                    class="w-full pl-10 pr-12 py-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-teal-500 focus:border-transparent outline-none transition @error('pw') border-red-500 @enderror"
                                    placeholder="Create a password" required>
                                <button type="button" onclick="togglePassword('pw','eyeIcon1')"
                                    class="absolute right-3 top-1/2 transform -translate-y-1/2 text-gray-400 hover:text-gray-600">
                                    <i id="eyeIcon1" class="fas fa-eye"></i>
                                </button>
                            </div>
                            @error('pw')
                                <p class="text-red-500 text-sm mt-1">{{ $message }}</p>
                            @enderror
                        </div>

                        {{-- Confirm Password --}}
                        <div>
                            <label for="cpw" class="block text-sm font-medium text-gray-700 mb-2">Confirm
                                Password</label>
                            <div class="relative">
                                <i class="fas fa-lock absolute left-3 top-1/2 transform -translate-y-1/2 text-gray-400"></i>
                                <input type="password" name="cpw" id="cpw"
                                    class="w-full pl-10 pr-12 py-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-teal-500 focus:border-transparent outline-none transition @error('cpw') border-red-500 @enderror"
                                    placeholder="Confirm your password" required>
                                <button type="button" onclick="togglePassword('cpw','eyeIcon2')"
                                    class="absolute right-3 top-1/2 transform -translate-y-1/2 text-gray-400 hover:text-gray-600">
                                    <i id="eyeIcon2" class="fas fa-eye"></i>
                                </button>
                            </div>
                            @error('cpw')
                                <p class="text-red-500 text-sm mt-1">{{ $message }}</p>
                            @enderror
                        </div>

                        {{-- Submit Button --}}
                        <button type="submit"
                            class="w-full bg-gradient-to-r from-teal-600 to-cyan-600 text-white py-3 rounded-lg font-semibold hover:from-teal-700 hover:to-cyan-700 transition duration-300 shadow-lg hover:shadow-xl">
                            Register
                        </button>
                    </form>

                    {{-- Divider --}}
                    <div class="relative my-6">
                        <div class="absolute inset-0 flex items-center">
                            <div class="w-full border-t border-gray-300"></div>
                        </div>
                        <div class="relative flex justify-center text-sm">
                            <span class="px-4 bg-white text-gray-500">Or register with</span>
                        </div>
                    </div>

                    {{-- Social Login (optional) --}}
                    <div class="grid grid-cols-2 gap-3">
                        <a href="#"
                            class="flex items-center justify-center px-4 py-2 border border-gray-300 rounded-lg hover:bg-gray-50 transition">
                            <i class="fab fa-google mr-2 text-red-500"></i> Google
                        </a>
                        <a href="#"
                            class="flex items-center justify-center px-4 py-2 border border-gray-300 rounded-lg hover:bg-gray-50 transition">
                            <i class="fab fa-facebook-f mr-2 text-blue-600"></i> Facebook
                        </a>
                    </div>

                    {{-- Link to Login --}}
                    <p class="text-center text-sm text-gray-600 mt-6">
                        Already have an account?
                        <a href="{{ route('login') }}" class="text-teal-600 hover:text-teal-700 font-semibold">
                            Login here
                        </a>
                    </p>
                </div>
            </div>
        </div>

        <!-- Mobile Decoration -->
        <div class="absolute bottom-8 right-8 opacity-10 lg:hidden">
            <i class="fas fa-plane text-teal-600 text-7xl transform rotate-45"></i>
        </div>

        <script>
            function togglePassword(inputId, iconId) {
                const input = document.getElementById(inputId);
                const icon = document.getElementById(iconId);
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
