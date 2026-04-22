@extends('layouts.sidebar')

@section('title', 'Revenus - Salon de Beauté')

@section('content')
<div class="min-h-screen bg-gray-50">
    <div class="p-4 ml-70">
        <!-- Header -->
        <div class="bg-white rounded-lg shadow-sm p-6 mb-6">
            <div class="flex justify-between items-center">
                <div>
                    <h1 class="text-2xl font-bold text-gray-900">Revenus</h1>
                    <p class="text-gray-600 mt-2">Analyse des revenus et performances</p>
                </div>
                <div class="flex space-x-3">
                    <!-- Filtres de période -->
                    <form method="GET" class="inline-flex">
                        <input type="hidden" name="periode" value="1mois">
                        <button type="submit" class="px-4 py-2 {{ $periode === '1mois' ? 'bg-purple-600 text-white' : 'bg-gray-200 text-gray-700' }} rounded-lg hover:bg-opacity-90 transition-colors">
                            1 mois
                        </button>
                    </form>
                    <form method="GET" class="inline-flex">
                        <input type="hidden" name="periode" value="3mois">
                        <button type="submit" class="px-4 py-2 {{ $periode === '3mois' ? 'bg-purple-600 text-white' : 'bg-gray-200 text-gray-700' }} rounded-lg hover:bg-opacity-90 transition-colors">
                            3 mois
                        </button>
                    </form>
                    <form method="GET" class="inline-flex">
                        <input type="hidden" name="periode" value="6mois">
                        <button type="submit" class="px-4 py-2 {{ $periode === '6mois' ? 'bg-purple-600 text-white' : 'bg-gray-200 text-gray-700' }} rounded-lg hover:bg-opacity-90 transition-colors">
                            6 mois
                        </button>
                    </form>
                    <form method="GET" class="inline-flex">
                        <input type="hidden" name="periode" value="12mois">
                        <button type="submit" class="px-4 py-2 {{ $periode === '12mois' ? 'bg-purple-600 text-white' : 'bg-gray-200 text-gray-700' }} rounded-lg hover:bg-opacity-90 transition-colors">
                            12 mois
                        </button>
                    </form>
                </div>
            </div>
        </div>

        <!-- Statistiques principales -->
        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-4 mb-6">
            <div class="bg-white p-4 rounded-lg shadow-md flex items-center justify-between">
                <div>
                    <p class="text-sm text-gray-500">CA Total</p>
                    <p class="text-2xl font-bold text-purple-600">{{ number_format($totalCA, 0, ',', ' ') }} FCFA</p>
                    @if(isset($tendances['ca_tendance']))
                        <p class="text-xs text-gray-400 mt-1">
                            @if($tendances['ca_tendance'] > 0)
                                <i class="fas fa-arrow-up text-green-500"></i> +{{ number_format($tendances['ca_tendance'], 1) }}%
                            @elseif($tendances['ca_tendance'] < 0)
                                <i class="fas fa-arrow-down text-red-500"></i> {{ number_format($tendances['ca_tendance'], 1) }}%
                            @else
                                <i class="fas fa-minus text-gray-400"></i> 0%
                            @endif
                        </p>
                    @endif
                </div>
                <i class="fas fa-chart-line text-purple-400 text-3xl"></i>
            </div>

            <div class="bg-white p-4 rounded-lg shadow-md flex items-center justify-between">
                <div>
                    <p class="text-sm text-gray-500">CA Mois</p>
                    <p class="text-2xl font-bold text-green-600">{{ number_format($caMoisEnCours, 0, ',', ' ') }} FCFA</p>
                    <p class="text-xs text-gray-400 mt-1">Ce mois</p>
                </div>
                <i class="fas fa-calendar-alt text-green-400 text-3xl"></i>
            </div>

            <div class="bg-white p-4 rounded-lg shadow-md flex items-center justify-between">
                <div>
                    <p class="text-sm text-gray-500">Panier Moyen</p>
                    <p class="text-2xl font-bold text-blue-600">{{ number_format($panierMoyen, 0, ',', ' ') }} FCFA</p>
                    <p class="text-xs text-gray-400 mt-1">Par RDV</p>
                </div>
                <i class="fas fa-shopping-cart text-blue-400 text-3xl"></i>
            </div>

            <div class="bg-white p-4 rounded-lg shadow-md flex items-center justify-between">
                <div>
                    <p class="text-sm text-gray-500">Total RDV</p>
                    <p class="text-2xl font-bold text-orange-600">{{ $totalRdv }}</p>
                    <p class="text-xs text-gray-400 mt-1">Terminés</p>
                    @if(isset($tendances['rdv_tendance']))
                        <p class="text-xs text-gray-400 mt-1">
                            @if($tendances['rdv_tendance'] > 0)
                                <i class="fas fa-arrow-up text-green-500"></i> +{{ number_format($tendances['rdv_tendance'], 1) }}%
                            @elseif($tendances['rdv_tendance'] < 0)
                                <i class="fas fa-arrow-down text-red-500"></i> {{ number_format($tendances['rdv_tendance'], 1) }}%
                            @else
                                <i class="fas fa-minus text-gray-400"></i> 0%
                            @endif
                        </p>
                    @endif
                </div>
                <i class="fas fa-check-circle text-orange-400 text-3xl"></i>
            </div>
        </div>

        <!-- Graphiques -->
        <div class="grid grid-cols-1 lg:grid-cols-2 gap-6 mb-6">
            <!-- Graphique CA Mensuel -->
            <div class="bg-white rounded-lg shadow-sm p-6">
                <h3 class="text-lg font-semibold text-gray-900 mb-4">Chiffre d'Affaires Mensuel</h3>
                <div class="h-64">
                    <canvas id="caChart"></canvas>
                </div>
            </div>

            <!-- Graphique Services Plus Demandés -->
            <div class="bg-white rounded-lg shadow-sm p-6">
                <h3 class="text-lg font-semibold text-gray-900 mb-4">Services les Plus Demandés</h3>
                <div class="h-64">
                    <canvas id="servicesChart"></canvas>
                </div>
            </div>
        </div>

        <!-- Liste des revenus par service -->
        <div class="bg-white rounded-lg shadow-sm overflow-hidden">
            <div class="p-6 border-b border-gray-200">
                <div class="flex justify-between items-center">
                    <div>
                        <h3 class="text-lg font-semibold text-gray-900">Revenus par Service</h3>
                        <p class="text-sm text-gray-600 mt-1">
                            Total des revenus pour chaque service effectué
                        </p>
                    </div>
                    <div class="text-sm text-gray-500">
                        <span class="font-medium">Période:</span> 
                        @switch($periode)
                            @case('1mois')
                                Dernier mois
                                @break
                            @case('3mois')
                                3 derniers mois
                                @break
                            @case('6mois')
                                6 derniers mois
                                @break
                            @default
                                12 derniers mois
                        @endswitch
                    </div>
                </div>
            </div>
        
            <div class="overflow-x-auto">
                <table class="min-w-full divide-y divide-gray-200">
                    <thead class="bg-gray-50">
                        <tr>
                            <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Service</th>
                            <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Total Revenu</th>
                            <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Moyenne</th>
                            <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Nombre RDV</th>
                            <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Période</th>
                            <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Performance</th>
                        </tr>
                    </thead>
                    <tbody class="bg-white divide-y divide-gray-200">
                        @forelse($revenusParService as $index => $service)
                        <tr class="hover:bg-gray-50">
                            <td class="px-6 py-4 whitespace-nowrap">
                                <div class="text-sm font-medium text-gray-900">{{ $service['service'] }}</div>
                            </td>
                            <td class="px-6 py-4 whitespace-nowrap">
                                <div class="text-sm font-semibold text-purple-600">{{ number_format($service['total'], 0, ',', ' ') }} FCFA</div>
                            </td>
                            <td class="px-6 py-4 whitespace-nowrap">
                                <div class="text-sm text-gray-600">{{ number_format($service['moyen'], 0, ',', ' ') }} FCFA</div>
                            </td>
                            <td class="px-6 py-4 whitespace-nowrap">
                                <span class="px-2 py-1 inline-flex text-xs leading-5 font-semibold rounded-full bg-blue-100 text-blue-800">
                                    {{ $service['count'] }} RDV
                                </span>
                            </td>
                            <td class="px-6 py-4 whitespace-nowrap">
                                <div class="text-sm text-gray-500">
                                    @if($service['premiere_date'])
                                        {{ $service['premiere_date']->format('d/m/Y') }} - 
                                    @else
                                        N/A - 
                                    @endif
                                    @if($service['derniere_date'])
                                        {{ $service['derniere_date']->format('d/m/Y') }}
                                    @else
                                        N/A
                                    @endif
                                </div>
                            </td>
                            <td class="px-6 py-4 whitespace-nowrap">
                                @if($index === 0)
                                    <span class="px-2 py-1 inline-flex text-xs leading-5 font-semibold rounded-full bg-yellow-100 text-yellow-800">
                                        <i class="fas fa-trophy mr-1"></i> #1
                                    </span>
                                @elseif($index === 1)
                                    <span class="px-2 py-1 inline-flex text-xs leading-5 font-semibold rounded-full bg-gray-100 text-gray-800">
                                        <i class="fas fa-medal mr-1"></i> #2
                                    </span>
                                @elseif($index === 2)
                                    <span class="px-2 py-1 inline-flex text-xs leading-5 font-semibold rounded-full bg-orange-100 text-orange-800">
                                        <i class="fas fa-award mr-1"></i> #3
                                    </span>
                                @else
                                    <span class="px-2 py-1 inline-flex text-xs leading-5 font-semibold rounded-full bg-gray-50 text-gray-600">
                                        #{{ $index + 1 }}
                                    </span>
                                @endif
                            </td>
                        </tr>
                        @empty
                        <tr>
                            <td colspan="6" class="px-6 py-8 text-center">
                                <i class="fas fa-chart-bar text-gray-300 text-4xl mb-3"></i>
                                <p class="text-gray-500">Aucune donnée de revenu disponible pour cette période</p>
                            </td>
                        </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>
