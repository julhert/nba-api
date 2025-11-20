<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>{{ $player['strPlayer'] }}</title>
    <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="bg-slate-950 min-h-screen text-white flex items-center justify-center p-4">

    <div class="max-w-4xl w-full bg-slate-900 rounded-2xl shadow-2xl overflow-hidden border border-slate-800 flex flex-col md:flex-row">
        
        <div class="md:w-2/5 bg-linear-to-br from-orange-600 to-red-800 flex items-center justify-center relative overflow-hidden p-6">
            <span class="absolute text-[12rem] font-bold text-white opacity-10 -right-10 top-10 select-none">NBA</span>
            
            @if(isset($player['strCutout']))
                <img src="{{ $player['strCutout'] }}" class="relative z-10 w-full drop-shadow-2xl transform hover:scale-105 transition duration-500">
            @elseif(isset($player['strThumb']))
                <img src="{{ $player['strThumb'] }}" class="relative z-10 w-full rounded-lg shadow-lg">
            @else
                <span class="text-8xl">🏀</span>
            @endif

            <button onclick="history.back()" class="absolute top-4 left-4 bg-black/40 px-3 py-1 rounded text-sm hover:bg-black/60 transition z-20">
                ← Volver
            </button>
        </div>

        <div class="md:w-3/5 p-8 md:p-12">
            <div class="flex justify-between items-start mb-6">
                <div>
                    <h1 class="text-4xl font-bold mb-1">{{ $player['strPlayer'] }}</h1>
                    <a href="#" class="text-orange-500 font-semibold hover:underline">{{ $player['strTeam'] }}</a>
                </div>
                <div class="text-right">
                    <span class="block text-5xl font-black text-slate-800 stroke-white text-shadow">{{ $player['strNumber'] ?? '#' }}</span>
                </div>
            </div>

            <div class="grid grid-cols-2 gap-4 mb-8">
                <div class="bg-slate-800 p-3 rounded">
                    <span class="text-xs text-slate-500 uppercase block">Nacionalidad</span>
                    <span class="font-bold">{{ $player['strNationality'] }}</span>
                </div>
                <div class="bg-slate-800 p-3 rounded">
                    <span class="text-xs text-slate-500 uppercase block">Posición</span>
                    <span class="font-bold">{{ $player['strPosition'] }}</span>
                </div>
                <div class="bg-slate-800 p-3 rounded">
                    <span class="text-xs text-slate-500 uppercase block">Altura</span>
                    <span class="font-bold">{{ $player['strHeight'] }}</span>
                </div>
                <div class="bg-slate-800 p-3 rounded">
                    <span class="text-xs text-slate-500 uppercase block">Peso</span>
                    <span class="font-bold">{{ $player['strWeight'] }}</span>
                </div>
            </div>

            <h3 class="font-bold text-lg mb-2 border-b border-slate-700 pb-2">Biografía</h3>
            <div class="text-slate-400 text-sm leading-relaxed max-h-48 overflow-y-auto pr-2 custom-scrollbar">
                <p>{{ $player['strDescriptionES'] ?? $player['strDescriptionEN'] ?? 'No hay biografía disponible para este jugador.' }}</p>
            </div>
        </div>
    </div>

</body>
</html>