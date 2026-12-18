<?php

declare(strict_types=1);

require __DIR__ . '/../vendor/autoload.php';

use App\Database;
use App\ReservationPrix;

Flight::set('flight.views.path', __DIR__ . '/../views');

// Page d'accueil : formulaire de réservation et liste des réservations.
Flight::route('GET /', function () {
    $pdo = Database::connexion();

    Flight::render('accueil', [
        'reservations' => $pdo->query('SELECT * FROM reservations ORDER BY date_debut, id')->fetchAll(),
        'menus' => $pdo->query('SELECT code, libelle, prix FROM menus ORDER BY prix')->fetchAll(),
        'message' => null,        // texte affiché en haut de page
        'type' => 'succes',       // 'succes' ou 'erreur'
        'saisie' => [],           // valeurs à remettre dans le formulaire
        'dateJour' => '2026-03-02',
    ]);
});

// T1 + T2 : réserver des repas, après validation de R1 puis R2.
Flight::route('POST /reserver', function () {
    $pdo = Database::connexion();
    $donnees = Flight::request()->data->getData();

    $client = trim((string) ($donnees['client'] ?? ''));
    $menu = (string) ($donnees['menu'] ?? '');
    $couvertsTexte = trim((string) ($donnees['couverts'] ?? ''));
    $dateDebut = trim((string) ($donnees['date_debut'] ?? ''));
    $dateFin = trim((string) ($donnees['date_fin'] ?? ''));
    $dateJour = trim((string) ($donnees['date_jour'] ?? ''));

    $saisie = [
        'client' => $client,
        'menu' => $menu,
        'couverts' => $couvertsTexte,
        'date_debut' => $dateDebut,
        'date_fin' => $dateFin,
    ];

    $erreur = null;

    // R1 : saisies correctes.
    $couverts = filter_var($couvertsTexte, FILTER_VALIDATE_INT, [
        'options' => ['min_range' => 1, 'max_range' => 50],
    ]);
    $stmtMenu = $pdo->prepare('SELECT prix FROM menus WHERE code = :code');
    $stmtMenu->execute([':code' => $menu]);
    $prixCouvert = $stmtMenu->fetchColumn();

    if ($client === '' || mb_strlen($client) > 40) {
        $erreur = 'R1 : le nom du client doit contenir de 1 à 40 caractères.';
    } elseif ($couverts === false) {
        $erreur = 'R1 : le nombre de couverts par jour doit être un entier de 1 à 50.';
    } elseif ($prixCouvert === false) {
        $erreur = 'R1 : le menu choisi n\'existe pas.';
    }

    // R2 : dates correctes.
    $dateValide = static function (string $texte): bool {
        $d = DateTime::createFromFormat('!Y-m-d', $texte);

        return $d !== false && $d->format('Y-m-d') === $texte;
    };

    if ($erreur === null) {
        if (!$dateValide($dateDebut) || !$dateValide($dateFin)) {
            $erreur = 'R2 : les dates doivent être au format AAAA-MM-JJ et exister.';
        } elseif ($dateFin < $dateDebut) {
            $erreur = 'R2 : la date de fin ne peut pas être avant la date de début.';
        } else {
            $duree = (int) (new DateTime($dateDebut))->diff(new DateTime($dateFin))->format('%a') + 1;
            if ($duree > 5) {
                $erreur = 'R2 : la durée ne peut pas dépasser 5 jours.';
            }
        }
    }

    // R3 : délai de préparation.
    if ($erreur === null) {
        $jourReference = DateTime::createFromFormat('!Y-m-d', $dateJour);

        if ($jourReference === false || $jourReference->format('Y-m-d') !== $dateJour) {
            $erreur = 'R3 : la date du jour doit être au format AAAA-MM-JJ et exister.';
        } else {
            $premierJour = new DateTime($dateDebut);
            $ecart = (int) $jourReference->diff($premierJour)->format('%r%a');

            if ($ecart < 2) {
                $erreur = 'R3 : le premier jour doit être au moins 2 jours après la date du jour.';
            }
        }
    }

    // R4 : disponibilité pour chaque jour de la période.
    if ($erreur === null) {
        $stmtCouverts = $pdo->prepare(
            'SELECT COALESCE(SUM(couverts), 0)
             FROM reservations
             WHERE statut = :statut
               AND date_debut <= :jour
               AND date_fin >= :jour'
        );

        $jour = new DateTime($dateDebut);
        $dernierJour = new DateTime($dateFin);

        while ($jour <= $dernierJour) {
            $jourTexte = $jour->format('Y-m-d');
            $stmtCouverts->execute([
                ':statut' => 'confirmee',
                ':jour' => $jourTexte,
            ]);
            $dejaReserves = (int) $stmtCouverts->fetchColumn();

            if ($dejaReserves + $couverts > 120) {
                $erreur = 'R4 : la cuisine ne peut pas servir plus de 120 couverts le ' . $jourTexte . '.';
                break;
            }

            $jour->modify('+1 day');
        }
    }

    if ($erreur === null) {
        $montant = ReservationPrix::calculer($couverts, $duree, (int) $prixCouvert, $ecart);
        $stmt = $pdo->prepare(
            'INSERT INTO reservations (client, menu, couverts, date_debut, date_fin, montant, statut, date_reservation)
             VALUES (:client, :menu, :couverts, :date_debut, :date_fin, :montant, :statut, :date_reservation)'
        );
        $stmt->execute([
            ':client' => $client,
            ':menu' => $menu,
            ':couverts' => $couverts,
            ':date_debut' => $dateDebut,
            ':date_fin' => $dateFin,
            ':montant' => $montant,
            ':statut' => 'confirmee',
            ':date_reservation' => $dateJour,
        ]);
        $message = 'Réservation n° ' . $pdo->lastInsertId() . ' enregistrée. Montant : '
            . number_format($montant, 0, '', ' ') . ' Ar.';
        $type = 'succes';
    } else {
        $message = $erreur;
        $type = 'erreur';
    }

    Flight::render('accueil', [
        'reservations' => $pdo->query('SELECT * FROM reservations ORDER BY date_debut, id')->fetchAll(),
        'menus' => $pdo->query('SELECT code, libelle, prix FROM menus ORDER BY prix')->fetchAll(),
        'message' => $message,
        'type' => $type,
        'saisie' => $erreur === null ? [] : $saisie,
        'dateJour' => $dateJour !== '' ? $dateJour : '2026-03-02',
    ]);
});

