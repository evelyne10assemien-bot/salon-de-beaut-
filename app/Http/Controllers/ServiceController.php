<?php

namespace App\Http\Controllers;

use App\Models\Service;
use Illuminate\Http\Request;

class ServiceController extends Controller
{
    public function index()
    {
        $services = Service::paginate(10);
        return view('services.index', compact('services'));
    }

    public function create()
    {
        return view('services.create');
    }

    public function show(Service $service)
    {
        return view('services.show', compact('service'));
    }

    public function store(Request $request)
    {
        try {
            // Debug: Afficher toutes les données reçues
            \Log::info('Données reçues: ' . json_encode($request->all()));
            
            $validatedData = $request->validate([
                'nom' => 'required|string|max:255',
                'description' => 'nullable|string',
                'categorie' => 'required|string|max:255',
                'duree' => 'required|string',
                'prix' => 'required|numeric|min:0',
                'actif' => 'sometimes|boolean'
            ], [
                'duree.required' => 'Le champ durée est obligatoire.',
                'prix.numeric' => 'Le champ prix doit être un nombre valide.'
            ]);

            // Parser la durée
            $duree = $this->parseDuree($validatedData['duree']);
            
            // Remplacer la durée par les heures et minutes parsées
            unset($validatedData['duree']);
            $validatedData['heures'] = $duree['heures'];
            $validatedData['minutes'] = $duree['minutes'];

            // S'assurer que actif est un boolean
            $validatedData['actif'] = $request->has('actif') ? true : false;
            
            // Debug: Afficher les données validées
            \Log::info('Données validées: ' . json_encode($validatedData));

            Service::create($validatedData);
            
            return redirect()->route('services.index')
                ->with('success', 'Service créé avec succès.');
                
        } catch (\Illuminate\Validation\ValidationException $e) {
            // Erreur de validation spécifique
            \Log::error('Erreur validation: ' . json_encode($e->errors()));
            return redirect()->back()
                ->withInput()
                ->withErrors($e->errors());
                
        } catch (\Exception $e) {
            // Autre erreur
            \Log::error('Erreur création service: ' . $e->getMessage());
            \Log::error('Stack trace: ' . $e->getTraceAsString());
            
            return redirect()->back()
                ->withInput()
                ->withErrors(['error' => 'Erreur lors de la création du service: ' . $e->getMessage()]);
        }
    }

    private function parseDuree($duree)
    {
        $heures = 0;
        $minutes = 0;
        
        // Parser les heures
        if (preg_match('/(\d+)h/', $duree, $matches)) {
            $heures = (int) $matches[1];
        }
        
        // Parser les minutes
        if (preg_match('/(\d+)min/', $duree, $matches)) {
            $minutes = (int) $matches[1];
        }
        
        // Si seulement des minutes sans "min"
        if ($heures == 0 && $minutes == 0 && is_numeric($duree)) {
            $minutes = (int) $duree;
        }
        
        return ['heures' => $heures, 'minutes' => $minutes];
    }

    public function edit(Service $service)
    {
        return view('services.edit', compact('service'));
    }

    public function update(Request $request, Service $service)
    {
        try {
            $validatedData = $request->validate([
                'nom' => 'required|string|max:255',
                'description' => 'nullable|string',
                'categorie' => 'required|string|max:255',
                'duree' => 'required|string',
                'prix' => 'required|numeric|min:0',
                'actif' => 'sometimes|boolean'
            ], [
                'duree.required' => 'Le champ durée est obligatoire.',
                'prix.numeric' => 'Le champ prix doit être un nombre valide.'
            ]);

            // Parser la durée
            $duree = $this->parseDuree($validatedData['duree']);
            
            // Remplacer la durée par les heures et minutes parsées
            unset($validatedData['duree']);
            $validatedData['heures'] = $duree['heures'];
            $validatedData['minutes'] = $duree['minutes'];

            // S'assurer que actif est un boolean
            $validatedData['actif'] = $request->has('actif') ? true : false;

            $service->update($validatedData);
            
            return redirect()->route('services.index')
                ->with('success', 'Service mis à jour avec succès.');
                
        } catch (\Illuminate\Validation\ValidationException $e) {
            // Erreur de validation spécifique
            \Log::error('Erreur validation update: ' . json_encode($e->errors()));
            return redirect()->back()
                ->withInput()
                ->withErrors($e->errors());
                
        } catch (\Exception $e) {
            // Autre erreur
            \Log::error('Erreur update service: ' . $e->getMessage());
            \Log::error('Stack trace: ' . $e->getTraceAsString());
            
            return redirect()->back()
                ->withInput()
                ->withErrors(['error' => 'Erreur lors de la mise à jour du service: ' . $e->getMessage()]);
        }
    }

    public function destroy(Service $service)
    {
        $service->delete();
        
        return redirect()->route('services.index')
            ->with('success', 'Service supprimé avec succès.');
    }

    public function apiServices()
    {
        $services = Service::where('actif', true)
            ->select('id', 'nom', 'prix', 'heures', 'minutes')
            ->orderBy('nom')
            ->get();
            
        // La durée en minutes est déjà calculée par le modèle via getDureeMinutesAttribute()
        return response()->json($services);
    }
}
