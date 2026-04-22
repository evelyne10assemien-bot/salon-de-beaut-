@extends('layouts.sidebar')

@section('content')
<div class="min-h-screen bg-gray-50">
    <div class="p-4 ml-70">
        <!-- Header -->
        <div class="bg-white rounded-lg shadow-sm p-6 mb-6">
            <div class="flex justify-between items-center">
                <div>
                    <h1 class="text-2xl font-bold text-gray-900">Services</h1>
                    <p class="text-gray-600 mt-2">{{ $services->total() }} services enregistré(s)</p>
                </div>
                <div class="flex space-x-3">
                    <a href="{{ route('services.create') }}" class="px-4 py-2 bg-green-600 text-white rounded-lg hover:bg-green-700 transition-colors">
                        <svg class="w-5 h-5 inline mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"/>
                        </svg>
                        Nouveau Service
                    </a>
                </div>
            </div>
        </div>

        <!-- Filtres et Recherche -->
        <div class="bg-white rounded-lg shadow-sm p-6 mb-6">
            <div class="grid grid-cols-1 md:grid-cols-4 gap-4">
                <!-- Recherche -->
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-2">Recherche</label>
                    <input type="text" id="searchInput" placeholder="Rechercher un service..." 
                           class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-purple-500 focus:border-transparent">
                </div>
                
                <!-- Filtre par Catégorie -->
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-2">Catégorie</label>
                    <select id="categoryFilter" class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-purple-500 focus:border-transparent">
                        <option value="">Toutes les catégories</option>
                        <option value="coiffure">Coiffure</option>
                        <option value="soins">Soins du visage</option>
                        <option value="manucure">Manucure/Pédicure</option>
                        <option value="maquillage">Maquillage</option>
                        <option value="epilation">Épilation</option>
                    </select>
                </div>
                
                <!-- Filtre par Prix -->
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-2">Prix</label>
                    <select id="priceFilter" class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-purple-500 focus:border-transparent">
                        <option value="">Tous les prix</option>
                        <option value="0-5000">Moins de 5 000 FCFA</option>
                        <option value="5000-10000">5 000 - 10 000 FCFA</option>
                        <option value="10000-20000">10 000 - 20 000 FCFA</option>
                        <option value="20000+">Plus de 20 000 FCFA</option>
                    </select>
                </div>
                
                <!-- Filtre par Statut -->
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-2">Statut</label>
                    <select id="statusFilter" class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-purple-500 focus:border-transparent">
                        <option value="">Tous les statuts</option>
                        <option value="1">Actifs</option>
                        <option value="0">Inactifs</option>
                    </select>
                </div>
            </div>
            
            <div class="mt-4 flex justify-end">
                <button onclick="resetFilters()" class="px-4 py-2 bg-gray-600 text-white rounded-lg hover:bg-gray-700 transition-colors">
                    Réinitialiser les filtres
                </button>
            </div>
        </div>

        <!-- Services Table -->
        <div class="bg-white rounded-lg shadow-sm overflow-hidden">
            <div class="overflow-x-auto">
                <table class="min-w-full divide-y divide-gray-200">
                    <thead class="bg-gray-50">
                        <tr>
                            <th class="px-3 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider" style="width: 200px;">Nom du Service</th>
                            <th class="px-3 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider" style="width: 120px;">Catégorie</th>
                            <th class="px-3 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider" style="width: 80px;">Durée</th>
                            <th class="px-3 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider" style="width: 100px;">Prix</th>
                            <th class="px-3 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider" style="width: 80px;">Statut</th>
                            <th class="px-3 py-3 text-right text-xs font-medium text-gray-500 uppercase tracking-wider" style="width: 100px;">Actions</th>
                        </tr>
                    </thead>
                    <tbody class="bg-white divide-y divide-gray-200" id="servicesTableBody">
                        @forelse($services as $service)
                        <tr class="hover:bg-gray-50" data-category="{{ $service->categorie }}" data-price="{{ $service->prix }}" data-status="{{ $service->actif ? '1' : '0' }}" data-search="{{ strtolower($service->nom . ' ' . ($service->description ?? '')) }}">
                            <td class="px-3 py-3 whitespace-nowrap">
                                <div class="text-sm font-medium text-gray-900 truncate max-w-[180px]">{{ $service->nom }}</div>
                                @if($service->description)
                                    <div class="text-xs text-gray-500 truncate max-w-[180px]">{{ $service->description }}</div>
                                @endif
                            </td>
                            <td class="px-3 py-3 whitespace-nowrap">
                                <span class="px-2 inline-flex text-xs leading-4 font-semibold rounded-full bg-blue-100 text-blue-800">
                                    {{ $service->categorie }}
                                </span>
                            </td>
                            <td class="px-3 py-3 whitespace-nowrap text-sm text-gray-500">
                                {{ $service->duree_complete }}
                            </td>
                            <td class="px-3 py-3 whitespace-nowrap text-sm text-gray-900">
                                {{ number_format($service->prix, 0, ',', ' ') }} FCFA
                            </td>
                            <td class="px-3 py-3 whitespace-nowrap">
                                @if($service->actif)
                                    <span class="px-1.5 inline-flex text-xs leading-4 font-semibold rounded-full bg-green-100 text-green-800">
                                        Actif
                                    </span>
                                @else
                                    <span class="px-1.5 inline-flex text-xs leading-4 font-semibold rounded-full bg-gray-100 text-gray-800">
                                        Inactif
                                    </span>
                                @endif
                            </td>
                            <td class="px-3 py-3 whitespace-nowrap text-right text-sm font-medium">
                                <div class="flex justify-end space-x-1">
                                    <a href="{{ route('services.show', $service) }}" class="text-blue-600 hover:text-blue-900 p-1 rounded hover:bg-blue-50" title="Voir les détails">
                                        <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"/>
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z"/>
                                        </svg>
                                    </a>
                                    <a href="{{ route('services.edit', $service) }}" class="text-green-600 hover:text-green-900 p-1 rounded hover:bg-green-50" title="Modifier">
                                        <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z"/>
                                        </svg>
                                    </a>
                                    <form action="{{ route('services.destroy', $service) }}" method="POST" class="inline" onsubmit="return confirm('Voulez-vous vraiment supprimer ce service ?')">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="text-red-600 hover:text-red-900 p-1 rounded hover:bg-red-50" title="Supprimer">
                                            <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"/>
                                            </svg>
                                        </button>
                                    </form>
                                </div>
                            </td>
                        </tr>
                        @empty
                        <tr>
                            <td colspan="6" class="px-3 py-12 text-center">
                                <div class="text-gray-400">
                                    <svg class="mx-auto h-12 w-12 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z"/>
                                    </svg>
                                    <h3 class="mt-2 text-sm font-medium text-gray-900">Aucun service trouvé</h3>
                                    <p class="mt-1 text-sm text-gray-500">Commencez par créer un nouveau service.</p>
                                </div>
                            </td>
                        </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
            
            <!-- Pagination -->
            @if($services->hasPages())
                <div class="bg-white px-4 py-3 flex items-center justify-between border-t border-gray-200 sm:px-6">
                    <div class="flex-1 flex justify-between sm:hidden">
                        {{ $services->links() }}
                    </div>
                    <div class="hidden sm:flex-1 sm:flex sm:items-center sm:justify-between">
                        <div>
                            <p class="text-sm text-gray-700">
                                Affichage de <span class="font-medium">{{ $services->firstItem() }}</span> à 
                                <span class="font-medium">{{ $services->lastItem() }}</span> sur 
                                <span class="font-medium">{{ $services->total() }}</span> résultats
                            </p>
                        </div>
                        <div>
                            {{ $services->links() }}
                        </div>
                    </div>
                </div>
            @endif
        </div>
    </div>
