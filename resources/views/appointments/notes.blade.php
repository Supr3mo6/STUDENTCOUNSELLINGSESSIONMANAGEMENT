<x-app-layout>
    <x-slot name="header">
        <div class="flex items-center gap-3">
            <a href="{{ route('appointments.show', $appointment) }}" class="text-gray-400 hover:text-gray-600 dark:hover:text-gray-300">
                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 19l-7-7 7-7"/></svg>
            </a>
            <h1 class="text-2xl font-bold text-gray-900 dark:text-white">Session Notes</h1>
        </div>
    </x-slot>

    <div class="max-w-2xl">
        <div class="bg-white dark:bg-gray-900 rounded-2xl border border-gray-200 dark:border-gray-800 shadow-sm p-6">
            <div class="mb-5 p-4 rounded-xl bg-gray-50 dark:bg-gray-800 text-sm">
                <p class="font-medium text-gray-900 dark:text-white">{{ $appointment->student->name ?? '—' }}</p>
                <p class="text-gray-500 mt-0.5">{{ $appointment->concern_type }} · {{ $appointment->scheduled_at->format('M d, Y H:i') }}</p>
            </div>

            <form method="POST" action="{{ route('appointments.notes.save', $appointment) }}" class="space-y-5">
                @csrf @method('PUT')

                @foreach(['subjective'=>'Subjective *','objective'=>'Objective','assessment'=>'Assessment *','plan'=>'Plan','notes'=>'General Remarks'] as $field=>$label)
                <div>
                    <label for="{{ $field }}" class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-1">{{ $label }}</label>
                    <textarea id="{{ $field }}" name="{{ $field }}" rows="3" maxlength="5000"
                        class="block w-full rounded-xl border-gray-300 dark:border-gray-700 dark:bg-gray-800 dark:text-gray-300 shadow-sm focus:ring-indigo-500 focus:border-indigo-500 text-sm"
                        placeholder="{{ str_contains($label,'*') ? 'Required' : 'Optional' }}">{{ old($field, $appointment->$field) }}</textarea>
                    <x-input-error :messages="$errors->get($field)" class="mt-1" />
                </div>
                @endforeach

                <div class="flex items-center gap-3 pt-2">
                    <x-primary-button>Save & Complete Session</x-primary-button>
                    <a href="{{ route('appointments.show', $appointment) }}" class="text-sm text-gray-500 hover:text-gray-700">Cancel</a>
                </div>
            </form>
        </div>
    </div>
</x-app-layout>
