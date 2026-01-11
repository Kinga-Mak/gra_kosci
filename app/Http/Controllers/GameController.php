<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Session;

class GameController extends Controller
{
    public function index()
    {
        return view('players');
    }

    public function showGame() {
        $players=Session::get('players');
        if (!$players) return redirect('/');
        return view('game', compact('players'));
    }

    public function saveScores(Request $request)
    {
        return back()->with('success','Zapisano wyniki.');
    }

    public function askPlayerCount()
    {
        return view('player-count');
    }

    public function setPlayerCount(Request $request)
    {
        $request->validate([
            'count' => 'required|integer|min:2|max:6' // maksymalnie 6 graczy dla przejrzystości
        ]);

        Session::put('player_count', $request->count);

        return redirect('/players');
    }

    public function enterPlayerNames()
    {
        $count = Session::get('player_count');

        if (!$count) return redirect('/');

        return view('players', compact('count'));
    }

    public function storePlayers(Request $request)
    {
        $count = Session::get('player_count');
        $players = [];

        for ($i = 1; $i <= $count; $i++) {
            $key = 'player' . $i;
            $request->validate([$key => 'required|string']);
            $players[] = $request->$key;
        }

        Session::put('players', $players);

        return redirect('/game');
    }

}
