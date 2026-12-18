# Journal IA : ETU4792

> L'IA est autorisée **à condition d'être déclarée ici**. Un usage non déclaré est sanctionné par une note négative.
> Aucun usage d'IA ? Écrivez « Aucun usage d'IA » dans la section ci-dessous et gardez le fichier.

- **Nom et prénom** : NJATOSOA Abrahama Mavana
- **Numéro d'étudiant** : ETU 4792

## Usages de l'IA

Une ligne par demande.

| N°  | Date       | Outil                           | Demande (résumé)                                                                         | Réponse : gardée, modifiée ou rejetée (pourquoi) | Vérification faite                                                                           | Hash du commit |
| --- | ---------- | ------------------------------- | ---------------------------------------------------------------------------------------- | ------------------------------------------------ | -------------------------------------------------------------------------------------------- | -------------- |
| 1   | 2026-12-18 | SubQ Savant 1.4 Free (OpenCode) | Suggérer une implementation T1 : route POST /reserver, enregistrement montant 0, message | Gardée, relue ligne par ligne                    | php -l + test curl : réservation créée (montant 0, statut confirmee, date_reservation reçue) | 4f9bd50        |
| 2   | 2026-12-18 | SubQ Savant 1.4 Free (OpenCode) | Suggérer une implementation T2 : validations R1 et R2                                    | Gardée, relue ligne par ligne                    | php -l + 14 cas curl (N1-01 à N1-14) : tous conformes                                        | 2ce0b12        |
| 3   | 2026-12-18 | SubQ Savant 1.4 Free (OpenCode) | Vérifier les jeux d'essai du niveau 1 | Gardée | N1-01 à N1-24 conformes | aa5f63e |
| 4   | 2026-12-18 | SubQ Savant 1.4 Free (OpenCode) | Implémenter l'annulation R8 (route /annuler/@id) | Gardée, relue ligne par ligne | php -l + N2-10 à N2-19 conformes (remboursements 100/50/0 %, refus corrects) | c24e238 |
| 5   | 2026-12-18 | SubQ Savant 1.4 Free (OpenCode) | Vérifier les jeux d'essai du niveau 2 (prix et annulations) | Gardée | N2-01 à N2-19 conformes (montants exacts, remboursements 100/50/0 %, refus R8) | b8abec1 |
| 6   | 2026-12-18 | SubQ Savant 1.4 Free (OpenCode) | Vérifier journaux, étiquette et dépôt du niveau 2 | Gardée | Dépôt public, 4 journaux et étiquettes niveau-1/niveau-2 confirmés via gh | d2f2569 |

## Bilan personnel

- Une réponse de l'IA que j'ai trouvée fausse ou incomplète, et comment je l'ai vu :
- Une partie de mon code que je sais expliquer sans l'aide de l'IA :
