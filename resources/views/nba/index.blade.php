<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Equipos de la NBA</title>
    <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="bg-slate-900 min-h-screen text-white font-sans">
    
    <div class="container mx-auto px-4 py-8">
        <div class="text-center mb-12">
            <h1 class="text-5xl font-bold text-white">Equipos de la <span class="text-orange-500 drop-shadow-lg tracking-tighter">NBA</span></h1>
            <p class="text-slate-400 mt-2">Selecciona una franquicia</p>
        </div>

        <div class="grid grid-cols-2 md:grid-cols-4 lg:grid-cols-5 gap-6">
            @foreach($teams as $team)
            <a href="{{ route('nba.team', ['id' => $team['idTeam']]) }}" 
               class="group bg-slate-800 rounded-xl p-6 hover:bg-slate-700 transition duration-300 shadow-lg hover:-translate-y-2 flex flex-col items-center text-center">
                
                <img src="{{ $team['strTeamBadge'] ?? 'https://cdn-icons-png.flaticon.com/512/1041/1041168.png' }}" 
                class="w-24 h-24 object-contain mb-4 group-hover:scale-110 transition">
                
                <h2 class="font-bold text-lg leading-tight">{{ $team['strTeam'] }}</h2>
                <p class="text-xs text-orange-400 mt-1">{{ $team['strConference'] ?? 'NBA' }}</p>
            </a>
            @endforeach
        </div>
    </div>
</body>
</html>