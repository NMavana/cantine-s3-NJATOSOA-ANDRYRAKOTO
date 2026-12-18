# Règles de travail du projet

## Règles du TP (sources)

- `ENONCE.md` : sujet, règles R1 à R8, jeux d'essai, livraison.
- `AIDE-GIT.md` : travail Git du binôme.
- `README.md`, `NOTES.md` : démarrage et aide-mémoire.

## Workflow Git demandé par l'étudiant (prime sur le reste)

- Étudiant A : **ETU 4792**, NJATOSOA Abrahama Mavana.
- **Une branche par tâche** (T1, T2, ... T8), nommée `t<N>-<sujet-court>` (ex. `t3-disponibilite-r4`).
- **Un commit minimum par tâche**, message commençant par le numéro de tâche, selon `ENONCE.md` §7 et `AIDE-GIT.md` :
  `T3 : disponibilité R4`.
- **Commit oui, push non** : ne jamais faire `git push` sans demande explicite.
- **Ne jamais merger dans `main`** sans le feu vert explicite de l'étudiant.
- Faire `git pull` avant de commencer une tâche (une fois le travail du binôme poussé).
- Ne pas modifier `schema.sql` ni `seed.sql` (`ENONCE.md` §9).
- Déclarer chaque usage d'IA dans `journal/journal-ia-ETU4792.md` (`ENONCE.md` §8).

## Règles de code (rappel de `ENONCE.md` §9)

- Requêtes préparées PDO uniquement, jamais de variable collée dans le SQL.
- Argent en entiers (Ariary), division entière (`intdiv`), aucun `round()` sur des flottants.
- Aucune lecture de l'horloge serveur : la date du jour vient du formulaire.
