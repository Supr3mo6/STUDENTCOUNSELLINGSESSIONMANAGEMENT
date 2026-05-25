<x-app-layout>
    <x-slot name="header">
        <div class="flex items-center gap-3">
            <a href="{{ route('users.index', ['role'=>$user->role]) }}" class="text-gray-400 hover:text-gray-600 dark:hover:text-gray-300">
                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 19l-7-7 7-7"/></svg>
            </a>
            <h1 class="text-2xl font-bold text-gray-900 dark:text-white">{{ $user->name }}</h1>
        </div>
    </x-slot>

    <div class="max-w-3xl space-y-4">
        <div class="bg-white dark:bg-gray-900 rounded-2xl border border-gray-200 dark:border-gray-800 shadow-sm p-6">
            <div class="flex items-start justify-between mb-4">
                <div class="flex items-center gap-4">
                    <div class="w-14 h-14 rounded-2xl bg-indigo-100 dark:bg-indigo-900/40 flex items-center justify-center text-indigo-700 dark:text-indigo-300 font-bold text-2xl">
                        {{ strtoupper(substr($user->name, 0, 1)) }}
                    </div>
                    <div>
                        <p class="text-lg font-semibold text-gray-900 dark:text-white">{{ $user->name }}</p>
                        <p class="text-sm text-gray-500">{{ $user->email }}</p>
                    </div>
                </div>
                <span class="text-xs font-semibold px-3 py-1 rounded-full
                    @if($user->role==='admin') bg-purple-100 text-purple-700 dark:bg-purple-900/40 dark:text-purple-300
                    @elseif($user->role==='counsellor') bg-blue-100 text-blue-700 dark:bg-blue-900/40 dark:text-blue-300
                    @else bg-green-100 text-green-700 dark:bg-green-900/40 dark:text-green-300 @endif">
                    {{ ucfirst($user->role) }}
                </span>
            </div>
            <p class="text-xs text-gray-400">Member since {{ $user->created_at->format('F d, Y') }}</p>
            <div class="mt-4 flex gap-3">
                <a href="{{ route('users.edit', $user) }}" class="rounded-xl bg-indigo-600 text-white text-sm font-semibold px-4 py-2 hover:bg-indigo-700 transition">Edit</a>
                @if($user->id !== auth()->id())
                <form action="{{ route('users.destroy', $user) }}" method="POST" onsubmit="return confirm('Delete this account?')">
                    @csrf @method('DELETE')
                    <button class="rounded-xl bg-red-600 text-white text-sm font-semibold px-4 py-2 hover:bg-red-700 transition">Delete</button>
                </form>
                @endif
            </div>
        </div>

        @if($sessions->count())
        <div class="bg-white dark:bg-gray-900 rounded-2xl border border-gray-200 dark:border-gray-800 shadow-sm p-6">
            <h3 class="font-semibold text-gray-900 dark:text-white mb-4">Recent Sessions</h3>
            <div class="space-y-2">
                @foreach($sessions as $s)
                <div class="flex items-center justify-between py-2 border-b border-gray-100 dark:border-gray-800 last:border-0">
                    <div>
                        <p class="text-sm font-medium text-gray-900 dark:text-white">{{ $s->concern_type ?? 'General' }}</p>
                        <p class="text-xs text-gray-500">{{ $s->scheduled_at->format('M d, Y H:i') }}</p>
                    </div>
                    <span class="text-xs font-semibold px-2 py-0.5 rounded-full
                        @if($s->status==='approved') bg-blue-100 text-blue-700
                        @elseif($s->status==='completed') bg-green-100 text-green-700
                        @elseif($s->status==='cancelled') bg-red-100 text-red-700
                        @else bg-yellow-100 text-yellow-700 @endif">
                        {{ ucfirst($s->status) }}
                    </span>
                </div>
                @endforeach
            </div>
        </div>
        @endif
    </div>
</x-app-layout>
