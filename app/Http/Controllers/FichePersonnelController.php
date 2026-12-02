<?php

namespace App\Http\Controllers;

use App\Models\Employe;
use Illuminate\Http\Request;

class FichePersonnelController extends Controller
{
    public function index(Request $request)
    {
        $employes = Employe::orderBy('nom')->get();

        $employeSelectionne = null;
        if ($request->filled('employe_id')) {
            $employeSelectionne = Employe::with(['user', 'contrats', 'conges', 'paies'])
                ->find($request->employe_id);
        }

        if (!$employeSelectionne) {
            $employeSelectionne = Employe::with(['user', 'contrats', 'conges', 'paies'])
                ->orderBy('nom')
                ->first();
        }

        return view('Administrateur.fichedupersonnel', compact('employes', 'employeSelectionne'));
    }
}
