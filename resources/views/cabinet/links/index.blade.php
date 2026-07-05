<x-app-layout>
    <x-slot name="header">
        <div class="flex items-center justify-between">
            <h2 class="font-semibold text-xl text-gray-800 leading-tight">Мои ссылки</h2>
            <a href="{{ route('links.create') }}"
               class="inline-flex items-center px-4 py-2 bg-gray-800 border border-transparent rounded-md font-semibold text-xs text-white uppercase tracking-widest hover:bg-gray-700">
                + Новая ссылка
            </a>
        </div>
    </x-slot>

    <div class="py-8">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">

            @if (session('status'))
                <div class="mb-4 bg-green-100 border border-green-400 text-green-700 px-4 py-3 rounded">
                    {{ session('status') }}
                </div>
            @endif

            <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg">
                <div class="p-6 text-gray-900">

                    @if ($links->isEmpty())
                        <p class="text-gray-500">У вас пока нет коротких ссылок.</p>
                        <a href="{{ route('links.create') }}" class="text-indigo-600 hover:text-indigo-900">
                            Создать первую →
                        </a>
                    @else
                        <table class="min-w-full divide-y divide-gray-200">
                            <thead class="bg-gray-50">
                                <tr>
                                    <th class="px-4 py-2 text-left text-xs font-medium text-gray-500 uppercase">Короткая</th>
                                    <th class="px-4 py-2 text-left text-xs font-medium text-gray-500 uppercase">Оригинал</th>
                                    <th class="px-4 py-2 text-right text-xs font-medium text-gray-500 uppercase">Клики</th>
                                    <th class="px-4 py-2 text-right text-xs font-medium text-gray-500 uppercase">Создана</th>
                                    <th class="px-4 py-2"></th>
                                </tr>
                            </thead>
                            <tbody class="bg-white divide-y divide-gray-200">
                                @foreach ($links as $link)
                                    <tr>
                                        <td class="px-4 py-3 font-mono text-sm">
                                            <a href="{{ $link->short_url }}" target="_blank"
                                               class="text-indigo-600 hover:text-indigo-900">
                                                {{ url('/') }}/{{ $link->slug }}
                                            </a>
                                        </td>
                                        <td class="px-4 py-3 text-sm text-gray-700 max-w-xs truncate"
                                            title="{{ $link->original_url }}">
                                            {{ $link->original_url }}
                                        </td>
                                        <td class="px-4 py-3 text-sm text-right">
                                            {{ $link->clicks_count }}
                                        </td>
                                        <td class="px-4 py-3 text-sm text-gray-500 text-right">
                                            {{ $link->created_at->diffForHumans() }}
                                        </td>
                                        <td class="px-4 py-3 text-sm text-right space-x-2">
                                            <a href="{{ route('links.show', $link) }}"
                                               class="text-indigo-600 hover:text-indigo-900">Статистика</a>
                                            <form action="{{ route('links.destroy', $link) }}" method="POST" class="inline"
                                                  onsubmit="return confirm('Удалить ссылку?')">
                                                @csrf
                                                @method('DELETE')
                                                <button type="submit" class="text-red-600 hover:text-red-900">
                                                    Удалить
                                                </button>
                                            </form>
                                        </td>
                                    </tr>
                                @endforeach
                            </tbody>
                        </table>

                        <div class="mt-4">
                            {{ $links->links() }}
                        </div>
                    @endif

                </div>
            </div>
        </div>
    </div>
</x-app-layout>