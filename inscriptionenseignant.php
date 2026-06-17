<?php
include("connexion.php");
/** @var mysqli $conn */
// Vérifie si le formulaire est envoyé
if (isset($_POST['submit'])) {

    $prenom = $_POST['prenom'];
    $nom = $_POST['nom'];
    $mail = $_POST['mail'];
    $telephone = $_POST['telephone'];
    $motdepasse = $_POST['motdepasse'];
    if (empty($prenom) || empty($nom) || empty($mail) || empty($telephone) || empty($motdepasse)) {
        $erreur = "Veuillez remplir tous les champs !";
    } else {

        $sql = "INSERT INTO enseignant (prenom,nom, email, telephone,motdepasse)
            VALUES ('$prenom','$nom', '$mail', '$telephone','$motdepasse')";

        $result = mysqli_query($conn, $sql);

        if ($result) {
            header("Location: interfaceenseignat1.php");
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
    <link rel="stylesheet" href="inscriptionenseignant.css">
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

        body {
            margin: 0;
            height: 100vh;
            background: radial-gradient(circle at center, #a6d8f7, #e9f5fc 70%);
            height: 1000px;
        }

        .title h1 {
            text-align: center;
            color: blue;
            text-shadow: 2px 2px 5px gray;
        }

        .title p {
            text-align: center;
            color: rgb(104, 103, 103);
            text-shadow: 2px 2px 5px gray;
        }

        p {
            color: black;
            font-size: 20px;
            text-shadow: 2px 2px 5px gray;
        }

        .text {
            border-radius: 10px;
            border-color: rgb(104, 103, 103);
            height: 30px;
            width: 250px;
            box-shadow: 4px 4px 10px rgba(0, 0, 0, 0.3);
        }

        .button {
            background-color: #2563eb bleu moderne;
            width: 250px;
            color: white;
            padding: 12px 25px;
            border: none;
            border-radius: 8px;
            font-size: 16px;
            font-weight: bold;
            cursor: pointer;
            margin-top: 20px;
            /*nba3edha 3al zone de texte eli fougha*/
            box-shadow: 4px 4px 10px gray;
        }

        .connecter {
            font-size: 30px;
        }

        .lien-login {
            display: block;
            margin-top: 15px;
            color: #0066cc;
            text-decoration: none;
            font-size: 15px;
            font-weight: bold;
        }

        .lien-login:hover {
            color: #004999;
            text-decoration: underline;
        }
    </style>
</head>

<body>
    <fieldset>
        <form name="f" method="post" action="">
            <div class="title">
                <h1><b>Inscription Enseignant</b></h1>
                <p><b>Creez votre compte pour gerer votre classe</b></p>
            </div>
            <div class="coordonne">
                <p>Prenom</p><br>
                <input type="text" name="prenom" class="text"><br>
                <p>Nom</p><br>
                <input type="text" name="nom" class="text"><br>
                <p>Email</p><br>
                <input type="text" name="mail" class="text" onblur="verifmail()"><br>
                <p>Telephone</p><br>
                <input type="text" name="telephone" class="text" oninput="VerifTel()"><br>
                <p>Mot de passe</p><br>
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
                f.prenom.focus();
                return false;
            }
            if (f.nom.value == "") {
                alert("remplir le champ!");
                f.nom.focus();
                return false;
            }
            if (f.mail.value == "") {
                alert("remplir le champ!");
                f.mail.focus();
                return false;
            }
            if (f.telephone.value == "") {
                alert("remplir le champ!");
                f.telephone.focus();
                return false;
            }
            if (f.motdepasse.value == "") {
                alert("Remplir le mot de passe !");
                f.motdepasse.focus();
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