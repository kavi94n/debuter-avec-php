<?php
/*
 * Débuter avec PHP : formulaires, boucles et SELECT
 * Site de covoiturage : formulaire de contact + recherche de trajets par ville de départ.
 */
$cities = ['Paris', 'Orléans', 'Dublin', 'Nice', 'Tours'];

// Liste des voyages possibles.
$travels = [
    ['departure' => 'Paris', 'arrival' => 'Nantes', 'departureTime' => '11:00', 'arrivalTime' => '12:34', 'driver' => 'Thomas'],
    ['departure' => 'Orléans', 'arrival' => 'Nantes', 'departureTime' => '05:15', 'arrivalTime' => '09:32', 'driver' => 'Mathieu'],
    ['departure' => 'Dublin', 'arrival' => 'Tours', 'departureTime' => '07:23', 'arrivalTime' => '08:50', 'driver' => 'Nathanaël'],
    ['departure' => 'Paris', 'arrival' => 'Orléans', 'departureTime' => '03:00', 'arrivalTime' => '05:26', 'driver' => 'Clément'],
    ['departure' => 'Paris', 'arrival' => 'Nice', 'departureTime' => '10:00', 'arrivalTime' => '12:09', 'driver' => 'Audrey'],
    ['departure' => 'Nice', 'arrival' => 'Nantes', 'departureTime' => '10:40', 'arrivalTime' => '13:00', 'driver' => 'Pollux'],
    ['departure' => 'Nice', 'arrival' => 'Tours', 'departureTime' => '11:00', 'arrivalTime' => '16:10', 'driver' => 'Edouard'],
    ['departure' => 'Tours', 'arrival' => 'Amboise', 'departureTime' => '16:00', 'arrivalTime' => '18:40', 'driver' => 'Priscilla'],
    ['departure' => 'Nice', 'arrival' => 'Nantes', 'departureTime' => '12:00', 'arrivalTime' => '16:00', 'driver' => 'Charlotte'],
];

// ---------------------------------------------------------------------------
// Fonctions utilitaires
// ---------------------------------------------------------------------------

// Échappe une valeur avant de l'afficher dans la page (protection contre les failles XSS).
function e(string $value): string
{
    return htmlspecialchars($value, ENT_QUOTES, 'UTF-8');
}

// Lit un champ envoyé en POST : chaîne vide s'il est absent, espaces de début et de fin retirés.
function postValue(string $name): string
{
    $value = $_POST[$name] ?? '';
    return is_string($value) ? trim($value) : '';
}

// ---------------------------------------------------------------------------
// Traitement du formulaire (Exercice 1)
// ---------------------------------------------------------------------------

$form = ['name' => '', 'email' => '', 'phone' => '', 'city' => ''];
$errors = [];
$submitted = ($_SERVER['REQUEST_METHOD'] ?? 'GET') === 'POST';
$results = [];

