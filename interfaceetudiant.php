<?php
include("connexion.php");
session_start();

$message = "";

if (isset($_POST['rejoindre'])) {

    $code = trim($_POST['code']);

    if (empty($code)) {
        $message = "Veuillez entrer un code";
    } else {

        // trouver classe
        $sql = "SELECT id FROM classe WHERE code=?";
        $stmt = mysqli_prepare($conn, $sql);
        mysqli_stmt_bind_param($stmt, "s", $code);
        mysqli_stmt_execute($stmt);
        $result = mysqli_stmt_get_result($stmt);

        if ($row = mysqli_fetch_assoc($result)) {

            $id_classe = $row['id'];
            $_SESSION['id_classe'] = $id_classe;

            // 👇 enfant depuis parent
            $enfant = $_SESSION['enfant'];

            $check = "SELECT id FROM inscription WHERE id_classe=? AND nom_etudiant=?";
            $st = mysqli_prepare($conn, $check);
            mysqli_stmt_bind_param($st, "is", $id_classe, $enfant);
            mysqli_stmt_execute($st);
            $r = mysqli_stmt_get_result($st);

            if (!mysqli_fetch_assoc($r)) {

                $insert = "INSERT INTO inscription (id_classe, nom_etudiant) VALUES (?, ?)";
                $st2 = mysqli_prepare($conn, $insert);
                mysqli_stmt_bind_param($st2, "is", $id_classe, $enfant);
                mysqli_stmt_execute($st2);
            }

            $message = "Classe ouverte avec succès";
        } else {
            $message = "Code invalide";
        }
    }
}
?>
<!DOCTYPE html>
<html lang="fr">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Tableau de bord</title>

    <style>
        * {
            box-sizing: border-box;
            margin: 0;
            padding: 0;
            font-family: 'Segoe UI', sans-serif;
        }

        body {
            background: #f4f6f9;
        }

        /* NAVBAR */
        .navigateur {
            position: fixed;
            top: 0;
            left: 0;
            right: 0;
            height: 60px;
            background: white;
            display: flex;
            align-items: center;
            justify-content: space-between;
            padding: 0 20px;
            border-bottom: 1px solid #ddd;
        }

        .navigateur h3 {
            color: #185FA5;
        }

        .search-container button {
            background: #185FA5;
            color: white;
            border: none;
            padding: 8px 12px;
            border-radius: 8px;
            cursor: pointer;
        }

        .search-container a {
            text-decoration: none;
            font-size: 18px;
        }

        /* MAIN */
        .main-content {
            margin-top: 80px;
            padding: 20px;
        }

        /* TABS */
        .tabs {
            display: flex;
            gap: 10px;
            border-bottom: 1px solid #ddd;
            margin-bottom: 20px;
        }

        .tab {
            padding: 10px;
            cursor: pointer;
            color: #555;
        }

        .tab.active {
            color: #185FA5;
            border-bottom: 2px solid #185FA5;
            font-weight: bold;
        }

        .tab-content {
            display: none;
        }

        .tab-content.active {
            display: block;
        }

        /* POPUP */
        .popup {
            display: none;
            position: fixed;
            inset: 0;
            background: rgba(0, 0, 0, 0.5);
            justify-content: center;
            align-items: center;
        }

        .popup.active {
            display: flex;
        }

        .box {
            background: white;
            padding: 20px;
            border-radius: 10px;
            width: 300px;
        }

        .box-actions {
            display: flex;
            gap: 10px;
            margin-top: 10px;
        }

        input {
            width: 100%;
            padding: 8px;
            margin-top: 10px;
        }

        button {
            cursor: pointer;
        }

        /* TOAST */
        #toast {
            position: fixed;
            bottom: 20px;
            right: 20px;
            background: #185FA5;
            color: white;
            padding: 10px 15px;
            border-radius: 8px;
            display: none;
        }
    </style>
</head>

<body>
    <form method="post">
        <!-- NAVBAR -->
        <nav class="navigateur">
            <h3>Tableau de bord</h3>
            <div class="search-container">
                <button type="button" onclick="openBox()">+ rejoindre un cours</button>
                <a href="#" onclick="deconnexion()">🔒</a>
            </div>
        </nav>

        <!-- MAIN -->
        <div class="main-content">

            <!-- TABS -->
            <div class="tabs">
                <span class="tab active" onclick="showTab('emploi-temps', this)">Emploi du temps</span>
                <span class="tab" onclick="showTab('emploi-devoirs', this)">Devoirs</span>
                <span class="tab" onclick="showTab('notes', this)">Notes</span>
                <span class="tab" onclick="showTab('remarque', this)">Remarque</span>
                <span class="tab" onclick="showTab('cours-pdf', this)">cours(PDF)</span>
            </div>

            <!-- CONTENT -->
            <div id="emploi-temps" class="tab-content active">Emploi du temps</div>
            <div id="emploi-devoirs" class="tab-content">Devoirs</div>
            <div id="notes" class="tab-content">Notes</div>
            <div id="remarque" class="tab-content">Remarque</div>
            <div id="cours-pdf" class="tab-content">PDF</div>

        </div>

        <!-- POPUP -->
        <div id="popup" class="popup">
            <div class="box">

                <h3>Rejoindre un cours</h3>

                <input type="text" name="code" id="code" placeholder="Entrez le code">

                <div class="box-actions">
                    <button type="submit" name="rejoindre">Valider</button>
                    <button type="button" onclick="closeBox()">Annuler</button>
                </div>
            </div>
        </div>

        <!-- TOAST -->
        <div id="toast"></div>

        <script>
            console.log("JS chargé");

            function showTab(id, el) {
                document.querySelectorAll('.tab-content').forEach(t => t.classList.remove('active'));
                document.querySelectorAll('.tab').forEach(t => t.classList.remove('active'));

                document.getElementById(id).classList.add('active');
                el.classList.add('active');
            }

            function openBox() {
                document.getElementById('popup').style.display = 'flex';
            }

            function closeBox() {
                document.getElementById('popup').style.display = 'none';
            }

            function verifierCode() {
                const code = document.getElementById('code').value.trim();

                if (!code) {
                    showToast("Veuillez entrer un code");
                    return;
                }

                showToast("Cours '" + code + "' rejoint !");
                document.getElementById('code').value = '';
            }

            function showToast(msg) {
                const toast = document.getElementById('toast');
                toast.textContent = msg;
                toast.style.display = 'block';

                setTimeout(() => {
                    toast.style.display = 'none';
                }, 2500);
            }

            function deconnexion() {
                if (confirm("Voulez-vous vous déconnecter ?")) {
                    window.location.href = "login.html";
                }
            }
        </script>
    </form>
</body>

</html>