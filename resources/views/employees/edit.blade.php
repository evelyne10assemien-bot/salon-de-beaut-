@extends('layouts.sidebar')

@section('content')
<div class="p-4">
    <div class="p-6">
        <!-- Header -->
        <div class="mb-8">
            <h1 class="text-3xl font-bold text-gray-900">Modifier un Employé</h1>
            <p class="text-gray-600 mt-2">Mettez à jour les informations de l'employé</p>
        </div>

        <form action="{{ route('employees.update', $employee) }}" method="POST" class="space-y-8">
            @csrf
            @method('PUT')
            
            <!-- Informations Personnelles -->
            <div class="bg-white rounded-lg shadow-sm p-6">
                <h2 class="text-xl font-semibold text-gray-900 mb-6 flex items-center">
                    <svg class="w-6 h-6 mr-2 text-blue-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z"/>
                    </svg>
                    Informations Personnelles
                </h2>
                
                <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                    <!-- Nom et Prénom -->
                    <div>
                        <label for="nom" class="block text-sm font-medium text-gray-700 mb-2">
                            Nom <span class="text-red-500">*</span>
                        </label>
                        <input type="text" name="nom" id="nom" value="{{ $employee->nom }}" required
                               class="w-full px-3 py-2 border border-gray-300 rounded-md focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-transparent">
                    </div>
                    
                    <div>
                        <label for="prenom" class="block text-sm font-medium text-gray-700 mb-2">
                            Prénom <span class="text-red-500">*</span>
                        </label>
                        <input type="text" name="prenom" id="prenom" value="{{ $employee->prenom }}" required
                               class="w-full px-3 py-2 border border-gray-300 rounded-md focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-transparent">
                    </div>
                    
                    <!-- Photo de profil -->
                    <div class="md:col-span-2">
                        <label for="photo" class="block text-sm font-medium text-gray-700 mb-2">
                            Photo de profil
                        </label>
                        <input type="file" name="photo" id="photo" accept="image/*"
                               class="w-full px-3 py-2 border border-gray-300 rounded-md focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-transparent">
                        <p class="text-xs text-gray-500 mt-1">Pour l'affichage dans l'agenda et le dashboard</p>
                        @if($employee->photo)
                            <p class="text-xs text-gray-500 mt-1">Photo actuelle: {{ $employee->photo }}</p>
                        @endif
                    </div>
                    
                    <!-- Coordonnées -->
                    <div>
                        <label for="telephone" class="block text-sm font-medium text-gray-700 mb-2">
                            Téléphone
                        </label>
                        <input type="tel" name="telephone" id="telephone" value="{{ $employee->telephone }}"
                               class="w-full px-3 py-2 border border-gray-300 rounded-md focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-transparent">
                        <p class="text-xs text-gray-500 mt-1">Utile pour l'envoi du planning</p>
                    </div>
                    
                    <div>
                        <label for="email" class="block text-sm font-medium text-gray-700 mb-2">
                            Email
                        </label>
                        <input type="email" name="email" id="email" value="{{ $employee->email }}"
                               class="w-full px-3 py-2 border border-gray-300 rounded-md focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-transparent">
                        <p class="text-xs text-gray-500 mt-1">Pour l'envoi du planning par exemple</p>
                    </div>
                </div>
            </div>

            <!-- Rôle et Compétences -->
            <div class="bg-white rounded-lg shadow-sm p-6">
                <h2 class="text-xl font-semibold text-gray-900 mb-6 flex items-center">
                    <svg class="w-6 h-6 mr-2 text-blue-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 13.255A8.977 8.977 0 1112.036 21.5L12 21l-.036.5A8.977 8.977 0 1121 13.255z"/>
                    </svg>
                    Rôle et Compétences
                </h2>
                
                <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                    <!-- Poste / Titre -->
                    <div>
                        <label for="poste" class="block text-sm font-medium text-gray-700 mb-2">
                            Poste / Titre <span class="text-red-500">*</span>
                        </label>
                        <select name="poste" id="poste" required
                                class="w-full px-3 py-2 border border-gray-300 rounded-md focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-transparent">
                            <option value="">Sélectionner un poste</option>
                            @foreach($postes as $poste)
                                <option value="{{ $poste }}" {{ $employee->poste == $poste ? 'selected' : '' }}>{{ $poste }}</option>
                            @endforeach
                        </select>
                    </div>
                    
                    <!-- Niveau d'accès -->
                    <div>
                        <label for="niveau_acces" class="block text-sm font-medium text-gray-700 mb-2">
                            Niveau d'accès (Rôle Logiciel) <span class="text-red-500">*</span>
                        </label>
                        <select name="niveau_acces" id="niveau_acces" required
                                class="w-full px-3 py-2 border border-gray-300 rounded-md focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-transparent">
                            @foreach($niveauxAcces as $key => $label)
                                <option value="{{ $key }}" {{ $employee->niveau_acces == $key ? 'selected' : '' }}>{{ $label }}</option>
                            @endforeach
                        </select>
                        <p class="text-xs text-gray-500 mt-1">Pour définir les permissions</p>
                    </div>
                    
                    <!-- Services pratiqués -->
                    <div class="md:col-span-2">
                        <label class="block text-sm font-medium text-gray-700 mb-2">
                            Services pratiqués
                        </label>
                        <div class="grid grid-cols-2 md:grid-cols-3 gap-3">
                            @foreach($services as $service)
                                <label class="flex items-center">
                                    <input type="checkbox" name="services_pratiques[]" value="{{ $service->id }}"
                                           {{ in_array($service->id, $employee->services_pratiques ?? []) ? 'checked' : '' }}
                                           class="mr-2 border-gray-300 rounded text-blue-600 focus:ring-blue-500">
                                    <span class="text-sm text-gray-700">{{ $service->nom }}</span>
                                </label>
                            @endforeach
                        </div>
                        <p class="text-xs text-gray-500 mt-2">
                            Permet de filtrer l'agenda pour que seuls les employés compétents soient proposés pour une "Coloration"
                        </p>
                    </div>
                </div>
            </div>

            <!-- Configuration de la Performance -->
            <div class="bg-white rounded-lg shadow-sm p-6">
                <h2 class="text-xl font-semibold text-gray-900 mb-6 flex items-center">
                    <svg class="w-6 h-6 mr-2 text-blue-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 19v-6a2 2 0 00-2-2H5a2 2 0 00-2 2v6a2 2 0 002 2h2a2 2 0 002-2zm0 0V9a2 2 0 012-2h2a2 2 0 012 2v10m-6 0a2 2 0 002 2h2a2 2 0 002-2m0 0V5a2 2 0 012-2h2a2 2 0 012 2v14a2 2 0 01-2 2h-2a2 2 0 01-2-2z"/>
                    </svg>
                    Configuration de la Performance
                </h2>
                
                <p class="text-sm text-gray-600 mb-4">Pour alimenter les graphiques que vous avez sur votre Dashboard (Performance par employé)</p>
                
                <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                    <!-- Objectif de CA mensuel -->
                    <div>
                        <label for="objectif_ca_mensuel" class="block text-sm font-medium text-gray-700 mb-2">
                            Objectif de CA mensuel (FCFA) <span class="text-red-500">*</span>
                        </label>
                        <input type="number" name="objectif_ca_mensuel" id="objectif_ca_mensuel" step="1" min="0" 
                               value="{{ number_format($employee->objectif_ca_mensuel, 0, '.', '') }}" required
                               class="w-full px-3 py-2 border border-gray-300 rounded-md focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-transparent">
                        <p class="text-xs text-gray-500 mt-1">Pour calculer le % de réussite</p>
                    </div>
                    
                    <!-- Taux de Commission -->
                    <div>
                        <label for="taux_commission" class="block text-sm font-medium text-gray-700 mb-2">
                            Taux de Commission (%) <span class="text-red-500">*</span>
                        </label>
                        <input type="number" name="taux_commission" id="taux_commission" step="1" min="0" max="100" 
                               value="{{ number_format($employee->taux_commission, 0, '.', '') }}" required
                               class="w-full px-3 py-2 border border-gray-300 rounded-md focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-transparent">
                        <p class="text-xs text-gray-500 mt-1">Pourcentage sur les services ou les ventes de produits (optionnel)</p>
                    </div>
                </div>
            </div>

            <!-- Disponibilités et Horaires -->
            <div class="bg-white rounded-lg shadow-sm p-6">
                <h2 class="text-xl font-semibold text-gray-900 mb-6 flex items-center">
                    <svg class="w-6 h-6 mr-2 text-blue-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"/>
                    </svg>
                    Disponibilités et Horaires
                </h2>
                
                <p class="text-sm text-gray-600 mb-4">Essentiel pour que l'employé apparaisse comme "Disponible" ou "Hors service" dans l'agenda</p>
                
                <!-- Jours travaillés -->
                <div class="mb-6">
                    <label class="block text-sm font-medium text-gray-700 mb-2">
                        Jours travaillés
                    </label>
                    <div class="grid grid-cols-2 md:grid-cols-4 gap-3">
                        @foreach($joursSemaine as $jour)
                            <label class="flex items-center">
                                <input type="checkbox" name="jours_travailles[]" value="{{ $jour }}"
                                       {{ in_array($jour, $employee->jours_travailles ?? []) ? 'checked' : '' }}
                                       class="mr-2 border-gray-300 rounded text-blue-600 focus:ring-blue-500">
                                <span class="text-sm text-gray-700">{{ $jour }}</span>
                            </label>
                        @endforeach
                    </div>
                </div>
                
                <!-- Plages horaires -->
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-2">
                        Plages horaires
                    </label>
                    <div class="space-y-3">
                        @foreach($joursSemaine as $jour)
                            <div class="flex items-center space-x-3">
                                <span class="text-sm font-medium text-gray-700 w-24">{{ $jour }}</span>
                                <input type="time" name="debut_{{ $jour }}" id="debut_{{ $jour }}"
                                       value="{{ $employee->plages_horaires[$jour]['debut'] ?? '' }}"
                                       class="px-3 py-2 border border-gray-300 rounded-md focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-transparent">
                                <span class="text-gray-500">à</span>
                                <input type="time" name="fin_{{ $jour }}" id="fin_{{ $jour }}"
                                       value="{{ $employee->plages_horaires[$jour]['fin'] ?? '' }}"
                                       class="px-3 py-2 border border-gray-300 rounded-md focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-transparent">
                            </div>
                        @endforeach
                    </div>
                </div>
                
                <!-- Disponibilité du jour -->
                <div class="mt-6">
                    <label class="flex items-center">
                        <input type="hidden" name="disponible_jour" value="0">
                        <input type="checkbox" name="disponible_jour" value="1" {{ $employee->disponible_jour ? 'checked' : '' }}
                               class="mr-2 border-gray-300 rounded text-blue-600 focus:ring-blue-500">
                        <span class="text-sm text-gray-700">Disponible aujourd'hui</span>
                    </label>
                </div>
                
                <!-- Statut -->
                <div class="mt-6">
                    <label class="flex items-center">
                        <input type="hidden" name="actif" value="0">
                        <input type="checkbox" name="actif" value="1" {{ $employee->actif ? 'checked' : '' }}
                               class="mr-2 border-gray-300 rounded text-blue-600 focus:ring-blue-500">
                        <span class="text-sm text-gray-700">Employé actif</span>
                    </label>
                </div>
            </div>

            <!-- Boutons d'action -->
            <div class="flex justify-end space-x-4">
                <a href="{{ route('employees.index') }}" class="px-6 py-2 border border-gray-300 rounded-md text-gray-700 hover:bg-gray-50 transition-colors">
                    Annuler
                </a>
                <button type="submit" class="px-6 py-2 bg-blue-600 text-white rounded-md hover:bg-blue-700 transition-colors">
                    Mettre à jour l'employé
                </button>
            </div>
        </form>
    </div>
</div>
@endsection
