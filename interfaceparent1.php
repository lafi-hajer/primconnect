<?php
include("connexion.php");
/** @var mysqli $conn */
session_start();
$erreur = "";
$success = "";
if (isset($_POST['rejoindre'])) {

    $code   = $_POST['code1'];

    if (empty($code)) {
        $erreur = "Veuillez remplir tous les champs";
    } else {

        // chercher la classe
        $sql = "SELECT id FROM classe WHERE code=?";
        $stmt = mysqli_prepare($conn, $sql);
        mysqli_stmt_bind_param($stmt, "ss", $niveau, $code);
        mysqli_stmt_execute($stmt);
        $result = mysqli_stmt_get_result($stmt);

        if ($row = mysqli_fetch_assoc($result)) {

            // ✅ juste stocker la classe dans la session
            $_SESSION['id_classe'] = $row['id'];

            $success = "Classe ouverte avec succès";
        } else {
            $erreur = "Classe introuvable";
        }
    }
}
function showEmploiTemps($conn, $id_classe)
{
    $sql = "SELECT * FROM emploi_temps WHERE id_classe = ?";
    $stmt = mysqli_prepare($conn, $sql);
    mysqli_stmt_bind_param($stmt, "i", $id_classe);
    mysqli_stmt_execute($stmt);
    $result = mysqli_stmt_get_result($stmt);

    while ($row = mysqli_fetch_assoc($result)) {

        echo '
        <div class="file-item">

            <div class="file-badge">PDF</div>

            <div style="flex:1">
                <div class="file-name">' . basename($row['emploi_pdf']) . '</div>
            </div>

            <a href="' . $row['emploi_pdf'] . '" target="_blank" class="btn-open">
                Ouvrir
            </a>

            <form method="post" style="display:inline;">
                <input type="hidden" name="id_emploi" value="' . $row['id'] . '">

                
            </form>

        </div>';
    }
}
?>
<!DOCTYPE html>
<html lang="fr">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Tableau de bord</title>
    <link rel="stylesheet" href="interfaceprent.css">
</head>

<body>
    <script src="parent1.js"></script>
    <form name="f" method="post" action="" enctype="multipart/form-data">
        <nav class="navigateur">
            <h3>Tableau de bord</h3>
            <div class="search-container">
                <button onclick="openBox1()">Rejoindre un cours</button>
                <a href="#" onclick="deconnexion()" title="Déconnexion">🔒</a>
            </div>
        </nav>

        <div class="main-content">
            <div class="tabs">
                <span class="tab active" onclick="showTab('emploi-temps', this)">Emploi du temps</span>
                <span class="tab" onclick="showTab('emploi-devoirs', this)">Emploi de devoirs</span>
                <span class="tab" onclick="showTab('notes', this)">Notes</span>
                <span class="tab" onclick="showTab('remarque', this)">Remarque</span>
                <span class="tab" onclick="showTab('cours-pdf', this)">Cours &amp; devoirs (PDF)</span>
            </div>
            <!--emoloi du temps-->
            <div id="emploi-temps" class="tab-content active">
                <?php
                if (isset($_SESSION['id_classe'])) {
                    showEmploiTemps($conn, $_SESSION['id_classe']);
                }
                ?>
            </div>
            <!--emploi du devoir-->
            <div id="emploi-devoirs" class="tab-content">
                <?php
                if (isset($_SESSION['id_classe'])) {
                    showEmploiDevoir($conn, $_SESSION['id_classe']);
                }
                ?>
            </div>
            <!--notes-->
            <div id="notes" class="tab-content">
            </div>
            <!--remarque-->
            <div id="remarque" class="tab-content">
            </div>
            <!--courspdf-->
            <div id="cours-pdf" class="tab-content">
                <?php
                if (isset($_SESSION['id_classe'])) {
                    showCours($conn, $_SESSION['id_classe']);
                }
                ?>
            </div>
        </div>
        <!-- POPUP -->
        <div id="popup1" class="popup1">
            <div class="box">
                <div class="popup-header">
                    <h3>Rejoindre un cours</h3>
                    <button type="button" class="btn-close" onclick="closeBox1()">✕</button>
                </div>
                <div class="field-group">
                    <label>Code du cours</label>
                    <input type="text" name="code1" id="inp-code1" placeholder="code">
                    <span class="err-msg" id="err-code1">Veuillez entrer le code du cours.</span>
                </div>
                <div class="box-actions">
                    <button type="submit" name="rejoindre" class="btn-valider" onclick="rejoindreValider()">Valider</button>
                    <button type="button" class="btn-fermer" onclick="closeBox1()">Annuler</button>
                </div>
            </div>
        </div>

        <div class="toast" id="toast"></div>

        <script src="interfaceparent1.js"></script>
        <script>
            function openBox1() {
                document.getElementById('popup1').style.display = 'flex';
            }

            function closeBox1() {
                document.getElementById('popup1').style.display = 'none';
            }

            /*function rejoindreValider() {
                const niveau = document.getElementById('inp-niveau1').value.trim();
                const code = document.getElementById('inp-code1').value.trim();
                if (!niveau || !code) {
                    alert('Veuillez remplir tous les champs !');
                    return;
                }
                closeBox1();
                alert('Cours "' + code + '" rejoint avec succès !');
            }*/
        </script>
    </form>
</body>
<?php
if (!empty($erreur)) {
    echo "<script>alert('$erreur');</script>";
}
if (!empty($success)) {
    echo "<script>alert('$success');</script>";
}
?>

</html>