if ($submitted) {
    // 1. Récupération des valeurs.
    foreach (array_keys($form) as $field) {
        $form[$field] = postValue($field);
    }

    // 2. Vérification : chaque champ obligatoire doit être rempli.
    if ($form['name'] === '') {
        $errors['name'] = 'Veuillez saisir votre nom.';
    } elseif (mb_strlen($form['name']) > 50) {
        $errors['name'] = 'Le nom ne doit pas dépasser 50 caractères.';
    }

    if ($form['email'] === '') {
        $errors['email'] = 'Veuillez saisir votre adresse e-mail.';
    } elseif (filter_var($form['email'], FILTER_VALIDATE_EMAIL) === false) {
        $errors['email'] = 'L\'adresse e-mail n\'est pas valide.';
    }

    if ($form['phone'] === '') {
        $errors['phone'] = 'Veuillez saisir votre numéro de téléphone.';
    } elseif (!preg_match('/^\+?[0-9 .\-]{10,20}$/', $form['phone'])) {
        $errors['phone'] = 'Le numéro de téléphone n\'est pas valide (exemple : 06 12 34 56 78).';
    }

    if ($form['city'] === '') {
        $errors['city'] = 'Veuillez choisir une ville de départ.';
    } elseif (!in_array($form['city'], $cities, true)) {
        // La valeur ne vient pas de notre liste : quelqu'un a modifié le formulaire.
        $errors['city'] = 'La ville choisie n\'est pas proposée.';
        $form['city'] = '';
    }

    // 3. Traitement seulement si tout est correct (Exercice 2) :
    //    on parcourt le tableau et on garde les trajets qui partent de la ville choisie.
    if (empty($errors)) {
        foreach ($travels as $travel) {
            if ($travel['departure'] === $form['city']) {
                $results[] = $travel;
            }
        }
    }
}
?>
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Covoiturage – Rechercher un trajet</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
    <header class="site-header">
        <h1>🚗 Covoit'Facile</h1>
        <p>Trouvez un conducteur au départ de votre ville.</p>
    </header>

    <main class="container">
        <section class="card">
            <h2>Formulaire de contact</h2>

            <?php if ($submitted && !empty($errors)) : ?>
                <div class="alert alert-error" role="alert">
                    <p><strong>Le formulaire est incomplet :</strong></p>
                    <ul>
                        <?php foreach ($errors as $error) : ?>
                            <li><?= e($error) ?></li>
                        <?php endforeach; ?>
                    </ul>
                </div>
            <?php endif; ?>

            <form action="<?= e($_SERVER['PHP_SELF']) ?>" method="post" novalidate>
                <div class="field">
                    <label for="name">Nom <span class="required">*</span></label>
                    <input type="text" id="name" name="name" maxlength="50" required
                           value="<?= e($form['name']) ?>"
                           class="<?= isset($errors['name']) ? 'invalid' : '' ?>">
                    <?php if (isset($errors['name'])) : ?><p class="error"><?= e($errors['name']) ?></p><?php endif; ?>
                </div>

                <div class="field">
                    <label for="email">Adresse e-mail <span class="required">*</span></label>
                    <input type="email" id="email" name="email" required
                           value="<?= e($form['email']) ?>"
                           class="<?= isset($errors['email']) ? 'invalid' : '' ?>">
                    <?php if (isset($errors['email'])) : ?><p class="error"><?= e($errors['email']) ?></p><?php endif; ?>
                </div>

                <div class="field">
                    <label for="phone">Numéro de téléphone <span class="required">*</span></label>
                    <input type="tel" id="phone" name="phone" required placeholder="06 12 34 56 78"
                           value="<?= e($form['phone']) ?>"
                           class="<?= isset($errors['phone']) ? 'invalid' : '' ?>">
                    <?php if (isset($errors['phone'])) : ?><p class="error"><?= e($errors['phone']) ?></p><?php endif; ?>
                </div>

                <div class="field">
                    <label for="city">Ville de départ <span class="required">*</span></label>
                    <select id="city" name="city" required class="<?= isset($errors['city']) ? 'invalid' : '' ?>">
                        <option value="">-- Choisissez une ville --</option>
                        <?php foreach ($cities as $city) : ?>
                            <option value="<?= e($city) ?>" <?= $form['city'] === $city ? 'selected' : '' ?>><?= e($city) ?></option>
                        <?php endforeach; ?>
                    </select>
                    <?php if (isset($errors['city'])) : ?><p class="error"><?= e($errors['city']) ?></p><?php endif; ?>
                </div>

                <p class="hint"><span class="required">*</span> Champs obligatoires</p>
                <button type="submit">Rechercher</button>
            </form>
        </section>

        <?php if ($submitted && empty($errors)) : ?>
            <section class="card">
                <h2>Trajets au départ de <?= e($form['city']) ?></h2>
                <p class="alert alert-success">
                    Merci <?= e($form['name']) ?> ! Le conducteur pourra vous contacter
                    au <?= e($form['phone']) ?> ou à l'adresse <?= e($form['email']) ?>.
                </p>

                <?php if (empty($results)) : ?>
                    <p>Aucun trajet n'est disponible au départ de <?= e($form['city']) ?> pour le moment.</p>
                <?php else : ?>
                    <p><?= count($results) ?> trajet<?= count($results) > 1 ? 's' : '' ?> trouvé<?= count($results) > 1 ? 's' : '' ?> :</p>
                    <div class="table-wrapper">
                        <table>
                            <thead>
                                <tr>
                                    <th scope="col">Départ</th>
                                    <th scope="col">Destination</th>
                                    <th scope="col">Heure de départ</th>
                                    <th scope="col">Heure d'arrivée</th>
                                    <th scope="col">Conducteur</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php foreach ($results as $travel) : ?>
                                    <tr>
                                        <td><?= e($travel['departure']) ?></td>
                                        <td><?= e($travel['arrival']) ?></td>
                                        <td><?= e($travel['departureTime']) ?></td>
                                        <td><?= e($travel['arrivalTime']) ?></td>
                                        <td><?= e($travel['driver']) ?></td>
                                    </tr>
                                <?php endforeach; ?>
                            </tbody>
                        </table>
                    </div>
                <?php endif; ?>
            </section>
        <?php endif; ?>
    </main>

    <footer class="site-footer">
        <p>&copy; <?= date('Y') ?> Covoit'Facile</p>
    </footer>
</body>
</html>
