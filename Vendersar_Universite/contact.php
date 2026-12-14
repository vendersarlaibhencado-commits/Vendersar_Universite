<?php
$titrePage = 'Contact';
$filieres  = require 'shared/filieres.php';
include 'shared/header.php';
?>

<section class="page-titre">
    <div class="conteneur">
        <h1>Contactez-nous</h1>
        <p>Une question sur l'admission ou nos programmes ? Remplissez le formulaire, nous vous répondrons.</p>
    </div>
</section>

<section class="section">
    <div class="conteneur contact-grille">

        <aside class="bloc coordonnees">
            <h2>Coordonnées</h2>
            <p><strong>Adresse</strong><br>Rue Jean Jacques Dessalines<br>Les Cayes, Haïti</p>
            <p><strong>Téléphone</strong><br>+509 4089-9680<br>+509 4777-3364</p>
            <p><strong>Courriel</strong><br><a href="mailto:Vendersar00@gmail.com">Vendersar00@gmail.com</a></p>
        </aside>

        <form class="formulaire" action="traitement.php" method="post">
            <h2>Formulaire de demande d'informations</h2>
            <p class="note">Les champs marqués d'un * sont obligatoires.</p>

            <div class="ligne">
                <div class="champ">
                    <label for="nom">Nom *</label>
                    <input type="text" id="nom" name="nom" placeholder="Votre nom" required>
                </div>
                <div class="champ">
                    <label for="prenom">Prénom *</label>
                    <input type="text" id="prenom" name="prenom" placeholder="Votre prénom" required>
                </div>
            </div>

            <div class="ligne">
                <div class="champ">
                    <label for="email">Adresse e-mail *</label>
                    <input type="email" id="email" name="email" placeholder="exemple@gmail.com" required>
                </div>
                <div class="champ">
                    <label for="telephone">Téléphone</label>
                    <input type="tel" id="telephone" name="telephone" placeholder="+509 0000-0000">
                </div>
            </div>

            <div class="ligne">
                <div class="champ">
                    <label for="age">Âge</label>
                    <input type="number" id="age" name="age" min="10" max="99" placeholder="Ex : 20">
                </div>
                <div class="champ">
                    <label for="naissance">Date de naissance</label>
                    <input type="date" id="naissance" name="naissance">
                </div>
            </div>

            <div class="champ">
                <label for="filiere">Faculté ou filière qui vous intéresse *</label>
                <select id="filiere" name="filiere" required>
                    <option value="">-- Choisissez une filière --</option>
                    <?php foreach ($filieres as $f): ?>
                        <option value="<?= htmlspecialchars($f['nom']) ?>"><?= htmlspecialchars($f['nom']) ?></option>
                    <?php endforeach; ?>
                </select>
            </div>

            <fieldset class="champ">
                <legend>Vous êtes *</legend>
                <label class="option"><input type="radio" name="statut" value="Futur étudiant" required> Futur étudiant</label>
                <label class="option"><input type="radio" name="statut" value="Étudiant actuel"> Étudiant actuel</label>
                <label class="option"><input type="radio" name="statut" value="Parent"> Parent</label>
                <label class="option"><input type="radio" name="statut" value="Autre"> Autre</label>
            </fieldset>

            <fieldset class="champ">
                <legend>Centres d'intérêt</legend>
                <label class="option"><input type="checkbox" name="interets[]" value="Admission"> Admission</label>
                <label class="option"><input type="checkbox" name="interets[]" value="Bourses"> Bourses</label>
                <label class="option"><input type="checkbox" name="interets[]" value="Stages"> Stages</label>
                <label class="option"><input type="checkbox" name="interets[]" value="Vie étudiante"> Vie étudiante</label>
                <label class="option"><input type="checkbox" name="interets[]" value="Formation continue"> Formation continue</label>
            </fieldset>

            <div class="champ">
                <label for="message">Votre message *</label>
                <textarea id="message" name="message" rows="5" placeholder="Écrivez votre message ici..." required></textarea>
                <small id="compteur"></small>
            </div>

            <button type="submit" class="btn btn-sombre">Envoyer ma demande</button>
        </form>
    </div>
</section>

<?php include 'shared/footer.php'; ?>
