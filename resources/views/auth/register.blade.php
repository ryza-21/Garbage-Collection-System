<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Garbage Collection System - Create Account</title>
    <script src="https://cdn.jsdelivr.net/npm/@tailwindcss/browser@4"></script>
    <style>
        @import url('https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700&display=swap');
        body { font-family: 'Inter', sans-serif; }
    </style>
</head>
<body class="bg-[#125852] min-h-screen flex items-center justify-center p-4 sm:p-6 lg:p-8">

    <div class="w-full max-w-6xl bg-[#136059] rounded-[2.5rem] shadow-[0_25px_60px_rgba(0,0,0,0.35)] overflow-hidden grid grid-cols-1 lg:grid-cols-12 min-h-[620px] items-center">
        
        <!-- Left Side: Graphic & Text -->
        <div class="lg:col-span-5 p-8 sm:p-12 flex flex-col justify-between text-white relative">
            <div>
                <h1 class="text-3xl sm:text-4xl font-bold tracking-tight leading-tight mb-4 text-white">
                    Community Waste Collection Service Monitoring and Gap Tracking
                </h1>
                <p class="text-teal-100/80 text-sm sm:text-base font-normal leading-relaxed">
                    Join your community and help build a cleaner, greener neighborhood.
                </p>
            </div>

            <div class="my-8 flex justify-center items-center">

    <img src="{{ asset('assets/images/Community-waste-logo.png') }}"
     alt="Community Waste Collection Service Logo"
     class="w-full max-w-[380px] h-auto object-contain">

</div>
        </div>

        <!-- Right Side: Register Form -->
        <div class="lg:col-span-7 bg-white rounded-t-[2.5rem] lg:rounded-l-[2.5rem] lg:rounded-tr-none p-8 sm:p-12 lg:p-16 text-gray-800 flex flex-col justify-center h-full shadow-inner">
            
            <div class="max-w-xl mx-auto w-full">
                <h2 class="text-2xl sm:text-3xl font-extrabold text-center text-[#114b45] mb-8 tracking-wide">
                    CREATE ACCOUNT
                </h2>

                <!-- Form connected to register.perform route -->
                <form action="{{ route('register.perform') }}" method="POST" class="space-y-5">
                    @csrf
                    
                    <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                        <div>
                            <label class="block text-xs font-bold tracking-wider text-gray-500 uppercase mb-2">First Name</label>
                            <input type="text" name="first_name" required class="w-full bg-[#f8fafc] border border-gray-200 text-gray-800 px-4 py-3.5 rounded-xl text-sm font-medium focus:outline-none focus:ring-2 focus:ring-[#136059]">
                        </div>
                        <div>
                            <label class="block text-xs font-bold tracking-wider text-gray-500 uppercase mb-2">Last Name</label>
                            <input type="text" name="last_name" required class="w-full bg-[#f8fafc] border border-gray-200 text-gray-800 px-4 py-3.5 rounded-xl text-sm font-medium focus:outline-none focus:ring-2 focus:ring-[#136059]">
                        </div>
                    </div>

                    <div>
                        <label class="block text-xs font-bold tracking-wider text-gray-500 uppercase mb-2">Email Address</label>
                        <input type="email" name="email" required class="w-full bg-[#f8fafc] border border-gray-200 text-gray-800 px-4 py-3.5 rounded-xl text-sm font-medium focus:outline-none focus:ring-2 focus:ring-[#136059]">
                    </div>

                    <div>
                        <label class="block text-xs font-bold tracking-wider text-gray-500 uppercase mb-2">Password</label>
                        <input type="password" name="password" required class="w-full bg-[#f8fafc] border border-gray-200 text-gray-800 px-4 py-3.5 rounded-xl text-sm font-medium focus:outline-none focus:ring-2 focus:ring-[#136059]">
                    </div>

                    <div class="pt-3">
                        <button type="submit" class="w-full py-4 px-4 bg-[#115e59] hover:bg-[#0f4e49] text-white font-bold rounded-xl shadow-lg transition-all text-sm tracking-wide cursor-pointer">
                            CREATE ACCOUNT
                        </button>
                    </div>
                </form>

                <!-- Redirect Link to Login Page -->
                <div class="text-center mt-6 text-sm text-gray-600 font-medium">
                    Already have an account? 
                    <a href="{{ route('login') }}" class="text-[#115e59] font-bold hover:underline ml-1">
                        Login
                    </a>
                </div>
            </div>

        </div>

    </div>

</body>
</html>