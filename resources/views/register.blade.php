<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Register - Brgy. Medina Management System</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
    <style>
        .bg-barangay {
            background: linear-gradient(rgba(0, 0, 0, 0.5), rgba(0, 0, 0, 0.5)), 
                        url("https://scontent.fbag5-1.fna.fbcdn.net/v/t39.30808-6/468404378_586421167406215_5659422242114357334_n.jpg?_nc_cat=106&ccb=1-7&_nc_sid=2a1932&_nc_eui2=AeEjhJojInkw7zJQCyvTSuoJSclq8EibUjlJyWrwSJtSOX5liauZYqeQtvmYGoZhn69yuRMVnrIJm14iVO5YXZgw&_nc_ohc=tEEVCxpgMNsQ7kNvwGmJUH3&_nc_oc=AdrV6wJdew1BV42kt8DwnL-YX3S-FDRkxaxOYgSCdpViEJ90hWpk4mZaRhNGVpTHTIA&_nc_zt=23&_nc_ht=scontent.fbag5-1.fna&_nc_gid=BUQWEboMxecSEneIRLPHmA&_nc_ss=7b2a8&oh=00_Af6IdWWCpKPWTgxawGK6t8vSEeUlr8rYi-5t6qilGhmxBw&oe=69FA217D") no-repeat center center fixed;
            background-size: cover;
        }
    </style>
</head>
<body class="bg-gray-100 font-sans min-h-screen flex flex-col">

    <!-- Top Header Bar -->
    <header class="bg-gradient-to-r from-blue-900 to-blue-800 p-5 shadow-xl sticky top-0 z-50">
        <div class="container mx-auto flex items-center">
            <div class="bg-white p-1 rounded-full mr-4 shadow-lg">
                <img src="https://scontent.fbag4-1.fna.fbcdn.net/v/t39.30808-6/281296261_114472114601125_8259726374074704976_n.jpg?_nc_cat=108&ccb=1-7&_nc_sid=1d70fc&_nc_eui2=AeGCUK7BuzO4iAmsDHOF9swMicsd9T9U5MaJyx31P1TkxsiUobR3VK9F1L0ETDYF1Z5JcjkzAulB9XTmdmDJ-_OE&_nc_ohc=hcI625JdFocQ7kNvwGpL9cd&_nc_oc=AdpsxgZu4pbQYoXr3QHm_amfoi7WqqijiYptvDKlNV2eQzbdbZZRnmVkfC-IxvTDr20&_nc_zt=23&_nc_ht=scontent.fbag4-1.fna&_nc_gid=AF59qXwqgICYigK2GWx8NQ&_nc_ss=7b2a8&oh=00_Af7Hc-6FYnxyqysSWFFAQbaG592vKLj4hqmVrOD7P0ojfg&oe=69FA156F" alt="Logo" class="w-12 h-12 rounded-full">
            </div>
            <h1 class="text-white text-2xl md:text-3xl font-serif font-bold tracking-wider drop-shadow-md">
                Brgy. Medina Management System
            </h1>
        </div>
    </header>

    <!-- Main Background Area -->
    <main class="flex-grow bg-barangay flex flex-col items-center justify-center p-6 relative">
        
        <div class="bg-white rounded-lg shadow-2xl p-8 w-full max-w-sm z-10">
            <h2 class="text-2xl font-bold text-center text-gray-800 mb-8">Signup</h2>

            <!-- 🚨 THIS WILL SHOW ANY VALIDATION ERRORS (Like missing name or short password) -->
            @if ($errors->any())
                <div class="mb-6 text-sm text-red-600 bg-red-50 p-4 rounded-lg border border-red-200">
                    <ul class="list-disc pl-5">
                        @foreach ($errors->all() as $error)
                            <li>{{ $error }}</li>
                        @endforeach
                    </ul>
                </div>
            @endif

            <!-- Form pointing to the store route -->
            <form action="{{ route('register.store') }}" method="POST">
                @csrf
                
                <!-- 🚨 ADDED FULL NAME FIELD -->
                <div class="mb-4">
                    <input type="text" name="name" placeholder="Enter your full name" required value="{{ old('name') }}"
                        class="w-full border border-gray-200 rounded px-4 py-3 text-sm focus:outline-none focus:border-teal-500 focus:ring-1 focus:ring-teal-500 transition">
                </div>

                <!-- Email Input -->
                <div class="mb-4">
                    <input type="email" name="email" placeholder="Enter your email" required value="{{ old('email') }}"
                        class="w-full border border-gray-200 rounded px-4 py-3 text-sm focus:outline-none focus:border-teal-500 focus:ring-1 focus:ring-teal-500 transition">
                </div>

                <!-- Create Password -->
                <div class="mb-4">
                    <input type="password" name="password" placeholder="Create a password (min 8 chars)" required
                        class="w-full border border-gray-200 rounded px-4 py-3 text-sm focus:outline-none focus:border-teal-500 focus:ring-1 focus:ring-teal-500 transition">
                </div>

                <!-- Confirm Password -->
                <div class="mb-6">
                    <input type="password" name="password_confirmation" placeholder="Confirm your password" required
                        class="w-full border border-gray-200 rounded px-4 py-3 text-sm focus:outline-none focus:border-teal-500 focus:ring-1 focus:ring-teal-500 transition">
                </div>

                <!-- Signup Button -->
                <button type="submit" class="w-full bg-teal-600 hover:bg-teal-700 text-white font-medium py-3 rounded transition duration-200">
                    Signup
                </button>
            </form>

            <div class="flex items-center my-6">
                <div class="flex-grow border-t border-gray-200"></div>
                <span class="px-3 text-xs text-gray-400 uppercase tracking-wide">Or</span>
                <div class="flex-grow border-t border-gray-200"></div>
            </div>

            <a href="{{ route('google.login') }}" class="w-full flex items-center justify-center border border-gray-300 hover:bg-gray-50 text-gray-700 font-medium py-2.5 rounded transition duration-200 mb-6">
                <img src="https://www.svgrepo.com/show/475656/google-color.svg" class="w-5 h-5 mr-3" alt="Google">
                Sign up with Google
            </a>

            <p class="text-center text-sm text-gray-600">
                Already have an account? <a href="{{ route('login') }}" class="text-teal-600 font-semibold hover:underline">Login</a>
            </p>
        </div>
    </main>

</body>
</html>