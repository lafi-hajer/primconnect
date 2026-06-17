<?php
include("connexion.php");
/** @var mysqli $conn */
session_start();
$erreur = "";
$success = "";

if (isset($_POST['submit'])) {
    $niveau = $_POST['niveau'];
    $code = $_POST['code'];
    if (empty($niveau) || empty($code)) {
        $erreur = "Veuillez remplir tous les champs !";
    } else {
        $sql = "INSERT INTO classe (niveau, code) VALUES ('$niveau', '$code')";
        $result = mysqli_query($conn, $sql);
        if ($result) {
            $success = "Classe créée avec succès";
        } else {
            $erreur = "Erreur lors de la création.";
        }
    }
}

if (isset($_POST['rejoindre'])) {

    $niveau = $_POST['niveau1'];
    $code   = $_POST['code1'];

    if (empty($niveau) || empty($code)) {
        $erreur = "Veuillez remplir tous les champs";
    } else {

        // chercher la classe
        $sql = "SELECT id FROM classe WHERE niveau=? AND code=?";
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
if (isset($_POST['ajouter_pdf'])) {
    if ($_FILES['pdf']['error'] == 0) {

        $nomFichier = $_FILES['pdf']['name'];
        $tmp = $_FILES['pdf']['tmp_name'];

        $chemin = "uploads/" . $nomFichier;

        move_uploaded_file($tmp, $chemin);

        $id_classe = $_SESSION['id_classe'];

        $sql = "INSERT INTO emploi_temps(id_classe, emploi_pdf)
                VALUES('$id_classe', '$chemin')";

        if (mysqli_query($conn, $sql)) {
            echo "PDF enregistré avec succès";
        } else {
            echo "Erreur SQL";
        }
    } else {
        echo "Aucun fichier sélectionné";
    }
}
if (isset($_POST['ajouter_dvr'])) {

    if ($_FILES['pdf1']['error'] == 0) {

        $nomFichier1 = $_FILES['pdf1']['name'];
        $tmp1 = $_FILES['pdf1']['tmp_name'];

        $chemin1 = "uploads/" . $nomFichier1;

        move_uploaded_file($tmp1, $chemin1);

        $id_classe = $_SESSION['id_classe'];

        $sql = "INSERT INTO emploi_dvr(id_class, emploi_devoir)
                VALUES('$id_classe', '$chemin1')";

        if (mysqli_query($conn, $sql)) {
            echo "PDF enregistré avec succès";
        } else {
            echo "Erreur SQL";
        }
    } else {
        echo "Aucun fichier sélectionné";
    }
}
if (isset($_POST['ajouter_cours'])) {

    if ($_FILES['pdf2']['error'] == 0) {

        $nomFichier2 = $_FILES['pdf2']['name'];
        $tmp2 = $_FILES['pdf2']['tmp_name'];

        $chemin2 = "uploads/" . $nomFichier2;

        move_uploaded_file($tmp2, $chemin2);

        if (move_uploaded_file($tmp2, $chemin2)) {
            echo "upload OK";
        } else {
            echo "upload failed";
        }
        $id_classe = $_SESSION['id_classe'];

        $sql = "INSERT INTO cours_pdf(id_classe, cours_pdf)
                VALUES('$id_classe', '$chemin2')";

        if (mysqli_query($conn, $sql)) {
            echo "PDF enregistré avec succès";
        } else {
            echo "Erreur SQL";
        }
    } else {
        echo "Aucun fichier sélectionné";
    }
}
if (isset($_POST['supprimer_pdf'])) {

    $id_pdf = $_POST['id_pdf'];

    $sql = "SELECT cours_pdf FROM cours_pdf WHERE id = ?";
    $stmt = mysqli_prepare($conn, $sql);
    mysqli_stmt_bind_param($stmt, "i", $id_pdf);
    mysqli_stmt_execute($stmt);

    $result = mysqli_stmt_get_result($stmt);

    if ($row = mysqli_fetch_assoc($result)) {

        if (file_exists($row['cours_pdf'])) {
            unlink($row['cours_pdf']);
        }

        $sql = "DELETE FROM cours_pdf WHERE id = ?";
        $stmt = mysqli_prepare($conn, $sql);
        mysqli_stmt_bind_param($stmt, "i", $id_pdf);
        mysqli_stmt_execute($stmt);

        $success = "PDF supprimé avec succès";
    }
}
if (isset($_POST['supprimer_emploi'])) {

    $id_emploi = $_POST['id_emploi'];

    $sql = "SELECT emploi_pdf FROM emploi_temps WHERE id = ?";
    $stmt = mysqli_prepare($conn, $sql);
    mysqli_stmt_bind_param($stmt, "i", $id_emploi);
    mysqli_stmt_execute($stmt);

    $result = mysqli_stmt_get_result($stmt);

    if ($row = mysqli_fetch_assoc($result)) {

        if (file_exists($row['emploi_pdf'])) {
            unlink($row['emploi_pdf']);
        }

        $sql = "DELETE FROM emploi_temps WHERE id = ?";
        $stmt = mysqli_prepare($conn, $sql);
        mysqli_stmt_bind_param($stmt, "i", $id_emploi);
        mysqli_stmt_execute($stmt);

        $success = "PDF supprimé avec succès";
    }
}
if (isset($_POST['supprimer_devoir'])) {

    $id_devoir = $_POST['id_devoir'];

    $sql = "SELECT emploi_devoir FROM  emploi_dvr WHERE id = ?";
    $stmt = mysqli_prepare($conn, $sql);
    mysqli_stmt_bind_param($stmt, "i", $id_devoir);
    mysqli_stmt_execute($stmt);

    $result = mysqli_stmt_get_result($stmt);

    if ($row = mysqli_fetch_assoc($result)) {

        if (file_exists($row['emploi_devoir'])) {
            unlink($row['emploi_devoir']);
        }

        $sql = "DELETE FROM emploi_dvr WHERE id = ?";
        $stmt = mysqli_prepare($conn, $sql);
        mysqli_stmt_bind_param($stmt, "i", $id_devoir);
        mysqli_stmt_execute($stmt);

        $success = "PDF supprimé avec succès";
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

                <button type="submit" name="supprimer_emploi">
                    Supprimer
                </button>
            </form>

        </div>';
    }
}
function showEmploiDevoir($conn, $id_classe)
{
    $sql = "SELECT * FROM emploi_dvr WHERE id_class = ?";
    $stmt = mysqli_prepare($conn, $sql);
    mysqli_stmt_bind_param($stmt, "i", $id_classe);
    mysqli_stmt_execute($stmt);
    $result = mysqli_stmt_get_result($stmt);

    while ($row = mysqli_fetch_assoc($result)) {

        echo '
        <div class="file-item">

            <div class="file-badge">PDF</div>

            <div style="flex:1">
                <div class="file-name">' . basename($row['emploi_devoir']) . '</div>
            </div>

            <a href="' . $row['emploi_devoir'] . '" target="_blank" class="btn-open">
                Ouvrir
            </a>

            <form method="post" style="display:inline;">
                <input type="hidden" name="id_devoir" value="' . $row['id'] . '">

                <button type="submit" name="supprimer_devoir">
                    Supprimer
                </button>
            </form>

        </div>';
    }
}
function showCours($conn, $id_classe)
{
    $sql = "SELECT * FROM cours_pdf WHERE id_classe = ?";
    $stmt = mysqli_prepare($conn, $sql);
    mysqli_stmt_bind_param($stmt, "i", $id_classe);
    mysqli_stmt_execute($stmt);
    $result = mysqli_stmt_get_result($stmt);

    while ($row = mysqli_fetch_assoc($result)) {

        echo '
        <div class="file-item">

            <div class="file-badge">PDF</div>

            <div style="flex:1">
                <div class="file-name">' . basename($row['cours_pdf']) . '</div>
            </div>

            <a href="' . $row['cours_pdf'] . '" target="_blank" class="btn-open">
                Ouvrir
            </a>

            <form method="post" style="display:inline;">
                <input type="hidden" name="id_pdf" value="' . $row['id'] . '">

                <button type="submit" name="supprimer_pdf">
                    Supprimer
                </button>
            </form>

        </div>';
    }
}
/*if (isset($_POST['ajouter_note'])) {

    $id_etudiant = $_POST['nom'];
    $matiere = $_POST['matiere'];
    $note = $_POST['note'];

    $id_classe = $_SESSION['id_classe'];

    $sql = "INSERT INTO notes(id_classe,id_etudiant,matiere,note)
            VALUES(?,?,?,?)";

    $stmt = mysqli_prepare($conn, $sql);
    mysqli_stmt_bind_param(
        $stmt,
        "issd",
        $id_classe,
        $id_etudiant,
        $matiere,
        $note
    );

    mysqli_stmt_execute($stmt);
}*/
if (isset($_POST['ajouter_note'])) {

    $id_classe = $_SESSION['id_classe'];

    for ($i = 0; $i < count($_POST['id_etudiant']); $i++) {

        $id_etudiant = $_POST['id_etudiant'][$i];
        $matiere = $_POST['matiere'][$i];
        $note = $_POST['note'][$i];

        // جلب اسم الطالب من جدول inscription
        $sql = "SELECT nom_etudiant FROM inscription WHERE id=?";
        $stmt = mysqli_prepare($conn, $sql);
        mysqli_stmt_bind_param($stmt, "i", $id_etudiant);
        mysqli_stmt_execute($stmt);
        $result = mysqli_stmt_get_result($stmt);
        $row = mysqli_fetch_assoc($result);
        $nom_etudiant = $row['nom_etudiant'];

        // إدراج النقطة
        $sql = "INSERT INTO notes (id_classe, nom_etudiant, matiere, note)
                VALUES (?, ?, ?, ?)";

        $stmt = mysqli_prepare($conn, $sql);
        mysqli_stmt_bind_param($stmt, "issd", $id_classe, $nom_etudiant, $matiere, $note);
        mysqli_stmt_execute($stmt);
    }

    echo "<script>alert('Notes enregistrées avec succès');</script>";
}
/*function afficherNotes($conn, $id_classe)
{

    $sql = "SELECT i.nom_etudiant, n.matiere, n.note
            FROM notes n
            JOIN inscription i ON n.nom_etudiant = i.id
            WHERE i.id_classe = ?";

    $stmt = mysqli_prepare($conn, $sql);
    mysqli_stmt_bind_param($stmt, "i", $id_classe);
    mysqli_stmt_execute($stmt);

    $result = mysqli_stmt_get_result($stmt);

    if (!$result) {
        echo "Erreur requête";
        return;
    }

    while ($row = mysqli_fetch_assoc($result)) {
        echo "<tr>";
        echo "<td>" . htmlspecialchars($row['nom_etudiant']) . "</td>";
        echo "<td>" . htmlspecialchars($row['matiere']) . "</td>";
        echo "<td>" . htmlspecialchars($row['note']) . "</td>";
        echo "</tr>";
    }
}*/
?>
<!DOCTYPE html>
<html lang="fr">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Tableau de bord</title>
    <link rel="stylesheet" href="enseignant.css">
    <style>
        * {
            box-sizing: border-box;
            margin: 0;
            padding: 0;
        }

        body {
            font-family: 'Segoe UI', sans-serif;
            background: #f4f6f9;
            color: #1a1a2e;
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
            padding: 0 1.5rem;
            border-bottom: 1px solid #e8eaed;
            z-index: 1000;
        }

        .navigateur h3 {
            font-size: 16px;
            font-weight: 600;
            color: #185FA5;
        }

        .search-container {
            display: flex;
            align-items: center;
            gap: 8px;
        }

        .search-container button {
            background: #185FA5;
            border: none;
            color: white;
            padding: 7px 16px;
            border-radius: 8px;
            font-size: 13px;
            font-weight: 500;
            cursor: pointer;
            width: auto;
        }

        .search-container button:hover {
            background: #0C447C;
        }

        .search-container a {
            display: flex;
            align-items: center;
            justify-content: center;
            width: 34px;
            height: 34px;
            border: 1px solid #e0e0e0;
            border-radius: 8px;
            font-size: 15px;
            text-decoration: none;
            color: #666;
            transition: background 0.15s;
        }

        .search-container a:hover {
            background: #f5f5f5;
        }

        /* MAIN */
        .main-content {
            margin-top: 76px;
            padding: 0;
        }

        /* TABS */
        .tabs {
            display: flex;
            gap: 0;
            border-bottom: 1px solid #e8eaed;
            padding: 0 1.5rem;
            background: white;
            overflow-x: auto;
        }

        .tab {
            padding: 12px 16px;
            font-size: 14px;
            color: #666;
            cursor: pointer;
            border-bottom: 2px solid transparent;
            white-space: nowrap;
            transition: all 0.15s;
            user-select: none;
        }

        .tab:hover {
            color: #1a1a2e;
            background: #f8f9fa;
        }

        .tab.active {
            color: #185FA5;
            border-bottom-color: #185FA5;
            font-weight: 600;
        }

        /* TAB CONTENT */
        .tab-content {
            display: none;
            padding: 1.5rem;
        }

        .tab-content.active {
            display: block;
        }

        /* UPLOAD ZONE */
        .upload-zone {
            border: 2px dashed #c5d5e8;
            border-radius: 12px;
            padding: 2rem;
            text-align: center;
            background: #f8fafd;
            cursor: pointer;
            transition: all 0.15s;
            margin-bottom: 1.5rem;
        }

        .upload-zone:hover {
            border-color: #185FA5;
            background: #EBF3FC;
        }

        .upload-icon {
            width: 48px;
            height: 48px;
            background: #E6F1FB;
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            margin: 0 auto 12px;
            font-size: 20px;
        }

        .upload-title {
            font-size: 15px;
            font-weight: 600;
            color: #1a1a2e;
            margin-bottom: 4px;
        }

        .upload-sub {
            font-size: 13px;
            color: #888;
            margin-bottom: 1rem;
        }

        .btn-upload {
            background: #185FA5;
            color: white;
            border: none;
            padding: 8px 20px;
            border-radius: 8px;
            font-size: 14px;
            font-weight: 500;
            cursor: pointer;
            width: auto;
        }

        .btn-upload:hover {
            background: #0C447C;
        }

        /* FILE LIST */
        .file-list {
            display: flex;
            flex-direction: column;
            gap: 8px;
        }

        .file-item {
            display: flex;
            align-items: center;
            gap: 12px;
            background: white;
            border: 1px solid #e8eaed;
            border-radius: 10px;
            padding: 12px 16px;
            transition: box-shadow 0.15s;
        }

        .file-item:hover {
            box-shadow: 0 2px 8px rgba(0, 0, 0, 0.08);
        }

        .file-badge {
            width: 38px;
            height: 38px;
            background: #FAECE7;
            border-radius: 8px;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 11px;
            font-weight: 700;
            color: #993C1D;
            flex-shrink: 0;
        }

        .file-name {
            font-size: 14px;
            font-weight: 500;
            color: #1a1a2e;
        }

        .file-meta {
            font-size: 12px;
            color: #999;
            margin-top: 2px;
        }

        .btn-open {
            background: transparent;
            border: 1px solid #dde3ec;
            color: #444;
            padding: 6px 14px;
            border-radius: 8px;
            font-size: 13px;
            cursor: pointer;
            flex-shrink: 0;
            width: auto;
        }

        .btn-open:hover {
            background: #f5f5f5;
        }

        /* POPUP */
        .popup {
            display: none;
            position: fixed;
            inset: 0;
            background: rgba(0, 0, 0, 0.45);
            z-index: 2000;
            align-items: center;
            justify-content: center;
        }

        /*.popup.active {
    display: flex;
}*/

        .box {
            background: white;
            border-radius: 14px;
            padding: 1.75rem;
            width: 340px;
            text-align: center;
            box-shadow: 0 10px 40px rgba(0, 0, 0, 0.15);
        }

        .box h3 {
            font-size: 16px;
            font-weight: 600;
            margin-bottom: 1rem;
            color: #1a1a2e;
        }

        .box input[type="text"] {
            width: 100%;
            padding: 10px 14px;
            border: 1px solid #dde3ec;
            border-radius: 8px;
            font-size: 14px;
            margin-bottom: 1rem;
            outline: none;
            transition: border 0.15s;
        }

        .box input[type="text"]:focus {
            border-color: #185FA5;
        }

        .box-actions {
            display: flex;
            gap: 8px;
        }

        .btn-valider {
            flex: 1;
            background: #185FA5;
            color: white;
            border: none;
            padding: 9px;
            border-radius: 8px;
            font-size: 14px;
            font-weight: 500;
            cursor: pointer;
            width: auto;
        }

        .btn-valider:hover {
            background: #0C447C;
        }

        .btn-fermer {
            flex: 1;
            background: transparent;
            border: 1px solid #dde3ec;
            color: #444;
            padding: 9px;
            border-radius: 8px;
            font-size: 14px;
            cursor: pointer;
            width: auto;
        }

        .btn-fermer:hover {
            background: #f5f5f5;
        }

        /* TOAST */
        .toast {
            position: fixed;
            bottom: 1.5rem;
            right: 1.5rem;
            background: #185FA5;
            color: white;
            padding: 10px 18px;
            border-radius: 8px;
            font-size: 13px;
            font-weight: 500;
            display: none;
            z-index: 3000;
            animation: fadeIn 0.2s ease;
        }

        @keyframes fadeIn {
            from {
                opacity: 0;
                transform: translateY(6px);
            }

            to {
                opacity: 1;
                transform: translateY(0);
            }
        }

        /* PLACEHOLDER */
        .placeholder {
            text-align: center;
            padding: 3rem 1rem;
            color: #aaa;
        }

        .placeholder-icon {
            font-size: 36px;
            margin-bottom: 10px;
            opacity: 0.5;
        }

        .placeholder-text {
            font-size: 14px;
        }

        /* GLOBAL BUTTON RESET */
        button {
            font-family: inherit;
        }

        body {
            background: #f4f6fb;
            font-family: 'Segoe UI', sans-serif;
        }

        /* container */
        .table-container {
            margin-top: 30px;
            padding: 20px;
        }

        /* TABLE CARD */
        .table-students {
            width: 100%;
            border-collapse: collapse;
            background: rgb(249, 247, 247);
            border-radius: 16px;
            overflow: hidden;
            box-shadow: 0 10px 25px rgba(0, 0, 0, 0.08);
        }

        /* HEADER */
        .table-students thead {
            background: linear-gradient(135deg, #2d74c4, #4a90e2);
            color: white;
        }

        .table-students th {
            padding: 15px;
            text-align: left;
            font-size: 14px;
            letter-spacing: 1px;
        }

        /* ROWS */
        .table-students td {
            padding: 14px;
            border-bottom: 1px solid #f1f1f1;
            font-size: 14px;
            color: #000
        }

        .table-students tr:hover {
            background: #a0cbf6;
            transition: 0.3s;
        }

        /* INPUT NOTE */
        .note-input {
            width: 70px;
            padding: 6px;
            border-radius: 8px;
            border: 1px solid #ddd;
            outline: none;
            transition: 0.3s;
        }

        .note-input:focus {
            border-color: #4a90e2;
            box-shadow: 0 0 5px rgba(74, 144, 226, 0.3);
        }

        /* BUTTON */
        .save-btn {
            background: #4CAF50;
            color: white;
            border: none;
            padding: 7px 12px;
            border-radius: 10px;
            cursor: pointer;
            transition: 0.3s;
            font-weight: bold;
        }

        .save-btn:hover {
            background: #3e9e45;
            transform: scale(1.05);
        }

        /* small badge effect for note later (optional) */
        .note-badge {
            background: #eef6ff;
            padding: 4px 8px;
            border-radius: 8px;
        }

        .remarque-box {
            background: white;
            padding: 20px;
            border-radius: 15px;
            box-shadow: 0 8px 20px rgba(0, 0, 0, 0.08);
            max-width: 500px;
            margin-top: 20px;
        }

        .remarque-box input,
        .remarque-box textarea {
            width: 100%;
            margin-bottom: 10px;
            padding: 10px;
            border-radius: 10px;
            border: 1px solid #ddd;
            outline: none;
        }

        .remarque-box textarea {
            height: 100px;
            resize: none;
        }

        .remarque-box button {
            width: 100%;
            background: #2d74c4;
            color: white;
            border: none;
            padding: 10px;
            border-radius: 10px;
            cursor: pointer;
            transition: 0.3s;
        }

        .remarque-box button:hover {
            background: #1f5ea8;
        }

        /* COMMENT CARD */
        .remarque-card {
            background: #f7fbff;
            border-left: 5px solid #2d74c4;
            padding: 12px;
            margin-top: 10px;
            border-radius: 10px;
        }

        .popup1 {
            display: none;
            position: fixed;
            inset: 0;
            background: rgba(0, 0, 0, 0.5);
            z-index: 2000;
            align-items: center;
            justify-content: center;
        }

        .popup-header {
            display: flex;
            align-items: center;
            justify-content: space-between;
            margin-bottom: 1rem;
        }

        .popup-header h3 {
            font-size: 15px;
            font-weight: 600;
            margin: 0;
        }

        .btn-close {
            width: 28px;
            height: 28px;
            border: 1px solid #dde3ec;
            background: transparent;
            border-radius: 8px;
            cursor: pointer;
            font-size: 13px;
            color: #666;
        }

        .popup-icon {
            font-size: 32px;
            text-align: center;
            margin-bottom: 1rem;
        }

        .field-group {
            margin-bottom: 12px;
        }

        .field-group label {
            display: block;
            font-size: 12px;
            color: #666;
            margin-bottom: 4px;
            font-weight: 500;
        }

        .field-group input {
            width: 100%;
            padding: 9px 12px;
            border: 1px solid #dde3ec;
            border-radius: 8px;
            font-size: 14px;
            outline: none;
        }

        .field-group input.input-err {
            border-color: #e24b4a;
        }

        .err-msg {
            display: none;
            font-size: 11px;
            color: #e24b4a;
            margin-top: 3px;
        }

        .err-msg.show {
            display: block;
        }

        .ajouter_pdf {
            background-color: #2563eb;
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
    </style>
</head>

<body>
    <script src="interfaceparent1.js"></script>
    <form name="f" method="post" action="" enctype="multipart/form-data">
        <nav class="navigateur">
            <h3>Tableau de bord</h3>
            <div class="search-container">
                <button type="button" onclick="openBox1()">Rejoindre un cours</button>
                <button type="button" onclick="openBox()">+ créer un cours</button>
                <a href="logout.php" onclick="deconnexion()" title="Déconnexion">🔒</a>
            </div>
        </nav>

        <div class="main-content">
            <div class="tabs">
                <span class="tab active" onclick="showTab('emploi-temps', this)">Emploi du temps</span>
                <span class="tab" onclick="showTab('emploi-devoirs', this)">Emploi de devoirs</span>
                <span class="tab" onclick="showTab('notes', this)">Notes</span>
                <span class="tab" onclick="showTab('cours-pdf', this)">Cours &amp; devoirs (PDF)</span>
            </div>
            <!--emoloi du temps-->

            <div id="emploi-temps" class="tab-content active">
                <div class="upload-zone" onclick="document.getElementById('input-edt').click()">

                    <div class="upload-icon">📅</div>
                    <div class="upload-title">Importer l'emploi du temps</div>
                    <div class="upload-sub">Cliquez ou glissez un fichier PDF</div>

                    <button type="button" class="btn-upload"
                        onclick="event.stopPropagation(); document.getElementById('input-edt').click()">
                        Choisir un fichier
                    </button>

                    <input type="file"
                        name="pdf"
                        id="input-edt"
                        accept=".pdf"
                        style="display:none">
                </div>

                <br>

                <button type="submit" name="ajouter_pdf" class="ajouter_pdf">
                    Enregistrer
                </button>
                <?php
                if (isset($_SESSION['id_classe'])) {
                    showEmploiTemps($conn, $_SESSION['id_classe']);
                }
                ?>

            </div>
            <!--emploi du devoir-->
            <div id="emploi-devoirs" class="tab-content">
                <div class="upload-zone" onclick="document.getElementById('input-dvr').click()">
                    <div class="upload-icon">📋</div>
                    <div class="upload-title">Importer l'emploi des devoirs</div>
                    <div class="upload-sub">Cliquez ou glissez un fichier PDF</div>
                    <button class="btn-upload" onclick="event.stopPropagation(); document.getElementById('input-dvr').click()">
                        Choisir un fichier
                    </button>
                    <input type="file"
                        name="pdf1"
                        id="input-dvr"
                        accept=".pdf"
                        style="display:none">
                </div>
                <!--<div class="file-list" id="list-dev">
                    <div class="placeholder">
                        <div class="placeholder-icon">📋</div>
                        <div class="placeholder-text">Aucun fichier importé</div>
                    </div>
                </div>-->
                <br>

                <button type="submit" name="ajouter_dvr" class="ajouter_pdf">
                    Enregistrer
                </button>
                <?php
                if (isset($_SESSION['id_classe'])) {
                    showEmploiDevoir($conn, $_SESSION['id_classe']);
                }
                ?>
            </div>
            <!--notes-->
            <div id="notes" class="tab-content">
                <h3>Liste des étudiants de la classe</h3>

                <?php if (!isset($_SESSION['id_classe'])) { ?>
                    <p style="color:red;">Vous devez rejoindre une classe d'abord.</p>
                <?php } else { ?>
                    <form method="post">
                        <div class="table-container">

                            <table class="table-students">
                                <tr>
                                    <th>Étudiant</th>
                                    <th>Matière</th>
                                    <th>Note</th>
                                </tr>

                                <?php
                                $sql = "SELECT id, nom_etudiant FROM inscription WHERE id_classe=?";
                                $stmt = mysqli_prepare($conn, $sql);
                                mysqli_stmt_bind_param($stmt, "i", $_SESSION['id_classe']);
                                mysqli_stmt_execute($stmt);
                                $result = mysqli_stmt_get_result($stmt);

                                while ($row = mysqli_fetch_assoc($result)) {
                                ?>
                                    <tr>
                                        <td>
                                            <?php echo $row['nom_etudiant']; ?>
                                        </td>
                                        <td>
                                            <input type="text" name="matiere[]" class="input-box" required>
                                            <input type="hidden" name="id_etudiant[]" value="<?php echo $row['id']; ?>">
                                        </td>

                                        <td>
                                            <input type="number" name="note[]" step="0.25" class="input-box" required>
                                        </td>
                                    </tr>
                                <?php } ?>

                            </table>
                            <button type="submit" name="ajouter_note" class="ajouter_pdf">enregistrer</button>
                        </div>
                    </form>

                <?php } ?>
            </div>
            <!--remarque-->
            <!--courspdf-->
            <div id="cours-pdf" class="tab-content">
                <div class="upload-zone" onclick="document.getElementById('input-pdf').click()">
                    <div class="upload-icon">📄</div>
                    <div class="upload-title">Importer un cours ou devoir</div>
                    <div class="upload-sub">Cliquez ou glissez un fichier PDF</div>
                    <button class="btn-upload" onclick="event.stopPropagation(); document.getElementById('input-pdf').click()">
                        Choisir un fichier
                    </button>
                    <input type="file" name="pdf2" id="input-pdf" accept=".pdf" style="display:none">
                </div>
                <br>
                <button type="submit" name="ajouter_cours" class="ajouter_pdf">
                    Enregistrer
                </button>
                <div class="file-list" id="list-pdf">
                    <?php
                    if (isset($_SESSION['id_classe'])) {
                        showCours($conn, $_SESSION['id_classe']);
                    }
                    ?>
                </div>
                <!--<div class="file-list" id="list-pdf">
                    <div class="placeholder">
                        <div class="placeholder-icon">📄</div>
                        <div class="placeholder-text">Aucun fichier importé</div>
                    </div>
                </div>-->
            </div>
        </div>

        <!-- POPUP -->
        <div id="popup" class="popup">
            <div class="box">
                <h3>creer code</h3>
                <input type="text" id="niveau" name="niveau" placeholder="Niveau">
                <input type="text" id="code" name="code" placeholder="Entrez le code du cours">
                <div class="box-actions">
                    <button type="submit" class="btn-valider" name="submit">Valider</button>
                    <button class="btn-fermer" onclick="closeBox()">Annuler</button>
                </div>
            </div>
        </div>
        <!--popup1-->
        <!-- POPUP REJOINDRE UN COURS -->

        <div id="popup1" class="popup1">
            <form method="post">
                <div class="box">
                    <div class="popup-header">
                        <h3>Rejoindre un cours</h3>
                        <button type="button" class="btn-close" onclick="closeBox1()">✕</button>
                    </div>
                    <div class="field-group">
                        <label>Niveau</label>
                        <input type="text" name="niveau1" id="inp-niveau1" placeholder="niveau">
                        <span class="err-msg" id="err-niveau1">Veuillez entrer votre niveau.</span>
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
            </form>
        </div>


        <div class="toast" id="toast"></div>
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