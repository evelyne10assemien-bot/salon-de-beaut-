<?php

namespace App\Http\Controllers;

use App\Models\Employee;
use App\Models\Service;
use Illuminate\Http\Request;

class EmployeeController extends Controller
{
    public function index()
    {
        $employees = Employee::actifs()->paginate(10);
        $totalEffectif = Employee::actifs()->count();
        $presentsAujourdHui = Employee::actifs()->disponiblesAujourdHui()->count();
        
        return view('employees.index', compact('employees', 'totalEffectif', 'presentsAujourdHui'));
    }

    public function create()
    {
        $services = Service::actifs()->get();
        $postes = [
            'Coiffeur Senior',
            'Coiffeur Junior',
            'Esthéticienne',
            'Manucuriste',
            'Maquilleuse',
            'Manager',
            'Réceptionniste'
        ];
        
        $niveauxAcces = [
            'employe' => 'Employé',
            'manager' => 'Manager',
            'admin' => 'Administrateur'
        ];
        
        $joursSemaine = [
            'Lundi', 'Mardi', 'Mercredi', 'Jeudi', 'Vendredi', 'Samedi', 'Dimanche'
        ];
        
        return view('employees.create', compact('services', 'postes', 'niveauxAcces', 'joursSemaine'));
    }

    public function store(Request $request)
    {
        try {
            \Log::info('Données reçues: ' . json_encode($request->all()));
            
            $validatedData = $request->validate([
                // Informations Personnelles
                'nom' => 'required|string|max:255',
                'prenom' => 'required|string|max:255',
                'photo' => 'nullable|image|mimes:jpeg,jpg,png|max:2048',
                'telephone' => 'nullable|string|max:20',
                'email' => 'nullable|email|max:255',
                
                // Rôle et Compétences
                'poste' => 'required|string|max:255',
                'services_pratiques' => 'nullable|array',
                'services_pratiques.*' => 'exists:services,id',
                'niveau_acces' => 'required|in:employe,manager,admin',
                
                // Configuration de la Performance
                'objectif_ca_mensuel' => 'required|integer|min:0',
                'taux_commission' => 'required|integer|min:0|max:100',
                
                // Disponibilités et Horaires
                'jours_travailles' => 'nullable|array',
                'jours_travailles.*' => 'string',
                'plages_horaires' => 'nullable|array',
                'disponible_jour' => 'boolean',
                'actif' => 'boolean'
            ]);

            // Traitement des plages horaires
            $plagesHoraires = [];
            if ($request->has('jours_travailles')) {
                foreach ($request->jours_travailles as $jour) {
                    if ($request->has("debut_$jour") && $request->has("fin_$jour")) {
                        $plagesHoraires[$jour] = [
                            'debut' => $request->input("debut_$jour"),
                            'fin' => $request->input("fin_$jour")
                        ];
                    }
                }
            }

            $validatedData['plages_horaires'] = $plagesHoraires;
            
            // Gérer l'upload de la photo
            if ($request->hasFile('photo')) {
                $photo = $request->file('photo');
                $filename = time() . '_' . $photo->getClientOriginalName();
                $photo->storeAs('photos', $filename, 'public');
                $validatedData['photo'] = 'photos/' . $filename;
            } else {
                $validatedData['photo'] = null;
            }
            
            // Extraire les services pratiqués pour les traiter séparément
            $servicesPratiques = $validatedData['services_pratiques'] ?? [];
            unset($validatedData['services_pratiques']);
            
            // Par défaut, un nouvel employé est actif
            $validatedData['actif'] = $request->boolean('actif', true);
            $validatedData['disponible_jour'] = $request->boolean('disponible_jour');

            \Log::info('Données validées: ' . json_encode($validatedData));

            $employee = Employee::create($validatedData);
            
            // Attacher les services pratiqués
            if (!empty($servicesPratiques)) {
                $employee->services()->attach($servicesPratiques);
            }
            
            return redirect()->route('employees.index')
                ->with('success', 'Employé créé avec succès.');
                
        } catch (\Illuminate\Validation\ValidationException $e) {
            \Log::error('Erreur validation: ' . json_encode($e->errors()));
            return redirect()->back()
                ->withInput()
                ->withErrors($e->errors());
                
        } catch (\Exception $e) {
            \Log::error('Erreur création employé: ' . $e->getMessage());
            \Log::error('Stack trace: ' . $e->getTraceAsString());
            
            return redirect()->back()
                ->withInput()
                ->withErrors(['error' => 'Erreur lors de la création de l\'employé: ' . $e->getMessage()]);
        }
    }

    public function show(Employee $employee)
    {
        $services = Service::actifs()->get();
        
        return view('employees.show', compact('employee', 'services'));
    }

