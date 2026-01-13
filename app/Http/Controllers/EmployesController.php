<?php

namespace App\Http\Controllers;

use App\Http\Requests\StoreEmployeRequest;
use App\Http\Requests\UpdateEmployerRequest;
use App\Models\Departement;
use App\Models\Employes;
use Exception;

class EmployesController extends Controller
{
    public function index()
    {
        $employes = Employes::with('departement')->paginate(10);
        return view('employes.index', compact('employes'));
    }


    public function create()
    {
        $departements = Departement::all();
        return view('employes.create', compact('departements'));
    }


    public function edit(Employes $employes)
    {
        $departements = Departement::all();
        return view('employes.edit', compact('employes', 'departements'));
    }


    public function store(StoreEmployeRequest $request)
    {
        try {
            $query = Employes::create($request->all());
            if ($query) {
                return redirect()->route('employes.index')->with('success_message', 'Employe ajouté');
            }
        } catch (Exception $e) {
            dd($e);
        }
    }

    public function update(UpdateEmployerRequest $request, Employes $employes)
    {
        try {
            $employes->nom = $request->nom;
            $employes->prenom = $request->prenom;
            $employes->email = $request->email;
            $employes->contact = $request->contact;
            $employes->departement_id = $request->departement_id;
            $employes->montant_journalier = $request->montant_journalier;


            $employes->update();


            return redirect()->route('employes.index')->with('success_message', 'Les informations de l\'employe ont été mise à jour');
        } catch (Exception $e) {
            dd($e);
        }
    }


    public function delete(Employes $employes)
    {
        try {
            $employes->delete();

            return redirect()->route('employes.index')->with('success_message', 'Employ retirer');
        } catch (Exception $e) {
            dd($e);
        }
    }
}
