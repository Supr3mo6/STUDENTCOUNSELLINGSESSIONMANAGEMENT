<x-app-layout>
    <x-slot name="header">
        <h1 class="text-2xl font-bold text-gray-900 dark:text-white">Announcements</h1>
    </x-slot>

    <div class="flex justify-center mb-5">
        <a href="{{ route('announcements.create') }}" class="inline-flex items-center gap-2 rounded-xl text-white text-sm font-semibold px-5 py-2.5 hover:opacity-90 transition" style="background: linear-gradient(135deg, #6366f1, #7c3aed)">
            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"/></svg>
            New Announcement
        </a>
    </div>

    <div class="space-y-3">
        @forelse($announcements as $ann)
        <div class="bg-white dark:bg-gray-900 rounded-2xl border border-gray-200 dark:border-gray-800 shadow-sm p-5 flex items-start justify-between gap-4">
            <div class="flex-1">
                <div class="flex items-center gap-2 mb-1">
                    <p class="font-semibold text-gray-900 dark:text-white">{{ $ann->title }}</p>
                    @if($ann->is_active)
                        <span class="text-xs font-semibold px-2 py-0.5 rounded-full bg-green-100 text-green-700 dark:bg-green-900/40 dark:text-green-300">Active</span>
                    @else
                        <span class="text-xs font-semibold px-2 py-0.5 rounded-full bg-gray-100 text-gray-500 dark:bg-gray-800 dark:text-gray-400">Inactive</span>
                    @endif
                </div>
                <p class="text-sm text-gray-600 dark:text-gray-400">{{ $ann->body }}</p>
                <p class="text-xs text-gray-400 mt-2">{{ $ann->created_at->format('M d, Y H:i') }}</p>
            </div>
            <div class="shrink-0 flex gap-2">
                @if($ann->is_active)
                <form action="{{ route('announcements.deactivate', $ann) }}" method="POST">
                    @csrf @method('PATCH')
                    <button class="rounded-xl border border-gray-300 dark:border-gray-700 text-sm font-semibold px-3 py-1.5 hover:bg-gray-50 dark:hover:bg-gray-800 transition text-gray-600 dark:text-gray-400">Deactivate</button>
                </form>
                @else
                <form action="{{ route('announcements.activate', $ann) }}" method="POST">
                    @csrf @method('PATCH')
                    <button class="rounded-xl text-white text-sm font-semibold px-3 py-1.5 hover:opacity-90 transition" style="background:#6366f1">Activate</button>
                </form>
                @endif
                <form action="{{ route('announcements.destroy', $ann) }}" method="POST" onsubmit="return confirm('Delete this announcement?')">
                    @csrf @method('DELETE')
                    <button class="rounded-xl text-white text-sm font-semibold px-3 py-1.5 hover:opacity-90 transition" style="background:#ef4444">Delete</button>
                </form>
            </div>
        </div>
        @empty
        <div class="bg-white dark:bg-gray-900 rounded-2xl border border-gray-200 dark:border-gray-800 p-12 text-center text-sm text-gray-400">
            No announcements yet. Create one to notify all users.
        </div>
        @endforelse
        @if($announcements->hasPages())
        <div>{{ $announcements->links() }}</div>
        @endif
    </div>
</x-app-layout>
