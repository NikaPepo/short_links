<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            {{ __('Dashboard') }}
        </h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg">
                <div class="p-6 text-gray-900 space-y-4">
                    <p>Добро пожаловать, {{ auth()->user()->name }}!</p>
                    <p class="text-sm text-gray-600">
                        Перейдите к
                        <a href="{{ route('links.index') }}" class="text-indigo-600 hover:text-indigo-900 underline">
                            своим коротким ссылкам
                        </a>
                        или создайте
                        <a href="{{ route('links.create') }}" class="text-indigo-600 hover:text-indigo-900 underline">
                            новую
                        </a>.
                    </p>
                </div>
            </div>
        </div>
    </div>
</x-app-layout>