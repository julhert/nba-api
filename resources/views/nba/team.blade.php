<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>{{ $team['strTeam'] ?? 'Equipo NBA' }}</title>
    <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="bg-slate-950 min-h-screen text-white">

    <div class="relative h-80 w-full overflow-hidden">
        <div class="absolute inset-0 bg-cover bg-center opacity-40" 
             style="background-image: url('{{ $team['strStadiumThumb'] ?? $team['strTeamFanart1'] ?? 'https://via.placeholder.com/1920x1080/333333/ffffff?text=NBA' }}');">
        </div>
        <div class="absolute inset-0 bg-linear-to-t from-slate-950 via-transparent to-transparent"></div>

        <div class="absolute bottom-0 w-full container mx-auto px-4 py-6 flex items-end gap-6">
            <img src="{{ $team['strTeamBadge'] ?? 'https://via.placeholder.com/150/cccccc/000000?text=NBA' }}" 
                 class="w-32 h-32 bg-white rounded-full p-2 shadow-2xl object-contain">
            
            <div class="mb-2">
                <h1 class="text-5xl font-black italic uppercase tracking-wide">{{ $team['strTeam'] ?? 'Nombre Desconocido' }}</h1>
                <p class="text-orange-400 font-bold text-xl">{{ $team['strStadium'] ?? 'Estadio No Registrado' }}</p>
            </div>
        </div>
        
        <a href="{{ route('nba.index') }}" class="absolute top-6 left-6 bg-black/50 hover:bg-orange-600 px-4 py-2 rounded text-white transition">
            ← Volver
        </a>
    </div>

    <div class="container mx-auto px-4 py-10">
        <div class="bg-slate-900 p-6 rounded-xl mb-10 border-l-4 border-orange-500">
            <h3 class="text-xl font-bold mb-2">Acerca del equipo</h3>
            <p class="text-slate-300 leading-relaxed">
                {{ $team['strDescriptionES'] ?? $team['strDescriptionEN'] ?? 'Sin descripción disponible en la base de datos.' }}
            </p>
        </div>

        <h2 class="text-3xl font-bold mb-6 flex items-center gap-2">
            <span class="text-orange-500">🏀</span> Plantilla
        </h2>

        @if(count($players) > 0)
            <div class="grid grid-cols-2 md:grid-cols-4 lg:grid-cols-6 gap-4">
                @foreach($players as $player)
                <a href="{{ route('nba.player', ['id' => $player['idPlayer']]) }}" 
                   class="bg-slate-900 rounded-lg overflow-hidden hover:ring-2 hover:ring-orange-500 transition group">
                    
                    <div class="h-48 bg-linear-to-b from-slate-800 to-slate-900 flex items-end justify-center pt-4">
                        @if(isset($player['strCutout']))
                            <img src="{{ $player['strCutout'] }}" class="h-full object-contain group-hover:scale-105 transition duration-300">
                        @elseif(isset($player['strThumb']))
                            <img src="{{ $player['strThumb'] }}" class="w-full h-full object-cover opacity-80">
                        @else
                            <div class="text-6xl opacity-20 mb-10">👤</div>
                        @endif
                    </div>

                    <div class="p-3 text-center relative z-10 bg-slate-900">
                        <h3 class="font-bold text-sm truncate">{{ $player['strPlayer'] ?? 'Jugador' }}</h3>
                        <p class="text-xs text-orange-400">{{ $player['strPosition'] ?? 'N/A' }}</p>
                    </div>
                </a>
                @endforeach
            </div>
        @else
            <div class="p-8 text-center bg-slate-900 rounded-xl text-slate-400">
                No hay jugadores registrados en esta API para este equipo.
            </div>
        @endif
    </div>
</body>
</html>