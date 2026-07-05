<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">Новая короткая ссылка</h2>
    </x-slot>

    <div class="py-8">
        <div class="max-w-3xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg">
                <div class="p-6 text-gray-900">

                    <form action="{{ route('links.store') }}" method="POST">
                        @csrf

                        <div>
                            <x-input-label for="original_url" value="Оригинальная ссылка" />
                            <x-text-input id="original_url" name="original_url" type="url"
                                          class="mt-1 block w-full"
                                          placeholder="https://example.com/page"
                                          :value="old('original_url')"
                                          required autofocus />
                            <x-input-error :messages="$errors->get('original_url')" class="mt-2" />
                            <p class="mt-2 text-sm text-gray-500">
                                Должна начинаться с http:// или https://.
                            </p>
                        </div>

                        <div class="flex items-center justify-end mt-6 gap-3">
                            <a href="{{ route('links.index') }}" class="text-sm text-gray-600 hover:text-gray-900">
                                Отмена
                            </a>
                            <x-primary-button>Создать</x-primary-button>
                        </div>
                    </form>

                </div>
            </div>
        </div>
    </div>
</x-app-layout>