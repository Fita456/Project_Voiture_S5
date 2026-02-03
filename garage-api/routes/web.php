<?php

use Illuminate\Support\Facades\Route;
use Google\Cloud\Firestore\FirestoreClient;

Route::get('/init-firestore-base', function () {
    $db = new FirestoreClient([
        'projectId'   => env('FIREBASE_PROJECT_ID'),
        'keyFilePath' => base_path(env('FIREBASE_CREDENTIALS')),
    ]);

    $timestamp = now()->toDateTimeString();
    $faker = \Faker\Factory::create('fr_FR');

    // ==================== UTILISATEURS ====================
    $utilisateurs = [
        'user_1' => [
            'nom'          => 'Jean Dupont',
            'email'        => 'jean.dupont@example.com',
            'telephone'    => '+33612345678',
            'adresse'      => '15 Rue de la République, 75001 Paris',
            'mot_de_passe' => '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi',
            'createdAt'    => $timestamp,
            'updatedAt'    => $timestamp,
        ],
        'user_2' => [
            'nom'          => 'Marie Curie',
            'email'        => 'marie.curie@example.com',
            'telephone'    => '+33623456789',
            'adresse'      => '22 Avenue des Champs-Élysées, 75008 Paris',
            'mot_de_passe' => '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi',
            'createdAt'    => $timestamp,
            'updatedAt'    => $timestamp,
        ],
        'user_3' => [
            'nom'          => 'Pierre Martin',
            'email'        => 'pierre.martin@example.com',
            'telephone'    => '+33634567890',
            'adresse'      => '8 Boulevard Saint-Germain, 75005 Paris',
            'mot_de_passe' => '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi',
            'specialite'   => 'Moteur et transmission',
            'createdAt'    => $timestamp,
            'updatedAt'    => $timestamp,
        ],
        'user_4' => [
            'nom'          => 'Sophie Bernard',
            'email'        => 'sophie.bernard@example.com',
            'telephone'    => '+33645678901',
            'adresse'      => '45 Rue du Commerce, 75015 Paris',
            'mot_de_passe' => '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi',
            'createdAt'    => $timestamp,
            'updatedAt'    => $timestamp,
        ]
    ];

    foreach ($utilisateurs as $id => $data) {
        $db->collection('utilisateurs')->document($id)->set($data);
    }

    // ==================== MARQUES ====================
    $marques = [
        'marque_1' => ['nom' => 'Peugeot'],
        'marque_2' => ['nom' => 'Renault'],
        'marque_3' => ['nom' => 'BMW' ],
        'marque_4' => ['nom' => 'Mercedes'],
        'marque_5' => ['nom' => 'Toyota'],
        'marque_6' => ['nom' => 'Volkswagen' ],
        'marque_7' => ['nom' => 'Audi'],
        'marque_8' => ['nom' => 'Citroën'],
    ];

    foreach ($marques as $id => $data) {
        $db->collection('marques')->document($id)->set([
            'nom' => $data['nom'],
            'createdAt' => $timestamp,
            'updatedAt' => $timestamp,
        ]);
    }

    // ==================== SOURCES D'ÉNERGIE ====================
    $sources = [
        'source_1' => ['nom' => 'Essence'],
        'source_2' => ['nom' => 'Diesel'],
        'source_3' => ['nom' => 'Électrique', 'prix_kwh' => 0.18],
        'source_4' => ['nom' => 'Hybride essence'],
        'source_5' => ['nom' => 'Hybride diesel'],
        'source_6' => ['nom' => 'GPL'],
    ];

    foreach ($sources as $id => $data) {
        $db->collection('sources_energie')->document($id)->set([
            'nom' => $data['nom'],
            'createdAt' => $timestamp,
            'updatedAt' => $timestamp,
        ]);
    }

    // ==================== TYPES DE VOITURE ====================
    $types = [
        'type_1' => ['nom' => 'Citadine'],
        'type_2' => ['nom' => 'Berline'],
        'type_3' => ['nom' => 'SUV'],
        'type_4' => ['nom' => 'Break'],
        'type_5' => ['nom' => 'Coupé'],
        'type_6' => ['nom' => 'Utilitaire'],
    ];

    foreach ($types as $id => $data) {
        $db->collection('types_voiture')->document($id)->set([
            'nom' => $data['nom'],
            'createdAt' => $timestamp,
            'updatedAt' => $timestamp,
        ]);
    }

    // ==================== DÉFAUTS ====================
    $defauts = [
        'defaut_1' => [
            'nom_defaut' => 'Problème de freinage',
            'prix_moyen_reparation' => 150.00,
            'temps_reparation_heures' => 3.5,
        ],
        'defaut_2' => [
            'nom_defaut' => 'Problème de batterie',
            'prix_moyen_reparation' => 80.00,
            'temps_reparation_heures' => 2.0,
        ],
        'defaut_3' => [
            'nom_defaut' => 'Problème de pneu',
            'prix_moyen_reparation' => 50.00,
            'temps_reparation_heures' => 1.5,
        ],
        'defaut_4' => [
            'nom_defaut' => 'Vidange et filtre à huile',
            'prix_moyen_reparation' => 70.00,
            'temps_reparation_heures' => 1.0,
        ],
        'defaut_5' => [
            'nom_defaut' => 'Problème de transmission',
            'prix_moyen_reparation' => 300.00,
            'temps_reparation_heures' => 6.0,
        ],
        'defaut_6' => [
            'nom_defaut' => 'Climatisation en panne',
            'prix_moyen_reparation' => 120.00,
            'temps_reparation_heures' => 2.5,
        ],
    ];

    foreach ($defauts as $id => $data) {
        $db->collection('defauts')->document($id)->set([
            'nom_defaut' => $data['nom_defaut'],
            'prix_moyen_reparation' => $data['prix_moyen_reparation'],
            'temps_reparation_heures' => $data['temps_reparation_heures'],
            'createdAt' => $timestamp,
            'updatedAt' => $timestamp,
        ]);
    }

    // ==================== ÉTATS VOITURE ====================
    $etats = [
        'etat_1' => ['nom' => 'En réparation'],
        'etat_2' => ['nom' => 'En attente'],
        'etat_3' => ['nom' => 'Terminé'],
        'etat_4' => ['nom' => 'Annulé'],
        'etat_5' => ['nom' => 'Diagnostic'],
    ];

    foreach ($etats as $id => $data) {
        $db->collection('etats_voiture')->document($id)->set([
            'nom' => $data['nom'],
            'createdAt' => $timestamp,
            'updatedAt' => $timestamp,
        ]);
    }

    // ==================== VOITURES ====================
    $voitures = [
        'voiture_1' => [
            'utilisateur_id' => 'user_1',
            'modele' => '208',
            'marque_id' => 'marque_1',
            'source_energie_id' => 'source_1',
            'matricule' => 'AA-123-BB',
            'type_id' => 'type_1',
        ],
        'voiture_2' => [
            'utilisateur_id' => 'user_1',
            'modele' => 'Clio',
            'marque_id' => 'marque_2',
            'source_energie_id' => 'source_1',
            'matricule' => 'CC-456-DD',
            'type_id' => 'type_1',
        ],
        'voiture_3' => [
            'utilisateur_id' => 'user_2',
            'modele' => 'Serie 3',
            'marque_id' => 'marque_3',
            'source_energie_id' => 'source_2',
            'matricule' => 'EE-789-FF',
            'type_id' => 'type_2',
        ],
        'voiture_4' => [
            'utilisateur_id' => 'user_2',
            'modele' => 'X5',
            'marque_id' => 'marque_3',
            'source_energie_id' => 'source_4',
            'matricule' => 'GG-012-HH',
            'type_id' => 'type_3',
        ],
    ];

    foreach ($voitures as $id => $data) {
        $db->collection('voitures')->document($id)->set([
            'utilisateur_id' => $data['utilisateur_id'],
            'modele' => $data['modele'],
            'marque_id' => $data['marque_id'],
            'source_energie_id' => $data['source_energie_id'],
            'matricule' => $data['matricule'],
            'type_id' => $data['type_id'],
            'createdAt' => $timestamp,
            'updatedAt' => $timestamp,
        ]);
    }

    // ==================== PROBLÈMES VOITURE ====================
    $problemes = [
        'pb_1' => [
            'voiture_id' => 'voiture_1',
            'defaut_id' => 'defaut_1',
            'date_probleme' => now()->subDays(3)->toDateTimeString(),
            'etat_voiture_id' => 'etat_1',
        ],
        'pb_2' => [
            'voiture_id' => 'voiture_2',
            'defaut_id' => 'defaut_4',
            'date_probleme' => now()->subDays(1)->toDateTimeString(),
            'etat_voiture_id' => 'etat_5',
        ],
        'pb_3' => [
            'voiture_id' => 'voiture_3',
            'defaut_id' => 'defaut_6',
            'date_probleme' => now()->subDays(5)->toDateTimeString(),
            'etat_voiture_id' => 'etat_6',
        ],
        'pb_4' => [
            'voiture_id' => 'voiture_4',
            'defaut_id' => 'defaut_3',
            'date_probleme' => now()->subDays(10)->toDateTimeString(),
            'etat_voiture_id' => 'etat_3',
        ],
    ];

    foreach ($problemes as $id => $data) {
        $db->collection('problemes_voiture')->document($id)->set([
            'voiture_id' => $data['voiture_id'],
            'defaut_id' => $data['defaut_id'],
            'date_probleme' => $data['date_probleme'],
            'etat_voiture_id' => $data['etat_voiture_id'],
            'createdAt' => $timestamp,
            'updatedAt' => $timestamp,
        ]);
    }

    // ==================== PAIEMENTS ====================
    $paiements = [
        'paiement_1' => [
            'voiture_id' => 'voiture_1',
            'probleme_id' => 'pb_1',
            'montant' => 450.00,
            'date_paiement' => now()->toDateTimeString(),
        ],
        'paiement_2' => [
            'voiture_id' => 'voiture_4',
            'probleme_id' => 'pb_4',
            'montant' => 120.00,
            'date_paiement' => now()->subDays(8)->toDateTimeString(),
        ],
        'paiement_3' => [
            'voiture_id' => 'voiture_2',
            'probleme_id' => 'pb_2',
            'montant' => 110.00,
            'date_paiement' => now()->addDays(1)->toDateTimeString(),
        ],
    ];

    foreach ($paiements as $id => $data) {
        $db->collection('paiements')->document($id)->set([
            'voiture_id' => $data['voiture_id'],
            'probleme_id' => $data['probleme_id'],
            'montant' => $data['montant'],
            'date_paiement' => $data['date_paiement'],
            'createdAt' => $timestamp,
            'updatedAt' => $timestamp,
        ]);
    }

    return 'Base Firestore initialisée avec succès avec des données de test enrichies!';
});