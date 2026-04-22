<?php

namespace App\Http\Controllers;

use App\Models\Client;
use App\Models\Service;
use App\Models\Employee;
use App\Models\RendezVous;

class DashboardController extends Controller
{
    public function index()
    {
        // Statistiques clients
        $totalClients = Client::count();
        $clientsActifs = Client::where('actif', true)->count();
        $clientsVIP = Client::where('type_client', 'vip')->count();
        $clientsReguliers = Client::where('type_client', 'regulier')->count();
        $clientsNouveaux = Client::where('type_client', 'nouveau')->count();
        
        // Statistiques services
        $totalServices = Service::count();
        $servicesActifs = Service::where('actif', true)->count();
        $servicesParCategorie = Service::selectRaw('categorie, COUNT(*) as count')
            ->groupBy('categorie')
            ->pluck('count', 'categorie')
            ->toArray();
        
        // Statistiques employés
        $totalEmployees = Employee::count();
        $employeesPresents = Employee::where('disponible_jour', true)->count();
        
        // Statistiques rendez-vous
        $totalRendezVous = RendezVous::count();
        $rendezVousAujourdHui = RendezVous::whereDate('date_heure', today())->count();
        $rendezVousCeMois = RendezVous::whereMonth('date_heure', now()->month)
            ->whereYear('date_heure', now()->year)
            ->count();
        $rendezVousMoisDernier = RendezVous::whereMonth('date_heure', now()->subMonth()->month)
            ->whereYear('date_heure', now()->subMonth()->year)
            ->count();
        
        // Calculs financiers
        $chiffreAffairesMois = RendezVous::whereMonth('date_heure', now()->month)
            ->whereYear('date_heure', now()->year)
            ->whereNotNull('prix')
            ->sum('prix');
            
        $chiffreAffairesMoisDernier = RendezVous::whereMonth('date_heure', now()->subMonth()->month)
            ->whereYear('date_heure', now()->subMonth()->year)
            ->whereNotNull('prix')
            ->sum('prix');
        
        $panierMoyen = $rendezVousCeMois > 0 ? $chiffreAffairesMois / $rendezVousCeMois : 0;
        $panierMoyenMoisDernier = $rendezVousMoisDernier > 0 ? $chiffreAffairesMoisDernier / $rendezVousMoisDernier : 0;
        
        // Taux d'occupation (basé sur le nombre d'heures de travail possibles)
        $heuresTravailPossible = $totalEmployees * 8 * 22; // 8h/jour, 22 jours/mois
        $totalHeuresRendezVous = RendezVous::whereMonth('date_heure', now()->month)
            ->whereYear('date_heure', now()->year)
            ->sum('duree_minutes') / 60;
        $tauxOccupation = $heuresTravailPossible > 0 ? ($totalHeuresRendezVous / $heuresTravailPossible) * 100 : 0;
        
        // Taux de fidélisation (clients avec plus d'un rendez-vous)
        $clientsFideles = Client::whereExists(function($query) {
                $query->selectRaw('1')
                      ->from('rendez_vouses')
                      ->whereColumn('clients.id', 'rendez_vouses.client_id')
                      ->groupBy('rendez_vouses.client_id')
                      ->havingRaw('COUNT(*) > 1');
            })->count();
        $tauxFidelisation = $totalClients > 0 ? ($clientsFideles / $totalClients) * 100 : 0;
        
        // Rendez-vous du jour pour l'affichage
        $rendezVousDuJour = RendezVous::with(['client'])
            ->whereDate('date_heure', today())
            ->orderBy('date_heure')
            ->limit(5)
            ->get();
        
        // Statistiques des rendez-vous par statut
        $rendezVousParStatut = RendezVous::selectRaw('statut, COUNT(*) as count')
            ->groupBy('statut')
            ->pluck('count', 'statut')
            ->toArray();
        
        // Performance par employé
        $performanceEmployes = Employee::with(['rendezVous' => function($query) {
                $query->whereMonth('date_heure', now()->month)
                    ->whereYear('date_heure', now()->year)
                    ->whereNotNull('prix');
            }])
            ->get()
            ->map(function($employee) {
                $ca = $employee->rendezVous->sum('prix');
                $rendezVousCount = $employee->rendezVous->count();
                return [
                    'nom' => $employee->nom_complet,
                    'ca' => $ca,
                    'rendez_vous_count' => $rendezVousCount,
                    'performance' => $rendezVousCount > 0 ? min(100, ($rendezVousCount / 20) * 100) : 0 // Base: 20 rdv/mois = 100%
                ];
            })
            ->sortByDesc('ca')
            ->take(5);
        
        // Données pour les graphiques
        $repartitionCA = [
            'Services' => $chiffreAffairesMois * 0.7, // Estimation
            'Produits' => $chiffreAffairesMois * 0.2,  // Estimation  
            'Conseils' => $chiffreAffairesMois * 0.1   // Estimation
        ];
        
        // Évolution du CA sur 6 mois
        $evolutionCA = [];
        for ($i = 5; $i >= 0; $i--) {
            $mois = now()->subMonths($i);
            $ca = RendezVous::whereMonth('date_heure', $mois->month)
                ->whereYear('date_heure', $mois->year)
                ->whereNotNull('prix')
                ->sum('prix');
            $evolutionCA[] = [
                'mois' => $mois->format('M'),
                'ca' => $ca
            ];
        }
        
        return view('dashboard', compact([
            'totalClients',
            'clientsActifs',
            'clientsVIP',
            'clientsReguliers',
            'clientsNouveaux',
            'totalServices',
            'servicesActifs',
            'servicesParCategorie',
            'totalEmployees',
            'employeesPresents',
            'totalRendezVous',
            'rendezVousAujourdHui',
            'rendezVousCeMois',
            'rendezVousMoisDernier',
            'chiffreAffairesMois',
            'chiffreAffairesMoisDernier',
            'panierMoyen',
            'panierMoyenMoisDernier',
            'tauxOccupation',
            'tauxFidelisation',
            'clientsFideles',
            'rendezVousDuJour',
            'rendezVousParStatut',
            'performanceEmployes',
            'repartitionCA',
            'evolutionCA'
        ]));
    }
    