</div>

@push('scripts')
<script>
    // Fonctions de filtrage
    function filterServices() {
        const searchValue = document.getElementById('searchInput').value.toLowerCase();
        const categoryValue = document.getElementById('categoryFilter').value;
        const priceValue = document.getElementById('priceFilter').value;
        const statusValue = document.getElementById('statusFilter').value;
        
        const rows = document.querySelectorAll('#servicesTableBody tr');
        
        rows.forEach(row => {
            const matchesSearch = !searchValue || row.dataset.search.includes(searchValue);
            const matchesCategory = !categoryValue || row.dataset.category === categoryValue;
            const matchesStatus = !statusValue || row.dataset.status === statusValue;
            
            let matchesPrice = true;
            if (priceValue) {
                const price = parseInt(row.dataset.price);
                switch(priceValue) {
                    case '0-5000':
                        matchesPrice = price < 5000;
                        break;
                    case '5000-10000':
                        matchesPrice = price >= 5000 && price <= 10000;
                        break;
                    case '10000-20000':
                        matchesPrice = price >= 10000 && price <= 20000;
                        break;
                    case '20000+':
                        matchesPrice = price > 20000;
                        break;
                }
            }
            
            row.style.display = matchesSearch && matchesCategory && matchesPrice && matchesStatus ? '' : 'none';
        });
    }
    
    function resetFilters() {
        document.getElementById('searchInput').value = '';
        document.getElementById('categoryFilter').value = '';
        document.getElementById('priceFilter').value = '';
        document.getElementById('statusFilter').value = '';
        filterServices();
    }
    
    // Écouteurs d'événements
    document.getElementById('searchInput').addEventListener('input', filterServices);
    document.getElementById('categoryFilter').addEventListener('change', filterServices);
    document.getElementById('priceFilter').addEventListener('change', filterServices);
    document.getElementById('statusFilter').addEventListener('change', filterServices);
</script>
@endpush
@endsection
