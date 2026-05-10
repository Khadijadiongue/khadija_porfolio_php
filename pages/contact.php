<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Contact</title>
    <link rel="stylesheet" href="../Css/style.css">
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Playfair+Display:wght@400;700&display=swap" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">
</head>
<body>
<header>
    <?php 
    $titre_page = "Contactez-moi"; 
    require '../Composants/navigation.php'; 
    require '../Composants/fonctions.php'; 
    $sucess = "";
    $erreur = "";

    if ($_SERVER["REQUEST_METHOD"] == "POST") {
        
        if (isset($_POST["envoyer_message"])) {
            if (!champ_requis($_POST["nom"])) {
                $erreur = "Le nom est obligatoire.";
            } elseif (!champ_requis($_POST["email"])) {
                $erreur = "L'email est obligatoire.";
            } elseif (!filter_var($_POST["email"], FILTER_VALIDATE_EMAIL)) {
                $erreur = "L'email n'est pas valide.";
            } elseif (!champ_requis($_POST["message"])) {
                $erreur = "Le message est obligatoire.";
            } else {
                $sucess = "Votre message a été envoyé avec succès!";
            }
        }
    }
    ?>
</header>

<section class="contact-page">
    <div class="bloc-formulaire">
        <h2>Contact</h2>
        <form method="POST">
            <input type="text" placeholder="Votre nom" name="nom" value="<?php echo $_POST['nom'] ?? ''; ?>">
            <input type="email" placeholder="Votre email" name="email" value="<?php echo $_POST['email'] ?? ''; ?>">
            <input type="text" placeholder="Votre numéro téléphone" name="telephone">
            <textarea placeholder="Votre message" name="message"><?php echo $_POST['message'] ?? ''; ?></textarea>
            <button type="submit" name="envoyer_message">Envoyer</button>
        </form>

        <?php if ($erreur): ?>
            <p style="color: red;"><?php echo $erreur; ?></p>
        <?php endif; ?>
        
        <?php if ($sucess): ?>
            <p style="color: green;"><?php echo $sucess; ?></p>
        <?php endif; ?>
    </div>

    <div class="bloc-formulaire">
        <h2>Demande de Projet</h2>
        <form method="POST">
            <input type="text" placeholder="Nom du projet" name="nom_du_projet">
            <input type="text" placeholder="Type de projet" name="type_de_projet">
            <input type="text" placeholder="Budget" name="budget">
            <textarea placeholder="Décrivez votre demande" name="description"></textarea>
            <button type="submit" name="envoyer_projet">Envoyer</button>
        </form>

        <?php
        if (isset($_POST["envoyer_projet"])) {
            $demande = [
                'nom_du_projet' => nettoyer($_POST["nom_du_projet"] ?? ""),
                'type_de_projet' => nettoyer($_POST["type_de_projet"] ?? ""),
                'description' => nettoyer($_POST["description"] ?? ""),
                'budget' => nettoyer($_POST["budget"] ?? "")
            ];
            
            ?>
            <h3>Récapitulatif de votre demande</h3>
            <p><strong>Nom du projet:</strong> <?php echo $demande['nom_du_projet']; ?></p>
            <p><strong>Type de projet:</strong> <?php echo $demande['type_de_projet']; ?></p>
            <p><strong>Description:</strong> <?php echo $demande['description']; ?></p>
            <p><strong>Budget:</strong> <?php echo $demande['budget']; ?></p>
        <?php } ?>
    </div>
</section>

<footer>
    <h3>Mes réseaux sociaux</h3>
    <div class="reseaux">
        <a href="https://www.tiktok.com/@user6175813877915" target="_blank"><i class="fab fa-tiktok"></i></a>
        <a href="mailto:dionguekhadija35@gmail.com"><i class="fa-solid fa-envelope"></i></a>
        <a href="https://www.snapchat.com/@kdiongue2028967" target="_blank"><i class="fab fa-snapchat"></i></a>
        <a href="https://www.instagram.com/khadijahhhhh__d" target="_blank"><i class="fab fa-instagram"></i></a>
    </div>
</footer>
</body>
</html>