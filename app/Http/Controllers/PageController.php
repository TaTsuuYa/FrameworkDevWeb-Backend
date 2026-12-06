<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Fournisseur;
use App\Models\Article;
use App\Models\Client;
use App\Models\Commande;

class PageController extends Controller
{
    public function accueil()
    {
        return view('accueil');
    }

    public function services()
    {
        $services = [
            'Création de sites web',
            'Applications Laravel',
            'Maintenance informatique'
        ];
        return view('services', compact('services'));
    }

    public function contact()
    {
        return view('contact');
    }

    public function fournisseurs()
    {
        $fournisseurs = Fournisseur::withCount('articles')->get();
        return view('fournisseurs', compact('fournisseurs'));
    }

    public function fournisseur_delete(Fournisseur $fournisseur)
    {
        $count = $fournisseur->articles()->count();
        if ($count > 0) {
            return redirect()
                ->route('fournisseurs')
                ->with('error', "Impossible de supprimer « {$fournisseur->nom} » : il est lié à {$count} article(s).");
        }

        $fournisseur->delete();
        return redirect()
            ->route('fournisseurs')
            ->with('success', 'Fournisseur supprimé avec succès.');
    }

    public function articles()
    {
        $articles = Article::with('fournisseur')->get();
        return view('articles', compact('articles'));
    }

    public function clients()
    {
        $clients = Client::withCount('commandes')->get();
        return view('clients', compact('clients'));
    }
    public function commandes()
    {
        $commandes = Commande::with('clientAssocie')->get();
        return view('commandes', compact('commandes'));
    }
}
