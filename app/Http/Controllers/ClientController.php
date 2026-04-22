<?php

namespace App\Http\Controllers;

use App\Models\Client;
use App\Models\RendezVous;
use Illuminate\Http\Request;
use Maatwebsite\Excel\Facades\Excel;
use App\Exports\ClientsExport;

class ClientController extends Controller
{
    public function index(Request $request)
    {
        $query = Client::query();
        
        // Recherche
        if ($search = $request->get('q')) {
            $query->where(function($q) use ($search) {
                $q->where('nom', 'like', "%{$search}%")
                  ->orWhere('prenom', 'like', "%{$search}%")
                  ->orWhere('email', 'like', "%{$search}%")
                  ->orWhere('telephone', 'like', "%{$search}%");
            });
        }
        
        // Filtres
        if ($status = $request->get('status')) {
            $query->where('actif', $status === 'active');
        }
        
        if ($type = $request->get('type')) {
            $query->where('type_client', $type);
        }
        
        // Tri dynamique
        $sortColumn = $request->get('sort', 'nom');
        $sortOrder = $request->get('order', 'asc');
        
        // Validation des colonnes triables
        $sortableColumns = ['nom', 'prenom', 'email', 'telephone', 'type_client', 'visites', 'depenses', 'fidelite'];
        
        if (in_array($sortColumn, $sortableColumns)) {
            switch ($sortColumn) {
                case 'visites':
                    $query->withCount(['rendezVous' => function($q) {
                        $q->selectRaw('COUNT(*) as rendez_vous_count');
                    }])->orderBy('rendez_vous_count', $sortOrder);
                    break;
                case 'depenses':
                    $query->withSum(['rendezVous as total_depenses' => function($q) {
                        $q->selectRaw('COALESCE(SUM(prix), 0) as total');
                    }])->orderBy('total_depenses', $sortOrder);
                    break;
                case 'fidelite':
                    // Pour la fidélité, on trie par nombre de visites puis par total dépensé
                    $query->withCount(['rendezVous'])
                          ->withSum('rendezVous', 'prix')
                          ->orderByRaw('(SELECT COUNT(*) FROM rendez_vouses WHERE client_id = clients.id) ' . $sortOrder)
                          ->orderByRaw('(SELECT COALESCE(SUM(prix), 0) FROM rendez_vouses WHERE client_id = clients.id) ' . $sortOrder);
                    break;
                default:
                    $query->orderBy($sortColumn, $sortOrder);
            }
        } else {
            $query->orderBy('nom', 'asc');
        }

        // Pagination avec sélection
        $perPage = $request->get('per_page', 10);
        $clients = $query->withCount(['rendezVous'])
            ->withSum('rendezVous', 'prix')
            ->withMax('rendezVous', 'date_heure')
            ->paginate($perPage);
            
        // Calculer les statistiques supplémentaires
        $clients->getCollection()->transform(function($client) {
            $client->nombre_visites = $client->rendez_vous_count ?? 0;
            $client->total_depenses = $client->rendez_vous_sum_prix ?? 0;
            $client->derniere_visite = $client->rendez_vous_max_date_heure;
            $client->niveau_fidelite = $this->calculerNiveauFidelite($client);
            return $client;
        });
        
        // Si c'est une requête AJAX, retourner uniquement le tableau
        if ($request->ajax()) {
            $tableHtml = view('clients.partials.table', compact('clients'))->render();
            $counterHtml = view('clients.partials.counter', compact('clients'))->render();
            
            return response()->json([
                'table' => $tableHtml,
                'counter' => $counterHtml
            ]);
        }
        
        return view('clients.index', compact('clients'));
    }

    public function create()
    {
        return view('clients.create');
    }

    public function testStore(Request $request)
    {
        return response()->json([
            'success' => true,
            'message' => 'Test réussi!',
            'data_received' => $request->all(),
            'files' => $request->allFiles()
        ]);
    }
    
