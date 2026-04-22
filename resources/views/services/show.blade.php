@extends('layouts.sidebar')

@section('title', 'Détails du Service')

@section('content')
<div class="flex h-screen bg-gray-50">
    <!-- Barre latérale -->
    <div class="w-64 bg-white border-r border-gray-200 p-6">
        <div class="space-y-6">
            <!-- Logo/Retour -->
            <div class="flex items-center space-x-3">
                <a href="{{ route('services.index') }}" class="flex items-center space-x-2 text-gray-600 hover:text-gray-900">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 19l-7-7m0 0l7-7m-7 7h18"/>
                    </svg>
                    <span class="font-medium">Retour</span>
                </a>
            </div>

            <!-- Actions principales -->
            <div class="space-y-3">
                <h3 class="text-sm font-semibold text-gray-500 uppercase tracking-wider">Actions</h3>
                <a href="{{ route('services.edit', $service) }}" 
                   class="flex items-center space-x-3 px-4 py-3 bg-purple-600 text-white rounded-lg hover:bg-purple-700 transition-colors">
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z"/>
                    </svg>
                    <span>Modifier</span>
                </a>
                <button class="flex items-center space-x-3 px-4 py-3 bg-gray-100 text-gray-700 rounded-lg hover:bg-gray-200 transition-colors w-full text-left">
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8.684 13.342C8.886 12.938 9 12.482 9 12c0-.482-.114-.938-.316-1.342m0 2.684a3 3 0 110-2.684m9.032 4.026a9.001 9.001 0 01-7.432 0m9.032-4.026A9.001 9.001 0 0112 3c-4.474 0-8.268 3.12-9.032 7.326m0 0A9.001 9.001 0 0012 21c4.474 0 8.268-3.12 9.032-7.326"/>
                    </svg>
                    <span>Partager</span>
                </button>
                <form action="{{ route('services.destroy', $service) }}" method="POST" onsubmit="return confirm('Êtes-vous sûr de vouloir supprimer ce service ?')">
                    @csrf
                    @method('DELETE')
                    <button type="submit" class="flex items-center space-x-3 px-4 py-3 bg-red-50 text-red-600 rounded-lg hover:bg-red-100 transition-colors w-full text-left">
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"/>
                        </svg>
                        <span>Supprimer</span>
                    </button>
                </form>
            </div>

            <!-- Informations rapides -->
            <div class="space-y-4">
                <h3 class="text-sm font-semibold text-gray-500 uppercase tracking-wider">Informations</h3>
                <div class="space-y-3">
                    <div class="flex justify-between">
                        <span class="text-sm text-gray-500">Statut</span>
                        @if($service->actif)
                            <span class="text-sm font-medium text-green-600">Actif</span>
                        @else
                            <span class="text-sm font-medium text-red-600">Inactif</span>
                        @endif
                    </div>
                    <div class="flex justify-between">
                        <span class="text-sm text-gray-500">Prix</span>
                        <span class="text-sm font-medium text-gray-900">{{ number_format($service->prix, 0, ',', ' ') }} FCFA</span>
                    </div>
                    <div class="flex justify-between">
                        <span class="text-sm text-gray-500">Durée</span>
                        <span class="text-sm font-medium text-gray-900">
                            @if($service->heures > 0)
                                {{ $service->heures }}h
                            @endif
                            @if($service->minutes > 0)
                                {{ $service->minutes }}min
                            @endif
                        </span>
                    </div>
                    <div class="flex justify-between">
                        <span class="text-sm text-gray-500">ID</span>
                        <span class="text-sm font-medium text-gray-900">#{{ $service->id }}</span>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Contenu principal -->
    <div class="flex-1 overflow-auto">
        <!-- Header -->
        <div class="bg-white border-b border-gray-200 px-8 py-6">
            <div class="flex items-center justify-between">
                <div class="flex items-center space-x-4">
                    <!-- Bouton de retour visible -->
                    <a href="{{ route('services.index') }}" 
                       class="inline-flex items-center px-4 py-2 bg-gray-100 text-gray-700 rounded-lg hover:bg-gray-200 transition-colors">
                        <svg class="w-4 h-4 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 19l-7-7m0 0l7-7m-7 7h18"/>
                        </svg>
                        Retour
                    </a>
                    
                    <div>
                        <div class="flex items-center space-x-4 mb-2">
                            <h1 class="text-2xl font-semibold text-gray-900">{{ $service->nom }}</h1>
                            @if($service->actif)
                                <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium bg-green-100 text-green-800">
                                    Actif
                                </span>
                            @else
                                <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium bg-red-100 text-red-800">
                                    Inactif
                                </span>
                            @endif
                        </div>
                        <p class="text-gray-600">{{ $service->categorie }}</p>
                    </div>
                </div>
                <div class="flex items-center space-x-4">
                    <div class="text-right">
                        <div class="text-sm text-gray-500">Prix</div>
                        <div class="text-xl font-semibold text-gray-900">{{ number_format($service->prix, 0, ',', ' ') }} FCFA</div>
                    </div>
                    <div class="text-right">
                        <div class="text-sm text-gray-500">Durée</div>
                        <div class="text-xl font-semibold text-gray-900">
                            @if($service->heures > 0)
                                {{ $service->heures }}h
                            @endif
                            @if($service->minutes > 0)
                                {{ $service->minutes }}min
                            @endif
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <!-- Contenu -->
        <div class="p-8">
            <div class="max-w-4xl">
                <!-- Description -->
                <div class="bg-white rounded-lg border border-gray-200 p-6 mb-6">
                    <h2 class="text-lg font-medium text-gray-900 mb-4">Description</h2>
                    @if($service->description)
                        <p class="text-gray-700 leading-relaxed">{{ $service->description }}</p>
                    @else
                        <p class="text-gray-500 italic">Aucune description disponible.</p>
                    @endif
                </div>

                <!-- Détails du service -->
                <div class="bg-white rounded-lg border border-gray-200 p-6">
                    <h2 class="text-lg font-medium text-gray-900 mb-6">Détails du service</h2>
                    <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                        <div class="space-y-4">
                            <div>
                                <label class="block text-sm font-medium text-gray-500 mb-1">Nom du service</label>
                                <p class="text-gray-900">{{ $service->nom }}</p>
                            </div>
                            <div>
                                <label class="block text-sm font-medium text-gray-500 mb-1">Catégorie</label>
                                <p class="text-gray-900">{{ $service->categorie }}</p>
                            </div>
                            <div>
                                <label class="block text-sm font-medium text-gray-500 mb-1">Statut</label>
                                <p class="text-gray-900">
                                    @if($service->actif)
                                        <span class="text-green-600 font-medium">Actif</span>
                                    @else
                                        <span class="text-red-600 font-medium">Inactif</span>
                                    @endif
                                </p>
                            </div>
                        </div>
                        <div class="space-y-4">
                            <div>
                                <label class="block text-sm font-medium text-gray-500 mb-1">Tarif unitaire</label>
                                <p class="text-gray-900 font-semibold">{{ number_format($service->prix, 0, ',', ' ') }} FCFA</p>
                            </div>
                            <div>
                                <label class="block text-sm font-medium text-gray-500 mb-1">Durée estimée</label>
                                <p class="text-gray-900">
                                    @if($service->heures > 0)
                                        {{ $service->heures }} heure(s)
                                    @endif
                                    @if($service->minutes > 0)
                                        {{ $service->minutes }} minute(s)
                                    @endif
                                </p>
                            </div>
                            <div>
                                <label class="block text-sm font-medium text-gray-500 mb-1">Date de création</label>
                                <p class="text-gray-900">{{ $service->created_at->format('d/m/Y') }}</p>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