@endsection

@push('scripts')
<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
<script>
    // Graphique Chiffre d'Affaires Mensuel
    const caCtx = document.getElementById('caChart').getContext('2d');
    const caData = @json($caMensuel);
    
    new Chart(caCtx, {
        type: 'line',
        data: {
            labels: caData.map(item => item.mois_court),
            datasets: [{
                label: 'Chiffre d\'Affaires (FCFA)',
                data: caData.map(item => item.ca),
                borderColor: 'rgb(147, 51, 234)',
                backgroundColor: 'rgba(147, 51, 234, 0.1)',
                borderWidth: 3,
                fill: true,
                tension: 0.4
            }]
        },
        options: {
            responsive: true,
            maintainAspectRatio: false,
            plugins: {
                legend: {
                    display: false
                }
            },
            scales: {
                y: {
                    beginAtZero: true,
                    ticks: {
                        callback: function(value) {
                            return new Intl.NumberFormat('fr-FR').format(value) + ' FCFA';
                        }
                    }
                }
            }
        }
    });

    // Graphique Services les Plus Demandés
    const servicesCtx = document.getElementById('servicesChart').getContext('2d');
    const servicesData = @json($servicesPlusDemandes);
    
    new Chart(servicesCtx, {
        type: 'doughnut',
        data: {
            labels: servicesData.map(item => item.service),
            datasets: [{
                data: servicesData.map(item => item.count),
                backgroundColor: [
                    'rgba(147, 51, 234, 0.8)',
                    'rgba(59, 130, 246, 0.8)',
                    'rgba(16, 185, 129, 0.8)',
                    'rgba(251, 146, 60, 0.8)',
                    'rgba(244, 63, 94, 0.8)',
                    'rgba(163, 230, 53, 0.8)',
                    'rgba(250, 204, 21, 0.8)',
                    'rgba(168, 85, 247, 0.8)',
                    'rgba(34, 197, 94, 0.8)',
                    'rgba(239, 68, 68, 0.8)'
                ],
                borderWidth: 2,
                borderColor: '#fff'
            }]
        },
        options: {
            responsive: true,
            maintainAspectRatio: false,
            plugins: {
                legend: {
                    position: 'right'
                }
            }
        }
    });
</script>
@endpush
