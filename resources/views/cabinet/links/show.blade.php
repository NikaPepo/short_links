<x-app-layout>
    <x-slot name="header">
        <div class="flex items-center justify-between">
            <div>
                <h2 class="font-semibold text-xl text-gray-800 leading-tight">
                    Статистика ссылки
                </h2>
                <p class="text-sm text-gray-500 mt-1 font-mono break-all">
                    {{ url('/') }}/{{ $link->slug }}
                </p>
            </div>
            <a href="{{ $link->original_url }}" target="_blank"
               class="inline-flex items-center px-4 py-2 bg-white border border-gray-300 rounded-md font-semibold text-xs text-gray-700 uppercase tracking-widest hover:bg-gray-50">
                Открыть оригинал →
            </a>
        </div>
    </x-slot>

    <div class="py-8">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8 space-y-4">

            <div class="grid grid-cols-1 sm:grid-cols-3 gap-4">
                <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg p-6">
                    <div class="text-sm text-gray-500">Всего кликов</div>
                    <div class="text-3xl font-semibold text-gray-900 mt-1">{{ $link->clicks_count }}</div>
                </div>
                <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg p-6">
                    <div class="text-sm text-gray-500">Последний клик</div>
                    <div class="text-lg font-medium text-gray-900 mt-1">
                        {{ $link->last_clicked_at?->diffForHumans() ?? '—' }}
                    </div>
                </div>
                <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg p-6">
                    <div class="text-sm text-gray-500">Создана</div>
                    <div class="text-lg font-medium text-gray-900 mt-1">
                        {{ $link->created_at->diffForHumans() }}
                    </div>
                </div>
            </div>

            <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg">
                <div class="p-6">
                    <h3 class="text-lg font-medium text-gray-900 mb-4">История переходов</h3>

                    @if ($clicks->isEmpty())
                        <p class="text-gray-500">Переходов ещё не было.</p>
                    @else
                        <table class="min-w-full divide-y divide-gray-200">
                            <thead class="bg-gray-50">
                                <tr>
                                    <th class="px-4 py-2 text-left text-xs font-medium text-gray-500 uppercase">Дата</th>
                                    <th class="px-4 py-2 text-left text-xs font-medium text-gray-500 uppercase">IP</th>
                                    <th class="px-4 py-2 text-left text-xs font-medium text-gray-500 uppercase">User-Agent</th>
                                </tr>
                            </thead>
                            <tbody class="bg-white divide-y divide-gray-200">
                                @foreach ($clicks as $click)
                                    <tr>
                                        <td class="px-4 py-3 text-sm text-gray-700">
                                            {{ $click->clicked_at->format('Y-m-d H:i:s') }}
                                        </td>
                                        <td class="px-4 py-3 text-sm font-mono text-gray-700">
                                            {{ $click->masked_ip }}
                                        </td>
                                        <td class="px-4 py-3 text-sm text-gray-500 max-w-md truncate"
                                            title="{{ $click->user_agent }}">
                                            {{ $click->user_agent ?: '—' }}
                                        </td>
                                    </tr>
                                @endforeach
                            </tbody>
                        </table>

                        <div class="mt-4">
                            {{ $clicks->links() }}
                        </div>
                    @endif
                </div>
            </div>

            <div>
                <a href="{{ route('links.index') }}" class="text-sm text-indigo-600 hover:text-indigo-900">
                    ← Назад к списку
                </a>
            </div>

        </div>
    </div>
</x-app-layout>