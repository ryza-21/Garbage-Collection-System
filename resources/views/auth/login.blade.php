
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <meta name="description" content="Sign in to the Garbage Collection System.">

    <title>Garbage Collection System - Sign In</title>

    <script src="https://cdn.jsdelivr.net/npm/@tailwindcss/browser@4"></script>

    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">

    <style>
        @import url('https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700&display=swap');

        * {
            box-sizing: border-box;
        }

        body {
            font-family: 'Inter', sans-serif;
        }

        input:focus-visible,
        select:focus-visible,
        button:focus-visible,
        a:focus-visible {
            outline: 3px solid #2dd4bf;
            outline-offset: 3px;
        }

        @media (prefers-reduced-motion: reduce) {
            *,
            *::before,
            *::after {
                transition-duration: 0.01ms !important;
                animation-duration: 0.01ms !important;
                animation-iteration-count: 1 !important;
            }
        }
    </style>
</head>

<body class="bg-[#125852] min-h-screen flex items-center justify-center relative overflow-hidden text-white p-4">

    <!-- BACKGROUND ICONS -->
    <div class="absolute inset-0 pointer-events-none opacity-5 overflow-hidden">

        <i class="fa-solid fa-recycle absolute text-9xl top-10 left-20 -rotate-12"></i>

        <i class="fa-solid fa-recycle absolute text-9xl bottom-10 right-20 rotate-45"></i>

    </div>

    <!-- CONTAINER CARD -->
    <main class="relative z-10 w-full max-w-md mx-auto bg-[#17665f]/80 backdrop-blur-xl border border-white/10 rounded-[2.5rem] p-8 sm:p-10 shadow-[0_20px_50px_rgba(0,0,0,0.3)]">

        <!-- HEADER -->
        <header class="text-center flex flex-col items-center mb-6">

            <div class="w-12 h-12 rounded-full bg-[#1e7c73] flex items-center justify-center mb-3 border border-white/10">

                <i class="fa-solid fa-recycle text-[#2dd4bf] text-xl"></i>

            </div>

            <h1 class="text-xl font-bold tracking-wide text-white">
                Garbage
            </h1>

            <p class="text-xs text-teal-200/70 font-medium tracking-wider uppercase">
                Collection System
            </p>

            <h2 class="text-2xl font-semibold mt-4 text-white">
                Sign In
            </h2>

            <p class="text-xs text-teal-100/70 mt-2">
                Access your account to continue.
            </p>

        </header>

        <!-- SUCCESS MESSAGE -->
        @if(session('success'))

            <div
                class="bg-green-50 border border-green-300 text-green-800 rounded-xl p-4 mb-5 text-sm shadow-sm"
                role="status"
                aria-live="polite">

                <div class="flex items-start gap-3">

                    <i class="fa-solid fa-circle-check text-green-600 text-lg mt-0.5"></i>

                    <div>

                        <p class="leading-relaxed">
                            {{ session('success') }}
                        </p>
                    </div>

                </div>

            </div>

        @endif

        <!-- LOGIN ERROR MESSAGE -->
        @if(session('error'))

            <div
                class="bg-red-50 border border-red-300 text-red-800 rounded-xl p-4 mb-5 text-sm"
                role="alert">

                <div class="flex items-start gap-3">

                    <i class="fa-solid fa-circle-exclamation text-red-600 text-lg mt-0.5"></i>

                    <p>
                        {{ session('error') }}
                    </p>

                </div>

            </div>

        @endif

        <!-- VALIDATION ERRORS -->
        @if($errors->any())

            <div
                class="bg-red-50 border border-red-300 text-red-800 rounded-xl p-4 mb-5 text-sm"
                role="alert">

                <p class="font-bold mb-2">
                    Please check your login information:
                </p>

                <ul class="list-disc pl-5 space-y-1">

                    @foreach($errors->all() as $error)

                        <li>{{ $error }}</li>

                    @endforeach

                </ul>

            </div>

        @endif

        <!-- LOGIN FORM -->
        <form
            action="{{ route('login.perform') }}"
            method="POST"
            class="space-y-4">

            @csrf

            <!-- ROLE SELECTION -->
            <div>

                <label
                    for="role"
                    class="block text-[10px] font-bold tracking-wider text-teal-200/80 uppercase mb-2">

                    Select Role

                </label>

                <div class="relative">

                    <span class="absolute inset-y-0 left-0 flex items-center pl-4 text-gray-500">

                        <i class="fa-solid fa-user-shield text-xs"></i>

                    </span>

                    <select
                        name="role"
                        id="role"
                        required
                        class="w-full bg-white text-gray-800 pl-10 pr-4 py-3 rounded-xl text-sm font-medium focus:outline-none focus:ring-2 focus:ring-[#10b981]">

                        <option
                            value="user"
                            {{ old('role', 'user') == 'user' ? 'selected' : '' }}>

                            User / Resident

                        </option>

                        <option
                            value="admin"
                            {{ old('role') == 'admin' ? 'selected' : '' }}>

                            Admin / Collection Administrator

                        </option>

                    </select>

                </div>

                @error('role')

                    <p class="text-red-200 text-xs mt-1">
                        {{ $message }}
                    </p>

                @enderror

            </div>

            <!-- EMAIL ADDRESS -->
            <div>

                <label
                    for="email"
                    class="block text-[10px] font-bold tracking-wider text-teal-200/80 uppercase mb-2">

                    Email Address

                </label>

                <input
                    type="email"
                    id="email"
                    name="email"
                    value="{{ old('email') }}"
                    required
                    maxlength="191"
                    autocomplete="username"
                    placeholder="Enter your email address"
                    class="w-full bg-white text-gray-800 px-4 py-3 rounded-xl text-sm font-medium placeholder:text-gray-400 focus:outline-none focus:ring-2 focus:ring-[#10b981]">

                @error('email')

                    <p class="text-red-200 text-xs mt-1">
                        {{ $message }}
                    </p>

                @enderror

            </div>

            <!-- PASSWORD -->
            <div>

                <label
                    for="password"
                    class="block text-[10px] font-bold tracking-wider text-teal-200/80 uppercase mb-2">

                    Password

                </label>

                <input
                    type="password"
                    id="password"
                    name="password"
                    required
                    autocomplete="current-password"
                    placeholder="Enter your password"
                    class="w-full bg-white text-gray-800 px-4 py-3 rounded-xl text-sm font-medium placeholder:text-gray-400 focus:outline-none focus:ring-2 focus:ring-[#10b981]">

                @error('password')

                    <p class="text-red-200 text-xs mt-1">
                        {{ $message }}
                    </p>

                @enderror

            </div>

            <!-- SUBMIT BUTTON -->
            <div class="pt-2">

                <button
                    type="submit"
                    class="w-full py-3.5 px-4 bg-gradient-to-r from-[#0d9488] to-[#10b981] hover:from-[#0f766e] hover:to-[#059669] text-white font-semibold rounded-xl shadow-lg transition-all text-sm tracking-wide cursor-pointer">

                    <i class="fa-solid fa-right-to-bracket mr-2"></i>

                    Sign In

                </button>

            </div>

        </form>

        <!-- REGISTER LINK -->
        <div class="text-center mt-6">

            <p class="text-xs text-teal-200/70 mb-2">
                Don't have an account yet?
            </p>

            <a
                href="{{ route('register') }}"
                class="text-xs text-teal-200/80 hover:text-white font-bold transition-colors underline underline-offset-4">

                <i class="fa-solid fa-user-plus mr-1"></i>

                Create User Account

            </a>

        </div>

        <!-- FOOTER -->
        <footer class="text-center mt-8 pt-5 border-t border-white/10">

            <p class="text-[10px] text-teal-200/50 tracking-wide">
                Community Waste Collection Service Monitoring and Gap Tracking
            </p>

        </footer>

    </main>

</body>
</html>
