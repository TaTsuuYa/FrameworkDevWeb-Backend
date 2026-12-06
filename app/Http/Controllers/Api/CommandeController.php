<?php
namespace App\Http\Controllers\Api;
use App\Http\Controllers\Controller;
use App\Models\Commande;
use Illuminate\Http\Request;
class CommandeController extends Controller
{
    public function index()
    {
        return response()->json(Commande::all());
    }
    public function store(Request $r)
    {
        $d = $r->validate(['numero' => 'required|string|max:255', 'client_id' => 'required|integer|exists:clients,id', 'date' => 'required|date', 'total' => 'required|numeric|min:0']);
        return response()->json(Commande::create($d), 201);
    }
    public function update(Request $r, Commande $commande)
    {
        $d = $r->validate(['numero' => 'required|string|max:255', 'client_id' => 'required|integer|exists:clients,id', 'date' => 'required|date', 'total' => 'required|numeric|min:0']);
        $commande->update($d);
        return response()->json($commande);
    }
    public function destroy(Commande $commande)
    {
        $commande->delete();
        return response()->noContent();
    }
}
