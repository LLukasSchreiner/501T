<x-app-layout>
    <x-slot name="header">
        <div class="flex justify-between items-center">
            <div class="flex items-center">
                <div class="w-6 h-6 rounded-full mr-3" style="background-color: {{ $project->color }}"></div>
                <h2 class="font-semibold text-xl text-gray-800 leading-tight">
                    {{ $project->name }}
                </h2>
            </div>
            <div class="flex space-x-2">
                <a href="{{ route('projects.edit', $project) }}" class="bg-yellow-500 hover:bg-yellow-600 text-white font-bold py-2 px-4 rounded">
                    ✏️ Modifier
                </a>
                <a href="{{ route('dashboard') }}" class="bg-gray-500 hover:bg-gray-600 text-white font-bold py-2 px-4 rounded">
                    ← Retour
                </a>
            </div>
        </div>
    </x-slot>

    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8 space-y-6">
            
            @if(session('success'))
                <div class="bg-green-100 border border-green-400 text-green-700 px-4 py-3 rounded">
                    {{ session('success') }}
                </div>
            @endif

            <!-- Description du projet -->
            <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg">
                <div class="p-6">
                    <h3 class="text-lg font-bold mb-2">Description</h3>
                    <p class="text-gray-700">{{ $project->description ?? 'Aucune description' }}</p>
                </div>
            </div>

            <!-- Statistiques -->
            <div class="grid grid-cols-1 md:grid-cols-4 gap-4">
                <div class="bg-white p-6 rounded-lg shadow-sm">
                    <div class="text-3xl mb-2">📋</div>
                    <div class="text-2xl font-bold">{{ $project->tasks->count() }}</div>
                    <div class="text-sm text-gray-500">Total tâches</div>
                </div>
                <div class="bg-white p-6 rounded-lg shadow-sm">
                    <div class="text-3xl mb-2">✅</div>
                    <div class="text-2xl font-bold">{{ $project->tasks->where('status', 'done')->count() }}</div>
                    <div class="text-sm text-gray-500">Terminées</div>
                </div>
                <div class="bg-white p-6 rounded-lg shadow-sm">
                    <div class="text-3xl mb-2">🏃</div>
                    <div class="text-2xl font-bold">{{ $project->sprints->count() }}</div>
                    <div class="text-sm text-gray-500">Sprints</div>
                </div>
                <div class="bg-white p-6 rounded-lg shadow-sm">
                    <div class="text-3xl mb-2">⭐</div>
                    <div class="text-2xl font-bold">{{ $project->epics->count() }}</div>
                    <div class="text-sm text-gray-500">Epics</div>
                </div>
            </div>

            <!-- Actions rapides -->
            <div class="grid grid-cols-1 md:grid-cols-3 gap-4">
                <a href="#" class="bg-blue-500 hover:bg-blue-600 text-white p-6 rounded-lg shadow-sm block">
                    <div class="text-3xl mb-2">📝</div>
                    <div class="font-bold text-lg">Créer une tâche</div>
                    <div class="text-sm opacity-80">Ajouter une nouvelle tâche</div>
                </a>
                <a href="#" class="bg-green-500 hover:bg-green-600 text-white p-6 rounded-lg shadow-sm block">
                    <div class="text-3xl mb-2">🏃</div>
                    <div class="font-bold text-lg">Créer un sprint</div>
                    <div class="text-sm opacity-80">Ajouter une nouvelle itération</div>
                </a>
                <a href="#" class="bg-purple-500 hover:bg-purple-600 text-white p-6 rounded-lg shadow-sm block">
                    <div class="text-3xl mb-2">⭐</div>
                    <div class="font-bold text-lg">Créer une epic</div>
                    <div class="text-sm opacity-80">Regrouper des tâches par thème</div>
                </a>
            </div>

            <!-- Équipe -->
            <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg">
                <div class="p-6">
                    <div class="flex justify-between items-center mb-4">
                        <h3 class="text-lg font-bold">👥 Équipe ({{ $project->users->count() }})</h3>
                        <button class="bg-blue-500 hover:bg-blue-600 text-white text-sm py-1 px-3 rounded">
                            + Inviter
                        </button>
                    </div>
                    <div class="space-y-3">
                        @foreach($project->users as $user)
                            <div class="flex items-center justify-between p-3 bg-gray-50 rounded">
                                <div class="flex items-center">
                                    <div class="w-10 h-10 rounded-full bg-blue-500 text-white flex items-center justify-center font-bold mr-3">
                                        {{ strtoupper(substr($user->name, 0, 1)) }}
                                    </div>
                                    <div>
                                        <div class="font-semibold">{{ $user->name }}</div>
                                        <div class="text-sm text-gray-500">{{ $user->email }}</div>
                                    </div>
                                </div>
                                <span class="px-3 py-1 bg-orange-500 text-white text-xs font-semibold rounded">
                                    {{ strtoupper($user->pivot->role) }}
                                </span>
                            </div>
                        @endforeach
                    </div>
                </div>
            </div>

            <!-- Epics -->
            @if($project->epics->count() > 0)
                <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg">
                    <div class="p-6">
                        <div class="flex justify-between items-center mb-4">
                            <h3 class="text-lg font-bold">⭐ Epics</h3>
                            <a href="#" class="text-blue-500 hover:underline text-sm">Voir tout →</a>
                        </div>
                        <div class="space-y-2">
                            @foreach($project->epics as $epic)
                                <div class="flex items-center p-3 bg-gray-50 rounded">
                                    <div class="w-4 h-4 rounded-full mr-3" style="background-color: {{ $epic->color }}"></div>
                                    <span class="font-medium">{{ $epic->name }}</span>
                                </div>
                            @endforeach
                        </div>
                    </div>
                </div>
            @endif

        </div>
    </div>
</x-app-layout>