    public function store(Request $request)
    {
        \Log::info('=== CLIENT STORE METHOD CALLED ===');
        \Log::info('Request data: ' . json_encode($request->all()));
        
        // Normaliser l'email en minuscules avant validation
        $request->merge(['email' => strtolower($request->email)]);
        
        $validator = \Validator::make($request->all(), [
            'nom' => 'required|string|max:100',
            'prenom' => 'required|string|max:100',
            'email' => 'required|email|unique:clients,email',
            'telephone' => 'required|string|max:20',
            'genre' => 'nullable|in:femme,homme,autre',
            'photo_profil' => 'nullable|image|mimes:jpeg,jpg,png|max:2048',
            'consentement_sms' => 'nullable|boolean',
            'consentement_email' => 'nullable|boolean',
            'adresse' => 'nullable|string|max:255',
            'ville' => 'nullable|string|max:100',
            'type_client' => 'required|in:nouveau,regulier,vip',
            'notes' => 'nullable|string|max:1000',
        ], [
            'email.unique' => 'Cet email est déjà utilisé par un autre client.',
            'email.required' => 'L\'email est obligatoire.',
            'email.email' => 'Veuillez entrer une adresse email valide.',
            'nom.required' => 'Le nom est obligatoire.',
            'prenom.required' => 'Le prénom est obligatoire.',
            'telephone.required' => 'Le téléphone est obligatoire.',
            'type_client.required' => 'Le type de client est obligatoire.',
        ]);

        if ($validator->fails()) {
            \Log::info('VALIDATION FAILED: ' . json_encode($validator->errors()->all()));
            if ($request->ajax()) {
                return response()->json([
                    'success' => false,
                    'errors' => $validator->errors()
                ], 422);
            }
            return redirect()->back()
                ->withErrors($validator)
                ->withInput();
        }

        \Log::info('VALIDATION PASSED');

        // Gérer l'upload de la photo
        if ($request->hasFile('photo_profil')) {
            $photo = $request->file('photo_profil');
            $filename = time() . '_' . $photo->getClientOriginalName();
            $photo->storeAs('photos', $filename, 'public');
            $request->merge(['photo_profil' => 'photos/' . $filename]);
        } else {
            // Si pas de photo, s'assurer que le champ est null pour éviter les erreurs
            $request->merge(['photo_profil' => null]);
        }

        // Convertir les checkboxes en booléens
        $request->merge([
            'consentement_sms' => $request->has('consentement_sms'),
            'consentement_email' => $request->has('consentement_email'),
        ]);

        // Le champ actif sera géré par la valeur par défaut du modèle

        // Créer le client avec seulement les champs du formulaire
        $clientData = $request->only([
            'nom', 'prenom', 'email', 'telephone', 'genre',
            'photo_profil', 'consentement_sms', 'consentement_email',
            'adresse', 'ville', 'type_client', 'notes'
        ]);
        
        \Log::info('Client data to create: ' . json_encode($clientData));
        
        $client = Client::create($clientData);
        
        \Log::info('CLIENT CREATED WITH ID: ' . $client->id);

        // Si la requête est AJAX, retourner une réponse JSON
        if ($request->ajax()) {
            \Log::info('RETURNING AJAX RESPONSE');
            return response()->json([
                'success' => true,
                'message' => 'Client créé avec succès!',
                'client' => $client
            ]);
        }

        \Log::info('REDIRECTING TO CLIENTS INDEX');
        return redirect()->route('clients.index')
            ->with('success', 'Client créé avec succès!');
    }

    public function show(Client $client)
    {
        return view('clients.show', compact('client'));
    }

    public function edit(Client $client)
    {
        return view('clients.edit', compact('client'));
    }

