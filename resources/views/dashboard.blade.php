@extends('layouts.sidebar')

@section('content')
<div class="min-h-screen bg-gray-50">
    <div class="p-4 ml-70">
        <!-- Header -->
        <div class="bg-white rounded-lg shadow-sm p-6 mb-6">
            <div class="flex justify-between items-center">
                <div>
                    <h1 class="text-2xl font-bold text-gray-900">Tableau de bord</h1>
                    <p class="text-gray-600 mt-2">Vue d'ensemble de votre salon</p>
                </div>
            </div>
        </div>

        <!-- Statistiques principales -->
        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-4 mb-6">
            <div class="bg-white p-4 rounded-lg shadow-md flex items-center justify-between">
                <div>
                    <p class="text-sm text-gray-500">Rendez-vous</p>
                    <p class="text-2xl font-bold text-purple-600">{{ $rendezVousDuJour->count() }}</p>
                    <p class="text-xs text-gray-400 mt-1">Aujourd'hui</p>
                </div>
                <i class="fas fa-calendar-check text-purple-400 text-3xl"></i>
            </div>

            <div class="bg-white p-4 rounded-lg shadow-md flex items-center justify-between">
                <div>
                    <p class="text-sm text-gray-500">Clients</p>
                    <p class="text-2xl font-bold text-blue-600">{{ $totalClients }}</p>
                    <p class="text-xs text-gray-400 mt-1">Total clients</p>
                </div>
                <i class="fas fa-users text-blue-400 text-3xl"></i>
            </div>

            <div class="bg-white p-4 rounded-lg shadow-md flex items-center justify-between">
                <div>
                    <p class="text-sm text-gray-500">Revenus du mois</p>
                    <p class="text-2xl font-bold text-green-600">{{ number_format($chiffreAffairesMois, 0, ',', ' ') }} FCFA</p>
                    <p class="text-xs text-gray-400 mt-1">Ce mois</p>
                </div>
                <i class="fas fa-money-bill-wave text-green-400 text-3xl"></i>
            </div>

            <div class="bg-white p-4 rounded-lg shadow-md flex items-center justify-between">
                <div>
                    <p class="text-sm text-gray-500">Services actifs</p>
                    <p class="text-2xl font-bold text-orange-600">{{ $totalServices ?? 0 }}</p>
                    <p class="text-xs text-gray-400 mt-1">Disponibles</p>
                </div>
                <i class="fas fa-cut text-orange-400 text-3xl"></i>
            </div>
        </div>

        <!-- Section principale -->
        <div class="grid grid-cols-1 lg:grid-cols-2 gap-6 mb-6">
            <!-- Liste des RDV d'aujourd'hui -->
            <div class="bg-white rounded-lg shadow-sm overflow-hidden">
                <div class="p-6 border-b border-gray-200">
                    <div class="flex justify-between items-center">
                        <div>
                            <h3 class="text-lg font-semibold text-gray-900">Rendez-vous d'aujourd'hui</h3>
                            <p class="text-sm text-gray-600 mt-1">{{ $rendezVousDuJour->count() }} rendez-vous prévus</p>
                        </div>
                        <a href="{{ route('rendez-vous.index') }}" class="text-purple-600 hover:text-purple-700 text-sm font-medium">
                            Voir tout
                        </a>
                    </div>
                </div>
                <div class="p-6">
                    <div class="space-y-3 max-h-96 overflow-y-auto">
                        @forelse($rendezVousDuJour as $rdv)
                            <div class="flex items-center justify-between p-4 border border-gray-200 rounded-lg hover:bg-gray-50 transition">
                                <div class="flex items-center gap-4">
                                    <div class="text-center">
                                        <p class="font-bold text-purple-600">{{ $rdv->date_heure->format('H:i') }}</p>
                                        <p class="text-xs text-gray-500">{{ $rdv->date_heure->format('d/m') }}</p>
                                    </div>
                                    <div>
                                        <p class="font-medium text-gray-900">{{ $rdv->client->nom_complet }}</p>
                                        <p class="text-sm text-gray-500">{{ $rdv->services }}</p>
                                    </div>
                                </div>
                                <span class="px-2 py-1 inline-flex text-xs leading-5 font-semibold rounded-full bg-green-100 text-green-800">
                                    {{ $rdv->statut_label }}
                                </span>
                            </div>
                        @empty
                            <div class="text-center py-8">
                                <i class="fas fa-calendar-times text-gray-300 text-4xl mb-3"></i>
                                <p class="text-gray-500">Aucun rendez-vous aujourd'hui</p>
                            </div>
                        @endforelse
                    </div>
                </div>
            </div>

            <!-- Graphique des statuts -->
            <div class="bg-white rounded-lg shadow-sm p-6">
                <h3 class="text-lg font-semibold text-gray-900 mb-4">Répartition des statuts</h3>
                <div class="h-64">
                    <canvas id="statusChart"></canvas>
                </div>
            </div>
        </div>

        <!-- Activités récentes -->
        <div class="bg-white rounded-lg shadow-sm overflow-hidden">
            <div class="p-6 border-b border-gray-200">
                <div class="flex justify-between items-center">
                    <div>
                        <h3 class="text-lg font-semibold text-gray-900">Activités récentes</h3>
                        <p class="text-sm text-gray-600 mt-1">Dernières actions du système</p>
                    </div>
                </div>
            </div>
            <div class="p-6">
                <div class="space-y-4">
                    <div class="flex items-center gap-3">
                        <div class="w-8 h-8 rounded-full bg-green-100 flex items-center justify-center">
                            <i class="fas fa-check text-green-600 text-xs"></i>
                        </div>
                        <div class="flex-1">
                            <p class="text-sm font-medium text-gray-900">Nouveau rendez-vous confirmé</p>
                            <p class="text-xs text-gray-500">Il y a 5 minutes</p>
                        </div>
                    </div>
                    <div class="flex items-center gap-3">
                        <div class="w-8 h-8 rounded-full bg-blue-100 flex items-center justify-center">
                            <i class="fas fa-user-plus text-blue-600 text-xs"></i>
                        </div>
                        <div class="flex-1">
                            <p class="text-sm font-medium text-gray-900">Nouveau client enregistré</p>
                            <p class="text-xs text-gray-500">Il y a 1 heure</p>
                        </div>
                    </div>
                    <div class="flex items-center gap-3">
                        <div class="w-8 h-8 rounded-full bg-purple-100 flex items-center justify-center">
                            <i class="fas fa-euro-sign text-purple-600 text-xs"></i>
                        </div>
                        <div class="flex-1">
                            <p class="text-sm font-medium text-gray-900">Paiement enregistré</p>
                            <p class="text-xs text-gray-500">Il y a 2 heures</p>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

@push('scripts')
<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
<script>
    // Graphique des statuts des rendez-vous
    const statusCtx = document.getElementById('statusChart').getContext('2d');
    new Chart(statusCtx, {
        type: 'doughnut',
        data: {
            labels: ['En attente', 'Confirmé', 'En cours', 'Terminé', 'Annulé'],
            datasets: [{
                data: [
                    {{ $rendezVousParStatut['en_attente'] ?? 0 }},
                    {{ $rendezVousParStatut['confirme'] ?? 0 }},
                    {{ $rendezVousParStatut['en_cours'] ?? 0 }},
                    {{ $rendezVousParStatut['termine'] ?? 0 }},
                    {{ $rendezVousParStatut['annule'] ?? 0 }}
                ],
                backgroundColor: [
                    'rgba(251, 146, 60, 0.8)',
                    'rgba(59, 130, 246, 0.8)',
                    'rgba(147, 51, 234, 0.8)',
                    'rgba(16, 185, 129, 0.8)',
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
@endsection
