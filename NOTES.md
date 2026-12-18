# NOTES du binôme

## Le binôme

|            | Nom et prénom            | Numéro d'étudiant | Identifiant GitHub ou GitLab |
| ---------- | ------------------------ | ----------------- | ---------------------------- |
| Étudiant A | NJATOSOA Abrahama Mavana | ETU 4792          | https://github.com/NMavana   |
| Étudiant B | ANDRYRAKOTO Diary Messi  | ETU 5068          | https://github.com/diary5009 |

Adresse du dépôt public : https://github.com/NMavana/cantine-s3-NJATOSOA-ANDRYRAKOTO.git

---

## Aide-mémoire

### Flight : lire un formulaire et réafficher la page

```php
Flight::route('POST /reserver', function () {
    $donnees = Flight::request()->data->getData();   // tableau : nom du champ => valeur
    $client = $donnees['client'] ?? '';              // '' si le champ est absent

    // ... contrôles, enregistrement ...

    Flight::render('accueil', [
        // mêmes clés que dans la route GET / : reservations, menus, message, type, saisie, dateJour
    ]);
});

Flight::route('POST /annuler/@id', function (string $id) {
    // $id vient de l'adresse : /annuler/6 donne '6'
});
```

### PDO : requête préparée

```php
$pdo = Database::connexion();

$stmt = $pdo->prepare('SELECT prix FROM menus WHERE code = :code');
$stmt->execute([':code' => $menu]);
$prix = $stmt->fetchColumn();        // false si aucune ligne

$stmt = $pdo->prepare('SELECT * FROM reservations WHERE id = :id');
$stmt->execute([':id' => $id]);
$ligne = $stmt->fetch();             // tableau, ou false si aucune ligne
```

- `INSERT` et `UPDATE` : même principe, avec `execute([...])`. `$pdo->lastInsertId()` donne le numéro créé.
- `SUM(colonne)` additionne, `COALESCE(SUM(colonne), 0)` donne 0 quand il n'y a aucune ligne.
- Les dates `AAAA-MM-JJ` se comparent comme du texte : `'2026-03-10' <= '2026-03-12'` est vrai, en PHP comme en SQL.

### Dates en PHP

```php
// Écart en jours entre deux dates (négatif si la seconde est avant la première)
$a = new DateTime('2026-03-02');
$b = new DateTime('2026-03-10');
$ecart = (int) $a->diff($b)->format('%r%a');      // 8

// Vérifier qu'une date existe vraiment
$d = DateTime::createFromFormat('!Y-m-d', $texte);
$valide = $d !== false && $d->format('Y-m-d') === $texte;   // 2026-02-30 : faux

// Passer au jour suivant
$jour = new DateTime('2026-03-10');
$jour->modify('+1 day');                           // 2026-03-11
```

### Argent : entiers seulement

```php
$dixPourCent = intdiv($montant * 10, 100);   // division entière : pas de virgule
```

Pour l'arrondi à la centaine supérieure, les résultats à obtenir sont : 4 950 → 5 000, 5 000 → 5 000, 5 001 → 5 100.
Cherchez une méthode avec `intdiv` ou avec `%` (le reste de la division), puis vérifiez-la sur ces trois valeurs.

---

## Nos décisions

- R1 et R2 sont validées avant R3 et R4 dans la route `POST /reserver`, dans `public/index.php`.
- R3 vérifie la date du jour reçue du formulaire et impose que le premier jour soit au moins à deux jours.
- R4 parcourt chaque jour de la période et interroge uniquement les réservations avec `statut = 'confirmee'` ; les lignes annulées ne participent pas à la somme.

---

## Réponses aux questions de réflexion

### Niveau 1

1. Les contrôles du navigateur améliorent l'expérience, mais ils peuvent être contournés avec des outils HTTP ou désactivés. Le serveur doit donc reprendre toutes les validations sur les données reçues.
2. Dans R4, la requête SQL filtre avec `statut = 'confirmee'`, donc une réservation annulée est exclue. Si on l'oubliait, Mme Hanta verrait des places plus occupées qu'elles ne le sont réellement, avec des refus alors que la cuisine dispose encore de capacité.
3. L'ordre fixe permet d'afficher une seule erreur et de rendre le comportement prévisible. Par exemple, un client absent avec 51 couverts viole R1 sur le nom et R1 sur les couverts ; l'entrée est refusée par R1 sans passer à R2/R3/R4. De même, une date dépassant 5 jours avec un début trop proche peut faire apparaître R2 en premier.

### Niveau 2

1. Les Ariary sont stockés en entiers pour éviter les erreurs de précision des nombres flottants. En PHP, `0.1 + 0.2 == 0.3` donne `false`, car ces décimaux ne sont pas représentés exactement en binaire ; garder l'argent en unités entières rend les calculs prévisibles.
2. Le statut conserve l'historique de la réservation au lieu d'effacer la ligne. Une suppression ferait perdre notamment le montant d'origine et les dates/statut liés à l'annulation, ce qui empêche aussi de savoir quelles places ont été libérées.
3. Passer la date du jour en paramètre rend les tests déterministes et permet de rejouer les mêmes cas sans dépendre de la date réelle de la machine. On peut aussi tester facilement les limites de remboursement en choisissant la date qui donne exactement l'écart voulu.
