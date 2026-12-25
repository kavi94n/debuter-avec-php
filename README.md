# Débuter avec PHP – Covoit'Facile

Projet d'évaluation « Débuter avec PHP : formulaires, boucles et SELECT ».

Site de covoiturage : l'utilisateur remplit un formulaire de contact, choisit sa ville de départ
et obtient la liste des trajets possibles.

## Contenu

| Fichier | Rôle |
|---|---|
| `index.php` | Formulaire, vérification des données envoyées en POST, recherche et affichage des trajets |
| `style.css` | Mise en page (formulaire, messages d'erreur, tableau des trajets) |

## Lancer le projet

Dans un terminal ouvert dans ce dossier :

```
php -S localhost:8000
```

Puis ouvrir <http://localhost:8000> dans le navigateur.

## Exercice 1 – Formulaire de contact (8 points)

- Champs : nom, adresse e-mail, numéro de téléphone, menu déroulant de la ville de départ
  (Paris, Orléans, Dublin, Nice, Tours). Envoi en `POST`.
- Vérification côté serveur, avant tout traitement :
  - `$_POST[...] ?? ''` et `trim()` : un champ absent ou rempli d'espaces est considéré comme vide ;
  - e-mail vérifié avec `filter_var(..., FILTER_VALIDATE_EMAIL)` ;
  - téléphone vérifié avec une expression régulière (`preg_match`) ;
  - ville vérifiée avec `in_array(..., true)` : seules les 5 villes proposées sont acceptées.
- Informations manquantes : chaque erreur est affichée en haut du formulaire et sous le champ
  concerné ; les valeurs déjà saisies sont conservées.
- Sécurité : toute valeur affichée passe par `htmlspecialchars()` (fonction `e()`), contre les failles XSS.

## Exercice 2 – Trajets possibles (12 points)

- Si le formulaire est valide, une boucle `foreach` parcourt le tableau `$travels` et garde les
  trajets dont la ville de départ (`departure`) est celle choisie.
- Chaque trajet est affiché dans un tableau : ville de départ, destination, heure de départ,
  heure d'arrivée, conducteur.
- Le nombre de trajets trouvés est indiqué ; un message est prévu si aucun trajet ne correspond.

## Tests effectués

| Cas | Résultat attendu |
|---|---|
| Formulaire envoyé vide | 4 messages d'erreur, aucun trajet |
| Téléphone manquant | 1 message d'erreur |
| E-mail invalide (`abc`) | « L'adresse e-mail n'est pas valide. » |
| Ville modifiée à la main (`Lyon`) | « La ville choisie n'est pas proposée. » |
| Nom contenant `<script>` | Texte affiché sans être exécuté |
| Paris | 3 trajets : Thomas, Clément, Audrey |
| Nice | 3 trajets : Pollux, Edouard, Charlotte |
