@extends('layouts.sidebar')

@section('content')
<div class="min-h-screen" style="background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);">
    <div class="p-4">
        <!-- Header -->
        <div class="bg-white rounded-lg shadow-sm p-6 mb-6">
            <div class="flex items-center justify-between">
                <div class="flex items-center">
                    <a href="{{ route('clients.index') }}" class="text-purple-600 hover:text-purple-800 mr-4">
                        <svg class="w-5 h-5 inline" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 19l-7-7 7-7"/>
                        </svg>
                        Retour
                    </a>
                    <div>
                        <h1 class="text-2xl font-bold text-gray-900">Modifier Client</h1>
                        <p class="text-gray-600 mt-2">Modifier les informations de {{ $client->nom_complet }}</p>
                    </div>
                </div>
                <div class="flex items-center space-x-2">
                    <span class="px-2 inline-flex text-xs leading-5 font-semibold rounded-full 
                        @if($client->actif) bg-green-100 text-green-800
                        @else bg-red-100 text-red-800 @endif">
                        {{ $client->actif ? 'Actif' : 'Inactif' }}
                    </span>
                    <span class="px-2 inline-flex text-xs leading-5 font-semibold rounded-full 
                        @if($client->type_client == 'vip') bg-purple-100 text-purple-800
                        @elseif($client->type_client == 'regulier') bg-blue-100 text-blue-800
                        @else bg-gray-100 text-gray-800 @endif">
                        {{ ucfirst($client->type_client) }}
                    </span>
                </div>
            </div>
        </div>

        <!-- Form -->
        <div class="bg-white rounded-lg shadow-sm p-6">
            <form action="{{ route('clients.update', $client) }}" method="POST">
                @csrf
                @method('PUT')
                
                <!-- Error Messages -->
                @if($errors->any())
                    <div class="bg-red-50 border-l-4 border-red-500 p-4 mb-6 rounded">
                        <div class="flex">
                            <svg class="w-5 h-5 text-red-500 mr-3" fill="currentColor" viewBox="0 0 20 20">
                                <path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zM8.707 7.293a1 1 0 00-1.414 1.414L8.586 10l-1.293 1.293a1 1 0 101.414 1.414L10 11.414l1.293 1.293a1 1 0 001.414-1.414L11.414 10l1.293-1.293a1 1 0 00-1.414-1.414L10 8.586 8.707 7.293z" clip-rule="evenodd"/>
                            </svg>
                            <div>
                                <h3 class="text-sm font-medium text-red-800">Erreurs de validation</h3>
                                <div class="mt-2 text-sm text-red-700">
                                    <ul class="list-disc list-inside">
                                        @foreach($errors->all() as $error)
                                            <li>{{ $error }}</li>
                                        @endforeach
                                    </ul>
                                </div>
                            </div>
                        </div>
                    </div>
                @endif

                <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                    <!-- Informations Personnelles -->
                    <div class="space-y-6">
                        <h3 class="text-lg font-medium text-gray-900 pb-2 border-b border-gray-200">Informations Personnelles</h3>
                        
                        <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                            <div>
                                <label for="nom" class="block text-sm font-medium text-gray-700">Nom *</label>
                                <input type="text" id="nom" name="nom" value="{{ old('nom', $client->nom) }}" required
                                       class="mt-1 block w-full px-3 py-2 border border-gray-300 rounded-md shadow-sm focus:outline-none focus:ring-blue-500 focus:border-blue-500">
                            </div>
                            
                            <div>
                                <label for="prenom" class="block text-sm font-medium text-gray-700">Prénom *</label>
                                <input type="text" id="prenom" name="prenom" value="{{ old('prenom', $client->prenom) }}" required
                                       class="mt-1 block w-full px-3 py-2 border border-gray-300 rounded-md shadow-sm focus:outline-none focus:ring-blue-500 focus:border-blue-500">
                            </div>
                        </div>

                        <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                            <div>
                                <label for="email" class="block text-sm font-medium text-gray-700">Email *</label>
                                <input type="email" id="email" name="email" value="{{ old('email', $client->email) }}" required
                                       class="mt-1 block w-full px-3 py-2 border border-gray-300 rounded-md shadow-sm focus:outline-none focus:ring-blue-500 focus:border-blue-500">
                            </div>
                            
                            <div>
                                <label for="telephone" class="block text-sm font-medium text-gray-700">Téléphone *</label>
                                <input type="tel" id="telephone" name="telephone" value="{{ old('telephone', $client->telephone) }}" required
                                       class="mt-1 block w-full px-3 py-2 border border-gray-300 rounded-md shadow-sm focus:outline-none focus:ring-blue-500 focus:border-blue-500">
                            </div>
                        </div>

                        
                        <div>
                            <label for="type_client" class="block text-sm font-medium text-gray-700">Type de client *</label>
                            <select id="type_client" name="type_client" required
                                    class="mt-1 block w-full px-3 py-2 border border-gray-300 rounded-md shadow-sm focus:outline-none focus:ring-blue-500 focus:border-blue-500">
                                <option value="">Sélectionner un type</option>
                                <option value="nouveau" {{ old('type_client', $client->type_client) == 'nouveau' ? 'selected' : '' }}>Nouveau</option>
                                <option value="regulier" {{ old('type_client', $client->type_client) == 'regulier' ? 'selected' : '' }}>Régulier</option>
                                <option value="vip" {{ old('type_client', $client->type_client) == 'vip' ? 'selected' : '' }}>VIP</option>
                            </select>
                        </div>

                        <!-- Statistiques -->
                        <div class="bg-gray-50 p-4 rounded-lg">
                            <h4 class="text-sm font-medium text-gray-700 mb-3">Statistiques du client</h4>
                            <div class="grid grid-cols-2 gap-4 text-sm">
                                <div>
                                    <span class="text-gray-500">Nombre de visites:</span>
                                    <span class="ml-2 font-medium">{{ $client->nombre_visites }}</span>
                                </div>
                                <div>
                                    <span class="text-gray-500">Total dépenses:</span>
                                    <span class="ml-2 font-medium">{{ number_format($client->total_depenses, 0, ',', ' ') }} FCFA</span>
                                </div>
                                @if($client->date_derniere_visite)
                                    <div class="col-span-2">
                                        <span class="text-gray-500">Dernière visite:</span>
                                        <span class="ml-2 font-medium">{{ $client->date_derniere_visite->format('d/m/Y') }}</span>
                                    </div>
                                @endif
                            </div>
                        </div>
                    </div>

                    <!-- Adresse -->
                    <div class="space-y-6">
                        <h3 class="text-lg font-medium text-gray-900 pb-2 border-b border-gray-200">Adresse</h3>
                        
                        <div>
                            <label for="adresse" class="block text-sm font-medium text-gray-700">Adresse</label>
                            <textarea id="adresse" name="adresse" rows="3"
                                      class="mt-1 block w-full px-3 py-2 border border-gray-300 rounded-md shadow-sm focus:outline-none focus:ring-blue-500 focus:border-blue-500">{{ old('adresse', $client->adresse) }}</textarea>
                        </div>

                        <div>
                            <label for="ville" class="block text-sm font-medium text-gray-700">Ville</label>
                            <input type="text" id="ville" name="ville" value="{{ old('ville', $client->ville) }}"
                                   class="mt-1 block w-full px-3 py-2 border border-gray-300 rounded-md shadow-sm focus:outline-none focus:ring-blue-500 focus:border-blue-500">
                        </div>

                        <div>
                            <label for="notes" class="block text-sm font-medium text-gray-700">Notes</label>
                            <textarea id="notes" name="notes" rows="4" placeholder="Notes supplémentaires sur le client..."
                                      class="mt-1 block w-full px-3 py-2 border border-gray-300 rounded-md shadow-sm focus:outline-none focus:ring-blue-500 focus:border-blue-500">{{ old('notes', $client->notes) }}</textarea>
                        </div>

                        <!-- Statut -->
                        <div class="bg-gray-50 p-4 rounded-lg">
                            <h4 class="text-sm font-medium text-gray-700 mb-3">Statut du client</h4>
                            <div class="flex items-center">
                                <input type="checkbox" id="actif" name="actif" value="1" {{ old('actif', $client->actif) ? 'checked' : '' }}
                                       class="h-4 w-4 text-blue-600 focus:ring-blue-500 border-gray-300 rounded">
                                <label for="actif" class="ml-2 block text-sm text-gray-900">
                                    Client actif
                                </label>
                            </div>
                            <p class="mt-2 text-xs text-gray-500">
                                Les clients inactifs n'apparaîtront pas dans les listes principales
                            </p>
                        </div>
                    </div>
                </div>

                <!-- Actions -->
                <div class="mt-8 flex justify-between">
                    <div>
                        <button type="button" onclick="confirmDelete({{ $client->id }}, '{{ $client->nom_complet }}')" class="px-4 py-2 border border-red-300 rounded-md shadow-sm text-sm font-medium text-red-700 bg-white hover:bg-red-50 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-red-500">
                            Supprimer le client
                        </button>
                    </div>
                    <div class="flex space-x-3">
                        <a href="{{ route('clients.index') }}" 
                           class="px-4 py-2 border border-gray-300 rounded-md shadow-sm text-sm font-medium text-gray-700 bg-white hover:bg-gray-50 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-blue-500">
                            Annuler
                        </a>
                        <button type="submit" 
                                class="px-4 py-2 bg-purple-600 text-white rounded-full hover:bg-purple-700 transition-colors inline-flex items-center justify-center">
                            Mettre à jour
                        </button>
                    </div>
                </div>
            </form>
        </div>
    </div>
