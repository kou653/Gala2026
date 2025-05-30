<?php

namespace App\Imports;

use App\Models\User;
use App\Models\Etudiant;
use Illuminate\Support\Facades\Hash;
use Maatwebsite\Excel\Concerns\ToModel;

class EtudiantImport implements ToModel
{
    /**
    * @param array $row
    *
    * @return \Illuminate\Database\Eloquent\Model|null
    */
    public function model(array $row)
{
    // Vérifie si un étudiant avec ce matricule existe déjà
    if (Etudiant::where('matricule', $row[0])->exists()) {
        return null; // Ignore cette ligne
    }

    // Création du nouvel utilisateur
    $user = User::create([
        'name' => $row[0],
        'email' => $row[3],
        'password' => Hash::make('StudentEs@t1c'),
    ]);

    $user->assignRole('participant');

    // Création de l'étudiant lié à l'utilisateur
    return new Etudiant([
        'matricule'  => $row[0],
        'nom'        => $row[2],
        'prenom'     => $row[3],
        'email'      => 'esatic.student@gmail.com',
        'genre'      => $row[6],
        'classe'     => $row[7],
        'promotion'  => $row[8],
        'user_id'    => $user->id,
    ]);
}

}
