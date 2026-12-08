
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="description" content="Create a community resident account for the Garbage Collection System.">

    <title>Garbage Collection System - Create Account</title>

    <script src="https://cdn.jsdelivr.net/npm/@tailwindcss/browser@4"></script>

    <style>
        @import url('https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700;800&display=swap');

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
            outline: 3px solid #0f766e;
            outline-offset: 3px;
        }

        @media (prefers-reduced-motion: reduce) {
            *,
            *::before,
            *::after {
                scroll-behavior: auto !important;
                transition-duration: 0.01ms !important;
                animation-duration: 0.01ms !important;
                animation-iteration-count: 1 !important;
            }
        }
    </style>
</head>

<body class="bg-[#125852] min-h-screen flex items-center justify-center p-4 sm:p-6 lg:p-8">

<main class="w-full max-w-6xl bg-[#136059] rounded-[2rem] lg:rounded-[2.5rem] shadow-[0_25px_60px_rgba(0,0,0,0.35)] overflow-hidden grid grid-cols-1 lg:grid-cols-12">

    <!-- LEFT SIDE -->
    <section class="lg:col-span-5 p-8 sm:p-12 flex flex-col justify-between text-white">

        <div>
            <h1 class="text-3xl sm:text-4xl font-extrabold tracking-tight leading-tight mb-4">
                Community Waste Collection Service Monitoring and Gap Tracking
            </h1>

            <p class="text-teal-100 text-sm sm:text-base leading-relaxed">
                Join your community and help build a cleaner, greener neighborhood.
            </p>
        </div>

        <div class="my-8 flex justify-center items-center">
            <img
                src="{{ asset('assets/images/Community-waste-logo.png') }}"
                alt="Community Waste Collection Service Logo"
                class="w-full max-w-[380px] h-auto object-contain">
        </div>

    </section>

    <!-- RIGHT SIDE -->
    <section class="lg:col-span-7 bg-white rounded-t-[2rem] lg:rounded-l-[2.5rem] lg:rounded-tr-none p-6 sm:p-10 lg:p-12 text-gray-800 flex flex-col justify-center shadow-inner">

        <div class="max-w-xl mx-auto w-full">

            <!-- PAGE TITLE -->
            <header class="mb-7">

                <h2 class="text-2xl sm:text-3xl font-extrabold text-center text-[#114b45] mb-2 tracking-wide">
                    CREATE USER ACCOUNT
                </h2>

                <p class="text-center text-sm text-gray-600">
                    Register your community resident account.
                </p>

            </header>

            <!-- SUCCESS MESSAGE -->
            @if(session('success'))
                <div class="bg-green-50 border border-green-300 text-green-800 rounded-xl p-4 mb-5 text-sm">
                    {{ session('success') }}
                </div>
            @endif

            <!-- ERROR MESSAGE -->
            @if($errors->any())
                <div class="bg-red-50 border border-red-300 text-red-800 rounded-xl p-4 mb-5 text-sm" role="alert">

                    <p class="font-bold mb-2">
                        Please correct the following errors:
                    </p>

                    <ul class="list-disc pl-5 space-y-1">
                        @foreach($errors->all() as $error)
                            <li>{{ $error }}</li>
                        @endforeach
                    </ul>

                </div>
            @endif

            <!-- REGISTRATION FORM -->
            <form
                action="{{ route('register.perform') }}"
                method="POST"
                class="space-y-5">

                @csrf

                <!-- PERSONAL INFORMATION -->
                <section>

                    <h3 class="text-sm font-bold text-[#115e59] uppercase tracking-wide mb-3">
                        Personal Information
                    </h3>

                    <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">

                        <!-- FIRST NAME -->
                        <div>

                            <label for="first_name"
                                class="block text-xs font-bold text-gray-600 uppercase mb-2">
                                First Name
                                <span class="text-red-700">*</span>
                            </label>

                            <input
                                type="text"
                                id="first_name"
                                name="first_name"
                                value="{{ old('first_name') }}"
                                required
                                maxlength="100"
                                autocomplete="given-name"
                                placeholder="Enter your first name"
                                class="w-full bg-[#f8fafc] border border-gray-300 px-4 py-3 rounded-xl text-sm text-gray-900 placeholder:text-gray-500 focus:outline-none focus:ring-2 focus:ring-[#136059]">

                            @error('first_name')
                                <p class="text-red-700 text-xs mt-1">{{ $message }}</p>
                            @enderror

                        </div>

                        <!-- LAST NAME -->
                        <div>

                            <label for="last_name"
                                class="block text-xs font-bold text-gray-600 uppercase mb-2">
                                Last Name
                                <span class="text-red-700">*</span>
                            </label>

                            <input
                                type="text"
                                id="last_name"
                                name="last_name"
                                value="{{ old('last_name') }}"
                                required
                                maxlength="100"
                                autocomplete="family-name"
                                placeholder="Enter your last name"
                                class="w-full bg-[#f8fafc] border border-gray-300 px-4 py-3 rounded-xl text-sm text-gray-900 placeholder:text-gray-500 focus:outline-none focus:ring-2 focus:ring-[#136059]">

                            @error('last_name')
                                <p class="text-red-700 text-xs mt-1">{{ $message }}</p>
                            @enderror

                        </div>

                    </div>

                </section>

                <!-- RESIDENT LOCATION -->
                <section>

                    <h3 class="text-sm font-bold text-[#115e59] uppercase tracking-wide mb-3">
                        Resident Location
                    </h3>

                    <label for="barangay_id"
                        class="block text-xs font-bold text-gray-600 uppercase mb-2">

                        Select Your Barangay
                        <span class="text-red-700">*</span>

                    </label>

                    <select
                        name="barangay_id"
                        id="barangay_id"
                        required
                        class="w-full bg-[#f8fafc] border border-gray-300 px-4 py-3 rounded-xl text-sm text-gray-900 focus:outline-none focus:ring-2 focus:ring-[#136059]">

                        <option value="">-- Select Your Barangay --</option>

                        @forelse($barangays as $barangay)

                            <option
                                value="{{ $barangay->id }}"
                                {{ old('barangay_id') == $barangay->id ? 'selected' : '' }}>

                                {{ $barangay->barangay_name }}

                            </option>

                        @empty

                            <option value="" disabled>
                                No active Barangays available
                            </option>

                        @endforelse

                    </select>

                    @error('barangay_id')
                        <p class="text-red-700 text-xs mt-1">{{ $message }}</p>
                    @enderror

                    <p class="text-gray-500 text-xs mt-2">
                        Select the barangay where you currently reside.
                    </p>

                </section>

                <!-- EMAIL -->
                <div>

                    <label for="email"
                        class="block text-xs font-bold text-gray-600 uppercase mb-2">

                        Email Address
                        <span class="text-red-700">*</span>

                    </label>

                    <input
                        type="email"
                        id="email"
                        name="email"
                        value="{{ old('email') }}"
                        required
                        maxlength="191"
                        autocomplete="email"
                        placeholder="example@email.com"
                        class="w-full bg-[#f8fafc] border border-gray-300 px-4 py-3 rounded-xl text-sm text-gray-900 placeholder:text-gray-500 focus:outline-none focus:ring-2 focus:ring-[#136059]">

                    @error('email')
                        <p class="text-red-700 text-xs mt-1">{{ $message }}</p>
                    @enderror

                </div>

                <!-- PASSWORD -->
                <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">

                    <div>

                        <label for="password"
                            class="block text-xs font-bold text-gray-600 uppercase mb-2">

                            Password
                            <span class="text-red-700">*</span>

                        </label>

                        <input
                            type="password"
                            id="password"
                            name="password"
                            required
                            minlength="8"
                            autocomplete="new-password"
                            placeholder="Minimum 8 characters"
                            class="w-full bg-[#f8fafc] border border-gray-300 px-4 py-3 rounded-xl text-sm text-gray-900 focus:outline-none focus:ring-2 focus:ring-[#136059]">

                        @error('password')
                            <p class="text-red-700 text-xs mt-1">{{ $message }}</p>
                        @enderror

                    </div>

                    <!-- CONFIRM PASSWORD -->
                    <div>

                        <label for="password_confirmation"
                            class="block text-xs font-bold text-gray-600 uppercase mb-2">

                            Confirm Password
                            <span class="text-red-700">*</span>

                        </label>

                        <input
                            type="password"
                            id="password_confirmation"
                            name="password_confirmation"
                            required
                            minlength="8"
                            autocomplete="new-password"
                            placeholder="Re-enter your password"
                            class="w-full bg-[#f8fafc] border border-gray-300 px-4 py-3 rounded-xl text-sm text-gray-900 focus:outline-none focus:ring-2 focus:ring-[#136059]">

                    </div>

                </div>

                <!-- CONSENT -->
                <div class="flex items-start gap-3">

                    <input
                        type="checkbox"
                        id="registration_consent"
                        name="registration_consent"
                        value="1"
                        required
                        {{ old('registration_consent') ? 'checked' : '' }}
                        class="mt-1 w-5 h-5 shrink-0 accent-[#115e59] cursor-pointer">

                    <label for="registration_consent"
                        class="text-xs sm:text-sm text-gray-700 leading-relaxed cursor-pointer">

                        I confirm that the information I provided is accurate and that I am registering for a community resident account.

                        <span class="text-red-700">*</span>

                    </label>

                </div>

                @error('registration_consent')
                    <p class="text-red-700 text-xs">{{ $message }}</p>
                @enderror

                <!-- SUBMIT BUTTON -->
                <div class="pt-1">

                    <button
                        type="submit"
                        class="w-full min-h-[50px] py-3.5 px-4 bg-[#115e59] hover:bg-[#0f4e49] focus-visible:ring-4 focus-visible:ring-teal-300 focus-visible:ring-offset-2 text-white font-bold rounded-xl shadow-lg transition-colors text-sm tracking-wide cursor-pointer">

                        CREATE USER ACCOUNT

                    </button>

                </div>

            </form>

            <!-- LOGIN -->
            <div class="text-center mt-6 text-sm text-gray-700 font-medium">

                Already have an account?

                <a
                    href="{{ route('login') }}"
                    class="text-[#115e59] font-bold hover:underline underline-offset-4 ml-1">

                    Login

                </a>

            </div>

        </div>

    </section>

</main>

</body>
</html>