</div>

@push('scripts')
<script>
    // Fonction de confirmation de suppression
    function confirmDelete(id, nomClient) {
        // Créer la modal de confirmation
        const modalHtml = `
            <div id="deleteModal" class="fixed inset-0 bg-gray-600 bg-opacity-50 overflow-y-auto h-full w-full z-50">
                <div class="relative top-20 mx-auto p-5 border w-96 shadow-lg rounded-lg bg-white">
                    <div class="mt-3 text-center">
                        <div class="mx-auto flex items-center justify-center h-12 w-12 rounded-full bg-red-100 mb-4">
                            <svg class="h-6 w-6 text-red-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-2.5L13.732 4c-.77-.833-1.964-.833-2.732 0L3.732 16.5c-.77.833.192 2.5 1.732 2.5z"/>
                            </svg>
                        </div>
                        <h3 class="text-lg leading-6 font-medium text-gray-900">Confirmer la suppression</h3>
                        <div class="mt-2 px-7 py-3">
                            <p class="text-sm text-gray-500">
                                Êtes-vous sûr de vouloir supprimer le client <strong>${nomClient}</strong> ?
                            </p>
                            <p class="text-xs text-red-500 mt-2">Cette action est irréversible.</p>
                        </div>
                        <div class="items-center px-4 py-3">
                            <form id="deleteForm" action="/clients/${id}" method="POST">
                                @csrf
                                @method('DELETE')
                                <div class="flex justify-center space-x-3">
                                    <button type="button" onclick="closeDeleteModal()" class="px-4 py-2 bg-gray-300 text-gray-800 rounded-lg hover:bg-gray-400 transition-colors">
                                        Annuler
                                    </button>
                                    <button type="submit" class="px-4 py-2 bg-red-600 text-white rounded-lg hover:bg-red-700 transition-colors">
                                        Supprimer
                                    </button>
                                </div>
                            </form>
                        </div>
                    </div>
                </div>
            </div>
        `;
        
        // Ajouter la modal au body
        document.body.insertAdjacentHTML('beforeend', modalHtml);
        
        // Empêcher le scroll
        document.body.style.overflow = 'hidden';
        
        // Fermer la modal en cliquant à l'extérieur
        document.getElementById('deleteModal').addEventListener('click', function(e) {
            if (e.target === this) {
                closeDeleteModal();
            }
        });
    }
    
    function closeDeleteModal() {
        const modal = document.getElementById('deleteModal');
        if (modal) {
            modal.remove();
            document.body.style.overflow = 'auto';
        }
    }
</script>
@endpush
@endsection
