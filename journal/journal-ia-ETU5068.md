# Journal IA : ETU5068

> L'IA est autorisée **à condition d'être déclarée ici**. Un usage non déclaré est sanctionné par une note négative.
> Aucun usage d'IA ? Écrivez « Aucun usage d'IA » dans la section ci-dessous et gardez le fichier.

- **Nom et prénom** : ANDRYRAKOTO Diary Messi
- **Numéro d'étudiant** : ETU 5068

## Usages de l'IA

Une ligne par demande.

| N°  | Date | Outil | Demande (résumé) | Réponse : gardée, modifiée ou rejetée (pourquoi) | Vérification faite | Hash du commit |
| --- | ---- | ----- | ---------------- | ------------------------------------------------ | ------------------ | -------------- |
| 1   | 2026-12-18 | GitHub Copilot | Implémenter seule la tâche T3 R3/R4 dans la route existante | Gardée après modification : ajout du contrôle du délai avec date du jour explicite, puis requêtes préparées de somme des couverts confirmés jour par jour | php -l ; base réinitialisée ; tests HTTP N1-15 à N1-24 sélectionnés | e80bffc |
| 2 | 2026-12-18 | GitHub Copilot | Implémenter le calcul du montant T5 (R5, R6, R7) et le brancher à la réservation | Gardée : calcul séparé en classe, calculs en entiers et affichage/enregistrement du montant | Syntaxe PHP ; tests directs et HTTP N2-01 à N2-09 : 9/9, montant vérifié en SQLite | c1ce00f |
| 3 | 2026-12-18 | GitHub Copilot | Tester les jeux du niveau 2, relire la route d'annulation T6 et préparer les réponses T7/T8 | Résultats gardés après vérification : les 19 cas sont conformes ; la relecture T5 par A reste à confirmer | Tests HTTP N2-01 à N2-19, états et remboursements vérifiés dans SQLite ; `0.1 + 0.2 == 0.3` évalué à `false` en PHP | ad1cbb4 |
| 4 | 2026-12-18 | GitHub Copilot | Tenir les journaux T7/T8, préparer le tag et vérifier la branche de niveau 2 | Modifiée : résultats écrits dans le journal ETU5068 ; les deux journaux reflètent la relecture effectivement faite sans attribuer à A une relecture non confirmée | Journaux relus, N2-01 à N2-19 conformes, historique Git et publication contrôlés | e5acf4c |

## Bilan personnel

- Une réponse de l'IA que j'ai trouvée fausse ou incomplète, et comment je l'ai vu :
- Une partie de mon code que je sais expliquer sans l'aide de l'IA :
