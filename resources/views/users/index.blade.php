<x-app-layout>
    <x-slot name="header">
        <h1 class="text-lg font-bold text-slate-800">User Management</h1>
    </x-slot>

    {{-- Add Button centered --}}
    <div class="flex justify-center mb-5">
        <a href="{{ route('users.create', ['role' => $role]) }}"
           class="inline-flex items-center gap-2 text-white text-sm font-semibold px-5 py-2.5 rounded-xl shadow-md hover:opacity-90 transition"
           style="background: linear-gradient(135deg, #6366f1, #7c3aed)">
            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"/>
            </svg>
            Add {{ ucfirst($role) }}
        </a>
    </div>

    {{-- Role Tabs --}}
    <div class="flex gap-2 mb-5">
        @foreach(['student' => ['#6366f1','#ede9fe'], 'counsellor' => ['#0ea5e9','#e0f2fe']] as $r => [$active, $bg])
        <a href="{{ route('users.index', ['role'=>$r]) }}"
           class="px-5 py-2 rounded-xl text-sm font-semibold transition"
           style="{{ $role === $r
               ? 'background:'.$active.';color:#fff;box-shadow:0 4px 12px '.($active).'55'
               : 'background:'.$bg.';color:'.$active }}">
            {{ ucfirst($r) }}s
        </a>
        @endforeach
    </div>

    {{-- Search Bar --}}
    <form method="GET" action="{{ route('users.index') }}" class="mb-5 flex gap-2">
        <input type="hidden" name="role" value="{{ $role }}">
        <div class="flex-1 relative">
            <svg class="w-4 h-4 absolute left-3 top-1/2 -translate-y-1/2 text-slate-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"/>
            </svg>
            <input type="text" name="search" value="{{ $search }}"
                placeholder="Search by name or email..."
                class="w-full pl-9 pr-4 py-2.5 rounded-xl border border-slate-200 text-sm focus:outline-none focus:ring-2 focus:border-transparent"
                style="focus:ring-color:#6366f1" />
        </div>
        <button type="submit"
            class="px-5 py-2.5 rounded-xl text-white text-sm font-semibold hover:opacity-90 transition"
            style="background:#1e293b">
            Search
        </button>
        @if($search)
        <a href="{{ route('users.index', ['role'=>$role]) }}"
           class="px-4 py-2.5 rounded-xl border border-slate-200 text-sm font-medium text-slate-500 hover:bg-slate-50 transition">
            Clear
        </a>
        @endif
    </form>

    {{-- Table Card --}}
    <div class="bg-white rounded-2xl border border-slate-200 shadow-sm overflow-hidden">
        <div class="overflow-x-auto">
            <table class="min-w-full">
                <thead>
                    <tr style="background:#f8fafc;border-bottom:1px solid #e2e8f0">
                        <th class="px-6 py-3.5 text-left text-xs font-semibold uppercase tracking-wider" style="color:#64748b">Name</th>
                        <th class="px-6 py-3.5 text-left text-xs font-semibold uppercase tracking-wider" style="color:#64748b">Email</th>
                        <th class="px-6 py-3.5 text-left text-xs font-semibold uppercase tracking-wider" style="color:#64748b">Joined</th>
                        <th class="px-6 py-3.5 text-right text-xs font-semibold uppercase tracking-wider" style="color:#64748b">Actions</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($users as $user)
                    <tr style="border-bottom:1px solid #f1f5f9;transition:background 0.15s"
                        onmouseover="this.style.background='#fafbff'"
                        onmouseout="this.style.background=''">
                        <td class="px-6 py-4">
                            <div class="flex items-center gap-3">
                                <div class="w-9 h-9 rounded-full flex items-center justify-center text-white font-bold text-sm shadow-sm"
                                     style="background: linear-gradient(135deg, #6366f1, #7c3aed)">
                                    {{ strtoupper(substr($user->name, 0, 1)) }}
                                </div>
                                <div>
                                    <p class="text-sm font-semibold" style="color:#1e293b">{{ $user->name }}</p>
                                    <p class="text-xs" style="color:#94a3b8">{{ ucfirst($user->role) }}</p>
                                </div>
                            </div>
                        </td>
                        <td class="px-6 py-4 text-sm" style="color:#64748b">{{ $user->email }}</td>
                        <td class="px-6 py-4 text-sm" style="color:#64748b">{{ $user->created_at->format('M d, Y') }}</td>
                        <td class="px-6 py-4 text-right">
                            <div class="flex items-center justify-end gap-2">
                                <a href="{{ route('users.show', $user) }}"
                                   class="px-3 py-1.5 rounded-lg text-xs font-semibold transition"
                                   style="background:#ede9fe;color:#6366f1">View</a>
                                <a href="{{ route('users.edit', $user) }}"
                                   class="px-3 py-1.5 rounded-lg text-xs font-semibold transition"
                                   style="background:#dbeafe;color:#2563eb">Edit</a>
                                @if(in_array($user->role, ['counsellor', 'student']))
                                <form action="{{ route('impersonate', $user) }}" method="POST">
                                    @csrf
                                    <button type="submit"
                                            class="px-3 py-1.5 rounded-lg text-xs font-semibold transition"
                                            style="background:#d1fae5;color:#059669">Login As</button>
                                </form>
                                @endif
                                <form action="{{ route('users.destroy', $user) }}" method="POST"
                                      onsubmit="return confirm('Delete this account?')">
                                    @csrf @method('DELETE')
                                    <button type="submit"
                                            class="px-3 py-1.5 rounded-lg text-xs font-semibold transition"
                                            style="background:#fee2e2;color:#dc2626">Delete</button>
                                </form>
                            </div>
                        </td>
                    </tr>
                    @empty
                    <tr>
                        <td colspan="4" class="px-6 py-16 text-center">
                            <div class="flex flex-col items-center gap-3">
                                <div class="w-14 h-14 rounded-2xl flex items-center justify-center" style="background:#f1f5f9">
                                    <svg class="w-7 h-7" style="color:#cbd5e1" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M17 20h5v-2a3 3 0 00-5.356-1.857M17 20H7m10 0v-2c0-.656-.126-1.283-.356-1.857M7 20H2v-2a3 3 0 015.356-1.857M7 20v-2c0-.656.126-1.283.356-1.857m0 0a5.002 5.002 0 019.288 0M15 7a3 3 0 11-6 0 3 3 0 016 0z"/>
                                    </svg>
                                </div>
                                <p class="text-sm font-medium" style="color:#94a3b8">No {{ $role }}s found</p>
                                <a href="{{ route('users.create', ['role'=>$role]) }}"
                                   class="text-xs font-semibold px-4 py-2 rounded-xl text-white"
                                   style="background: linear-gradient(135deg, #6366f1, #7c3aed)">
                                    Add first {{ $role }}
                                </a>
                            </div>
                        </td>
                    </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
        @if($users->hasPages())
        <div class="px-6 py-4" style="border-top:1px solid #f1f5f9">
            {{ $users->links() }}
        </div>
        @endif
    </div>
</x-app-layout>
