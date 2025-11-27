<!doctype html>
<html lang="en" class="h-full">

    <head>
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1">
        <title>Login - Modern UI</title>
        <script src="https://cdn.tailwindcss.com"></script>

        <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;600;700&display=swap" rel="stylesheet">

        <style>
            body {
                font-family: 'Inter', sans-serif;
            }
        </style>
    </head>

    <body class="h-full bg-[#0461CD] flex items-center justify-center p-4">

        <div
            class="backdrop-blur-xl bg-white/10 border border-white/20 shadow-2xl p-8 rounded-3xl w-full max-w-md text-white text-center">

            <!-- Logo -->
            <img src="{{ asset('backend/dark/assets/images/logo.png') }}" alt="Logo"
                class="w-24 mx-auto mb-4 drop-shadow-lg">

            <h2 class="text-3xl font-semibold mb-2">Welcome Back</h2>
            <p class="text-white/80 mb-8">Login to your dashboard</p>

            <!-- FORM -->
            <form action="{{ route('loginProses') }}" method="POST" class="text-left">
                @csrf

                <!-- Email -->
                <div class="mb-6">
                    <label class="block mb-1 text-white/90 font-medium">Email</label>
                    <input type="email" name="email"
                        class="w-full px-4 py-3 rounded-xl bg-white/20 border border-white/30 placeholder-white/60 text-white focus:ring-2 focus:ring-pink-300 focus:border-transparent outline-none"
                        placeholder="your@email.com" required>
                </div>

                <!-- Password -->
                <div class="mb-6">
                    <label class="block mb-1 text-white/90 font-medium">Password</label>
                    <input type="password" name="password"
                        class="w-full px-4 py-3 rounded-xl bg-white/20 border border-white/30 placeholder-white/60 text-white focus:ring-2 focus:ring-pink-300 focus:border-transparent outline-none"
                        placeholder="*******" required minlength="8">
                </div>

                <!-- Button -->
                <button
                    class="w-full bg-white text-indigo-600 font-semibold py-3 rounded-xl shadow-lg hover:bg-gray-100 transition">
                    Login
                </button>

                <p class="text-center mt-6 text-white/70 text-sm">
                    Forgot password? <a href="#" class="text-white font-semibold hover:underline">Reset here</a>
                </p>
            </form>

        </div>

        {{-- SweetAlert --}}
        <script src="{{ asset('sweetalert2/dist/sweetalert2.all.min.js') }}"></script>

        @if (session('success'))
            <script>
                Swal.fire({
                    title: "Good job!",
                    text: "{{ session('success') }}",
                    icon: "success"
                });
            </script>
        @endif

        @if (session('gagal'))
            <script>
                Swal.fire({
                    title: "Gagal!",
                    text: "{{ session('gagal') }}",
                    icon: "error"
                });
            </script>
        @endif

    </body>

</html>
