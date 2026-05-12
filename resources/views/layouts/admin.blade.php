<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', 'Admin Dashboard') - Barangay Records</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
</head>
<body class="bg-gray-100 h-screen flex overflow-hidden font-sans relative">

    <aside id="sidebar" class="w-64 bg-slate-800 text-gray-300 flex flex-col h-full fixed inset-y-0 left-0 z-50 transform -translate-x-full transition-transform duration-300 ease-in-out">
        <div class="h-16 flex items-center px-4 bg-slate-900 text-white font-bold text-lg leading-tight">
          <img src="https://scontent.fcrk1-5.fna.fbcdn.net/v/t39.30808-6/695274157_122127061965225703_6625311351955279676_n.jpg?_nc_cat=104&ccb=1-7&_nc_sid=1d70fc&_nc_eui2=AeFEcoVHH-PfmTtjjhJ62-Jz7F8F_KvQ973sXwX8q9D3vR0mJ3DMHOusWySr2TuM1DrUnqbK0Ty3RXeGoq06aNPb&_nc_ohc=3amlYti-TVcQ7kNvwGWp14F&_nc_oc=AdrAsyBu5b9OKsUAFr0mY-FJ552nwIaM9MFA8keLlX9wGG8ycucDF5d0W6421J6lmzI&_nc_zt=23&_nc_ht=scontent.fcrk1-5.fna&_nc_gid=gSJcvTZMzu3zRjHpLcW5sQ&_nc_ss=7b2a8&oh=00_Af4c7pxp57ho7CK6F34-Hy5MziQx-vFgFcnzrHXjF2EwYg&oe=6A06443A" 
                 alt="Logo" 
                 class="w-12 h-12 rounded-full border-white/30 mr-3">
            <div>
                <span class="block text-sm">Resident Portal</span>
                <span class="block text-xs font-normal text-blue-300">Barangay Records</span>
            </div>
        </div>

        <nav class="flex-1 overflow-y-auto py-4">
            <div class="px-4 text-xs font-bold text-gray-500 uppercase tracking-wider mb-2">Dashboard</div>
            <a href="{{ route('admin.dashboard') }}" class="flex items-center px-4 py-2 hover:bg-slate-700 hover:text-white transition-colors">
                <i class="fa-solid fa-circle-info w-6 text-center"></i> Barangay Dashboard
            </a>
            <a href="{{ route('admin.officials') }}" class="flex items-center px-4 py-2 hover:bg-slate-700 hover:text-white transition-colors">
                <i class="fa-solid fa-users-gear w-6 text-center"></i> Barangay Official
            </a>
            <a href="{{ route('admin.residents') }}" class="flex items-center px-4 py-2 hover:bg-slate-700 hover:text-white transition-colors">
                <i class="fa-solid fa-users w-6 text-center"></i> Resident
            </a>
            <a href="{{ route('admin.announcements') }}" class="flex items-center px-4 py-2 hover:bg-slate-700 hover:text-white transition-colors">
                <i class="fa-solid fa-bullhorn w-6 text-center"></i> Announcements
            </a>
            <a href="{{ route('admin.blotter') }}" class="flex items-center px-4 py-2 hover:bg-slate-700 hover:text-white transition-colors">
                <i class="fa-solid fa-book-open w-6 text-center"></i> Blotter Record
            </a>

            <div class="px-4 text-xs font-bold text-gray-500 uppercase tracking-wider mt-6 mb-2">Forms</div>
            <a href="{{ route('admin.certificates') }}" class="flex items-center px-4 py-2 hover:bg-slate-700 hover:text-white transition-colors">
                <i class="fa-solid fa-file-contract w-6 text-center"></i> Certificate
            </a>

        
        </nav>
    </aside>

    <div id="overlay" class="fixed inset-0 bg-black/40 z-40 hidden transition-opacity"></div>

    <div class="flex-1 flex flex-col h-full overflow-hidden w-full">
        
        <header class="h-14 bg-blue-600 text-white flex items-center justify-between px-4 shadow-md z-10">
            <div class="flex items-center">
                <button id="sidebarToggle" class="mr-4 hover:text-gray-200 focus:outline-none p-1 rounded hover:bg-blue-700 transition">
                    <i class="fa-solid fa-bars text-lg"></i>
                </button>
                <span class="font-semibold">@yield('header_title', 'Home')</span>
            </div>
            <div class="flex items-center space-x-4">
                <div class="flex items-center space-x-2 cursor-pointer">
                    <i class="fa-solid fa-user-shield text-blue-300"></i>
                    <span class="font-medium text-sm">{{ Auth::user()->name ?? 'Admin User' }}</span>
                </div>
            </div>
        </header>

        <main class="flex-1 overflow-y-auto p-6">
            @yield('content')
        </main>

    </div>

    <script>
        const sidebar = document.getElementById('sidebar');
        const overlay = document.getElementById('overlay');
        const sidebarToggle = document.getElementById('sidebarToggle');

        function toggleSidebar() {
            sidebar.classList.toggle('-translate-x-full');
            
            overlay.classList.toggle('hidden');
        }

        sidebarToggle.addEventListener('click', (e) => {
            e.stopPropagation();
            toggleSidebar();
        });

        overlay.addEventListener('click', toggleSidebar);
    </script>
    <script>
        const sidebar = document.getElementById('sidebar');
    </script>

    @stack('scripts')

</body>
</html>
</body>
</html>