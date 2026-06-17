<?php
include("connexion.php");
/** @var mysqli $conn */
session_start();
$erreur = ""; // message d'erreur vide au départ

if (isset($_POST['submit'])) {

    $saisie1 = $_POST['saisie1'];
    $saisie2 = $_POST['saisie2'];
    $role    = $_POST['role'];

    if ($role === "parent") {
        $table    = "parent";
        $redirect = "1234.php";
    } elseif ($role === "enseignant") {
        $table    = "enseignant";
        $redirect = "interfaceenseignat1.php";
    } else {
        $erreur = "Veuillez choisir un rôle.";
    }

    if (empty($erreur)) {
        $sql  = "SELECT * FROM $table WHERE email = ? AND motdepasse = ?";
        $stmt = mysqli_prepare($conn, $sql);
        mysqli_stmt_bind_param($stmt, "ss", $saisie1, $saisie2);
        mysqli_stmt_execute($stmt);
        $result = mysqli_stmt_get_result($stmt);

        if ($row = mysqli_fetch_assoc($result)) {

            $_SESSION['role'] = $role;

            if ($role == "parent") {
                $_SESSION['enfant'] = $row['enfant'];
            }

            header("Location: $redirect");
            exit();
        } else {
            // ❌ Compte introuvable → message d'erreur
            $erreur = "Email ou mot de passe incorrect.";
        }

        mysqli_stmt_close($stmt);
    }
}
?>
<!DOCTYPE html>
<html lang="fr">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Connexion</title>
    <link rel="stylesheet" href="inscription.css">
    <style>
        fieldset {
            width: 400px;
            margin: 50px auto;
            padding: 20px;
            border-radius: 10px;
            box-shadow: 4px 4px 10px rgba(0, 0, 0, 0.3);
            background: rgba(255, 255, 255, 0.85);
            border: none;
        }

        .erreur {
            color: red;
            text-align: center;
            font-weight: bold;
        }
    </style>
</head>

<body>
    <fieldset>
        <form name="f" method="post" action="" onsubmit="return rediriger()">
            <IMG src="primconnect.png" class="logo">
            <h3 class="title2">Espace Parents-Enseignants</h3>

            <!-- ✅ Affiche le message d'erreur ici -->
            <?php if (!empty($erreur)): ?>
                <p class="erreur"><?= $erreur ?></p>
            <?php endif; ?>

            <div class="mail">
                Email<br>
                <input type="email" class="saisie1" name="saisie1"><br>
            </div>
            <div class="password">
                Mot de passe<br>
                <input type="password" class="saisie2" name="saisie2"><br>
            </div>
            <div class="choix">
                <!-- ✅ Les valeurs radio sont corrigées -->
                <input type="radio" name="role" id="enseignant" value="enseignant"> <b>Enseignant</b>
                <input type="radio" name="role" id="parent" value="parent" checked> <b>Parent</b><br>
            </div>
            <div class="inscription">
                <input type="submit" name="submit" value="Se connecter" class="connecter"><br>
            </div>
        </form>
    </fieldset>

    <script>
        function rediriger() {
            if (f.saisie1.value == "") {
                alert("Veuillez remplir l'email");
                return false;
            }
            if (f.saisie2.value == "") {
                alert("Veuillez remplir le mot de passe");
                return false;
            }
            return true;
        }
    </script>
</body>

</html>