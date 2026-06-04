<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Builder;

class Score extends Model
{
    protected $fillable = [
        'user_id',
        'player_name',
        'score',
        'level',
        'combo_max',
        'accuracy',
        'duration_seconds',
        'difficulty',
    ];

    protected $casts = [
        'score'            => 'integer',
        'level'            => 'integer',
        'combo_max'        => 'integer',
        'accuracy'         => 'integer',
        'duration_seconds' => 'integer',
    ];

    // ----------------------------------------------------------------
    //  Relations
    // ----------------------------------------------------------------

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    // ----------------------------------------------------------------
    //  Scopes
    // ----------------------------------------------------------------

    /** Filter by difficulty */
    public function scopeDifficulty(Builder $query, string $difficulty): Builder
    {
        return $query->where('difficulty', $difficulty);
    }

    /** Top N scores, ordered highest first */
    public function scopeTopScores(Builder $query, int $limit = 10): Builder
    {
        return $query->orderByDesc('score')->limit($limit);
    }

    /** Scores from the last N days */
    public function scopeRecent(Builder $query, int $days = 7): Builder
    {
        return $query->where('created_at', '>=', now()->subDays($days));
    }

    // ----------------------------------------------------------------
    //  Helpers
    // ----------------------------------------------------------------

    /** Rank of this score on the global leaderboard (same difficulty) */
    public function getRankAttribute(): int
    {
        return static::where('difficulty', $this->difficulty)
            ->where('score', '>', $this->score)
            ->count() + 1;
    }

    /** Human-readable duration, e.g. "1:42" */
    public function getFormattedDurationAttribute(): string
    {
        $m = intdiv($this->duration_seconds, 60);
        $s = $this->duration_seconds % 60;
        return $m . ':' . str_pad($s, 2, '0', STR_PAD_LEFT);
    }

    /** Leaderboard for a given difficulty (cached 60 s) */
    public static function leaderboard(string $difficulty = 'normal', int $limit = 10): \Illuminate\Support\Collection
    {
        return cache()->remember(
            "leaderboard:{$difficulty}:{$limit}",
            60,
            fn () => static::difficulty($difficulty)
                ->topScores($limit)
                ->get(['id', 'player_name', 'score', 'level', 'combo_max', 'accuracy', 'created_at'])
        );
    }
}
