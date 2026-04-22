@extends('layouts.sidebar')

@section('content')
<div class="min-h-screen bg-gray-50">
    <div class="p-4">
        <!-- Header -->
        <div class="bg-white rounded-lg shadow-sm p-6 mb-6">
            <div class="flex justify-between items-center">
                <div>
                    <h1 class="text-2xl font-bold text-gray-900">Clients</h1>
                    <p class="text-gray-600 mt-2">{{ $clients->total() }} clients enregistré(s)</p>
                </div>
                <div class="flex space-x-3">
                    <button onclick="openModal()" class="px-4 py-2 bg-purple-600 text-white rounded-lg hover:bg-purple-700 transition-colors">
                        <svg class="w-5 h-5 inline mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"/>
                        </svg>
                        Nouveau Client
                    </button>
                </div>
            </div>
        </div>

        <!-- Statistiques clients -->
        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-4 mb-6">
            <div class="bg-white p-4 rounded-lg shadow-md flex items-center justify-between">
                <div>
                    <p class="text-sm text-gray-500">Total Clients</p>
                    <p class="text-2xl font-bold text-purple-600">{{ $clients->total() }}</p>
                    <p class="text-xs text-gray-400 mt-1">Tous types</p>
                </div>
                <i class="fas fa-users text-purple-400 text-3xl"></i>
            </div>

            <div class="bg-white p-4 rounded-lg shadow-md flex items-center justify-between">
                <div>
                    <p class="text-sm text-gray-500">Clients VIP</p>
                    <p class="text-2xl font-bold text-yellow-600">{{ $clients->where('type_client', 'vip')->count() }}</p>
                    <p class="text-xs text-gray-400 mt-1">Premium</p>
                </div>
                <i class="fas fa-crown text-yellow-400 text-3xl"></i>
            </div>

            <div class="bg-white p-4 rounded-lg shadow-md flex items-center justify-between">
                <div>
                    <p class="text-sm text-gray-500">Clients Actifs</p>
                    <p class="text-2xl font-bold text-green-600">{{ $clients->where('actif', true)->count() }}</p>
                    <p class="text-xs text-gray-400 mt-1">En activité</p>
                </div>
                <i class="fas fa-user-check text-green-400 text-3xl"></i>
            </div>

            <div class="bg-white p-4 rounded-lg shadow-md flex items-center justify-between">
                <div>
                    <p class="text-sm text-gray-500">Nouveaux</p>
                    <p class="text-2xl font-bold text-blue-600">{{ $clients->where('type_client', 'nouveau')->count() }}</p>
                    <p class="text-xs text-gray-400 mt-1">Ce mois</p>
                </div>
                <i class="fas fa-user-plus text-blue-400 text-3xl"></i>
            </div>
        </div>

        <!-- Filtres et Recherche -->
        <div class="bg-white rounded-lg shadow-sm p-6 mb-6">
            <div class="grid grid-cols-1 md:grid-cols-4 gap-4">
                <!-- Recherche -->
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-2">Recherche</label>
                    <input type="text" id="searchInput" placeholder="Rechercher nom, email, téléphone..." 
                           class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-purple-500 focus:border-transparent">
                </div>
                
                <!-- Filtre Statut -->
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-2">Statut</label>
                    <select id="statusFilter" class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-purple-500 focus:border-transparent">
                        <option value="">Tous les statuts</option>
                        <option value="active">Actifs</option>
                        <option value="inactive">Inactifs</option>
                    </select>
                </div>
                
                <!-- Filtre Type -->
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-2">Type de client</label>
                    <select id="typeFilter" class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-purple-500 focus:border-transparent">
                        <option value="">Tous les types</option>
                        <option value="nouveau">Nouveaux</option>
                        <option value="regulier">Réguliers</option>
                        <option value="vip">VIP</option>
                    </select>
                </div>
                
                <!-- Filtre par nombre de visites -->
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-2">Visites</label>
                    <select id="visitsFilter" class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-purple-500 focus:border-transparent">
                        <option value="">Toutes les visites</option>
                        <option value="0">Nouveaux clients</option>
                        <option value="1-5">1-5 visites</option>
                        <option value="6-10">6-10 visites</option>
                        <option value="10+">Plus de 10 visites</option>
                    </select>
                </div>
            </div>
            
            <div class="mt-4 flex justify-end">
                <button onclick="resetFilters()" class="px-4 py-2 bg-gray-600 text-white rounded-lg hover:bg-gray-700 transition-colors">
                    <i class="fas fa-redo mr-2"></i>
                    Réinitialiser les filtres
                </button>
            </div>
        </div>



        <!-- Success Message -->

        @if(session('success'))

            <div class="bg-green-50 border-l-4 border-green-500 p-4 mb-6 rounded-lg">

                <div class="flex items-center">

                    <svg class="w-5 h-5 text-green-500 mr-3" fill="currentColor" viewBox="0 0 20 20">

                        <path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zm3.707-9.293a1 1 0 00-1.414-1.414L9 10.586 7.707 9.293a1 1 0 00-1.414 1.414l2 2a1 1 0 001.414 0l4-4z" clip-rule="evenodd"/>

                    </svg>

                    <p class="text-green-800">{{ session('success') }}</p>

                </div>

            </div>

        @endif



        <!-- Clients Table -->
        <div class="bg-white rounded-lg shadow-sm overflow-hidden">
            <div class="p-6 border-b border-gray-200">
                <div class="flex justify-between items-center">
                    <div>
                        <h3 class="text-lg font-semibold text-gray-900">Liste des clients</h3>
                        <p class="text-sm text-gray-600 mt-1">Gérez tous vos clients</p>
                    </div>
                    <div class="flex space-x-2">
                        <button onclick="exportClients()" class="px-3 py-2 text-sm bg-gray-100 text-gray-700 rounded-lg hover:bg-gray-200 transition-colors">
                            <i class="fas fa-download mr-2"></i>
                            Exporter
                        </button>
                    </div>
                </div>
            </div>
            <div class="overflow-x-auto">
                <table class="min-w-full divide-y divide-gray-200">
                    <thead class="bg-gray-50">
                        <tr>
                            <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Client</th>
                            <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Contact</th>
                            <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Type</th>
                            <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Statut</th>
                            <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Visites</th>
                            <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Dépenses</th>
                            <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Dernière Visite</th>
                            <th class="px-6 py-3 text-right text-xs font-medium text-gray-500 uppercase tracking-wider">Actions</th>
                        </tr>
                    </thead>
                    <tbody class="bg-white divide-y divide-gray-200" id="clientsTableBody">
                        @forelse($clients as $client)
                            <tr class="hover:bg-gray-50" data-status="{{ $client->actif ? 'active' : 'inactive' }}" data-type="{{ $client->type_client }}" data-visits="{{ $client->nombre_visites ?? 0 }}" data-search="{{ strtolower($client->nom . ' ' . $client->prenom . ' ' . ($client->email ?? '') . ' ' . ($client->telephone ?? '')) }}">
                                <td class="px-6 py-4 whitespace-nowrap">
                                    <div class="flex items-center">
                                        <div class="flex-shrink-0 h-10 w-10">
                                            <div class="h-10 w-10 rounded-full bg-gradient-to-br from-purple-500 to-purple-600 flex items-center justify-center">
                                                <span class="text-sm font-semibold text-white">{{ substr($client->prenom, 0, 1) }}{{ substr($client->nom, 0, 1) }}</span>
                                            </div>
                                        </div>
                                        <div class="ml-4">
                                            <div class="text-sm font-medium text-gray-900">{{ $client->nom }} {{ $client->prenom }}</div>
                                            <div class="text-sm text-gray-500">{{ $client->email }}</div>
                                        </div>
                                    </div>
                                </td>
                                <td class="px-6 py-4 whitespace-nowrap">
                                    <div class="text-sm text-gray-900">{{ $client->telephone }}</div>
                                    @if($client->adresse)
                                        <div class="text-sm text-gray-500">{{ $client->adresse }}</div>
                                    @endif
                                </td>
                                <td class="px-6 py-4 whitespace-nowrap">
                                    @switch($client->type_client)
                                        @case('vip')
                                            <span class="px-2 py-1 inline-flex text-xs leading-5 font-semibold rounded-full bg-purple-100 text-purple-800">VIP</span>
                                            @break
                                        @case('regulier')
                                            <span class="px-2 py-1 inline-flex text-xs leading-5 font-semibold rounded-full bg-gray-100 text-gray-800">Régulier</span>
                                            @break
                                        @default
                                            <span class="px-2 py-1 inline-flex text-xs leading-5 font-semibold rounded-full bg-blue-100 text-blue-800">Nouveau</span>
                                    @endswitch
                                </td>
                                <td class="px-6 py-4 whitespace-nowrap">
                                    @if($client->actif)
                                        <span class="px-2 py-1 inline-flex text-xs leading-5 font-semibold rounded-full bg-green-100 text-green-800">Actif</span>
                                    @else
                                        <span class="px-2 py-1 inline-flex text-xs leading-5 font-semibold rounded-full bg-red-100 text-red-800">Inactif</span>
                                    @endif
                                </td>
                                <td class="px-6 py-4 whitespace-nowrap">
                                    <div class="text-sm text-gray-900">{{ $client->nombre_visites ?? 0 }}</div>
                                </td>
                                <td class="px-6 py-4 whitespace-nowrap">
                                    <div class="text-sm font-medium text-gray-900">{{ number_format($client->total_depenses ?? 0, 0, ',', ' ') }} FCFA</div>
                                </td>
                                <td class="px-6 py-4 whitespace-nowrap">
                                    @if($client->derniere_visite)
                                        @php
                                            $dateVisite = is_string($client->derniere_visite) ? new \DateTime($client->derniere_visite) : $client->derniere_visite;
                                        @endphp
                                        <div class="text-sm text-gray-900">{{ $dateVisite->format('d/m/Y') }}</div>
                                        <div class="text-sm text-gray-500">{{ $dateVisite->format('H:i') }}</div>
                                    @else
                                        <div class="text-sm text-gray-400">Jamais</div>
                                    @endif
                                </td>
                                <td class="px-6 py-4 whitespace-nowrap text-right text-sm font-medium">
                                    <div class="flex justify-end space-x-2">
                                        <a href="{{ route('clients.show', $client) }}" class="text-blue-600 hover:text-blue-900 p-2 rounded-lg hover:bg-blue-50" title="Voir les détails">
                                            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"/>
                                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z"/>
                                            </svg>
                                        </a>
                                        <a href="{{ route('clients.edit', $client) }}" class="text-green-600 hover:text-green-900 p-2 rounded-lg hover:bg-green-50" title="Modifier">
                                            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z"/>
                                            </svg>
                                        </a>
                                        <form action="{{ route('clients.destroy', $client) }}" method="POST" class="inline" onsubmit="return confirm('Êtes-vous sûr de vouloir supprimer ce client ?')">
                                            @csrf
                                            @method('DELETE')
                                            <button type="submit" class="text-red-600 hover:text-red-900 p-2 rounded-lg hover:bg-red-50" title="Supprimer">
                                                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"/>
                                                </svg>
                                            </button>
                                        </form>
                                    </div>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="8" class="px-6 py-12 text-center">
                                    <div class="text-gray-400">
                                        <svg class="mx-auto h-12 w-12 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 20h5v-2a3 3 0 00-5.356-1.857M17 20H7m10 0v-2c0-.656-.126-1.283-.356-1.857M7 20H2v-2a3 3 0 015.356-1.857M7 20v-2c0-.656.126-1.283.356-1.857m0 0a5.002 5.002 0 019.288 0M15 7a3 3 0 11-6 0 3 3 0 016 0zm6 3a2 2 0 11-4 0 2 2 0 014 0zM7 10a2 2 0 11-4 0 2 2 0 014 0z"/>
                                        </svg>
                                        <h3 class="mt-2 text-sm font-medium text-gray-900">Aucun client trouvé</h3>
                                        <p class="mt-1 text-sm text-gray-500">Commencez par créer un nouveau client.</p>
                                    </div>
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
            
            <!-- Pagination -->
            @if($clients->hasPages())
                <div class="bg-white px-4 py-3 flex items-center justify-between border-t border-gray-200 sm:px-6">
                    <div class="flex-1 flex justify-between sm:hidden">
                        {{ $clients->links() }}
                    </div>
                    <div class="hidden sm:flex-1 sm:flex sm:items-center sm:justify-between">
                        <div>
                            <p class="text-sm text-gray-700">
                                Affichage de <span class="font-medium">{{ $clients->firstItem() }}</span> à 
                                <span class="font-medium">{{ $clients->lastItem() }}</span> sur 
                                <span class="font-medium">{{ $clients->total() }}</span> résultats
                            </p>
                        </div>
                        <div>
                            {{ $clients->links() }}
                        </div>
                    </div>
                </div>
            @endif
        </div>
    </div>