// T6 : annuler une réservation (R8).
Flight::route('POST /annuler/@id', function (string $id) {
    $pdo = Database::connexion();
    $donnees = Flight::request()->data->getData();
    $dateJour = trim((string) ($donnees['date_jour'] ?? ''));

    $stmt = $pdo->prepare('SELECT * FROM reservations WHERE id = :id');
    $stmt->execute([':id' => (int) $id]);
    $reservation = $stmt->fetch();

    $jourReference = DateTime::createFromFormat('!Y-m-d', $dateJour);
    $dateJourValide = $jourReference !== false && $jourReference->format('Y-m-d') === $dateJour;

    $erreur = null;
    $ecart = 0;

    if ($reservation === false) {
        $erreur = 'R8 : réservation introuvable.';
    } elseif ($reservation['statut'] === 'annulee') {
        $erreur = 'R8 : cette réservation est déjà annulée.';
    } elseif (!$dateJourValide) {
        $erreur = 'R8 : la date du jour doit être au format AAAA-MM-JJ et exister.';
    } else {
        // Écart en jours entre la date du jour et le premier repas (négatif : déjà commencée).
        $ecart = (int) $jourReference->diff(new DateTime($reservation['date_debut']))->format('%r%a');
        if ($ecart < 0) {
            $erreur = 'R8 : la réservation a déjà commencé, annulation impossible.';
        }
    }

    if ($erreur === null) {
        $pourcentage = $ecart >= 7 ? 100 : ($ecart >= 3 ? 50 : 0);
        $remboursement = intdiv((int) $reservation['montant'] * $pourcentage, 100);

        $stmt = $pdo->prepare(
            'UPDATE reservations
             SET statut = :statut, date_annulation = :date_annulation, remboursement = :remboursement
             WHERE id = :id'
        );
        $stmt->execute([
            ':statut' => 'annulee',
            ':date_annulation' => $dateJour,
            ':remboursement' => $remboursement,
            ':id' => $reservation['id'],
        ]);

        $message = 'Réservation n° ' . $reservation['id'] . ' annulée. Remboursement : '
            . number_format($remboursement, 0, '', ' ') . ' Ar (' . $pourcentage . ' %).';
        $type = 'succes';
    } else {
        $message = $erreur;
        $type = 'erreur';
    }

    Flight::render('accueil', [
        'reservations' => $pdo->query('SELECT * FROM reservations ORDER BY date_debut, id')->fetchAll(),
        'menus' => $pdo->query('SELECT code, libelle, prix FROM menus ORDER BY prix')->fetchAll(),
        'message' => $message,
        'type' => $type,
        'saisie' => [],
        'dateJour' => $dateJourValide ? $dateJour : '2026-03-02',
    ]);
});

Flight::start();
