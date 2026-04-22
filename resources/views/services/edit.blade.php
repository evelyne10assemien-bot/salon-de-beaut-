@extends('layouts.sidebar')

@section('content')
<div class="p-4">
    <div class="p-6">
        <!-- Header -->
        <div class="mb-8">
            <h1 class="text-3xl font-bold text-gray-900">Modifier le Service</h1>
            <p class="text-gray-600 mt-2">Mettre à jour les informations du service</p>
        </div>

        <!-- Formulaire -->
        <div class="bg-white rounded-lg shadow-sm p-6">
            <form action="{{ route('services.update', $service) }}" method="POST">
                @csrf
                @method('PUT')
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

                <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                    <!-- Nom du Service -->
                    <div class="col-span-2">
                        <label for="nom" class="block text-sm font-medium text-gray-700 mb-2">
                            Nom du Service <span class="text-red-500">*</span>
                        </label>
                        <input type="text" name="nom" id="nom" value="{{ old('nom', $service->nom) }}" required
                               class="w-full px-3 py-2 border border-gray-300 rounded-md focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-transparent">
                    </div>

                    <!-- Description -->
                    <div class="col-span-2">
                        <label for="description" class="block text-sm font-medium text-gray-700 mb-2">
                            Description
                        </label>
                        <textarea name="description" id="description" rows="3" 
                                  class="w-full px-3 py-2 border border-gray-300 rounded-md focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-transparent">{{ old('description', $service->description) }}</textarea>
                    </div>

                    <!-- Catégorie -->
                    <div>
                        <label for="categorie" class="block text-sm font-medium text-gray-700 mb-2">
                            Catégorie <span class="text-red-500">*</span>
                        </label>
                        <select name="categorie" id="categorie" required
                                class="w-full px-3 py-2 border border-gray-300 rounded-md focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-transparent">
                            <option value="">Sélectionner une catégorie</option>
                            <option value="coiffure" {{ old('categorie', $service->categorie) == 'coiffure' ? 'selected' : '' }}>Coiffure</option>
                            <option value="soins" {{ old('categorie', $service->categorie) == 'soins' ? 'selected' : '' }}>Soins du visage</option>
                            <option value="manucure" {{ old('categorie', $service->categorie) == 'manucure' ? 'selected' : '' }}>Manucure/Pédicure</option>
                            <option value="maquillage" {{ old('categorie', $service->categorie) == 'maquillage' ? 'selected' : '' }}>Maquillage</option>
                            <option value="epilation" {{ old('categorie', $service->categorie) == 'epilation' ? 'selected' : '' }}>Épilation</option>
                        </select>
                    </div>

                    <!-- Durée -->
                    <div class="col-span-2">
                        <label for="duree" class="block text-sm font-medium text-gray-700 mb-2">
                            Durée <span class="text-red-500">*</span>
                        </label>
                        <input type="text" name="duree" id="duree" placeholder="Ex: 1h 30min, 45min, 2h" value="{{ old('duree', $service->duree_complete) }}" required
                               class="w-full px-3 py-2 border border-gray-300 rounded-md focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-transparent">
                        <span class="text-xs text-gray-500">Format: 1h 30min, 45min, 2h</span>
                    </div>

                    <!-- Prix -->
                    <div>
                        <label for="prix" class="block text-sm font-medium text-gray-700 mb-2">
                            Prix (FCFA) <span class="text-red-500">*</span>
                        </label>
                        <input type="number" name="prix" id="prix" min="0" step="0.01" value="{{ old('prix', $service->prix) }}" required
                               class="w-full px-3 py-2 border border-gray-300 rounded-md focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-transparent">
                    </div>

                    <!-- Statut -->
                    <div>
                        <label class="flex items-center">
                            <input type="checkbox" name="actif" value="1" {{ old('actif', $service->actif) ? 'checked' : '' }}
                                   class="w-4 h-4 text-blue-600 border-gray-300 rounded focus:ring-blue-500">
                            <span class="ml-2 text-sm text-gray-700">Service actif</span>
                        </label>
                    </div>
                </div>

                <!-- Boutons -->
                <div class="flex justify-end space-x-3 mt-8">
                    <a href="{{ route('services.index') }}" 
                       class="px-4 py-2 border border-gray-300 rounded-md text-gray-700 hover:bg-gray-50">
                        Annuler
                    </a>
                    <button type="submit" 
                            class="px-4 py-2 bg-blue-600 text-white rounded-md hover:bg-blue-700">
                        Mettre à jour le Service
                    </button>
                </div>
            </form>
        </div>
    </div>
</div>
@endsection
