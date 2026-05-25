<x-app-layout>
    <x-slot name="header">
        <div class="flex items-center gap-3">
            <a href="{{ route('announcements.index') }}" class="text-gray-400 hover:text-gray-600 dark:hover:text-gray-300">
                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 19l-7-7 7-7"/></svg>
            </a>
            <h1 class="text-2xl font-bold text-gray-900 dark:text-white">New Announcement</h1>
        </div>
    </x-slot>

    <div class="max-w-xl">
        <div class="bg-white dark:bg-gray-900 rounded-2xl border border-gray-200 dark:border-gray-800 shadow-sm p-6">
            <form method="POST" action="{{ route('announcements.store') }}" class="space-y-5">
                @csrf
                <div>
                    <x-input-label for="title" value="Title (5–150 characters)" />
                    <x-text-input id="title" name="title" type="text" class="mt-1 block w-full rounded-xl" value="{{ old('title') }}" required minlength="5" maxlength="150" autofocus />
                    <x-input-error :messages="$errors->get('title')" class="mt-1" />
                </div>
                <div>
                    <x-input-label for="body" value="Message (10–2000 characters)" />
                    <textarea id="body" name="body" rows="5" minlength="10" maxlength="2000" required
                        class="mt-1 block w-full rounded-xl border-gray-300 dark:border-gray-700 dark:bg-gray-800 dark:text-gray-300 shadow-sm focus:ring-indigo-500 focus:border-indigo-500">{{ old('body') }}</textarea>
                    <x-input-error :messages="$errors->get('body')" class="mt-1" />
                </div>
                <div class="flex items-center gap-3 pt-2">
                    <x-primary-button>Publish Announcement</x-primary-button>
                    <a href="{{ route('announcements.index') }}" class="text-sm text-gray-500 hover:text-gray-700">Cancel</a>
                </div>
            </form>
        </div>
    </div>
</x-app-layout>