    public function edit(Employee $employee)
    {
        $services = Service::actifs()->get();
        $postes = [
            'Coiffeur Senior',
            'Coiffeur Junior',
            'Esthéticienne',
            'Manucuriste',
            'Maquilleuse',
            'Manager',
            'Réceptionniste'
        ];
        
        $niveauxAcces = [
            'employe' => 'Employé',
            'manager' => 'Manager',
            'admin' => 'Administrateur'
        ];
        
        $joursSemaine = [
            'Lundi', 'Mardi', 'Mercredi', 'Jeudi', 'Vendredi', 'Samedi', 'Dimanche'
        ];
        
        return view('employees.edit', compact('employee', 'services', 'postes', 'niveauxAcces', 'joursSemaine'));
    }

    public function update(Request $request, Employee $employee)
    {
        try {
            \Log::info('Début mise à jour employé ID: ' . $employee->id);
            \Log::info('Données reçues: ' . json_encode($request->all()));
            
            $validatedData = $request->validate([
                // Informations Personnelles
                'nom' => 'required|string|max:255',
                'prenom' => 'required|string|max:255',
                'photo' => 'nullable|image|mimes:jpeg,jpg,png|max:2048',
                'telephone' => 'nullable|string|max:20',
                'email' => 'nullable|email|max:255',
                
                // Rôle et Compétences
                'poste' => 'required|string|max:255',
                'services_pratiques' => 'nullable|array',
                'services_pratiques.*' => 'exists:services,id',
                'niveau_acces' => 'required|in:employe,manager,admin',
                
                // Configuration de la Performance
                'objectif_ca_mensuel' => 'required|integer|min:0',
                'taux_commission' => 'required|integer|min:0|max:100',
                
                // Disponibilités et Horaires
                'jours_travailles' => 'nullable|array',
                'jours_travailles.*' => 'string',
                'plages_horaires' => 'nullable|array',
                'disponible_jour' => 'boolean',
                'actif' => 'boolean'
            ]);

            // Traitement des plages horaires
            $plagesHoraires = [];
            if ($request->has('jours_travailles')) {
                foreach ($request->jours_travailles as $jour) {
                    if ($request->has("debut_$jour") && $request->has("fin_$jour")) {
                        $plagesHoraires[$jour] = [
                            'debut' => $request->input("debut_$jour"),
                            'fin' => $request->input("fin_$jour")
                        ];
                    }
                }
            }

            $validatedData['plages_horaires'] = $plagesHoraires;
            
            // Gérer l'upload de la photo
            if ($request->hasFile('photo')) {
                $photo = $request->file('photo');
                $filename = time() . '_' . $photo->getClientOriginalName();
                $photo->storeAs('photos', $filename, 'public');
                $validatedData['photo'] = 'photos/' . $filename;
            } else {
                // Si pas de nouvelle photo, ne pas modifier le champ existant
                unset($validatedData['photo']);
            }
            
            // Extraire les services pratiqués pour les traiter séparément
            $servicesPratiques = $validatedData['services_pratiques'] ?? [];
            unset($validatedData['services_pratiques']);
        
            $validatedData['actif'] = $request->boolean('actif');
            $validatedData['disponible_jour'] = $request->boolean('disponible_jour');

            \Log::info('Données validées: ' . json_encode($validatedData));

            $employee->update($validatedData);
            
            // Mettre à jour les services pratiqués
            $employee->services()->sync($servicesPratiques);
            
            \Log::info('Employé mis à jour avec succès');
            
            return redirect()->route('employees.index')
                ->with('success', 'Employé mis à jour avec succès.');
                
        } catch (\Illuminate\Validation\ValidationException $e) {
            \Log::error('Erreur validation mise à jour: ' . json_encode($e->errors()));
            return redirect()->back()
                ->withInput()
                ->withErrors($e->errors());
                
        } catch (\Exception $e) {
            \Log::error('Erreur mise à jour employé: ' . $e->getMessage());
            \Log::error('Stack trace: ' . $e->getTraceAsString());
            
            return redirect()->back()
                ->withInput()
                ->withErrors(['error' => 'Erreur lors de la mise à jour de l\'employé: ' . $e->getMessage()]);
        }
    }

    public function destroy(Employee $employee)
    {
        $employee->delete();
        
        return redirect()->route('employees.index')
            ->with('success', 'Employé supprimé avec succès.');
    }

    public function apiEmployees()
    {
        $employees = Employee::where('actif', true)
            ->select('id', 'nom', 'prenom')
            ->orderBy('nom')
            ->get();
        
        return response()->json($employees);
    }
}
