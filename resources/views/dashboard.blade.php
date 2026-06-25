<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            {{ __('Dashboard') }}
        </h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            
            <!-- Section: Mes Projets -->
            <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg mb-6">
                <div class="p-6 bg-white border-b border-gray-200">
                    <div class="flex justify-between items-center mb-4">
                        <h3 class="text-2xl font-bold">Mes Projets</h3>
                        <a href="{{ route('projects.create') }}" class="bg-blue-500 hover:bg-blue-700 text-white font-bold py-2 px-4 rounded">
                            + Nouveau Projet
                        </a>
                    </div>

                    @if($projects->count() > 0)
                        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-4">
                            @foreach($projects as $project)
                                <a href="{{ route('projects.show', $project) }}" class="block p-6 bg-white border-2 border-gray-200 rounded-lg hover:shadow-lg transition">
                                    <div class="flex items-center mb-2">
                                        <div class="w-4 h-4 rounded-full mr-2" style="background-color: {{ $project->color }}"></div>
                                        <h4 class="text-xl font-bold">{{ $project->name }}</h4>
                                    </div>
                                    <p class="text-gray-600 text-sm mb-3">{{ Str::limit($project->description, 100) }}</p>
                                    <div class="flex items-center justify-between text-sm text-gray-500">
                                        <span>Owner: {{ $project->owner->name }}</span>
                                        <span>{{ $project->tasks_count ?? 0 }} tâches</span>
                                    </div>
                                </a>
                            @endforeach
                        </div>
                    @else
                        <p class="text-gray-500">Aucun projet pour le moment. Créez-en un !</p>
                    @endif
                </div>
            </div>

            <!-- Section: Deadlines à venir -->
            <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg">
                <div class="p-6 bg-white border-b border-gray-200">
                    <div class="flex justify-between items-center mb-4">
                        <h3 class="text-2xl font-bold">Deadlines à venir</h3>
                        <a href="{{ route('deadlines.create') }}" class="bg-green-500 hover:bg-green-700 text-white font-bold py-2 px-4 rounded">
                            + Nouvelle Deadline
                        </a>
                    </div>

                    @if($upcomingDeadlines->count() > 0)
                        <div class="space-y-3">
                            @foreach($upcomingDeadlines as $deadline)
                                <div class="flex items-center justify-between p-4 bg-gray-50 rounded-lg">
                                    <div>
                                        <h4 class="font-semibold">{{ $deadline->title }}</h4>
                                        <p class="text-sm text-gray-500">{{ $deadline->type }}</p>
                                    </div>
                                    <div class="text-right">
                                        <p class="font-bold text-blue-600">{{ $deadline->date->format('d/m/Y') }}</p>
                                        <p class="text-xs text-gray-500">{{ $deadline->date->diffForHumans() }}</p>
                                    </div>
                                </div>
                            @endforeach
                        </div>
                    @else
                        <p class="text-gray-500">Aucune deadline à venir.</p>
                    @endif
                </div>
            </div>

        </div>
    </div>
</x-app-layout>