</div>



<!-- Modal d'ajout de client -->

<div id="clientModal" class="fixed inset-0 bg-gray-600 bg-opacity-50 overflow-y-auto h-full w-full hidden z-50">

    <div class="relative top-10 mx-auto p-6 border w-11/12 md:w-2/3 lg:w-1/2 shadow-2xl rounded-2xl bg-white">

        <!-- Header du modal -->

        <div class="flex justify-between items-center pb-4 border-b border-gray-200">

            <h3 class="text-xl font-bold text-gray-900">Ajouter un nouveau client</h3>

            <button onclick="closeModal()" class="text-gray-400 hover:text-gray-600 transition-colors">

                <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">

                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"/>

                </svg>

            </button>

        </div>



        <!-- Formulaire -->

        <form id="clientForm" action="{{ route('clients.store') }}" method="POST" class="mt-6">

            @csrf

            

            <!-- Messages d'erreur -->

            @if($errors->any())

                <div class="bg-red-50 border-l-4 border-red-500 p-4 mb-4 rounded-lg">

                    <div class="flex">

                        <svg class="w-5 h-5 text-red-500 mr-3" fill="currentColor" viewBox="0 0 20 20">

                            <path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zM8.707 7.293a1 1 0 00-1.414-1.414L8.586 10l-1.293 1.293a1 1 0 101.414 1.414L10 11.414l1.293 1.293a1 1 0 001.414-1.414L11.414 10l1.293-1.293a1 1 0 00-1.414-1.414L10 8.586 8.707 7.293z" clip-rule="evenodd"/>

                        </svg>

                        <div class="text-sm text-red-700">

                            @foreach($errors->all() as $error)

                                <p>{{ $error }}</p>

                            @endforeach

                        </div>

                    </div>

                </div>

            @endif

            

            <div id="errorContainer" class="hidden bg-red-50 border-l-4 border-red-500 p-4 mb-4 rounded-lg">

                <div class="flex">

                    <svg class="w-5 h-5 text-red-500 mr-3" fill="currentColor" viewBox="0 0 20 20">

                        <path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zM8.707 7.293a1 1 0 00-1.414-1.414L8.586 10l-1.293 1.293a1 1 0 101.414 1.414L10 11.414l1.293 1.293a1 1 0 001.414-1.414L11.414 10l1.293-1.293a1 1 0 00-1.414-1.414L10 8.586 8.707 7.293z" clip-rule="evenodd"/>

                    </svg>

                    <div id="errorList" class="text-sm text-red-700"></div>

                </div>

            </div>



            <!-- Messages de validation -->

            <div id="emailValid" class="hidden bg-green-50 border-l-4 border-green-500 p-3 mb-4 rounded-lg">

                <div class="flex items-center">

                    <svg class="w-5 h-5 text-green-500 mr-2" fill="currentColor" viewBox="0 0 20 20">

                        <path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zm3.707-9.293a1 1 0 00-1.414-1.414L9 10.586 7.707 8.293a1 1 0 00-1.414 1.414l2 2a1 1 0 001.414 0l4-4z" clip-rule="evenodd"/>

                    </svg>

                    <span class="text-sm text-green-700">Email valide</span>

                </div>

            </div>



            <div class="grid grid-cols-1 md:grid-cols-2 gap-6">

                <!-- Photo de profil -->

                <div class="md:col-span-2 flex justify-center mb-6">

                    <div class="relative">

                        <div id="photoPreview" class="w-24 h-24 rounded-full bg-gray-200 flex items-center justify-center overflow-hidden border-2 border-gray-300">

                            <svg class="w-12 h-12 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">

                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z"/>

                            </svg>

                        </div>

                        <input type="file" id="photo_profil" name="photo_profil" accept="image/*" class="hidden" onchange="previewPhoto(event)">

                        <button type="button" onclick="document.getElementById('photo_profil').click()" 

                                class="absolute bottom-0 right-0 bg-purple-600 text-white p-2 rounded-full hover:bg-purple-700 transition-colors">

                            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">

                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"/>

                            </svg>

                        </button>

                    </div>

                </div>



                <div>

                    <label for="nom" class="block text-sm font-semibold text-gray-700 mb-2">Nom *</label>

                    <input type="text" id="nom" name="nom" required

                           class="w-full px-3 py-2 border border-gray-300 rounded-lg text-gray-900 placeholder-gray-500 focus:outline-none focus:ring-2 focus:ring-purple-500 focus:border-purple-500">

                </div>

                

                <div>

                    <label for="prenom" class="block text-sm font-semibold text-gray-700 mb-2">Prénom *</label>

                    <input type="text" id="prenom" name="prenom" required

                           class="w-full px-3 py-2 border border-gray-300 rounded-lg text-gray-900 placeholder-gray-500 focus:outline-none focus:ring-2 focus:ring-purple-500 focus:border-purple-500">

                </div>



                <div>

                    <label for="email" class="block text-sm font-semibold text-gray-700 mb-2">Email *</label>

                    <input type="email" id="email" name="email" required onblur="validateEmail()"

                           class="w-full px-3 py-2 border border-gray-300 rounded-lg text-gray-900 placeholder-gray-500 focus:outline-none focus:ring-2 focus:ring-purple-500 focus:border-purple-500">

                    <div id="emailError" class="text-xs text-red-500 mt-1 hidden">Email invalide</div>

                </div>

                

                <div>

                    <label for="telephone" class="block text-sm font-semibold text-gray-700 mb-2">Téléphone *</label>

                    <input type="tel" id="telephone" name="telephone" required oninput="formatPhone(this)"

                           placeholder="00 00 00 00 00"

                           class="w-full px-3 py-2 border border-gray-300 rounded-lg text-gray-900 placeholder-gray-500 focus:outline-none focus:ring-2 focus:ring-purple-500 focus:border-purple-500">

                </div>





                <div>

                    <label for="genre" class="block text-sm font-semibold text-gray-700 mb-2">Genre</label>

                    <select id="genre" name="genre" 

                            class="w-full px-3 py-2 border border-gray-300 rounded-lg text-gray-900 focus:outline-none focus:ring-2 focus:ring-purple-500 focus:border-purple-500">

                        <option value="">Sélectionner...</option>

                        <option value="femme">Femme</option>

                        <option value="homme">Homme</option>

                        <option value="autre">Autre</option>

                    </select>

                </div>



                <div>

                    <label for="type_client" class="block text-sm font-semibold text-gray-700 mb-2">Type de client *</label>

                    <select id="type_client" name="type_client" required

                            class="w-full px-3 py-2 border border-gray-300 rounded-lg text-gray-900 focus:outline-none focus:ring-2 focus:ring-purple-500 focus:border-purple-500">

                        <option value="">Sélectionner un type</option>

                        <option value="nouveau">Nouveau</option>

                        <option value="regulier">Régulier</option>

                        <option value="vip">VIP</option>

                    </select>

                </div>





                <div class="md:col-span-2">

                    <label for="adresse" class="block text-sm font-semibold text-gray-700 mb-2">Adresse</label>

                    <textarea id="adresse" name="adresse" rows="2"

                              class="w-full px-3 py-2 border border-gray-300 rounded-lg text-gray-900 placeholder-gray-500 focus:outline-none focus:ring-2 focus:ring-purple-500 focus:border-purple-500" placeholder="Adresse complète..."></textarea>

                </div>



                <div>

                    <label for="ville" class="block text-sm font-semibold text-gray-700 mb-2">Ville</label>

                    <input type="text" id="ville" name="ville"

                           class="w-full px-3 py-2 border border-gray-300 rounded-lg text-gray-900 placeholder-gray-500 focus:outline-none focus:ring-2 focus:ring-purple-500 focus:border-purple-500">

                </div>

                

                

                <!-- Consentement Marketing -->

                <div class="md:col-span-2 bg-gray-50 p-4 rounded-lg">

                    <label class="block text-sm font-semibold text-gray-700 mb-3">Préférences de contact</label>

                    <div class="space-y-2">

                        <label class="flex items-center">

                            <input type="checkbox" name="consentement_sms" value="1" class="mr-2 rounded text-purple-600 focus:ring-purple-500">

                            <span class="text-sm text-gray-700">J'accepte de recevoir des SMS promotionnels</span>

                        </label>

                        <label class="flex items-center">

                            <input type="checkbox" name="consentement_email" value="1" class="mr-2 rounded text-purple-600 focus:ring-purple-500">

                            <span class="text-sm text-gray-700">J'accepte de recevoir des Emails promotionnels</span>

                        </label>

                    </div>

                </div>



                <div class="md:col-span-2">

                    <label for="notes" class="block text-sm font-semibold text-gray-700 mb-2">Notes</label>

                    <textarea id="notes" name="notes" rows="3" placeholder="Notes supplémentaires sur le client..."

                              class="w-full px-3 py-2 border border-gray-300 rounded-lg text-gray-900 placeholder-gray-500 focus:outline-none focus:ring-2 focus:ring-purple-500 focus:border-purple-500"></textarea>

                </div>

            </div>



            <!-- Actions -->

            <div class="mt-6 flex justify-end space-x-4">

                <button type="button" onclick="closeModal()" 

                        class="px-6 py-3 border border-gray-300 rounded-xl shadow-sm text-sm font-semibold text-gray-700 bg-white hover:bg-gray-50 transition-colors">

                    Annuler

                </button>

                <button type="submit" 

                        class="px-6 py-3 border border-transparent rounded-xl shadow-sm text-sm font-semibold text-white bg-purple-600 hover:bg-purple-700 transition-colors">

                    Enregistrer le client

                </button>


            </div>

        </form>

    </div>

