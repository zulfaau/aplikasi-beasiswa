<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class ChatbotLog extends Model
{
    protected $table = 'chatbot_logs';

    public $incrementing = false;

    protected $keyType = 'string';

    public $timestamps = false;

    protected $fillable = [
        'session_id',
        'user_message',
        'normalized_message',
        'intent',
        'rag_mode',
        'query_time_ms',
        'ai_response_time_ms',
        'total_response_time_ms',
        'results_count',
        'is_fallback',
    ];

    /**
     * Get the average total response time in ms.
     */
    public static function avgResponseTime(): ?float
    {
        return self::whereNotNull('total_response_time_ms')->avg('total_response_time_ms');
    }

    /**
     * Get the fallback rate as a percentage.
     */
    public static function fallbackRate(): float
    {
        $total = self::count();
        if ($total === 0) return 0;
        $fallbacks = self::where('is_fallback', true)->count();
        return round(($fallbacks / $total) * 100, 2);
    }

    /**
     * Get the zero-result rate as a percentage.
     */
    public static function zeroResultRate(): float
    {
        $total = self::count();
        if ($total === 0) return 0;
        $zeroResults = self::where('results_count', 0)->count();
        return round(($zeroResults / $total) * 100, 2);
    }
}
