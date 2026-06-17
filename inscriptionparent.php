<?php
include("connexion.php");
/** @var mysqli $conn */
// Vérifie si le formulaire est envoyé
if (isset($_POST['submit'])) {

    $prenom = $_POST['prenom'];
    $nom = $_POST['nom'];
    $enfant = $_POST['enfant'];
    $mail = $_POST['mail'];
    $telephone = $_POST['telephone'];
    $motdepasse = $_POST['motdepasse'];
    if (empty($prenom) || empty($nom) || empty($mail) || empty($telephone) || empty($motdepasse)) {
        $erreur = "Veuillez remplir tous les champs !";
    } else {

        $sql = "INSERT INTO parent (prenom,nom, enfant, email, telephone,motdepasse)
            VALUES ('$prenom','$nom', '$enfant', '$mail', '$telephone','$motdepasse')";

        $result = mysqli_query($conn, $sql);

        if ($result) {
            header("Location: 1234.php");
            exit();
        } else {
            echo "erreur";
        }
    }
}
?>

<!DOCTYPE html>
<html lang="fr">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
    <link rel="stylesheet" href="inscriptionparent.css">

    <style>
        fieldset {
            width: 500px;
            /* largeur du cadre */
            margin: 50px auto;
            /* centre le cadre */
            padding: 20px;
            /* espace a l'interieur */
            border: 2px solid gray;
            /* bordure */
            border-radius: 10px;
            box-shadow: 4px 4px 10px rgba(0, 0, 0, 0.3);
            background: rgba(255, 255, 255, 0.85);
            border: none;
        }
    </style>
</head>

<body>
    <fieldset>
        <form name="f" method="post" action="">
            <div class="title">
                <h1><b>Inscription Parent</b></h1>
                <p><b>Creez votre compte pour suivre la scolarite de vos enfants</b></p>
            </div>
            <div class="coordonne">
                <p>Prenom</p><br>
                <input type="text" name="prenom" class="text"><br>
                <p>Nom</p><br>
                <input type="text" name="nom" class="text"><br>
                <p>enfant</p><br>
                <input type="text" name="enfant" class="text"><br>
                <p>Email</p><br>
                <input type="text" name="mail" class="text" onblur="verifmail()"><br>
                <p>Telephone</p><br>
                <input type="text" name="telephone" class="text" oninput="VerifTel()"><br>
                <p>mot de passe</p><br>
                <input type="text" name="motdepasse" class="text"><br>
            </div>
            <input type="submit" name="submit" value="Continuer" class="button" onclick="rediriger()"><br>
            <a href="login.php" class="lien-login">J'ai déjà un compte</a>
        </form>
    </fieldset>
    <script>
        function rediriger() {
            if (f.prenom.value == "") {
                alert("remplir le champ!");
                return false;
            }
            if (f.nom.value == "") {
                alert("remplir le champ!");
                return false;
            }
            if (f.enfant.value == "") {
                alert("remplir le champ!");
                return false;
            }
            if (f.mail.value == "") {
                alert("remplir le champ!");
                return false;
            }
            if (f.telephone.value == "") {
                alert("remplir le champ!");
                return false;
            }
            if (f.motdepasse.value == "") {
                alert("Remplir le mot de passe !");
                return false;
            }
            return true;
        }

        function VerifTel() {
            var num = f.telephone.value;
            if (isNaN(num)) {
                alert("donnez un numero de telephone !");
                f.tel.value = "";
            }
        }

        function verifmail() {
            var m = f.mail.value;
            if (!m.endsWith("@gmail.com")) {
                alert("donner un e-mail valide");
                f.mail.value = "";
            }
        }
    </script>
</body>

</html>