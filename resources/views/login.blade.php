<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login - Brgy. Medina Management System</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
    <style>
        .bg-barangay {
            background: linear-gradient(rgba(0, 0, 0, 0.5), rgba(0, 0, 0, 0.5)), 
                        url("https://scontent.fcrk1-5.fna.fbcdn.net/v/t39.30808-6/693583051_122127062079225703_1037843608348263317_n.jpg?_nc_cat=104&ccb=1-7&_nc_sid=2a1932&_nc_eui2=AeFuVMxvZ-rzWnLA3_liSPtnARAnyzusvZQBECfLO6y9lLGT8IXm_GSLmrXNzZOnTflKn4Kk3Nf8pdC7PacNBdIS&_nc_ohc=IhykbzaJT9gQ7kNvwGD-HOF&_nc_oc=Ado0GwWRVKWDJd4gunLrSevj7a9mHx3pjkkNnFxMXg9iTqLYHjauaUBjp-89EXouMwE&_nc_zt=23&_nc_ht=scontent.fcrk1-5.fna&_nc_gid=v9WfoRA8K2PpCK7EhN2PUg&_nc_ss=7b2a8&oh=00_Af4aHaQExZoNc8zugz7seE8CZ083N6qg67BXWwOTFtNHHA&oe=6A066723") no-repeat center center fixed;
            background-size: cover;
        }
    </style>
</head>
<body class="bg-gray-100 font-sans min-h-screen flex flex-col">

    <header class="bg-gradient-to-r from-blue-900 to-blue-800 p-5 shadow-xl sticky top-0 z-50">
        <div class="container mx-auto flex items-center">
            <div class="bg-white p-1 rounded-full mr-4 shadow-lg">
                <img src="https://scontent.fcrk1-5.fna.fbcdn.net/v/t39.30808-6/695274157_122127061965225703_6625311351955279676_n.jpg?_nc_cat=104&ccb=1-7&_nc_sid=1d70fc&_nc_eui2=AeFEcoVHH-PfmTtjjhJ62-Jz7F8F_KvQ973sXwX8q9D3vR0mJ3DMHOusWySr2TuM1DrUnqbK0Ty3RXeGoq06aNPb&_nc_ohc=3amlYti-TVcQ7kNvwGWp14F&_nc_oc=AdrAsyBu5b9OKsUAFr0mY-FJ552nwIaM9MFA8keLlX9wGG8ycucDF5d0W6421J6lmzI&_nc_zt=23&_nc_ht=scontent.fcrk1-5.fna&_nc_gid=gSJcvTZMzu3zRjHpLcW5sQ&_nc_ss=7b2a8&oh=00_Af4c7pxp57ho7CK6F34-Hy5MziQx-vFgFcnzrHXjF2EwYg&oe=6A06443A" alt="Logo" class="w-12 h-12 rounded-full">
            </div>
            <h1 class="text-white text-2xl md:text-3xl font-serif font-bold tracking-wider drop-shadow-md">
                Brgy. Medina Management System
            </h1>
        </div>
    </header>

    <main class="flex-grow bg-barangay flex flex-col items-center justify-center p-6 relative">
        
        <div class="bg-white rounded-lg shadow-2xl p-8 w-full max-w-sm z-10">
            <h2 class="text-2xl font-bold text-center text-gray-800 mb-8">Login</h2>

            @if(session('success'))
                <div class="mb-6 text-sm text-green-700 bg-green-50 p-4 rounded-lg border border-green-300 flex items-center shadow-sm">
                    <i class="fa-solid fa-circle-check text-green-500 mr-2 text-lg"></i> 
                    
                    <span class="font-bold">{{ session('success') }}</span>
                    
                </div>
            @endif

            @error('email')
                <div class="mb-6 text-sm text-red-600 bg-red-50 p-4 rounded-lg border border-red-200 flex items-center shadow-sm">
                    <i class="fa-solid fa-circle-exclamation mr-2 text-lg"></i> 
                    <span class="font-bold">{{ $message }}</span>
                </div>
            @enderror

            <form action="{{ route('login.submit') }}" method="POST">
                @csrf
                <div class="mb-4">
                    <input type="email" name="email" placeholder="Enter your email" required value="{{ old('email') }}"
                        class="w-full border border-gray-200 rounded px-4 py-3 text-sm focus:outline-none focus:border-teal-500 focus:ring-1 focus:ring-teal-500 transition">
                </div>

                <div class="mb-4">
                    <input type="password" name="password" placeholder="Enter your password" required
                        class="w-full border border-gray-200 rounded px-4 py-3 text-sm focus:outline-none focus:border-teal-500 focus:ring-1 focus:ring-teal-500 transition">
                </div>

                <div class="mb-6 text-left">
                    <a href="{{ route('password.request') }}" class="text-xs font-semibold text-teal-600 hover:text-teal-700">Forgot password?</a>                </div>

                <button type="submit" class="w-full bg-teal-600 hover:bg-teal-700 text-white font-medium py-3 rounded transition duration-200">
                    Login
                </button>
            </form>

            <div class="flex items-center my-6">
                <div class="flex-grow border-t border-gray-200"></div>
                <span class="px-3 text-xs text-gray-400 uppercase tracking-wide">Or</span>
                <div class="flex-grow border-t border-gray-200"></div>
            </div>

            <a href="{{ route('google.login') }}" class="w-full flex items-center justify-center border border-gray-300 hover:bg-gray-50 text-gray-700 font-medium py-2.5 rounded transition duration-200 mb-6">
                <img src="https://www.svgrepo.com/show/475656/google-color.svg" class="w-5 h-5 mr-3" alt="Google">
                Sign in with Google
            </a>

            <p class="text-center text-sm text-gray-600">
                Don't have an account? <a href="{{ route('register') }}" class="text-teal-600 font-semibold hover:underline">Signup</a>
            </p>
        </div>

        <div class="mt-6 z-10">
            <a href="{{ route('admin.login') }}" class="inline-block bg-white/90 text-slate-700 hover:bg-white px-5 py-2.5 rounded-lg font-bold text-sm shadow-lg transition-all backdrop-blur-sm">
                <i class="fa-solid fa-user-shield mr-2 text-teal-600"></i> Admin Portal Login
            </a>
        </div>

    </main>

</body>
</html>