<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Http;

class NBAController extends Controller
{
    private $baseUrl = 'https://www.thesportsdb.com/api/v1/json/3';

    /**
     * Convierte HTTP a HTTPS y maneja nulos
     */
    private function secureUrl($url)
    {
        if (!$url) return null;
        return str_replace('http://', 'https://', $url);
    }

    public function index()
    {
        $response = Http::get("{$this->baseUrl}/search_all_teams.php?l=NBA");
        $teams = $response->json()['teams'] ?? [];

        // BLINDAJE AQUÍ: Usamos '?? null' al leer el dato
        foreach ($teams as &$team) {
            $team['strTeamBadge'] = $this->secureUrl($team['strTeamBadge'] ?? null);
        }

        return view('nba.index', ['teams' => $teams]);
    }

    public function showTeam($id)
    {
        // Bajamos toda la lista para evitar el error del "Arsenal"
        $response = Http::get("{$this->baseUrl}/search_all_teams.php?l=NBA");
        $allTeams = $response->json()['teams'] ?? [];
        
        $team = collect($allTeams)->firstWhere('idTeam', $id);

        if (!$team) {
            return redirect()->route('nba.index');
        }

        // BLINDAJE AQUÍ TAMBIÉN
        $team['strTeamBadge']    = $this->secureUrl($team['strTeamBadge'] ?? null);
        $team['strStadiumThumb'] = $this->secureUrl($team['strStadiumThumb'] ?? null);
        $team['strTeamFanart1']  = $this->secureUrl($team['strTeamFanart1'] ?? null);

        // Jugadores
        $playersResponse = Http::get("{$this->baseUrl}/lookup_all_players.php?id={$id}");
        $players = $playersResponse->json()['player'] ?? [];

        foreach ($players as &$player) {
            $player['strCutout'] = $this->secureUrl($player['strCutout'] ?? null);
            $player['strThumb']  = $this->secureUrl($player['strThumb'] ?? null);
        }

        return view('nba.team', [
            'team' => $team,
            'players' => $players
        ]);
    }

    public function showPlayer($id)
    {
        $response = Http::get("{$this->baseUrl}/lookupplayer.php?id={$id}");
        $data = $response->json();

        if (!isset($data['players'][0])) {
            return back();
        }

        $player = $data['players'][0];
        
        // BLINDAJE FINAL
        $player['strCutout'] = $this->secureUrl($player['strCutout'] ?? null);
        $player['strThumb']  = $this->secureUrl($player['strThumb'] ?? null);

        return view('nba.player', ['player' => $player]);
    }
}