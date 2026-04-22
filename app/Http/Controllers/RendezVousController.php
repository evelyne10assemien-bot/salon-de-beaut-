<?php

namespace App\Http\Controllers;

use App\Models\RendezVous;
use App\Models\Client;
use App\Models\Service;
use App\Models\Employee;
use Illuminate\Http\Request;

class RendezVousController extends Controller
{
    public function index()
    {
        $rendezVous = RendezVous::with(['client', 'service', 'employee'])
            ->orderBy('date_heure', 'desc')
            ->paginate(10);
        
        // Charger également les données pour la modale
        $clients = Client::orderBy('nom')->get();
        $services = \App\Models\Service::where('actif', true)->orderBy('nom')->get();
        $employees = \App\Models\Employee::where('actif', true)->orderBy('nom')->get();
        
        return view('rendez-vous.index', compact('rendezVous', 'clients', 'services', 'employees'));
    }

    public function create()
    {
        try {
            \Log::info('Création rendez-vous - Chargement des données');
            
            $clients = Client::orderBy('nom')->get();
            $services = Service::where('actif', true)->orderBy('nom')->get();
            $employees = Employee::where('actif', true)->orderBy('nom')->get();
            
            \Log::info('Clients: ' . $clients->count());
            \Log::info('Services: ' . $services->count());
            \Log::info('Employees: ' . $employees->count());
            
            return view('rendez-vous.create', compact('clients', 'services', 'employees'));
        } catch (\Exception $e) {
            \Log::error('Erreur dans create: ' . $e->getMessage());
            throw $e;
        }
    }

    public function store(Request $request)
    {
        try {
            \Log::info('Début de la création de rendez-vous');
            \Log::info('Données reçues: ' . json_encode($request->all()));
            
            $request->validate([
                'client_id' => 'required|exists:clients,id',
                'date_heure' => 'required|date|after:now',
                'service_id' => 'required|exists:services,id',
                'employee_id' => 'required|exists:employees,id',
                'prix' => 'nullable|numeric|min:0',
                'duree_minutes' => 'required|integer|min:15|max:480',
                'notes' => 'nullable|string'
            ]);

            \Log::info('Validation réussie');

            // Créer le rendez-vous
            $rendezVous = RendezVous::create([
                'client_id' => $request->client_id,
                'date_heure' => $request->date_heure,
                'service_id' => $request->service_id,
                'employee_id' => $request->employee_id,
                'services' => '', // Champ text requis par la base de données
                'prix' => $request->prix,
                'duree_minutes' => $request->duree_minutes,
                'notes' => $request->notes,
                'statut' => 'en_attente'
            ]);

            \Log::info('Rendez-vous créé avec succès: ' . $rendezVous->id);

            // Si la requête est AJAX, retourner une réponse JSON
            if ($request->expectsJson()) {
                return response()->json([
                    'success' => true,
                    'message' => 'Rendez-vous créé avec succès!',
                    'rendezVous' => $rendezVous->load('client')
                ]);
            }

            return redirect()->route('rendez-vous.index')
                ->with('success', 'Rendez-vous créé avec succès!');
                
        } catch (\Illuminate\Validation\ValidationException $e) {
            \Log::error('Erreur de validation: ' . json_encode($e->errors()));
            if ($request->expectsJson()) {
                return response()->json([
                    'success' => false,
                    'errors' => $e->errors()
                ], 422);
            }
            throw $e;
            
        } catch (\Exception $e) {
            \Log::error('Erreur lors de la création du rendez-vous: ' . $e->getMessage());
            \Log::error('Stack trace: ' . $e->getTraceAsString());
            
            if ($request->expectsJson()) {
                return response()->json([
                    'success' => false,
                    'errors' => ['Une erreur est survenue: ' . $e->getMessage()]
                ], 500);
            }
            throw $e;
        }
    }

    public function show(RendezVous $rendezVous)
    {
        $rendezVous->load(['client', 'service', 'employee']);
        return view('rendez-vous.show', compact('rendezVous'));
    }

    public function edit(RendezVous $rendezVous)
    {
        $clients = Client::orderBy('nom')->get();
        $services = Service::where('actif', true)->orderBy('nom')->get();
        $employees = Employee::where('actif', true)->orderBy('nom')->get();
        
        return view('rendez-vous.edit', compact('rendezVous', 'clients', 'services', 'employees'));
    }

    public function update(Request $request, RendezVous $rendezVous)
    {
        $validated = $request->validate([
            'client_id' => 'required|exists:clients,id',
            'date_heure' => 'required|date',
            'service_id' => 'required|exists:services,id',
            'employee_id' => 'required|exists:employees,id',
            'prix' => 'nullable|numeric|min:0',
            'duree_minutes' => 'nullable|integer|min:15|max:480',
            'notes' => 'nullable|string',
            'statut' => 'required|in:en_attente,confirme,en_cours,termine,annule',
        ]);

        // Récupérer les informations du service pour prix et durée si non fournis
        if (empty($validated['prix']) || empty($validated['duree_minutes'])) {
            $service = Service::find($validated['service_id']);
            if ($service) {
                $validated['prix'] = $validated['prix'] ?? $service->prix;
                $validated['duree_minutes'] = $validated['duree_minutes'] ?? $service->duree_minutes;
            }
        }

        $rendezVous->update($validated);

        // Redirection avec cache busting pour forcer le rafraîchissement
        return redirect()->route('rendez-vous.index', ['t' => time()])
            ->with('success', 'Rendez-vous modifié avec succès!');
    }

    public function destroy(RendezVous $rendezVous)
    {
        $rendezVous->delete();

        return redirect()->route('rendez-vous.index')
            ->with('success', 'Rendez-vous supprimé avec succès!');
    }

    public function search(Request $request)
    {
        $query = $request->get('q');
        $rendezVous = RendezVous::with('client')
            ->whereHas('client', function($q) use ($query) {
                $q->where('nom', 'like', "%{$query}%")
                  ->orWhere('prenom', 'like', "%{$query}%");
            })
            ->orWhere('services', 'like', "%{$query}%")
            ->orderBy('date_heure', 'desc')
            ->paginate(10);

        return view('rendez-vous.index', compact('rendezVous', 'query'));
    }

    public function updateStatut(Request $request, RendezVous $rendezVous)
    {
        $request->validate([
            'statut' => 'required|in:en_attente,confirme,en_cours,termine,annule',
        ]);

        $rendezVous->update(['statut' => $request->statut]);

        if ($request->expectsJson()) {
            return response()->json([
                'success' => true,
                'message' => 'Statut mis à jour avec succès!',
                'statut' => $rendezVous->statut_label,
                'color' => $rendezVous->statut_color
            ]);
        }

        return redirect()->back()->with('success', 'Statut mis à jour avec succès!');
    }
}
