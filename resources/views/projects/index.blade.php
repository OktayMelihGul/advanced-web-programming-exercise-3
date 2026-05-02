<x-app-layout>
    <x-slot name="header">
        <div class="flex justify-between items-center">
            <h2 class="font-semibold text-xl text-gray-800 leading-tight">
                {{ __('Projects Dashboard') }}
            </h2>
            <a href="{{ route('projects.create') }}" class="bg-blue-600 text-white px-4 py-2 rounded-md hover:bg-blue-700">
                + {{ __('Create New Project') }}
            </a>
        </div>
    </x-slot>

    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8 space-y-8">
            
            @if(session('success'))
                <div class="bg-green-100 border border-green-400 text-green-700 px-4 py-3 rounded relative">
                    {{ session('success') }}
                </div>
            @endif

            <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg">
                <div class="p-6 text-gray-900">
                    <h3 class="text-lg font-bold mb-4 border-b pb-2">{{ __('Projects I Manage (Project Manager)') }}</h3>
                    @if($managedProjects->count() > 0)
                        <ul class="space-y-4">
                            @foreach($managedProjects as $project)
                                <li class="flex justify-between items-center bg-gray-50 p-4 rounded border">
                                    <div>
                                        <strong class="text-blue-600">{{ $project->name }}</strong>
                                        <span class="text-sm text-gray-500 ml-2">(${{ $project->price }})</span>
                                        <p class="text-sm text-gray-600">{{ $project->start_date }} - {{ $project->end_date }}</p>
                                    </div>
                                    <a href="{{ route('projects.edit', $project->id) }}" class="text-sm bg-yellow-500 text-white px-3 py-1 rounded hover:bg-yellow-600">{{ __('Edit Project') }}</a>
                                </li>
                            @endforeach
                        </ul>
                    @else
                        <p class="text-gray-500">{{ __('You are not managing any projects yet.') }}</p>
                    @endif
                </div>
            </div>

            <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg">
                <div class="p-6 text-gray-900">
                    <h3 class="text-lg font-bold mb-4 border-b pb-2">{{ __('Projects I am a Member Of (Team Member)') }}</h3>
                    @if($memberProjects->count() > 0)
                        <ul class="space-y-4">
                            @foreach($memberProjects as $project)
                                <li class="flex justify-between items-center bg-gray-50 p-4 rounded border">
                                    <div>
                                        <strong class="text-green-600">{{ $project->name }}</strong>
                                        <span class="text-sm text-gray-500 ml-2">({{ $project->manager->name }})</span>
                                    </div>
                                    <a href="{{ route('projects.edit', $project->id) }}" class="text-sm bg-yellow-500 text-white px-3 py-1 rounded hover:bg-yellow-600">{{ __('Update Done Jobs') }}</a>
                                </li>
                            @endforeach
                        </ul>
                    @else
                        <p class="text-gray-500">{{ __('You are not a member of any projects.') }}</p>
                    @endif
                </div>
            </div>

        </div>
    </div>
</x-app-layout>