    public function apiData(Request $request)
    {
        $period = $request->get('period', 'month');
        
        // Adapter les données selon la période
        if ($period === 'year') {
            $chiffreAffaires = RendezVous::whereYear('date_heure', now()->year)
                ->whereNotNull('prix')
                ->sum('prix');
            $rendezVousCount = RendezVous::whereYear('date_heure', now()->year)->count();
        } elseif ($period === 'last_month') {
            $chiffreAffaires = RendezVous::whereMonth('date_heure', now()->subMonth()->month)
                ->whereYear('date_heure', now()->subMonth()->year)
                ->whereNotNull('prix')
                ->sum('prix');
            $rendezVousCount = RendezVous::whereMonth('date_heure', now()->subMonth()->month)
                ->whereYear('date_heure', now()->subMonth()->year)
                ->count();
        } else {
            $chiffreAffaires = RendezVous::whereMonth('date_heure', now()->month)
                ->whereYear('date_heure', now()->year)
                ->whereNotNull('prix')
                ->sum('prix');
            $rendezVousCount = RendezVous::whereMonth('date_heure', now()->month)
                ->whereYear('date_heure', now()->year)
                ->count();
        }
        
        $panierMoyen = $rendezVousCount > 0 ? $chiffreAffaires / $rendezVousCount : 0;
        
        return response()->json([
            'revenue' => number_format($chiffreAffaires, 0, ',', ' ') . ' FCFA',
            'revenueGrowth' => $this->calculateGrowth($chiffreAffaires, $chiffreAffairesMoisDernier ?? 0),
            'avgBasket' => number_format($panierMoyen, 0, ',', ' ') . ' FCFA',
            'basketGrowth' => $this->calculateGrowth($panierMoyen, $panierMoyenMoisDernier ?? 0),
            'occupancy' => round($tauxOccupation ?? 0),
            'loyalty' => round($tauxFidelisation ?? 0),
            'rendezVous' => $rendezVousDuJour ?? [],
            'alerts' => $this->getAlertes()
        ]);
    }
    
    private function calculateGrowth($current, $previous)
    {
        if ($previous == 0) return '+0%';
        $growth = (($current - $previous) / $previous) * 100;
        return ($growth >= 0 ? '+' : '') . round($growth, 1) . '%';
    }
    
    private function getAlertes()
    {
        $alertes = [];
        
        // Alerte: Taux d'occupation faible
        if (($tauxOccupation ?? 0) < 50) {
            $alertes[] = [
                'type' => 'warning',
                'title' => 'Taux d\'occupation faible',
                'message' => 'Le taux d\'occupation est inférieur à 50%. Considérez une campagne marketing.'
            ];
        }
        
        // Alerte: Nouveaux clients ce mois
        $nouveauxClientsMois = Client::whereMonth('created_at', now()->month)->count();
        if ($nouveauxClientsMois > 5) {
            $alertes[] = [
                'type' => 'success',
                'title' => 'Excellente acquisition client',
                'message' => "{$nouveauxClientsMois} nouveaux clients ce mois !"
            ];
        }
        
        // Alerte: Rendez-vous aujourd'hui
        if ($rendezVousAujourdHui > 10) {
            $alertes[] = [
                'type' => 'info',
                'title' => 'Journée chargée',
                'message' => "{$rendezVousAujourdHui} rendez-vous prévus aujourd'hui"
            ];
        }
        
        return $alertes;
    }
}