</div>



<script>

function submitForm() {

    document.getElementById('clientForm').submit();

}



function openModal() {
    document.getElementById('clientModal').classList.remove('hidden');
    document.body.style.overflow = 'hidden';
}

function closeModal() {
    document.getElementById('clientModal').classList.add('hidden');
    document.body.style.overflow = 'auto';
    document.getElementById('clientForm').reset();
    document.getElementById('errorContainer').classList.add('hidden');
    document.getElementById('emailValid').classList.add('hidden');
    document.getElementById('emailError').classList.add('hidden');
    // Reset photo preview
    document.getElementById('photoPreview').innerHTML = `
        <svg class="w-12 h-12 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z"/>
        </svg>
    `;
}



// Validation email en temps réel

function validateEmail() {

    const email = document.getElementById('email').value;

    const emailError = document.getElementById('emailError');

    const emailValid = document.getElementById('emailValid');

    const emailRegex = /^[^\s@]+@[^\s@]+\.[^\s@]+$/;

    

    if (email === '') {

        emailError.classList.add('hidden');

        emailValid.classList.add('hidden');

        return;

    }

    

    if (emailRegex.test(email)) {

        emailError.classList.add('hidden');

        emailValid.classList.remove('hidden');

    } else {

        emailError.classList.remove('hidden');

        emailValid.classList.add('hidden');

    }

}



// Formatage automatique du téléphone

function formatPhone(input) {

    let value = input.value.replace(/\s/g, '');

    let formattedValue = '';

    

    if (value.length > 0) {

        formattedValue = value.substring(0, 2);

    }

    if (value.length > 2) {

        formattedValue += ' ' + value.substring(2, 4);

    }

    if (value.length > 4) {

        formattedValue += ' ' + value.substring(4, 6);

    }

    if (value.length > 6) {

        formattedValue += ' ' + value.substring(6, 8);

    }

    if (value.length > 8) {

        formattedValue += ' ' + value.substring(8, 10);

    }

    

    input.value = formattedValue;

}



// Prévisualisation de photo

function previewPhoto(event) {

    const file = event.target.files[0];

    const preview = document.getElementById('photoPreview');

    

    if (file) {

        const reader = new FileReader();

        reader.onload = function(e) {

            preview.innerHTML = `<img src="${e.target.result}" class="w-full h-full object-cover">`;

        }

        reader.readAsDataURL(file);

    }

}



// Le formulaire sera soumis normalement sans JavaScript

document.getElementById('clientModal').addEventListener('click', function(e) {
    if (e.target === this) {
        closeModal();
    }
});

</script>

