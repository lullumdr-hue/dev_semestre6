<?php

namespace Database\Seeders;

use App\Models\Categorie;
use App\Models\Livre;
use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        // ----------------- Utilisateurs de test -----------------
        User::create([
            'name' => 'Admin Principal',
            'email' => 'admin@biblio.test',
            'password' => Hash::make('password'),
            'role' => 'admin',
        ]);

        User::create([
            'name' => 'Sophie Bibliothécaire',
            'email' => 'biblio@biblio.test',
            'password' => Hash::make('password'),
            'role' => 'bibliothecaire',
        ]);

        User::create([
            'name' => 'Ahmed Étudiant',
            'email' => 'etudiant@biblio.test',
            'password' => Hash::make('password'),
            'role' => 'etudiant',
        ]);

        User::create([
            'name' => 'Fatima Étudiante',
            'email' => 'etudiant2@biblio.test',
            'password' => Hash::make('password'),
            'role' => 'etudiant',
        ]);

        // ----------------- Catégories -----------------
        $informatique = Categorie::create(['nom' => 'Informatique']);
        $litterature = Categorie::create(['nom' => 'Littérature']);
        $sciences = Categorie::create(['nom' => 'Sciences']);
        $histoire = Categorie::create(['nom' => 'Histoire']);

        // ----------------- Livres -----------------
        Livre::create([
            'titre' => 'Clean Code',
            'auteur' => 'Robert C. Martin',
            'isbn' => '9780132350884',
            'annee' => 2008,
            'quantite' => 5,
            'categorie_id' => $informatique->id,
        ]);

        Livre::create([
            'titre' => 'Design Patterns',
            'auteur' => 'Gang of Four',
            'isbn' => '9780201633610',
            'annee' => 1994,
            'quantite' => 3,
            'categorie_id' => $informatique->id,
        ]);

        Livre::create([
            'titre' => 'Les Misérables',
            'auteur' => 'Victor Hugo',
            'isbn' => '9782070409228',
            'annee' => 1862,
            'quantite' => 2,
            'categorie_id' => $litterature->id,
        ]);

        Livre::create([
            'titre' => 'Une brève histoire du temps',
            'auteur' => 'Stephen Hawking',
            'isbn' => '9780553380163',
            'annee' => 1988,
            'quantite' => 0, // Volontairement épuisé, pour tester RG4
            'categorie_id' => $sciences->id,
        ]);

        Livre::create([
            'titre' => 'Sapiens : Une brève histoire de l\'humanité',
            'auteur' => 'Yuval Noah Harari',
            'isbn' => '9782226257017',
            'annee' => 2015,
            'quantite' => 4,
            'categorie_id' => $histoire->id,
        ]);
    }
}
