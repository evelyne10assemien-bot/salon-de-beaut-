<?php

namespace App\Http\Controllers;

use App\Models\RendezVous;
use App\Models\Service;
use Illuminate\Http\Request;
use Carbon\Carbon;

class RevenuController extends Controller
{
    public function index(Request $request)
    {
        $periode = $request->get('periode', '12mois'); // 12mois, 6mois, 3mois, 1mois
        $dateDebut = $this->getDateDebut($periode);
        
        // Requête optimisée pour les revenus par service
        $revenusParService = RendezVous::with(['service'])
            ->whereNotNull('prix')
            ->where('statut', 'termine')
            ->where('date_heure', '>=', $dateDebut)
            ->selectRaw('service_id, SUM(prix) as total, COUNT(*) as count, MIN(date_heure) as premiere_date, MAX(date_heure) as derniere_date, AVG(prix) as moyen')
            ->groupBy('service_id')
            ->orderByDesc('total')
            ->get()
            ->map(function($item) {
                $service = $item->service;
                return [
                    'service' => $service ? $service->nom : 'Service supprimé',
                    'total' => $item->total,
                    'count' => $item->count,
                    'moyen' => $item->moyen ?: 0,
                    'premiere_date' => $item->premiere_date ? (is_string($item->premiere_date) ? Carbon::parse($item->premiere_date) : $item->premiere_date) : null,
                    'derniere_date' => $item->derniere_date ? (is_string($item->derniere_date) ? Carbon::parse($item->derniere_date) : $item->derniere_date) : null,
                    'service_id' => $item->service_id
                ];
            });

        // Services les plus demandés (par nombre de rendez-vous) - même requête optimisée
        $servicesPlusDemandes = $revenusParService->take(10)->map(function($item) {
            return [
                'service' => $item['service'],
                'count' => $item['count'],
                'total_revenu' => $item['total']
            ];
        });

        // Chiffre d'affaires mensuel optimisé
        $nbMois = $this->getNombreMois($periode);
        $caMensuel = RendezVous::whereNotNull('prix')
            ->where('statut', 'termine')
            ->where('date_heure', '>=', $dateDebut)
            ->selectRaw('YEAR(date_heure) as annee, MONTH(date_heure) as mois, SUM(prix) as ca, COUNT(*) as nombre_rdv')
            ->groupBy('annee', 'mois')
            ->orderBy('annee')
            ->orderBy('mois')
            ->get()
            ->map(function($item) {
                $date = Carbon::create($item->annee, $item->mois, 1);
                return [
                    'mois' => $date->format('F Y'),
                    'mois_court' => $date->format('M'),
                    'ca' => $item->ca,
                    'nombre_rdv' => $item->nombre_rdv
                ];
            });

        // Statistiques générales optimisées
        $stats = RendezVous::whereNotNull('prix')
            ->where('statut', 'termine')
            ->where('date_heure', '>=', $dateDebut)
            ->selectRaw('SUM(prix) as total_ca, COUNT(*) as total_rdv, AVG(prix) as panier_moyen')
            ->first();
        
        $totalCA = $stats->total_ca ?? 0;
        $totalRdv = $stats->total_rdv ?? 0;
        $panierMoyen = $stats->panier_moyen ?? 0;

        // CA du mois en cours
        $caMoisEnCours = RendezVous::whereMonth('date_heure', now()->month)
            ->whereYear('date_heure', now()->year)
            ->whereNotNull('prix')
            ->where('statut', 'termine')
            ->sum('prix');
            
        // Tendances
        $tendances = $this->calculerTendances($dateDebut);

        return view('revenu.index', compact(
            'revenusParService',
            'servicesPlusDemandes',
            'caMensuel',
            'totalCA',
            'totalRdv',
            'panierMoyen',
            'caMoisEnCours',
            'periode',
            'tendances'
        ));
    }

    public function apiServicesData(Request $request)
    {
        $periode = $request->get('periode', '12mois');
        $dateDebut = $this->getDateDebut($periode);
        
        $servicesPlusDemandes = RendezVous::with(['service'])
            ->whereNotNull('service_id')
            ->where('statut', 'termine')
            ->where('date_heure', '>=', $dateDebut)
            ->selectRaw('service_id, COUNT(*) as count')
            ->groupBy('service_id')
            ->orderByDesc('count')
            ->limit(10)
            ->get()
            ->map(function($item) {
                $service = $item->service;
                return [
                    'service' => $service ? $service->nom : 'Service supprimé',
                    'count' => $item->count
                ];
            });

        return response()->json($servicesPlusDemandes);
    }

    public function apiCAMensuel(Request $request)
    {
        $periode = $request->get('periode', '12mois');
        $dateDebut = $this->getDateDebut($periode);
        
        $caMensuel = RendezVous::whereNotNull('prix')
            ->where('statut', 'termine')
            ->where('date_heure', '>=', $dateDebut)
            ->selectRaw('YEAR(date_heure) as annee, MONTH(date_heure) as mois, SUM(prix) as ca')
            ->groupBy('annee', 'mois')
            ->orderBy('annee')
            ->orderBy('mois')
            ->get()
            ->map(function($item) {
                $date = Carbon::create($item->annee, $item->mois, 1);
                return [
                    'mois' => $date->format('M'),
                    'ca' => $item->ca
                ];
            });

        return response()->json($caMensuel);
    }
    
    private function getDateDebut($periode)
    {
        switch($periode) {
            case '1mois':
                return now()->subMonth();
            case '3mois':
                return now()->subMonths(3);
            case '6mois':
                return now()->subMonths(6);
            case '12mois':
            default:
                return now()->subMonths(12);
        }
    }
    
    private function getNombreMois($periode)
    {
        switch($periode) {
            case '1mois': return 1;
            case '3mois': return 3;
            case '6mois': return 6;
            case '12mois':
            default: return 12;
        }
    }
    
    private function calculerTendances($dateDebut)
    {
        $periodePrecedente = $dateDebut->copy()->subMonths(6);
        
        $caActuel = RendezVous::whereNotNull('prix')
            ->where('statut', 'termine')
            ->where('date_heure', '>=', $dateDebut)
            ->sum('prix');
            
        $caPrecedent = RendezVous::whereNotNull('prix')
            ->where('statut', 'termine')
            ->where('date_heure', '>=', $periodePrecedente)
            ->where('date_heure', '<', $dateDebut)
            ->sum('prix');
        
        $rdvActuel = RendezVous::where('statut', 'termine')
            ->where('date_heure', '>=', $dateDebut)
            ->count();
            
        $rdvPrecedent = RendezVous::where('statut', 'termine')
            ->where('date_heure', '>=', $periodePrecedente)
            ->where('date_heure', '<', $dateDebut)
            ->count();
        
        return [
            'ca_tendance' => $caPrecedent > 0 ? (($caActuel - $caPrecedent) / $caPrecedent) * 100 : 0,
            'rdv_tendance' => $rdvPrecedent > 0 ? (($rdvActuel - $rdvPrecedent) / $rdvPrecedent) * 100 : 0,
            'ca_precedent' => $caPrecedent,
            'rdv_precedent' => $rdvPrecedent
        ];
    }
}
