<x-app-layout>
    <x-slot name="header">
        <div class="flex items-center gap-3">
            <a href="{{ route('appointments.index') }}" class="text-gray-400 hover:text-gray-600 dark:hover:text-gray-300">
                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 19l-7-7 7-7"/></svg>
            </a>
            <h1 class="text-2xl font-bold text-gray-900 dark:text-white">Request Appointment</h1>
        </div>
    </x-slot>

    <div class="max-w-2xl">
        <div class="bg-white dark:bg-gray-900 rounded-2xl border border-gray-200 dark:border-gray-800 shadow-sm p-6">
            <form method="POST" action="{{ route('appointments.store') }}" class="space-y-5">
                @csrf

                <div>
                    <x-input-label for="counsellor_id" value="Counsellor" />
                    <select id="counsellor_id" name="counsellor_id" class="mt-1 block w-full rounded-xl border-gray-300 dark:border-gray-700 dark:bg-gray-800 dark:text-gray-300 shadow-sm focus:ring-indigo-500 focus:border-indigo-500">
                        <option value="">— Select a counsellor —</option>
                        @foreach($counsellors as $c)
                            <option value="{{ $c->id }}" {{ old('counsellor_id') == $c->id ? 'selected' : '' }}>{{ $c->name }}</option>
                        @endforeach
                    </select>
                    <x-input-error :messages="$errors->get('counsellor_id')" class="mt-1" />
                </div>

                <div>
                    <x-input-label for="concern_type" value="Concern Type" />
                    <select id="concern_type" name="concern_type" class="mt-1 block w-full rounded-xl border-gray-300 dark:border-gray-700 dark:bg-gray-800 dark:text-gray-300 shadow-sm focus:ring-indigo-500 focus:border-indigo-500">
                        <option value="">— Select type —</option>
                        @foreach(['Academic','Personal','Family','Career'] as $type)
                            <option value="{{ $type }}" {{ old('concern_type') === $type ? 'selected' : '' }}>{{ $type }}</option>
                        @endforeach
                    </select>
                    <x-input-error :messages="$errors->get('concern_type')" class="mt-1" />
                </div>

                <div>
                    <x-input-label for="scheduled_at" value="Preferred Date & Time" />
                    <x-text-input id="scheduled_at" name="scheduled_at" type="datetime-local" class="mt-1 block w-full rounded-xl"
                        value="{{ old('scheduled_at') }}" min="{{ now()->addHour()->format('Y-m-d\TH:i') }}" />
                    <x-input-error :messages="$errors->get('scheduled_at')" class="mt-1" />
                </div>

                <div>
                    <x-input-label for="concern" value="Describe Your Concern" />
                    <textarea id="concern" name="concern" rows="4"
                        class="mt-1 block w-full rounded-xl border-gray-300 dark:border-gray-700 dark:bg-gray-800 dark:text-gray-300 shadow-sm focus:ring-indigo-500 focus:border-indigo-500"
                        placeholder="Please describe your concern in detail (10–1000 characters)...">{{ old('concern') }}</textarea>
                    <x-input-error :messages="$errors->get('concern')" class="mt-1" />
                </div>

                <div class="flex items-center gap-3 pt-2">
                    <x-primary-button>Submit Request</x-primary-button>
                    <a href="{{ route('appointments.index') }}" class="text-sm text-gray-500 hover:text-gray-700 dark:hover:text-gray-300">Cancel</a>
                </div>
            </form>
        </div>
    </div>
</x-app-layout>
