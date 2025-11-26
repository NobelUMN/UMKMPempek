<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Login - Pempek Mak Nobel</title>
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <script src="https://cdn.tailwindcss.com"></script>
    <style>
        .glass {
            background: rgba(253, 253, 253, 0.15);
            box-shadow: 0 8px 32px 0 rgba(31, 38, 135, 0.37);
            backdrop-filter: blur(8px);
            -webkit-backdrop-filter: blur(8px);
            border-radius: 20px;
            border: 1px solid rgba(255,255,255,0.18);
        }
        .overlay-gradient {
            /* Tambahkan efek gradasi dan blob untuk background lebih menarik */
            background:
                radial-gradient(circle at 20% 90%, rgba(240,164,40,0.5) 0, transparent 60%),
                radial-gradient(circle at 80% 20%, rgba(24,123,205,0.5) 0, transparent 60%),
                linear-gradient(120deg, rgba(24,123,205,0.25) 0%, rgba(240,164,40,0.18) 100%);
            filter: blur(60px);
            pointer-events: none;
        }
        .bg-overlay-blur {
            position: absolute;
            inset: 0;
            z-index: 1;
            pointer-events: none;
        }
        .blob {
            position: absolute;
            border-radius: 50%;
            opacity: 0.5;
            filter: blur(60px);
            z-index: 2;
        }
        .blob1 {
            width: 500px;
            height: 500px;
            background: #187BCD;
            top: -120px;
            left: -120px;
        }
        .blob2 {
            width: 400px;
            height: 400px;
            background: #F0A428;
            bottom: -100px;
            right: -100px;
        }
        /* Autofill fix */
        input:-webkit-autofill,
        input:-webkit-autofill:focus,
        input:-webkit-autofill:hover,
        input:-webkit-autofill:active {
            -webkit-box-shadow: 0 0 0 1000px transparent inset !important;
            box-shadow: 0 0 0 1000px transparent inset !important;
            -webkit-text-fill-color: #fff !important;
            caret-color: #fff;
            transition: background-color 5000s ease-in-out 0s;
        }
        .login-title {
            cursor: default !important;
        }
        input, input:focus, input:hover {
            cursor: pointer !important;
        }
    </style>
</head>
<body class="min-h-screen flex items-center justify-center relative overflow-hidden bg-[#0a223a]">

    <!-- Background Image -->
    <div class="absolute inset-0 z-0">
        <img src="{{ asset('foto/MainBG.jpg') }}" alt="Background" class="w-full h-full object-cover object-center brightness-75" />
        <div class="bg-overlay-blur overlay-gradient"></div>
        <div class="blob blob1"></div>
        <div class="blob blob2"></div>
        <div class="absolute inset-0 bg-blue-900 opacity-60"></div>
    </div>

    <!-- Login Form -->
    <div class="relative z-10 w-full max-w-md mx-auto glass p-10 flex flex-col items-center">
        <h2 class="text-3xl font-bold text-white mb-8 tracking-wide text-center login-title">LOGIN</h2>
        <form action="/login" method="POST" class="w-full flex flex-col gap-5">
            @csrf
            <div>
                <label for="email" class="text-white text-sm mb-1 block">Username</label>
                <input type="email" id="email" name="email" required
                    class="w-full px-4 py-2 bg-transparent text-white border-b border-white focus:outline-none focus:border-blue-300 placeholder-white/70 font-semibold transition"
                    autocomplete="username">
            </div>
            <div>
                <label for="password" class="text-white text-sm mb-1 block">Password</label>
                <div class="relative">
                    <input type="password" id="password" name="password" required
                        class="w-full px-4 py-2 bg-transparent text-white border-b border-white focus:outline-none focus:border-blue-300 placeholder-white/70 font-semibold transition pr-10"
                        autocomplete="current-password">
                    <button type="button" onclick="togglePassword()" tabindex="-1"
                        class="absolute right-2 top-1/2 -translate-y-1/2 text-white focus:outline-none">
                        <svg id="eyeIcon" xmlns="http://www.w3.org/2000/svg" class="h-5 w-5" fill="none"
                            viewBox="0 0 24 24" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                d="M15 12a3 3 0 11-6 0 3 3 0 016 0z" />
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z" />
                        </svg>
                    </button>
                </div>
            </div>
            <div class="mt-2">
                <button type="submit" style="background-color: #187BCD; color: white;"
                    class="w-full font-bold py-2 rounded-full text-lg shadow hover:bg-blue-100 transition">
                    Login
                </button>
            </div>
            <div class="flex justify-end">
                <a href="#" class="text-xs text-white/80 hover:underline">Forgot Password?</a>
            </div>
            @if(session('error'))
                <p class="text-red-400 text-center mt-2">{{ session('error') }}</p>
            @endif
        </form>
    </div>
    <script>
        function togglePassword() {
            const pwd = document.getElementById('password');
            const eye = document.getElementById('eyeIcon');
            if (pwd.type === 'password') {
                pwd.type = 'text';
                eye.innerHTML = `<path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13.875 18.825A10.05 10.05 0 0112 19c-4.478 0-8.268-2.943-9.542-7a9.956 9.956 0 012.293-3.95m3.249-2.568A9.956 9.956 0 0112 5c4.478 0 8.268 2.943 9.542 7a9.956 9.956 0 01-4.043 5.306M15 12a3 3 0 11-6 0 3 3 0 016 0z" /><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 3l18 18" />`;
            } else {
                pwd.type = 'password';
                eye.innerHTML = `<path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z" /><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z" />`;
            }
        }
    </script>
</body>
</html>
