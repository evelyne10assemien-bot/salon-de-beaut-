@extends('layouts.sidebar')

@section('content')
<div class="min-h-screen bg-gray-50">
    <div class="p-4 ml-70">
        <!-- Header -->
        <div class="bg-white rounded-lg shadow-sm p-6 mb-6">
            <div class="flex justify-between items-center">
                <div>
                    <h1 class="text-2xl font-bold text-gray-900">Équipes</h1>
                    <p class="text-gray-600 mt-2">{{ $employees->total() }} employé(s) enregistré(s)</p>
                </div>
                <div class="flex space-x-3">
                    <a href="{{ route('employees.create') }}" class="px-4 py-2 bg-green-600 text-white rounded-lg hover:bg-green-700 transition-colors">
                        <svg class="w-5 h-5 inline mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"/>
                        </svg>
                        Nouveau Employé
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
                    <input type="text" id="searchInput" placeholder="Rechercher un employé..." 
                           class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-purple-500 focus:border-transparent">
                </div>
                
                <!-- Filtre par Poste -->
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-2">Poste</label>
                    <select id="posteFilter" class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-purple-500 focus:border-transparent">
                        <option value="">Tous les postes</option>
                        <option value="coiffeur">Coiffeur</option>
                        <option value="esthéticienne">Esthéticienne</option>
                        <option value="manucure">Manucure</option>
                        <option value="maquilleur">Maquilleur</option>
                        <option value="réceptionniste">Réceptionniste</option>
                    </select>
                </div>
                
                <!-- Filtre par Disponibilité -->
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-2">Disponibilité</label>
                    <select id="dispoFilter" class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-purple-500 focus:border-transparent">
                        <option value="">Tous</option>
                        <option value="1">Disponibles</option>
                        <option value="0">Non disponibles</option>
                    </select>
                </div>
                
                <!-- Filtre par Performance -->
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-2">Performance</label>
                    <select id="performanceFilter" class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-purple-500 focus:border-transparent">
                        <option value="">Toutes les performances</option>
                        <option value="0-50">0-50%</option>
                        <option value="51-80">51-80%</option>
                        <option value="81-100">81-100%</option>
                    </select>
                </div>
            </div>
            
            <div class="mt-4 flex justify-end">
                <button onclick="resetFilters()" class="px-4 py-2 bg-gray-600 text-white rounded-lg hover:bg-gray-700 transition-colors">
                    Réinitialiser les filtres
                </button>
            </div>
        </div>

        <!-- Employees Table -->
        <div class="bg-white rounded-lg shadow-sm overflow-hidden">
            <div class="overflow-x-auto">
                <table class="min-w-full divide-y divide-gray-200">
                    <thead class="bg-gray-50">
                        <tr>
                            <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Profil</th>
                            <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Nom & Prénom</th>
                            <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Spécialité</th>
                            <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Disponibilité</th>
                            <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Performance</th>
                            <th class="px-6 py-3 text-right text-xs font-medium text-gray-500 uppercase tracking-wider">Actions</th>
                        </tr>
                    </thead>
                    <tbody class="bg-white divide-y divide-gray-200" id="employeesTableBody">
                        @forelse($employees as $employee)
                        <tr class="hover:bg-gray-50" data-poste="{{ $employee->poste }}" data-dispo="{{ $employee->disponible_jour ? '1' : '0' }}" data-performance="{{ $employee->performance_mois ?? 0 }}" data-search="{{ strtolower($employee->nom_complet . ' ' . ($employee->email ?? '')) }}">
                            <td class="px-6 py-4 whitespace-nowrap">
                                <div class="w-10 h-10 bg-gray-300 rounded-full flex items-center justify-center">
                                    <span class="text-gray-600 font-medium text-sm">{{ substr($employee->nom, 0, 1) }}{{ substr($employee->prenom, 0, 1) }}</span>
                                </div>
                            </td>
                            <td class="px-6 py-4 whitespace-nowrap">
                                <div class="text-sm font-medium text-gray-900">{{ $employee->nom_complet }}</div>
                                <div class="text-sm text-gray-500">{{ $employee->email ?? 'N/A' }}</div>
                            </td>
                            <td class="px-6 py-4 whitespace-nowrap">
                                <div class="text-sm text-gray-900">{{ $employee->poste }}</div>
                            </td>
                            <td class="px-6 py-4 whitespace-nowrap">
                                @if($employee->disponible_jour)
                                    <span class="px-2 inline-flex text-xs leading-5 font-semibold rounded-full bg-green-100 text-green-800">
                                        Disponible
                                    </span>
                                @else
                                    <span class="px-2 inline-flex text-xs leading-5 font-semibold rounded-full bg-red-100 text-red-800">
                                        Non disponible
                                    </span>
                                @endif
                            </td>
                            <td class="px-6 py-4 whitespace-nowrap">
                                <div class="flex items-center">
                                    <div class="text-sm text-gray-900">{{ $employee->performance_mois ?? 0 }}%</div>
                                    <div class="ml-2 w-16 bg-gray-200 rounded-full h-2">
                                        <div class="bg-blue-600 h-2 rounded-full" style="width: {{ $employee->performance_mois ?? 0 }}%"></div>
                                    </div>
                                </div>
                            </td>
                            <td class="px-6 py-4 whitespace-nowrap text-right text-sm font-medium">
                                <div class="flex justify-end space-x-2">
                                    <a href="{{ route('employees.show', $employee) }}" class="text-blue-600 hover:text-blue-900 p-2 rounded-lg hover:bg-blue-50" title="Voir les détails">
                                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"/>
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z"/>
                                        </svg>
                                    </a>
                                    <a href="{{ route('employees.edit', $employee) }}" class="text-green-600 hover:text-green-900 p-2 rounded-lg hover:bg-green-50" title="Modifier">
                                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z"/>
                                        </svg>
                                    </a>
                                    <form action="{{ route('employees.destroy', $employee) }}" method="POST" onsubmit="return confirm('Êtes-vous sûr de vouloir supprimer cet employé ?')">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="text-red-600 hover:text-red-900 p-2 rounded-lg hover:bg-red-50" title="Supprimer">
                                            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"/>
                                            </svg>
                                        </button>
                                    </form>
                                </div>
                            </td>
                        </tr>
                        @empty
                        <tr>
                            <td colspan="6" class="px-6 py-12 text-center">
                                <div class="text-gray-400">
                                    <svg class="mx-auto h-12 w-12 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 20h5v-2a3 3 0 00-5.356-1.857M17 20H7m10 0v-2c0-.656-.126-1.283-.356-1.857M7 20H2v-2a3 3 0 015.356-1.857M7 20v-2c0-.656.126-1.283.356-1.857m0 0a5.002 5.002 0 019.288 0M15 7a3 3 0 11-6 0 3 3 0 016 0zm6 3a2 2 0 11-4 0 2 2 0 014 0zM7 10a2 2 0 11-4 0 2 2 0 014 0z"/>
                                    </svg>
                                    <h3 class="mt-2 text-sm font-medium text-gray-900">Aucun employé trouvé</h3>
                                    <p class="mt-1 text-sm text-gray-500">Commencez par ajouter votre premier employé à l'équipe</p>
                                </div>
                            </td>
                        </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>

