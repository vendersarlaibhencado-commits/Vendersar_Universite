<?php
$titrePage  = 'Traitement du formulaire';
$pageActive = 'contact.php';   // pour garder le lien "Contact" actif dans le menu
include 'shared/header.php';

// Fonction pour afficher sans danger les données reçues
function e($valeur)
{
    return htmlspecialchars($valeur, ENT_QUOTES, 'UTF-8');
}

$erreurs = [];
$formulaireRecu = ($_SERVER['REQUEST_METHOD'] === 'POST');

if ($formulaireRecu) {
    // Récupération des données avec $_POST
    $nom       = trim($_POST['nom'] ?? '');
    $prenom    = trim($_POST['prenom'] ?? '');
    $email     = trim($_POST['email'] ?? '');
    $telephone = trim($_POST['telephone'] ?? '');
    $age       = trim($_POST['age'] ?? '');
    $naissance = trim($_POST['naissance'] ?? '');
    $filiere   = trim($_POST['filiere'] ?? '');
    $statut    = trim($_POST['statut'] ?? '');
    $interets  = (isset($_POST['interets']) && is_array($_POST['interets'])) ? $_POST['interets'] : [];
    $message   = trim($_POST['message'] ?? '');

    // Vérification des champs obligatoires
    if ($nom === '')      { $erreurs[] = 'Le nom est obligatoire.'; }
    if ($prenom === '')   { $erreurs[] = 'Le prénom est obligatoire.'; }
    if ($email === '')    { $erreurs[] = 'L\'adresse e-mail est obligatoire.'; }
    elseif (!filter_var($email, FILTER_VALIDATE_EMAIL)) { $erreurs[] = 'L\'adresse e-mail n\'est pas valide.'; }
    if ($filiere === '')  { $erreurs[] = 'Veuillez choisir une faculté ou une filière.'; }
    if ($statut === '')   { $erreurs[] = 'Veuillez indiquer qui vous êtes.'; }
    if ($message === '')  { $erreurs[] = 'Le message est obligatoire.'; }
}
?>

<section class="page-titre">
    <div class="conteneur">
        <h1>Traitement de votre demande</h1>
        <p>Résultat de l'envoi du formulaire de contact.</p>
    </div>
</section>

<section class="section">
    <div class="conteneur conteneur-etroit">

    <?php if (!$formulaireRecu): ?>

        <div class="alerte alerte-erreur">
            <p>Aucune donnée n'a été reçue. Veuillez passer par le formulaire de contact.</p>
        </div>
        <p><a class="btn btn-sombre" href="contact.php">Aller au formulaire</a></p>

    <?php elseif (!empty($erreurs)): ?>

        <div class="alerte alerte-erreur">
            <h2>Informations manquantes</h2>
            <p>Merci de corriger les points suivants :</p>
            <ul>
                <?php foreach ($erreurs as $erreur): ?>
                    <li><?= e($erreur) ?></li>
                <?php endforeach; ?>
            </ul>
        </div>
        <p><a class="btn btn-sombre" href="contact.php">Retourner au formulaire</a></p>

    <?php else: ?>

        <div class="alerte alerte-succes">
            <h2>Merci <?= e($prenom) ?> !</h2>
            <p>Votre demande a bien été reçue. Voici les informations que vous avez saisies :</p>
        </div>

        <table class="recap">
            <tr><th>Nom</th><td><?= e($nom) ?></td></tr>
            <tr><th>Prénom</th><td><?= e($prenom) ?></td></tr>
            <tr><th>E-mail</th><td><?= e($email) ?></td></tr>
            <tr><th>Téléphone</th><td><?= $telephone !== '' ? e($telephone) : 'Non renseigné' ?></td></tr>
            <tr><th>Âge</th><td><?= $age !== '' ? e($age) . ' ans' : 'Non renseigné' ?></td></tr>
            <tr><th>Date de naissance</th><td><?= $naissance !== '' ? e(date('d/m/Y', strtotime($naissance))) : 'Non renseignée' ?></td></tr>
            <tr><th>Filière souhaitée</th><td><?= e($filiere) ?></td></tr>
            <tr><th>Vous êtes</th><td><?= e($statut) ?></td></tr>
            <tr><th>Centres d'intérêt</th>
                <td>
                    <?php
                    if (count($interets) > 0) {
                        $liste = array_map('e', $interets);
                        echo implode(', ', $liste);
                    } else {
                        echo 'Aucun';
                    }
                    ?>
                </td>
            </tr>
            <tr><th>Message</th><td><?= nl2br(e($message)) ?></td></tr>
        </table>

        <p><a class="btn btn-sombre" href="index.php">Retour à l'accueil</a></p>

    <?php endif; ?>

    </div>
</section>

<?php include 'shared/footer.php'; ?>
