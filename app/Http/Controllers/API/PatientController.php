<?php

namespace App\Http\Controllers\API;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Schema;
use App\Models\Patient;

class PatientController extends Controller
{
    public function index(Request $request)
    {
        $query = Patient::query();

        // 🔎 Recherche texte globale
        if ($request->filled('search') && $request->filled('fields')) {

            $search = $request->search;
            $fields = $request->fields;

            if (!is_array($fields)) {
                $fields = [$fields];
            }

            $query->where(function ($q) use ($search, $fields) {

                foreach ($fields as $field) {
                    // sécurité : éviter injection colonne
                    if (Schema::hasColumn('patients', $field)) {
                        $q->orWhere($field, 'like', "%{$search}%");
                    }
                }
            });
        }

        // 📅 Filtre date naissance
        if ($request->filled('date_after')) {
            $query->where('date_de_naissance', '>', $request->date_after);
        }

        if ($request->filled('date_before')) {
            $query->where('date_de_naissance', '<', $request->date_before);
        }

        if ($request->filled('date_start') && $request->filled('date_end')) {
            $query->whereBetween('date_de_naissance', [
                $request->date_start,
                $request->date_end
            ]);
        }

        // 📅 Filtre date création
        if ($request->filled('created_after')) {
            $query->where('created_at', '>', $request->created_after);
        }

        if ($request->filled('created_before')) {
            $query->where('created_at', '<', $request->created_before);
        }

        if ($request->filled('created_start') && $request->filled('created_end')) {
            $query->whereBetween('created_at', [
                $request->created_start,
                $request->created_end
            ]);
        }

        $perPage = $request->get('per_page', 35);

        return response()->json($query->latest()->paginate($perPage));
    }

    public function show($id)
    {
        return response()->json(Patient::findOrFail($id));
    }

    public function store(Request $request)
    {
        $incomingFields = $request->validate([
            'noms_prenoms' => 'required|string|max:200',
            'date_de_naissance' => 'nullable|date',
            'lieu_de_naissance' => 'nullable|string|max:200',
            'sexe' => 'nullable|string|max:200',
            'profession' => 'nullable|string|max:200',
            'adresse' => 'nullable|string|max:255',
            'ethnie' => 'nullable|string|max:150',
            'situation_matrimoniale' => 'nullable|string|max:195',

            'motif_de_consultation' => 'nullable|string',
            'histoire_de_la_maladie' => 'nullable|string',
            'antecedents' => 'nullable|string',
            'examen_clinique' => 'nullable|string',
            'resume_syndromique' => 'nullable|string',
            'hypothese_diagnostic' => 'nullable|string',
            'paraclinique' => 'nullable|string',
            'biologie' => 'nullable|string',
            'imagerie' => 'nullable|string',
            'anopath' => 'nullable|string',
            'diagnostic_positif' => 'nullable|string',
            'conduite_a_tenir' => 'nullable|string',

            'te' => 'nullable|string',
            'poids' => 'nullable|string',
            'taille' => 'nullable|string',
            'pouls' => 'nullable|string',
            'tension_arterielle' => 'nullable|string',
            'glycemie' => 'nullable|string',
        ]);

        $patient = Patient::create($incomingFields);

        return response()->json($patient, 201);
    }

    public function update(Request $request, $id)
    {
        $patient = Patient::findOrFail($id);

        $incomingFields = $request->validate([
            'noms_prenoms' => 'sometimes|string|max:200',
            'date_de_naissance' => 'sometimes|nullable|date',
            'lieu_de_naissance' => 'sometimes|nullable|string|max:200',
            'sexe' => 'sometimes|nullable|string|max:200',
            'profession' => 'sometimes|nullable|string|max:200',
            'adresse' => 'sometimes|nullable|string|max:255',
            'ethnie' => 'sometimes|nullable|string|max:150',
            'situation_matrimoniale' => 'sometimes|nullable|string|max:195',

            'motif_de_consultation' => 'sometimes|nullable|string',
            'histoire_de_la_maladie' => 'sometimes|nullable|string',
            'antecedents' => 'sometimes|nullable|string',
            'examen_clinique' => 'sometimes|nullable|string',
            'resume_syndromique' => 'sometimes|nullable|string',
            'hypothese_diagnostic' => 'sometimes|nullable|string',
            'paraclinique' => 'sometimes|nullable|string',
            'biologie' => 'sometimes|nullable|string',
            'imagerie' => 'sometimes|nullable|string',
            'anopath' => 'sometimes|nullable|string',
            'diagnostic_positif' => 'sometimes|nullable|string',
            'conduite_a_tenir' => 'sometimes|nullable|string',

            'te' => 'sometimes|nullable|string',
            'poids' => 'sometimes|nullable|string',
            'taille' => 'sometimes|nullable|string',
            'pouls' => 'sometimes|nullable|string',
            'tension_arterielle' => 'sometimes|nullable|string',
            'glycemie' => 'sometimes|nullable|string',
        ]);

        $patient->update($incomingFields);

        return response()->json([
            'message' => 'Patient mis à jour avec succès.',
            'data' => $patient
        ]);
    }

    public function destroy($id)
    {
        $patient = Patient::findOrFail($id);
        $patient->delete();

        return response()->json(null, 204);
    }

    public function count()
    {
        return response()->json(['total' => Patient::count()]);
    }
}