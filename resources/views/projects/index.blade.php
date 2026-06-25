<x-app-layout>
    <x-slot name="header">
        <div class="flex justify-between items-center">
            <h2 class="font-semibold text-xl text-gray-800 leading-tight">
                {{ __('Mes Projets') }}
            </h2>
            <a href="{{ route('projects.create') }}" class="bg-blue-500 hover:bg-blue-700 text-white font-bold py-2 px-4 rounded">
                + Nouveau Projet
            </a>
        </div>
    </x-slot>

    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            
            @if(session('success'))
                <div class="bg-green-100 border border-green-400 text-green-700 px-4 py-3 rounded mb-4">
                    {{ session('success') }}
                </div>
            @endif

            @if($projects->count() > 0)
                <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6">
                    @foreach($projects as $project)
                        <a href="{{ route('projects.show', $project) }}" class="block">
                            <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg hover:shadow-lg transition border-l-4" style="border-left-color: {{ $project->color }}">
                                <div class="p-6">
                                    <div class="flex items-center mb-3">
                                        <div class="w-4 h-4 rounded-full mr-2" style="background-color: {{ $project->color }}"></div>
                                        <h3 class="text-xl font-bold">{{ $project->name }}</h3>
                                    </div>
                                    <p class="text-gray-600 text-sm mb-4">{{ Str::limit($project->description, 100) }}</p>
                                    <div class="flex items-center justify-between text-sm text-gray-500">
                                        <span>👤 {{ $project->owner->name }}</span>
                                        <span>📋 {{ $project->tasks->count() }} tâches</span>
                                    </div>
                                </div>
                            </div>
                        </a>
                    @endforeach
                </div>
            @else
                <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg">
                    <div class="p-6 bg-white border-b border-gray-200 text-center">
                        <p class="text-gray-500 mb-4">Aucun projet pour le moment.</p>
                        <a href="{{ route('projects.create') }}" class="bg-blue-500 hover:bg-blue-700 text-white font-bold py-2 px-4 rounded inline-block">
                            Créer votre premier projet
                        </a>
                    </div>
                </div>
            @endif

        </div>
    </div>
</x-app-layout>