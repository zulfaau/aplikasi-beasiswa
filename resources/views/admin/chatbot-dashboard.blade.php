<x-app-layout>
    <x-slot name="header">
        <div class="mb-4">
            <h2 class="text-2xl font-bold text-gray-900 leading-tight">
                Chatbot Performance Dashboard
            </h2>
            <p class="text-gray-500 text-sm mt-1">Monitor performa dan metrik ScholarBot</p>
        </div>
    </x-slot>

    <div class="py-6 bg-[#f8fafc] min-h-screen">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8 space-y-6">

            <!-- Period Selector -->
            <div class="flex items-center gap-2">
                <span class="text-sm text-gray-500 font-medium">Periode:</span>
                @foreach([7, 14, 30] as $d)
                    <a href="{{ route('admin.chatbot-dashboard', ['days' => $d]) }}"
                       class="px-3 py-1.5 rounded-lg text-sm font-medium transition-colors
                              {{ $days == $d ? 'bg-indigo-600 text-white' : 'bg-white text-gray-600 border border-gray-200 hover:bg-gray-50' }}">
                        {{ $d }} Hari
                    </a>
                @endforeach
            </div>

            <!-- Stats Cards -->
            <div class="grid grid-cols-2 lg:grid-cols-4 gap-4">
                <!-- Total Requests -->
                <div class="bg-white rounded-xl border border-gray-200 p-5">
                    <div class="text-sm text-gray-500 font-medium">Total Request</div>
                    <div class="text-3xl font-bold text-gray-900 mt-1">{{ number_format($totalRequests) }}</div>
                    <div class="text-xs text-gray-400 mt-1">RAG: {{ $ragRequests }} · AI: {{ $pureAiRequests }}</div>
                </div>

                <!-- Avg Response Time -->
                <div class="bg-white rounded-xl border border-gray-200 p-5">
                    <div class="text-sm text-gray-500 font-medium">Avg Response Time</div>
                    <div class="text-3xl font-bold mt-1 {{ $avgResponseTime > 3000 ? 'text-red-600' : ($avgResponseTime > 2000 ? 'text-yellow-600' : 'text-green-600') }}">
                        {{ $avgResponseTime > 0 ? number_format($avgResponseTime, 0) . 'ms' : 'N/A' }}
                    </div>
                    <div class="text-xs text-gray-400 mt-1">Target: &lt; 3000ms</div>
                </div>

                <!-- Fallback Rate -->
                <div class="bg-white rounded-xl border border-gray-200 p-5">
                    <div class="text-sm text-gray-500 font-medium">Fallback Rate</div>
                    <div class="text-3xl font-bold mt-1 {{ $fallbackRate > 20 ? 'text-red-600' : 'text-green-600' }}">
                        {{ $fallbackRate }}%
                    </div>
                    <div class="text-xs text-gray-400 mt-1">{{ $fallbackCount }} dari {{ $totalRequests }} request</div>
                </div>

                <!-- Zero-Result Rate -->
                <div class="bg-white rounded-xl border border-gray-200 p-5">
                    <div class="text-sm text-gray-500 font-medium">Zero-Result Rate</div>
                    <div class="text-3xl font-bold mt-1 {{ $zeroResultRate > 20 ? 'text-red-600' : 'text-green-600' }}">
                        {{ $zeroResultRate }}%
                    </div>
                    <div class="text-xs text-gray-400 mt-1">{{ $zeroResultCount }} query tanpa hasil</div>
                </div>
            </div>

            <!-- Detailed Metrics -->
            <div class="grid grid-cols-1 lg:grid-cols-3 gap-6">
                <!-- Response Time Breakdown -->
                <div class="bg-white rounded-xl border border-gray-200 p-6">
                    <h3 class="text-sm font-semibold text-gray-900 mb-4">⏱️ Breakdown Waktu</h3>
                    <div class="space-y-3">
                        <div class="flex justify-between items-center">
                            <span class="text-sm text-gray-500">Query DB (avg)</span>
                            <span class="text-sm font-semibold text-gray-900">{{ $avgQueryTime > 0 ? number_format($avgQueryTime, 0) . 'ms' : 'N/A' }}</span>
                        </div>
                        <div class="flex justify-between items-center">
                            <span class="text-sm text-gray-500">AI Response (avg)</span>
                            <span class="text-sm font-semibold text-gray-900">{{ $avgAiTime > 0 ? number_format($avgAiTime, 0) . 'ms' : 'N/A' }}</span>
                        </div>
                        <div class="flex justify-between items-center border-t pt-3">
                            <span class="text-sm text-gray-500 font-medium">Total (avg)</span>
                            <span class="text-sm font-bold text-indigo-600">{{ $avgResponseTime > 0 ? number_format($avgResponseTime, 0) . 'ms' : 'N/A' }}</span>
                        </div>
                    </div>
                </div>

                <!-- Top Intents -->
                <div class="bg-white rounded-xl border border-gray-200 p-6">
                    <h3 class="text-sm font-semibold text-gray-900 mb-4">🎯 Top Intents</h3>
                    @if($topIntents->isEmpty())
                        <p class="text-sm text-gray-400">Belum ada data</p>
                    @else
                        <div class="space-y-2">
                            @foreach($topIntents as $intent)
                                <div class="flex justify-between items-center">
                                    <span class="text-xs font-mono bg-gray-100 px-2 py-1 rounded text-gray-700">{{ $intent->intent }}</span>
                                    <span class="text-sm font-semibold text-gray-900">{{ $intent->count }}</span>
                                </div>
                            @endforeach
                        </div>
                    @endif
                </div>

                <!-- Daily Trend -->
                <div class="bg-white rounded-xl border border-gray-200 p-6">
                    <h3 class="text-sm font-semibold text-gray-900 mb-4">📊 Tren Harian</h3>
                    @if($dailyStats->isEmpty())
                        <p class="text-sm text-gray-400">Belum ada data</p>
                    @else
                        <div class="space-y-2">
                            @foreach($dailyStats as $day)
                                <div class="flex items-center gap-3">
                                    <span class="text-xs text-gray-500 w-20">{{ \Carbon\Carbon::parse($day->date)->format('d M') }}</span>
                                    <div class="flex-1 bg-gray-100 rounded-full h-4 overflow-hidden">
                                        <div class="bg-indigo-500 h-full rounded-full" style="width: {{ $totalRequests > 0 ? min(($day->total / $totalRequests) * 100, 100) : 0 }}%"></div>
                                    </div>
                                    <span class="text-xs font-semibold text-gray-700 w-8 text-right">{{ $day->total }}</span>
                                </div>
                            @endforeach
                        </div>
                    @endif
                </div>
            </div>

            <!-- Recent Logs Table -->
            <div class="bg-white rounded-xl border border-gray-200 overflow-hidden">
                <div class="px-6 py-4 border-b border-gray-100">
                    <h3 class="text-sm font-semibold text-gray-900">📋 Recent Chat Logs (50 terakhir)</h3>
                </div>
                <div class="overflow-x-auto">
                    <table class="w-full text-sm">
                        <thead class="bg-gray-50 text-gray-500 text-xs uppercase">
                            <tr>
                                <th class="px-4 py-3 text-left">Waktu</th>
                                <th class="px-4 py-3 text-left">User Message</th>
                                <th class="px-4 py-3 text-left">Intent</th>
                                <th class="px-4 py-3 text-center">RAG</th>
                                <th class="px-4 py-3 text-right">Results</th>
                                <th class="px-4 py-3 text-right">Response Time</th>
                                <th class="px-4 py-3 text-center">Fallback</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-gray-100">
                            @forelse($recentLogs as $log)
                                <tr class="hover:bg-gray-50 {{ $log->is_fallback ? 'bg-red-50' : '' }}">
                                    <td class="px-4 py-3 text-xs text-gray-500 whitespace-nowrap">
                                        {{ $log->created_at ? \Carbon\Carbon::parse($log->created_at)->format('d M H:i') : '-' }}
                                    </td>
                                    <td class="px-4 py-3 text-gray-900 max-w-xs truncate">
                                        {{ Str::limit($log->user_message, 60) }}
                                    </td>
                                    <td class="px-4 py-3">
                                        @if($log->intent)
                                            <span class="text-xs font-mono bg-gray-100 px-2 py-1 rounded">{{ $log->intent }}</span>
                                        @else
                                            <span class="text-xs text-gray-400">-</span>
                                        @endif
                                    </td>
                                    <td class="px-4 py-3 text-center">
                                        @if($log->rag_mode)
                                            <span class="text-xs bg-green-100 text-green-700 px-2 py-1 rounded-full font-medium">ON</span>
                                        @else
                                            <span class="text-xs bg-gray-100 text-gray-500 px-2 py-1 rounded-full font-medium">OFF</span>
                                        @endif
                                    </td>
                                    <td class="px-4 py-3 text-right font-mono text-xs">
                                        {{ $log->results_count }}
                                    </td>
                                    <td class="px-4 py-3 text-right font-mono text-xs">
                                        {{ $log->total_response_time_ms ? number_format($log->total_response_time_ms) . 'ms' : '-' }}
                                    </td>
                                    <td class="px-4 py-3 text-center">
                                        @if($log->is_fallback)
                                            <span class="text-xs bg-red-100 text-red-700 px-2 py-1 rounded-full font-medium">Ya</span>
                                        @else
                                            <span class="text-xs text-gray-400">-</span>
                                        @endif
                                    </td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="7" class="px-4 py-8 text-center text-gray-400">Belum ada data chatbot</td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>

        </div>
    </div>
</x-app-layout>
