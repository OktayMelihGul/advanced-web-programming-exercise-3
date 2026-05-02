<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            {{ __('Edit Project') }}: {{ $project->name }}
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

                <form action="{{ route('projects.update', $project->id) }}" method="POST" class="space-y-4">
                    @csrf
                    @method('PUT')

                    @if($isManager)
                        <div class="bg-blue-50 text-blue-800 p-3 rounded mb-4 text-sm font-bold">
                            {{ __('You are the Project Manager. You can edit all fields.') }}
                        </div>

                        <div>
                            <label class="block font-medium text-gray-700">{{ __('Project Name') }}</label>
                            <input type="text" name="name" value="{{ $project->name }}"
                                class="w-full border-gray-300 rounded-md shadow-sm" required>
                        </div>
                        <div>
                            <label class="block font-medium text-gray-700">{{ __('Description') }}</label>
                            <textarea name="description" rows="3" class="w-full border-gray-300 rounded-md shadow-sm"
                                required>{{ $project->description }}</textarea>
                        </div>
                        <div>
                            <label class="block font-medium text-gray-700">{{ __('Price ($)') }}</label>
                            <input type="number" step="0.01" name="price" value="{{ $project->price }}"
                                class="w-full border-gray-300 rounded-md shadow-sm" required>
                        </div>
                        <div class="grid grid-cols-2 gap-4">
                            <div>
                                <label class="block font-medium text-gray-700">{{ __('Start Date') }}</label>
                                <input type="date" name="start_date" value="{{ $project->start_date }}"
                                    class="w-full border-gray-300 rounded-md shadow-sm" required>
                            </div>
                            <div>
                                <label class="block font-medium text-gray-700">{{ __('End Date') }}</label>
                                <input type="date" name="end_date" value="{{ $project->end_date }}"
                                    class="w-full border-gray-300 rounded-md shadow-sm" required>
                            </div>
                        </div>

                        <div class="mt-4">
                            <label class="block font-medium text-gray-700 mb-2">{{ __('Assign Team Members') }}</label>
                            <div class="border border-gray-300 rounded-md shadow-sm p-4 max-h-48 overflow-y-auto space-y-2">
                                @foreach($users as $user)
                                    <label class="flex items-center space-x-3">
                                        <input type="checkbox" name="team_members[]" value="{{ $user->id }}" 
                                            class="rounded border-gray-300 text-blue-600 shadow-sm focus:border-blue-300 focus:ring focus:ring-blue-200 focus:ring-opacity-50"
                                            {{ in_array($user->id, $project->members->pluck('id')->toArray()) ? 'checked' : '' }}>
                                        <span class="text-gray-700">{{ $user->name }} <span class="text-gray-500 text-sm">({{ $user->email }})</span></span>
                                    </label>
                                @endforeach
                            </div>
                        </div>
                    @else
                        <div class="bg-yellow-50 text-yellow-800 p-3 rounded mb-4 text-sm font-bold">
                            {{ __('You are a Team Member. You can only update the "Done Jobs" field.') }}
                        </div>

                        <div>
                            <label class="block font-medium text-gray-700">{{ __('Project Name') }}</label>
                            <input type="text" value="{{ $project->name }}"
                                class="w-full bg-gray-100 border-gray-300 rounded-md shadow-sm cursor-not-allowed" disabled>
                        </div>
                        <div>
                            <label class="block font-medium text-gray-700">{{ __('Description') }}</label>
                            <textarea rows="2"
                                class="w-full bg-gray-100 border-gray-300 rounded-md shadow-sm cursor-not-allowed"
                                disabled>{{ $project->description }}</textarea>
                        </div>
                    @endif

                    <div class="mt-6 border-t pt-4">
                        <label
                            class="block font-bold text-gray-800 text-lg">{{ __('Done Jobs (Tasks Completed)') }}</label>
                        <textarea name="done_jobs" rows="4"
                            class="w-full border-gray-300 rounded-md shadow-sm">{{ $project->done_jobs }}</textarea>
                    </div>

                    <div class="pt-4">
                        <button type="submit"
                            class="bg-green-600 text-white px-4 py-2 rounded-md hover:bg-green-700 w-full">{{ __('Update Project') }}</button>
                    </div>
                </form>

            </div>
        </div>
    </div>
</x-app-layout>