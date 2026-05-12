<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', 'Resident Portal') - Brgy Medina</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    
    <link href="https://cdn.maptiler.com/maptiler-sdk-js/v1.2.0/maptiler-sdk.css" rel="stylesheet" />
    <script src="https://cdn.maptiler.com/maptiler-sdk-js/v1.2.0/maptiler-sdk.umd.js"></script>
</head>
<body class="bg-gray-100 h-screen flex overflow-hidden font-sans">

    <aside id="sidebar" class="w-64 bg-slate-800 text-gray-300 flex flex-col h-full fixed inset-y-0 left-0 z-50 transform -translate-x-full transition-transform duration-300 ease-in-out">
        <div class="h-18 flex items-center px-4 bg-slate-900 text-white font-bold text-lg py-4">
            <img src="https://scontent.fcrk1-5.fna.fbcdn.net/v/t39.30808-6/695274157_122127061965225703_6625311351955279676_n.jpg?_nc_cat=104&ccb=1-7&_nc_sid=1d70fc&_nc_eui2=AeFEcoVHH-PfmTtjjhJ62-Jz7F8F_KvQ973sXwX8q9D3vR0mJ3DMHOusWySr2TuM1DrUnqbK0Ty3RXeGoq06aNPb&_nc_ohc=3amlYti-TVcQ7kNvwGWp14F&_nc_oc=AdrAsyBu5b9OKsUAFr0mY-FJ552nwIaM9MFA8keLlX9wGG8ycucDF5d0W6421J6lmzI&_nc_zt=23&_nc_ht=scontent.fcrk1-5.fna&_nc_gid=gSJcvTZMzu3zRjHpLcW5sQ&_nc_ss=7b2a8&oh=00_Af4c7pxp57ho7CK6F34-Hy5MziQx-vFgFcnzrHXjF2EwYg&oe=6A06443A" 
                 alt="Logo" 
                 class="w-16 h-16 rounded-full border-white/30 mr-2 object-cover"> 
            Resident Portal
        </div>

        <nav class="flex-1 overflow-y-auto py-4">
            <div class="px-4 text-xs font-bold text-gray-500 uppercase tracking-wider mb-2">My Menu</div>
            
            <a href="{{ route('dashboard') }}" class="sidebar-link flex items-center px-4 py-2 hover:bg-slate-700 hover:text-white transition-colors">
                <i class="fa-solid fa-border-all w-6 text-center"></i> My Dashboard
            </a>
            
            <div class="px-4 text-xs font-bold text-gray-500 uppercase tracking-wider mt-6 mb-2">Services</div>
            
            <a href="/request-document" class="sidebar-link flex items-center px-4 py-2 hover:bg-slate-700 hover:text-white transition-colors">
                <i class="fa-solid fa-file-signature w-6 text-center"></i> Request Document
            </a>
            <a href="/report-incident" class="sidebar-link flex items-center px-4 py-2 hover:bg-slate-700 hover:text-white transition-colors">
                <i class="fa-solid fa-triangle-exclamation w-6 text-center"></i> Report Incident
            </a>

            <div class="px-4 text-xs font-bold text-gray-500 uppercase tracking-wider mt-6 mb-2">Information</div>

            <a href="/announcements" class="sidebar-link flex items-center px-4 py-2 hover:bg-slate-700 hover:text-white transition-colors">
                <i class="fa-solid fa-bullhorn w-6 text-center"></i> Announcements
            </a>

            <a href="{{ Route::has('resident.officials') ? route('resident.officials') : '/officials' }}" class="sidebar-link flex items-center px-4 py-2 hover:bg-slate-700 hover:text-white transition-colors">
                <i class="fa-solid fa-users-gear w-6 text-center"></i> Barangay Officials
            </a>
            
        </nav>
    </aside>

    <div id="overlay" class="fixed inset-0 bg-black/40 z-40 hidden transition-opacity cursor-pointer"></div>

    <div class="flex-1 flex flex-col h-full overflow-hidden w-full">
        
        <header class="h-14 bg-white border-b text-gray-700 flex items-center justify-between px-4 shadow-sm z-10">
            <div class="flex items-center space-x-3">
                <button id="sidebarToggle" class="text-gray-600 hover:text-slate-900 focus:outline-none p-1.5 rounded hover:bg-gray-100 transition duration-150">
                    <i class="fa-solid fa-bars text-xl"></i>
                </button>
                <span class="font-semibold">@yield('header_title', 'Welcome!')</span>
            </div>
        
            <div class="flex items-center space-x-2 border-l pl-4">
                <div class="h-8 w-8 rounded-full bg-blue-500 flex items-center justify-center text-white font-bold shadow-sm">
                    {{ substr(Auth::user()->name ?? 'R', 0, 1) }}
                </div>
            </div>
        </header>

        <main class="flex-1 overflow-y-auto p-6 bg-gray-50">
            @yield('content')
        </main>
    </div>

    <script>
        const sidebar = document.getElementById('sidebar');
        const overlay = document.getElementById('overlay');
        const sidebarToggle = document.getElementById('sidebarToggle');
        const sidebarLinks = document.querySelectorAll('.sidebar-link');

        function toggleSidebar() {
            sidebar.classList.toggle('-translate-x-full');
            overlay.classList.toggle('hidden');
        }

        sidebarToggle.addEventListener('click', (e) => {
            e.stopPropagation();
            toggleSidebar();
        });

        overlay.addEventListener('click', toggleSidebar);

        sidebarLinks.forEach(link => {
            link.addEventListener('click', () => {
                if(!sidebar.classList.contains('-translate-x-full')){
                    toggleSidebar();
                }
            });
        });
    </script>

</body>
</html>