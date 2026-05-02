<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            {{ __('Create New Project') }}
        </h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-3xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg p-6">

                @if ($errors->any())
                    <div class="bg-red-100 text-red-700 p-4 rounded mb-4">
                        <ul>
                            @foreach ($errors->all() as $error)
                                <li>- {{ $error }}</li>
                            @endforeach
                        </ul>
                    </div>
                @endif

                <form action="{{ route('projects.store') }}" method="POST" class="space-y-4">
                    @csrf

                    <div>
                        <label class="block font-medium text-gray-700">{{ __('Project Name') }}</label>
                        <input type="text" name="name" class="w-full border-gray-300 rounded-md shadow-sm" required>
                    </div>

                    <div>
                        <label class="block font-medium text-gray-700">{{ __('Description') }}</label>
                        <textarea name="description" rows="3" class="w-full border-gray-300 rounded-md shadow-sm"
                            required></textarea>
                    </div>

                    <div>
                        <label class="block font-medium text-gray-700">{{ __('Price ($)') }}</label>
                        <input type="number" step="0.01" name="price"
                            class="w-full border-gray-300 rounded-md shadow-sm" required>
                    </div>

                    <div class="grid grid-cols-2 gap-4">
                        <div>
                            <label class="block font-medium text-gray-700">{{ __('Start Date') }}</label>
                            <input type="date" name="start_date" class="w-full border-gray-300 rounded-md shadow-sm"
                                required>
                        </div>
                        <div>
                            <label class="block font-medium text-gray-700">{{ __('End Date') }}</label>
                            <input type="date" name="end_date" class="w-full border-gray-300 rounded-md shadow-sm"
                                required>
                        </div>
                    </div>

                    <div>
                        <label class="block font-medium text-gray-700 mb-2">{{ __('Assign Team Members') }}</label>
                        <div class="border border-gray-300 rounded-md shadow-sm p-4 max-h-48 overflow-y-auto space-y-2">
                            @foreach($users as $user)
                                <label class="flex items-center space-x-3">
                                    <input type="checkbox" name="team_members[]" value="{{ $user->id }}" class="rounded border-gray-300 text-blue-600 shadow-sm focus:border-blue-300 focus:ring focus:ring-blue-200 focus:ring-opacity-50">
                                    <span class="text-gray-700">{{ $user->name }} <span class="text-gray-500 text-sm">({{ $user->email }})</span></span>
                                </label>
                            @endforeach
                        </div>
                    </div>

                    <div class="pt-4">
                        <button type="submit"
                            class="bg-blue-600 text-white px-4 py-2 rounded-md hover:bg-blue-700 w-full">{{ __('Save Project') }}</button>
                    </div>
                </form>

            </div>
        </div>
    </div>
</x-app-layout>