<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Garbage Collection System - Sign In</title>
    <script src="https://cdn.jsdelivr.net/npm/@tailwindcss/browser@4"></script>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <style>
        @import url('https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700&display=swap');
        body { font-family: 'Inter', sans-serif; }
    </style>
</head>
<body class="bg-[#125852] min-h-screen flex items-center justify-center relative overflow-hidden text-white p-4">

    <!-- Background Icons -->
    <div class="absolute inset-0 pointer-events-none opacity-5 overflow-hidden">
        <i class="fa-solid fa-recycle absolute text-9xl top-10 left-20 -rotate-12"></i>
        <i class="fa-solid fa-recycle absolute text-9xl bottom-10 right-20 rotate-45"></i>
    </div>

    <!-- Container Card -->
    <div class="relative z-10 w-full max-w-md mx-auto bg-[#17665f]/80 backdrop-blur-xl border border-white/10 rounded-[2.5rem] p-8 sm:p-10 shadow-[0_20px_50px_rgba(0,0,0,0.3)]">
        
        <div class="text-center flex flex-col items-center mb-6">
            <div class="w-12 h-12 rounded-full bg-[#1e7c73] flex items-center justify-center mb-3 border border-white/10">
                <i class="fa-solid fa-recycle text-[#2dd4bf] text-xl"></i>
            </div>
            <h1 class="text-xl font-bold tracking-wide text-white">Garbage</h1>
            <p class="text-xs text-teal-200/70 font-medium tracking-wider uppercase">Collection System</p>
            <h2 class="text-2xl font-semibold mt-4 text-white">Sign In</h2>
        </div>

        <!-- Form submit connected to login.perform route -->
        <form action="{{ route('login.perform') }}" method="POST" class="space-y-4">
            @csrf
            
            <!-- Role Selection Dropdown -->
            <div>
                <label class="block text-[10px] font-bold tracking-wider text-teal-200/80 uppercase mb-2">Select Role</label>
                <div class="relative">
                    <span class="absolute inset-y-0 left-0 flex items-center pl-4 text-gray-500">
                        <i class="fa-solid fa-user-shield text-xs"></i>
                    </span>
                    <select name="role" id="role" required class="w-full bg-white text-gray-800 pl-10 pr-4 py-3 rounded-xl text-sm font-medium focus:outline-none focus:ring-2 focus:ring-[#10b981]">
                        <option value="user">User / Resident</option>
                        <option value="admin">Admin / Collection Administrator</option>
                    </select>
                </div>
            </div>

            <!-- Email Address Field -->
            <div>
                <label class="block text-[10px] font-bold tracking-wider text-teal-200/80 uppercase mb-2">Email Address</label>
                <input type="email" name="email" required class="w-full bg-white text-gray-800 px-4 py-3 rounded-xl text-sm font-medium focus:outline-none focus:ring-2 focus:ring-[#10b981]">
            </div>

            <!-- Password Field -->
            <div>
                <label class="block text-[10px] font-bold tracking-wider text-teal-200/80 uppercase mb-2">Password</label>
                <input type="password" name="password" required class="w-full bg-white text-gray-800 px-4 py-3 rounded-xl text-sm font-medium focus:outline-none focus:ring-2 focus:ring-[#10b981]">
            </div>

            <!-- Submit Button -->
            <div class="pt-2">
                <button type="submit" class="w-full py-3.5 px-4 bg-gradient-to-r from-[#0d9488] to-[#10b981] hover:from-[#0f766e] hover:to-[#059669] text-white font-semibold rounded-xl shadow-lg transition-all text-sm tracking-wide cursor-pointer">
                    Sign In
                </button>
            </div>
        </form>

        <!-- Redirect Link to Register -->
        <div class="text-center mt-6">
            <a href="{{ route('register') }}" class="text-xs text-teal-200/80 hover:text-white font-medium transition-colors">
                Create Account
            </a>
        </div>

    </div>

</body>
</html>