<?php

namespace App\Http\Controllers;

use App\Models\Score;
use Illuminate\Http\Request;
use Illuminate\Http\JsonResponse;
use Illuminate\View\View;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\Auth;

class GameController extends Controller
{
    // ----------------------------------------------------------------
    //  Views
    // ----------------------------------------------------------------

    /**
     * GET /lobby
     * Tampilkan halaman lobby + top 50 leaderboard untuk side panel.
     */
    public function lobby(): View
    {
        $scores = Cache::remember('lb:top50:all', 30, function () {
            return Score::orderByDesc('score')
                ->limit(50)
                ->get(['id', 'player_name', 'score', 'level', 'combo_max', 'accuracy', 'difficulty']);
        });

        $hiScore = $scores->first()?->score ?? 0;

        // Rank player yang sedang login (null jika guest)
        $myRank = null;
        $myBest = null;
        if (Auth::check()) {
            $myBest = Score::where('user_id', Auth::id())
                ->orderByDesc('score')
                ->first(['score']);

            if ($myBest) {
                $myRank = Score::where('score', '>', $myBest->score)->count() + 1;
            }
        }

        return view('lobby', compact('scores', 'hiScore', 'myRank', 'myBest'));
    }

    /** GET /game */
    public function game(): View
    {
        return view('game');
    }

    /** GET /leaderboard?difficulty=normal */
    public function leaderboard(Request $request): View
    {
        $difficulty = $request->query('difficulty', 'all');

        $scores = Cache::remember("lb:top50:{$difficulty}", 30, function () use ($difficulty) {
            $query = Score::orderByDesc('score')->limit(50);

            if ($difficulty !== 'all') {
                $query->where('difficulty', $difficulty);
            }

            return $query->get(['id', 'player_name', 'score', 'level', 'combo_max', 'accuracy', 'difficulty']);
        });

        return view('leaderboard', compact('scores', 'difficulty'));
    }

    // ----------------------------------------------------------------
    //  API
    // ----------------------------------------------------------------

    /**
     * POST /api/scores
     * Simpan skor baru; kembalikan rank player di leaderboard.
     */
    public function store(Request $request): JsonResponse
    {
        $data = $request->validate([
            'player_name'      => ['required_without:user_id', 'nullable', 'string', 'max:50'],
            'score'            => ['required', 'integer', 'min:0'],
            'level'            => ['sometimes', 'integer', 'min:1'],
            'combo_max'        => ['sometimes', 'integer', 'min:0'],
            'accuracy'         => ['sometimes', 'integer', 'min:0', 'max:100'],
            'duration_seconds' => ['sometimes', 'integer', 'min:0'],
            'difficulty'       => ['sometimes', 'string', 'in:easy,normal,hard,punk'],
        ]);

        // Gunakan nama user yang login jika tersedia
        if (Auth::check()) {
            $data['user_id']     = Auth::id();
            $data['player_name'] = $data['player_name'] ?? Auth::user()->name;
        }

        // Default values
        $data['difficulty'] = $data['difficulty'] ?? 'normal';
        $data['level']      = $data['level'] ?? 1;

        $score = Score::create($data);

        // Hapus semua cache leaderboard yang relevan
        Cache::forget('lb:top50:all');
        Cache::forget("lb:top50:{$data['difficulty']}");

        // Hitung rank global (berdasarkan semua difficulty)
        $rank = Score::where('score', '>', $score->score)->count() + 1;

        return response()->json([
            'message' => 'Score saved!',
            'rank'    => $rank,
            'score'   => $score->score,
            'id'      => $score->id,
        ], 201);
    }

    /**
     * GET /api/leaderboard?difficulty=normal&limit=50
     * JSON leaderboard — dipakai game client untuk update live.
     */
    public function leaderboardApi(Request $request): JsonResponse
    {
        $difficulty = $request->query('difficulty');
        $limit      = min((int) $request->query('limit', 50), 100);

        // Key cache berbeda per kombinasi difficulty + limit
        $cacheKey = $difficulty
            ? "lb:top{$limit}:{$difficulty}"
            : "lb:top{$limit}:all";

        $scores = Cache::remember($cacheKey, 30, function () use ($difficulty, $limit) {
            $query = Score::orderByDesc('score')->limit($limit);

            if ($difficulty) {
                $query->where('difficulty', $difficulty);
            }

            return $query->get(['player_name', 'score', 'level', 'combo_max', 'accuracy', 'difficulty']);
        });

        return response()->json([
            'data' => $scores->values()->map(fn ($s, $i) => [
                'rank'        => $i + 1,
                'player_name' => $s->player_name,
                'score'       => $s->score,
                'level'       => $s->level,
                'combo_max'   => $s->combo_max,
                'accuracy'    => $s->accuracy,
                'difficulty'  => $s->difficulty,
            ]),
        ]);
    }
}