@push('scripts')
<script>
    // Fonctions de filtrage
    function filterEmployees() {
        const searchValue = document.getElementById('searchInput').value.toLowerCase();
        const posteValue = document.getElementById('posteFilter').value;
        const dispoValue = document.getElementById('dispoFilter').value;
        const performanceValue = document.getElementById('performanceFilter').value;
        
        const rows = document.querySelectorAll('#employeesTableBody tr');
        
        rows.forEach(row => {
            const matchesSearch = !searchValue || row.dataset.search.includes(searchValue);
            const matchesPoste = !posteValue || row.dataset.poste === posteValue;
            const matchesDispo = !dispoValue || row.dataset.dispo === dispoValue;
            
            let matchesPerformance = true;
            if (performanceValue) {
                const performance = parseInt(row.dataset.performance);
                switch(performanceValue) {
                    case '0-50':
                        matchesPerformance = performance >= 0 && performance <= 50;
                        break;
                    case '51-80':
                        matchesPerformance = performance >= 51 && performance <= 80;
                        break;
                    case '81-100':
                        matchesPerformance = performance >= 81 && performance <= 100;
                        break;
                }
            }
            
            row.style.display = matchesSearch && matchesPoste && matchesDispo && matchesPerformance ? '' : 'none';
        });
    }
    
    function resetFilters() {
        document.getElementById('searchInput').value = '';
        document.getElementById('posteFilter').value = '';
        document.getElementById('dispoFilter').value = '';
        document.getElementById('performanceFilter').value = '';
        filterEmployees();
    }
    
    // Écouteurs d'événements
    document.getElementById('searchInput').addEventListener('input', filterEmployees);
    document.getElementById('posteFilter').addEventListener('change', filterEmployees);
    document.getElementById('dispoFilter').addEventListener('change', filterEmployees);
    document.getElementById('performanceFilter').addEventListener('change', filterEmployees);
</script>
@endpush
@endsection