    public function update(Request $request, Client $client)
    {
        // Normaliser l'email en minuscules avant validation
        $request->merge(['email' => strtolower($request->email)]);
        
        $request->validate([
            'nom' => 'required|string|max:100',
            'prenom' => 'required|string|max:100',
            'email' => 'required|email|unique:clients,email,' . $client->id,
            'telephone' => 'required|string|max:20',
            'genre' => 'nullable|in:femme,homme,autre',
            'photo_profil' => 'nullable|image|mimes:jpeg,jpg,png|max:2048',
            'consentement_sms' => 'nullable|boolean',
            'consentement_email' => 'nullable|boolean',
            'adresse' => 'nullable|string|max:255',
            'ville' => 'nullable|string|max:100',
            'type_client' => 'required|in:nouveau,regulier,vip',
            'notes' => 'nullable|string|max:1000',
            'actif' => 'boolean',
        ]);

        // Gérer l'upload de la photo
        if ($request->hasFile('photo_profil')) {
            $photo = $request->file('photo_profil');
            $filename = time() . '_' . $photo->getClientOriginalName();
            $photo->storeAs('photos', $filename, 'public');
            $request->merge(['photo_profil' => 'photos/' . $filename]);
        } else {
            // Si pas de nouvelle photo, ne pas modifier le champ existant
            $request->request->remove('photo_profil');
        }

        // Convertir les checkboxes en booléens
        $request->merge([
            'consentement_sms' => $request->has('consentement_sms'),
            'consentement_email' => $request->has('consentement_email'),
            'actif' => $request->has('actif'),
        ]);

        // Mettre à jour le client avec seulement les champs du formulaire
        $clientData = $request->only([
            'nom', 'prenom', 'email', 'telephone', 'genre',
            'photo_profil', 'consentement_sms', 'consentement_email',
            'adresse', 'ville', 'type_client', 'notes', 'actif'
        ]);
        
        $client->update($clientData);

        return redirect()->route('clients.index')
            ->with('success', 'Client modifié avec succès!');
    }

    public function destroy(Client $client)
    {
        $client->delete();

        return redirect()->route('clients.index')
            ->with('success', 'Client supprimé avec succès!');
    }

    public function apiClients()
    {
        $clients = Client::orderBy('nom')->get(['id', 'nom', 'prenom', 'email', 'telephone']);
        return response()->json($clients);
    }

    public function export(Request $request)
    {
        $format = $request->get('format', 'excel');
        $filename = 'clients_' . date('Y-m-d_H-i-s');
        
        if ($format === 'pdf') {
            // Export PDF
            $clients = Client::withCount(['rendezVous'])
                ->withSum('rendezVous', 'prix')
                ->withMax('rendezVous', 'date_heure')
                ->get();
                
            $pdf = \PDF::loadView('clients.export_pdf', compact('clients'));
            return $pdf->download("{$filename}.pdf");
        }
        
        // Export Excel par défaut
        return Excel::download(new ClientsExport, "{$filename}.xlsx");
    }
    
    private function calculerNiveauFidelite($client)
    {
        $visites = $client->nombre_visites ?? 0;
        $depenses = $client->total_depenses ?? 0;
        
        if ($visites >= 20 || $depenses >= 500000) {
            return ['niveau' => 'Platine', 'points' => min(1000, $visites * 20 + ($depenses / 1000)), 'couleur' => 'purple'];
        } elseif ($visites >= 10 || $depenses >= 250000) {
            return ['niveau' => 'Or', 'points' => min(500, $visites * 15 + ($depenses / 1500)), 'couleur' => 'yellow'];
        } elseif ($visites >= 5 || $depenses >= 100000) {
            return ['niveau' => 'Argent', 'points' => min(250, $visites * 10 + ($depenses / 2000)), 'couleur' => 'gray'];
        } elseif ($visites >= 2 || $depenses >= 50000) {
            return ['niveau' => 'Bronze', 'points' => min(100, $visites * 5 + ($depenses / 3000)), 'couleur' => 'orange'];
        } else {
            return ['niveau' => 'Nouveau', 'points' => $visites * 2, 'couleur' => 'blue'];
        }
    }
    
    public function search(Request $request)
    {
        return $this->index($request);
    }
    
    public function toggleStatus(Client $client)
    {
        $client->actif = !$client->actif;
        $client->save();
        
        return response()->json([
            'success' => true,
            'actif' => $client->actif
        ]);
    }
    
    public function archive(Client $client)
    {
        $client->actif = false;
        $client->save();
        
        return redirect()->route('clients.index')
            ->with('success', 'Client archivé avec succès!');
    }
}
