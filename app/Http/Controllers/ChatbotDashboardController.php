<?php

namespace App\Http\Controllers;

use App\Models\ChatbotLog;
use Illuminate\Http\Request;

class ChatbotDashboardController extends Controller
{
    /**
     * Display chatbot performance metrics dashboard.
     */
    public function index(Request $request)
    {
        $days = (int) $request->input('days', 7);
        $since = now()->subDays($days);

        // Basic counts
        $totalRequests = ChatbotLog::where('created_at', '>=', $since)->count();
        $ragRequests = ChatbotLog::where('rag_mode', true)->where('created_at', '>=', $since)->count();
        $pureAiRequests = ChatbotLog::where('rag_mode', false)->where('created_at', '>=', $since)->count();

        // Response time metrics
        $avgResponseTime = ChatbotLog::where('created_at', '>=', $since)
            ->whereNotNull('total_response_time_ms')
            ->avg('total_response_time_ms');
        $avgResponseTime = $avgResponseTime ? round($avgResponseTime, 2) : 0;

        $avgQueryTime = ChatbotLog::where('created_at', '>=', $since)
            ->whereNotNull('query_time_ms')
            ->avg('query_time_ms');
        $avgQueryTime = $avgQueryTime ? round($avgQueryTime, 2) : 0;

        $avgAiTime = ChatbotLog::where('created_at', '>=', $since)
            ->whereNotNull('ai_response_time_ms')
            ->avg('ai_response_time_ms');
        $avgAiTime = $avgAiTime ? round($avgAiTime, 2) : 0;

        // Fallback rate
        $fallbackCount = ChatbotLog::where('is_fallback', true)->where('created_at', '>=', $since)->count();
        $fallbackRate = $totalRequests > 0 ? round(($fallbackCount / $totalRequests) * 100, 2) : 0;

        // Zero-result rate
        $zeroResultCount = ChatbotLog::where('results_count', 0)->where('created_at', '>=', $since)->count();
        $zeroResultRate = $totalRequests > 0 ? round(($zeroResultCount / $totalRequests) * 100, 2) : 0;

        // Top intents
        $topIntents = ChatbotLog::where('created_at', '>=', $since)
            ->whereNotNull('intent')
            ->selectRaw('intent, COUNT(*) as count')
            ->groupBy('intent')
            ->orderByDesc('count')
            ->limit(10)
            ->get();

        // Recent logs
        $recentLogs = ChatbotLog::orderByDesc('created_at')
            ->limit(50)
            ->get();

        // Daily breakdown (last 7 days)
        $dailyStats = ChatbotLog::where('created_at', '>=', $since)
            ->selectRaw('DATE(created_at) as date, COUNT(*) as total, AVG(total_response_time_ms) as avg_time, SUM(CASE WHEN is_fallback THEN 1 ELSE 0 END) as fallbacks')
            ->groupByRaw('DATE(created_at)')
            ->orderBy('date')
            ->get();

        return view('admin.chatbot-dashboard', compact(
            'days', 'totalRequests', 'ragRequests', 'pureAiRequests',
            'avgResponseTime', 'avgQueryTime', 'avgAiTime',
            'fallbackRate', 'fallbackCount', 'zeroResultRate', 'zeroResultCount',
            'topIntents', 'recentLogs', 'dailyStats'
        ));
    }
}
