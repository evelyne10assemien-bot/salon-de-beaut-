@extends('layouts.sidebar')

@section('content')

<div class="min-h-screen flex items-center justify-center p-6" style="background: linear-gradient(135deg, #667eea 0%, #764ba2 100%); margin-left: 280px;">
    
    <!-- Container principal parfaitement centré -->
    <div class="w-full max-w-4xl mx-auto">
        
        <!-- Header -->
        <div class="bg-white rounded-2xl shadow-2xl border border-gray-100 mb-8 p-8">
            <div class="flex justify-between items-center">
                <div>
                    <h1 class="text-4xl font-bold text-gray-900 font-elegant bg-gradient-to-r from-purple-600 to-pink-600 bg-clip-text text-transparent">
                        Nouveau Rendez-vous
                    </h1>
                    <p class="text-gray-600 mt-3 text-lg">Planifier un nouveau rendez-vous pour un client</p>
                </div>
                <div class="flex space-x-4">
                    <a href="{{ route('rendez-vous.index') }}" class="px-6 py-3 bg-gray-100 text-gray-700 rounded-xl hover:bg-gray-200 transition-all font-medium">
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
            <div class="bg-green-50 border border-green-200 p-6 mb-8 rounded-2xl shadow-lg">
                <div class="flex items-center">
                    <svg class="w-6 h-6 text-green-500 mr-4" fill="currentColor" viewBox="0 0 20 20">
                        <path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zm3.707-9.293a1 1 0 00-1.414-1.414L9 10.586 7.707 9.293a1 1 0 00-1.414 1.414l2 2a1 1 0 001.414 0l4-4z" clip-rule="evenodd"/>
                    </svg>
                    <p class="text-green-800 font-medium text-lg">{{ session('success') }}</p>
                </div>
            </div>
        @endif

        <!-- Formulaire principal -->
        <div class="bg-white bg-opacity-95 backdrop-blur-xl rounded-2xl shadow-2xl border border-gray-100 p-10">
            <form action="{{ route('rendez-vous.store') }}" method="POST" class="space-y-8">
                @csrf
                
                @if($errors->any())
                    <div class="bg-red-50 border border-red-200 p-6 rounded-2xl mb-8">
                        <div class="flex items-center mb-3">
                            <svg class="w-6 h-6 text-red-500 mr-3" fill="currentColor" viewBox="0 0 20 20">
                                <path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zM8.707 7.293a1 1 0 00-1.414 1.414L8.586 10l-1.293 1.293a1 1 0 101.414 1.414L10 11.414l1.293 1.293a1 1 0 001.414-1.414L11.414 10l1.293-1.293a1 1 0 00-1.414-1.414L10 8.586 8.707 7.293z" clip-rule="evenodd"/>
                            </svg>
                            <h3 class="text-red-800 font-semibold text-lg">Erreurs de validation</h3>
                        </div>
                        <div class="text-red-700">
                            <ul class="list-disc list-inside space-y-2">
                                @foreach($errors->all() as $error)
                                    <li>{{ $error }}</li>
                                @endforeach
                            </ul>
                        </div>
                    </div>
                @endif

                <!-- Première ligne: Client + Date/Heure -->
                <div class="grid grid-cols-1 md:grid-cols-2 gap-8">
                    <div class="space-y-3">
                        <label for="client_id" class="block text-lg font-semibold text-gray-800">
                            Client <span class="text-red-500">*</span>
                        </label>
                        <select id="client_id" name="client_id" required class="form-input-enhanced">
                            <option value="">Sélectionner un client</option>
                            @foreach($clients as $client)
                                <option value="{{ $client->id }}">{{ $client->nom_complet }}</option>
                            @endforeach
                        </select>
                        @error('client_id')
                            <p class="mt-2 text-sm text-red-600 font-medium">{{ $message }}</p>
                        @enderror
                    </div>

                    <div class="space-y-3">
                        <label for="date_heure" class="block text-lg font-semibold text-gray-800">
                            Date et Heure <span class="text-red-500">*</span>
                        </label>
                        <input type="datetime-local" id="date_heure" name="date_heure" required class="form-input-enhanced">
                        @error('date_heure')
                            <p class="mt-2 text-sm text-red-600 font-medium">{{ $message }}</p>
                        @enderror
                    </div>
                </div>

                <!-- Deuxième ligne: Service + Employé -->
                <div class="grid grid-cols-1 md:grid-cols-2 gap-8">
                    <div class="space-y-3">
                        <label for="service_id" class="block text-lg font-semibold text-gray-800">
                            Service <span class="text-red-500">*</span>
                        </label>
                        <select id="service_id" name="service_id" required class="form-input-enhanced">
                            <option value="">Sélectionner un service</option>
                            @foreach($services as $service)
                                <option value="{{ $service->id }}" 
                                        data-prix="{{ $service->prix }}" 
                                        data-duree="{{ $service->duree_minutes }}">
                                    {{ $service->nom }} - {{ $service->duree_complete }} - {{ number_format($service->prix, 0, ',', ' ') }} FCFA
                                </option>
                            @endforeach
                        </select>
                        @error('service_id')
                            <p class="mt-2 text-sm text-red-600 font-medium">{{ $message }}</p>
                        @enderror
                    </div>

                    <div class="space-y-3">
                        <label for="employee_id" class="block text-lg font-semibold text-gray-800">
                            Employé <span class="text-red-500">*</span>
                        </label>
                        <select id="employee_id" name="employee_id" required class="form-input-enhanced">
                            <option value="">Sélectionner un employé</option>
                            @foreach($employees as $employee)
                                <option value="{{ $employee->id }}">
                                    {{ $employee->nom }} {{ $employee->prenom }}
                                </option>
                            @endforeach
                        </select>
                        @error('employee_id')
                            <p class="mt-2 text-sm text-red-600 font-medium">{{ $message }}</p>
                        @enderror
                    </div>
                </div>

                <!-- Troisième ligne: Durée + Prix -->
                <div class="grid grid-cols-1 md:grid-cols-2 gap-8">
                    <div class="space-y-3">
                        <label for="duree_minutes" class="block text-lg font-semibold text-gray-800">
                            Durée (minutes) <span class="text-red-500">*</span>
                            <span class="text-sm text-gray-500 ml-2 font-normal">(Auto-calculée)</span>
                        </label>
                        <input type="number" id="duree_minutes" name="duree_minutes" required min="15" max="480" readonly
                               placeholder="Sélectionnez un service"
                               class="form-input-enhanced bg-gray-50 cursor-not-allowed">
                        @error('duree_minutes')
                            <p class="mt-2 text-sm text-red-600 font-medium">{{ $message }}</p>
                        @enderror
                    </div>

                    <div class="space-y-3">
                        <label for="prix" class="block text-lg font-semibold text-gray-800">
                            Prix (FCFA) <span class="text-red-500">*</span>
                            <span class="text-sm text-gray-500 ml-2 font-normal">(Auto-calculé)</span>
                        </label>
                        <input type="number" id="prix" name="prix" step="0.01" min="0" readonly
                               placeholder="Sélectionnez un service"
                               class="form-input-enhanced bg-gray-50 cursor-not-allowed">
                        @error('prix')
                            <p class="mt-2 text-sm text-red-600 font-medium">{{ $message }}</p>
                        @enderror
                    </div>
                </div>

                <!-- Notes -->
                <div class="space-y-3">
                    <label for="notes" class="block text-lg font-semibold text-gray-800">
                        Notes
                    </label>
                    <textarea id="notes" name="notes" rows="4"
                              placeholder="Notes supplémentaires pour le rendez-vous..."
                              class="form-input-enhanced resize-none"></textarea>
                    @error('notes')
                        <p class="mt-2 text-sm text-red-600 font-medium">{{ $message }}</p>
                    @enderror
                </div>

                <!-- Boutons d'action -->
                <div class="flex justify-end space-x-6 pt-8 border-t-2 border-gray-200">
                    <a href="{{ route('rendez-vous.index') }}" class="btn-secondary-enhanced">
                        Annuler
                    </a>
                    <button type="submit" class="btn-primary-enhanced">
                        <svg class="w-6 h-6 inline mr-3" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"/>
                        </svg>
                        Enregistrer le rendez-vous
                    </button>
                </div>
            </form>
        </div>
    </div>
</div>

<!-- JavaScript pour auto-calcul -->
<script>
document.addEventListener('DOMContentLoaded', function() {
    const serviceSelect = document.getElementById('service_id');
    const prixInput = document.getElementById('prix');
    const dureeInput = document.getElementById('duree_minutes');
    
    // Définir la date/heure par défaut
    const dateInput = document.getElementById('date_heure');
    const now = new Date();
    const offset = now.getTimezoneOffset() * 60000;
    const localISOTime = new Date(now - offset).toISOString().slice(0, 16);
    dateInput.min = localISOTime;
    
    const nextHour = new Date(now.getTime() + 60 * 60 * 1000);
    const defaultTime = new Date(nextHour - offset).toISOString().slice(0, 16);
    dateInput.value = defaultTime;
    
    // Auto-calcul du prix et durée
    serviceSelect.addEventListener('change', function() {
        const selectedOption = this.options[this.selectedIndex];
        const prix = parseFloat(selectedOption.getAttribute('data-prix')) || 0;
        const duree = parseInt(selectedOption.getAttribute('data-duree')) || 0;
        
        prixInput.value = prix > 0 ? prix : '';
        dureeInput.value = duree > 0 ? duree : '';
    });
});
</script>

@endsection

