@extends('layouts.sidebar')

@section('content')
<div class="min-h-screen" style="background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);">
    <div class="p-4">
        <!-- Header -->
        <div class="bg-white rounded-lg shadow-sm p-6 mb-6">
            <div class="flex justify-between items-center">
                <div>
                    <h1 class="text-2xl font-bold text-gray-900">Détails du Rendez-vous</h1>
                    <p class="text-gray-600 mt-2">Informations complètes du rendez-vous</p>
                </div>
                <div class="flex space-x-3">
                    <a href="{{ route('rendez-vous.index') }}" class="px-4 py-2 bg-gray-600 text-white rounded-lg hover:bg-gray-700 transition-colors">
                        <svg class="w-5 h-5 inline mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 19l-7-7m0 0l7-7m-7 7h18"/>
                        </svg>
                        Retour
                    </a>
                </div>
            </div>
        </div>

        <!-- Détails du rendez-vous -->
        <div class="bg-white rounded-lg shadow-sm overflow-hidden">
            <div class="p-6">
                <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                    <!-- Informations principales -->
                    <div class="space-y-4">
                        <div>
                            <h3 class="text-lg font-semibold text-gray-900 mb-4">Informations principales</h3>
                            
                            <div class="space-y-3">
                                <div>
                                    <label class="text-sm font-medium text-gray-500">Date & Heure</label>
                                    <p class="text-gray-900">{{ $rendezVous->date_heure ? $rendezVous->date_heure->format('d/m/Y à H:i') : 'Non définie' }}</p>
                                </div>
                                
                                <div>
                                    <label class="text-sm font-medium text-gray-500">Statut</label>
                                    <p>
                                        <span class="px-2 inline-flex text-xs leading-5 font-semibold rounded-full 
                                            @if($rendezVous->statut_color == 'green') bg-green-100 text-green-800
                                            @elseif($rendezVous->statut_color == 'yellow') bg-yellow-100 text-yellow-800
                                            @elseif($rendezVous->statut_color == 'red') bg-red-100 text-red-800
                                            @elseif($rendezVous->statut_color == 'blue') bg-blue-100 text-blue-800
                                            @else bg-gray-100 text-gray-800 @endif">
                                            {{ $rendezVous->statut_label ?? 'Non défini' }}
                                        </span>
                                    </p>
                                </div>
                                
                                <div>
                                    <label class="text-sm font-medium text-gray-500">Durée</label>
                                    <p class="text-gray-900">{{ $rendezVous->duree_minutes ?? 'Non définie' }} minutes</p>
                                </div>
                                
                                <div>
                                    <label class="text-sm font-medium text-gray-500">Prix</label>
                                    <p class="text-gray-900">{{ $rendezVous->prix ? number_format($rendezVous->prix, 0, ',', ' ') . ' FCFA' : 'Non défini' }}</p>
                                </div>
                            </div>
                        </div>
                    </div>

                    <!-- Client et Service -->
                    <div class="space-y-4">
                        <div>
                            <h3 class="text-lg font-semibold text-gray-900 mb-4">Client & Service</h3>
                            
                            <div class="space-y-3">
                                <div>
                                    <label class="text-sm font-medium text-gray-500">Client</label>
                                    <p class="text-gray-900 font-medium">{{ $rendezVous->client->nom_complet ?? 'Non défini' }}</p>
                                    <p class="text-sm text-gray-500">{{ $rendezVous->client->email ?? 'Non défini' }}</p>
                                    <p class="text-sm text-gray-500">{{ $rendezVous->client->telephone ?? 'Non défini' }}</p>
                                </div>
                                
                                <div>
                                    <label class="text-sm font-medium text-gray-500">Service</label>
                                    <p class="text-gray-900">{{ $rendezVous->service->nom ?? 'Non défini' }}</p>
                                </div>
                                
                                <div>
                                    <label class="text-sm font-medium text-gray-500">Employé</label>
                                    <p class="text-gray-900">
                                        @if($rendezVous->employee)
                                            {{ $rendezVous->employee->nom }} {{ $rendezVous->employee->prenom }}
                                        @else
                                            Non assigné
                                        @endif
                                    </p>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Notes -->
                @if($rendezVous->notes)
                    <div class="mt-6 pt-6 border-t border-gray-200">
                        <h3 class="text-lg font-semibold text-gray-900 mb-3">Notes</h3>
                        <p class="text-gray-700 bg-gray-50 p-4 rounded-lg">{{ $rendezVous->notes }}</p>
                    </div>
                @endif

                <!-- Actions -->
                <div class="mt-6 pt-6 border-t border-gray-200">
                    <div class="flex justify-end space-x-3">
                        <a href="{{ route('rendez-vous.edit', ['rendezVous' => $rendezVous->id]) }}" class="px-4 py-2 bg-blue-600 text-white rounded-lg hover:bg-blue-700 transition-colors">
                            <svg class="w-5 h-5 inline mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z"/>
                            </svg>
                            Modifier
                        </a>
                        <button type="button" onclick="confirmDelete({{ $rendezVous->id }}, '{{ $rendezVous->client->nom_complet ?? 'ce rendez-vous' }}')" class="px-4 py-2 bg-red-600 text-white rounded-lg hover:bg-red-700 transition-colors">
                            <svg class="w-5 h-5 inline mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"/>
                            </svg>
                            Supprimer
                        </button>
                    </div>
                </div>
            </div>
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
                                Êtes-vous sûr de vouloir supprimer le rendez-vous de <strong>${nomClient}</strong> ?
                            </p>
                            <p class="text-xs text-red-500 mt-2">Cette action est irréversible.</p>
                        </div>
                        <div class="items-center px-4 py-3">
                            <form id="deleteForm" action="/rendez-vous/${id}" method="POST">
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
