@extends('layouts.sidebar')

@section('content')
<div class="min-h-screen" style="background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);">
    <div class="p-4">
        <!-- Header -->
        <div class="bg-white rounded-lg shadow-sm p-6 mb-6">
            <div class="flex justify-between items-center">
                <div>
                    <h1 class="text-2xl font-bold text-gray-900">Modifier le Rendez-vous</h1>
                    <p class="text-gray-600 mt-2">Modifier les informations du rendez-vous</p>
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

        <!-- Success Message -->
        @if(session('success'))
            <div class="bg-green-50 border-l-4 border-green-500 p-4 mb-6 rounded">
                <div class="flex items-center">
                    <svg class="w-5 h-5 text-green-500 mr-3" fill="currentColor" viewBox="0 0 20 20">
                        <path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zm3.707-9.293a1 1 0 00-1.414-1.414L9 10.586 7.707 9.293a1 1 0 00-1.414 1.414l2 2a1 1 0 001.414 0l4-4z" clip-rule="evenodd"/>
                    </svg>
                    <p class="text-green-800">{{ session('success') }}</p>
                </div>
            </div>
        @endif

        <!-- Form -->
        <div class="bg-white rounded-lg shadow-sm overflow-hidden">
            <div class="p-6">
                <form action="{{ route('rendez-vous.update', ['rendezVous' => $rendezVous->id]) }}" method="POST" class="space-y-6">
                    @csrf
                    @method('PUT')

                    <!-- Client Selection -->
                    <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                        <div>
                            <label for="client_id" class="block text-sm font-medium text-gray-700 mb-2">Client *</label>
                            <select id="client_id" name="client_id" required class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-purple-500 focus:border-transparent">
                                <option value="">Sélectionner un client</option>
                                @foreach($clients as $client)
                                    <option value="{{ $client->id }}" {{ $rendezVous->client_id == $client->id ? 'selected' : '' }}>
                                        {{ $client->nom_complet }}
                                    </option>
                                @endforeach
                            </select>
                        </div>
                        <div>
                            <label for="date_heure" class="block text-sm font-medium text-gray-700 mb-2">Date & Heure *</label>
                            <input type="datetime-local" id="date_heure" name="date_heure" required 
                                   value="{{ $rendezVous->date_heure ? $rendezVous->date_heure->format('Y-m-d\TH:i') : '' }}" 
                                   class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-purple-500 focus:border-transparent">
                        </div>
                    </div>

                    <!-- Service Selection -->
                    <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                        <div>
                            <label for="service_id" class="block text-sm font-medium text-gray-700 mb-2">Service *</label>
                            <select id="service_id" name="service_id" required class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-purple-500 focus:border-transparent">
                                <option value="">Sélectionner un service</option>
                                @foreach($services as $service)
                                    <option value="{{ $service->id }}" 
                                            data-prix="{{ $service->prix }}" 
                                            data-duree="{{ $service->duree }}"
                                            {{ $rendezVous->service_id == $service->id ? 'selected' : '' }}>
                                        {{ $service->nom }} ({{ $service->prix }} FCFA - {{ $service->duree }} min)
                                    </option>
                                @endforeach
                            </select>
                        </div>
                        <div>
                            <label for="employee_id" class="block text-sm font-medium text-gray-700 mb-2">Employé *</label>
                            <select id="employee_id" name="employee_id" required class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-purple-500 focus:border-transparent">
                                <option value="">Sélectionner un employé</option>
                                @foreach($employees as $employee)
                                    <option value="{{ $employee->id }}" {{ $rendezVous->employee_id == $employee->id ? 'selected' : '' }}>
                                        {{ $employee->nom }} {{ $employee->prenom }}
                                    </option>
                                @endforeach
                            </select>
                        </div>
                    </div>

                    <!-- Price and Duration -->
                    <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                        <div>
                            <label for="prix" class="block text-sm font-medium text-gray-700 mb-2">Prix (FCFA)</label>
                            <input type="number" id="prix" name="prix" min="0" step="100" 
                                   value="{{ $rendezVous->prix ?? '' }}" 
                                   class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-purple-500 focus:border-transparent">
                        </div>
                        <div>
                            <label for="duree_minutes" class="block text-sm font-medium text-gray-700 mb-2">Durée (minutes)</label>
                            <input type="number" id="duree_minutes" name="duree_minutes" min="0" 
                                   value="{{ $rendezVous->duree_minutes ?? '' }}" 
                                   class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-purple-500 focus:border-transparent">
                        </div>
                    </div>

                    <!-- Status -->
                    <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                        <div>
                            <label for="statut" class="block text-sm font-medium text-gray-700 mb-2">Statut</label>
                            <select id="statut" name="statut" class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-purple-500 focus:border-transparent">
                                <option value="en_attente" {{ $rendezVous->statut == 'en_attente' ? 'selected' : '' }}>En attente</option>
                                <option value="confirme" {{ $rendezVous->statut == 'confirme' ? 'selected' : '' }}>Confirmé</option>
                                <option value="en_cours" {{ $rendezVous->statut == 'en_cours' ? 'selected' : '' }}>En cours</option>
                                <option value="termine" {{ $rendezVous->statut == 'termine' ? 'selected' : '' }}>Terminé</option>
                                <option value="annule" {{ $rendezVous->statut == 'annule' ? 'selected' : '' }}>Annulé</option>
                            </select>
                        </div>
                    </div>

                    <!-- Notes -->
                    <div>
                        <label for="notes" class="block text-sm font-medium text-gray-700 mb-2">Notes</label>
                        <textarea id="notes" name="notes" rows="3" 
                                  class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-purple-500 focus:border-transparent">{{ $rendezVous->notes ?? '' }}</textarea>
                    </div>

                    <!-- Buttons -->
                    <div class="flex justify-end space-x-3">
                        <a href="{{ route('rendez-vous.index') }}" class="px-4 py-2 bg-gray-600 text-white rounded-lg hover:bg-gray-700 transition-colors">
                            Annuler
                        </a>
                        <button type="submit" class="px-4 py-2 bg-purple-600 text-white rounded-lg hover:bg-purple-700 transition-colors">
                            <svg class="w-5 h-5 inline mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"/>
                            </svg>
                            Mettre à jour le rendez-vous
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>
@push('scripts')
<script>
    document.addEventListener('DOMContentLoaded', function() {
        const serviceSelect = document.getElementById('service_id');
        const prixInput = document.getElementById('prix');
        const dureeInput = document.getElementById('duree_minutes');

        serviceSelect.addEventListener('change', function() {
            let totalPrix = 0;
            let totalDuree = 0;
            
            for (let option of this.selectedOptions) {
                if (option.value) {
                    const prix = parseFloat(option.getAttribute('data-prix')) || 0;
                    const duree = parseInt(option.getAttribute('data-duree')) || 0;
                    totalPrix += prix;
                    totalDuree += duree;
                }
            }
            
            prixInput.value = totalPrix > 0 ? totalPrix : '';
            dureeInput.value = totalDuree > 0 ? totalDuree : '';
        });
    });
</script>
@endpush
@endsection
