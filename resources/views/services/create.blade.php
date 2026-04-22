@extends('layouts.sidebar')

@section('content')
<div class="min-h-screen" style="background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);">
    <div class="p-4">
        <!-- Header -->
        <div class="bg-white rounded-xl shadow-sm border border-gray-200 mb-6 p-6">
            <div class="flex justify-between items-center">
                <div>
                    <h1 class="text-3xl font-bold text-gray-900 font-elegant">Nouveau Service</h1>
                    <p class="text-gray-600 mt-2">Ajouter un nouveau service pour votre salon</p>
                </div>
                <div class="flex space-x-3">
                    <a href="{{ route('services.index') }}" class="btn-secondary">
                        <svg class="w-5 h-5 inline mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 19l-7-7m0 0l7-7m-7 7h18"/>
                        </svg>
                        Retour
                    </a>
                </div>
            </div>
        </div>

        <!-- Formulaire -->
        <div class="glass-card p-8">
            <form action="{{ route('services.store') }}" method="POST">
                @csrf
                @if($errors->any())
                    <div class="mb-4 p-4 bg-red-50 border border-red-200 rounded-md">
                        <div class="text-red-800">
                            <ul class="list-disc list-inside">
                                @foreach($errors->all() as $error)
                                    <li>{{ $error }}</li>
                                @endforeach
                            </ul>
                        </div>
                    </div>
                @endif

                <div class="grid grid-cols-1 md:grid-cols-2 gap-8">
                    <!-- Nom du Service -->
                    <div class="col-span-2">
                        <label for="nom" class="block text-sm font-medium text-gray-700 mb-2">
                            Nom du Service <span class="text-red-500">*</span>
                        </label>
                        <input type="text" name="nom" id="nom" value="{{ old('nom') }}" required
                               class="form-input">
                    </div>

                    <!-- Description -->
                    <div class="col-span-2">
                        <label for="description" class="block text-sm font-medium text-gray-700 mb-2">
                            Description
                        </label>
                        <textarea name="description" id="description" rows="4" 
                                  class="form-input">{{ old('description') }}</textarea>
                    </div>

                    <!-- Catégorie -->
                    <div>
                        <label for="categorie" class="block text-sm font-medium text-gray-700 mb-2">
                            Catégorie <span class="text-red-500">*</span>
                        </label>
                        <select name="categorie" id="categorie" required
                                class="form-input">
                            <option value="">Sélectionner une catégorie</option>
                            <option value="coiffure" {{ old('categorie') == 'coiffure' ? 'selected' : '' }}>Coiffure</option>
                            <option value="soins" {{ old('categorie') == 'soins' ? 'selected' : '' }}>Soins du visage</option>
                            <option value="manucure" {{ old('categorie') == 'manucure' ? 'selected' : '' }}>Manucure/Pédicure</option>
                            <option value="maquillage" {{ old('categorie') == 'maquillage' ? 'selected' : '' }}>Maquillage</option>
                            <option value="epilation" {{ old('categorie') == 'epilation' ? 'selected' : '' }}>Épilation</option>
                        </select>
                    </div>

                    <!-- Durée -->
                    <div class="col-span-2">
                        <label for="duree" class="block text-sm font-medium text-gray-700 mb-2">
                            Durée <span class="text-red-500">*</span>
                        </label>
                        <input type="text" name="duree" id="duree" placeholder="Ex: 1h 30min, 45min, 2h" required
                               class="form-input">
                        <span class="text-xs text-gray-500 mt-1 block">Format: 1h 30min, 45min, 2h</span>
                    </div>

                    <!-- Prix -->
                    <div>
                        <label for="prix" class="block text-sm font-medium text-gray-700 mb-2">
                            Prix (FCFA) <span class="text-red-500">*</span>
                        </label>
                        <input type="number" name="prix" id="prix" min="0" step="0.01" value="{{ old('prix') }}" required
                               class="form-input">
                    </div>

                    <!-- Statut -->
                    <div>
                        <label class="flex items-center">
                            <input type="checkbox" name="actif" value="1" {{ old('actif') ? 'checked' : '' }}
                                   class="w-4 h-4 text-blue-600 border-gray-300 rounded focus:ring-blue-500">
                            <span class="ml-2 text-sm text-gray-700">Service actif</span>
                        </label>
                    </div>
                </div>

                <!-- Boutons -->
                <div class="flex justify-end space-x-4 mt-8 pt-6 border-t border-gray-200">
                    <a href="{{ route('services.index') }}" class="btn-secondary">
                        Annuler
                    </a>
                    <button type="submit" class="btn-primary">
                        <svg class="w-5 h-5 inline mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"/>
                        </svg>
                        Enregistrer le Service
                    </button>
                </div>
            </form>
        </div>
    </div>
</div>
@endsection
