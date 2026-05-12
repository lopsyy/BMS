<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin Access - Brgy. Medina</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
    <style>
        .bg-admin {
            background: linear-gradient(rgba(15, 23, 42, 0.4), rgba(15, 23, 42, 0.4)), 
                        url("https://scontent.fcrk1-5.fna.fbcdn.net/v/t39.30808-6/693583051_122127062079225703_1037843608348263317_n.jpg?_nc_cat=104&ccb=1-7&_nc_sid=2a1932&_nc_eui2=AeFuVMxvZ-rzWnLA3_liSPtnARAnyzusvZQBECfLO6y9lLGT8IXm_GSLmrXNzZOnTflKn4Kk3Nf8pdC7PacNBdIS&_nc_ohc=IhykbzaJT9gQ7kNvwGD-HOF&_nc_oc=Ado0GwWRVKWDJd4gunLrSevj7a9mHx3pjkkNnFxMXg9iTqLYHjauaUBjp-89EXouMwE&_nc_zt=23&_nc_ht=scontent.fcrk1-5.fna&_nc_gid=v9WfoRA8K2PpCK7EhN2PUg&_nc_ss=7b2a8&oh=00_Af4aHaQExZoNc8zugz7seE8CZ083N6qg67BXWwOTFtNHHA&oe=6A066723") no-repeat center center fixed;
            background-size: cover;
        }
    </style>
</head>
<body class="bg-admin min-h-screen flex items-center justify-center p-6">
    <div class="max-w-md w-full bg-white/90 backdrop-blur-md rounded-3xl shadow-[0_35px_60px_-15px_rgba(0,0,0,0.3)] overflow-hidden border border-white/20">
        
        <div class="bg-slate-600/90 p-8 text-center text-white">
            <img src="https://scontent.fcrk1-5.fna.fbcdn.net/v/t39.30808-6/695274157_122127061965225703_6625311351955279676_n.jpg?_nc_cat=104&ccb=1-7&_nc_sid=1d70fc&_nc_eui2=AeFEcoVHH-PfmTtjjhJ62-Jz7F8F_KvQ973sXwX8q9D3vR0mJ3DMHOusWySr2TuM1DrUnqbK0Ty3RXeGoq06aNPb&_nc_ohc=3amlYti-TVcQ7kNvwGWp14F&_nc_oc=AdrAsyBu5b9OKsUAFr0mY-FJ552nwIaM9MFA8keLlX9wGG8ycucDF5d0W6421J6lmzI&_nc_zt=23&_nc_ht=scontent.fcrk1-5.fna&_nc_gid=gSJcvTZMzu3zRjHpLcW5sQ&_nc_ss=7b2a8&oh=00_Af4c7pxp57ho7CK6F34-Hy5MziQx-vFgFcnzrHXjF2EwYg&oe=6A06443A" 
                 alt="Logo" 
                 class="w-24 h-24 rounded-full mx-auto mb-4 border-4 border-white/30 shadow-xl">
            
            <h2 class="text-2xl font-black uppercase tracking-widest">Admin Portal</h2>
            <p class="text-slate-200 text-xs mt-1 font-bold">BRGY. MEDINA MANAGEMENT</p>
        </div>

        <div class="p-10">
            <form action="/admin/login" method="POST">
    @csrf
    <div class="mb-5">
        <label class="block text-slate-700 text-xs font-black uppercase tracking-wider mb-2 ml-1">Admin Email</label>
        <input type="email" name="email" 
               class="w-full px-4 py-4 rounded-xl bg-white border-2 border-slate-100 focus:border-slate-500 focus:ring-0 outline-none transition-all" 
               placeholder="admin@medina.com" required>
    </div>
    <div class="mb-8">
        <label class="block text-slate-700 text-xs font-black uppercase tracking-wider mb-2 ml-1">Secret Password</label>
        <input type="password" name="password" 
               class="w-full px-4 py-4 rounded-xl bg-white border-2 border-slate-100 focus:border-slate-500 focus:ring-0 outline-none transition-all" 
               placeholder="••••••••" required>
    </div>
    <button type="submit" class="w-full bg-slate-600 hover:bg-slate-700 text-white font-black py-4 rounded-xl transition-all shadow-lg uppercase tracking-widest active:scale-95">
        Access Dashboard
    </button>
</form>
            
            <a href="{{ url('/') }}" class="block text-center mt-8 text-slate-500 font-bold text-sm hover:text-slate-800 transition-colors underline underline-offset-4 decoration-slate-300">
                <i class="fa-solid fa-arrow-left-long mr-2"></i> Return to Resident Login
            </a>
        </div>
    </div>
    @if ($errors->any())
    <div class="mb-4 p-3 rounded-lg bg-red-100 border border-red-200 text-red-700 text-sm">
        <ul class="list-disc list-inside">
            @foreach ($errors->all() as $error)
                <li>{{ $error }}</li>
            @endforeach
        </ul>
    </div>
@endif
</body>
</html>