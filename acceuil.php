<!DOCTYPE html>
<html lang="fr">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
    <link rel="stylesheet" href="acceuil.css?v=123">
</head>

<body>
    <nav class="navigateur">
        <img src="primconnect.png" class="logo">
        <p>Espace parents-enseignant</p>
        <input type="button" value="connection" class="button"
            onclick="document.getElementById('conn').scrollIntoView()"><!--aller a la fin du page pour la connexion-->
    </nav>
    <div class="part1">
        <h1><b>Connectons Parents & Enseignants</b></h1>
        <p><b>Une plateforme moderne et intuitive pour faciliter la communication et le suivi scolaire.Restez informes
                en
                temps
                réel de la scolarite de vos enfants.</b></p>
        <div class="buttons">
            <input type="button" value="Commencer Gratuitement >" class="button1"
                onclick="document.getElementById('conn').scrollIntoView()">
            <input type="button" value="J'ai deja un compte" class="button2"
                onclick="window.location.href='login.php'">
        </div>
    </div>
    <div class="part2">
        <h1><b>Pourquoi choisir notre plateforme ?</b></h1>
        <p><b>Des fonctionnalites pensées pour simplifier votre quotidien</b></p>
    </div>
    <div class="carres1">
        <div class="carre">
            <h2>Communication Simplifiée</h2>
            <p>Echangez facilement entre parents et enseignants en temps réel</p>
        </div>
        <div class="carre">
            <h2>Suivi des Notes</h2>
            <p>Consultez les resultats et la progression de vos eleves</p>
        </div>
        <div class="carre">
            <h2>Gestion des Devoirs</h2>
            <p>Publiez et suivez les devoirs a rendre facilement</p>
        </div>
    </div>
    <div class="carres2">
        <div class="carre">
            <h2>Securise & Prive</h2>
            <p>Vos donnees sont protegées et confidentielles</p>
        </div>
        <div class="carre">
            <h2>Disponible 24/7</h2>
            <p>Accedez a votre espace a tout moment,partout</p>
        </div>
        <div class="carre">
            <h2>Interface Intuitive</h2>
            <p>Facile a utiliser pour tous, meme sans competences techniques</p>
        </div>
    </div>
    <div class="solution">
        <h1><b>Une solution complete pour tous</b></h1>
        <div class="psolution">
            <p><b> Que vous soyez enseignant ou parent,profitez d'une experience optimisée etadaptée a vos besoins:</b>
            </p>
            <p class="p1"><span class="status"></span> Communication directe et instantanée</p>
            <p class="p2"><span class="status"></span> Suivi en temps réel de la scolarité</p>
            <p class="p3"><span class="status"></span> Notifications importantes</p>
            <p class="p4"><span class="status"></span> Historique complet des échanges</p>
            <p class="p5"><span class="status"></span> Interface moderne et intuitive</p>
            <p class="p6"><span class="status"></span> Support technique disponible</p>
        </div>
    </div>
    <div class="compte">
        <h1><b>Créez votre compte</b></h1>
        <p><b>Choisissez votre profil pour commencer</b></p>
    </div>
    <div class="connexion" id="conn">
        <div class="enseignant" onclick="window.location.href='inscriptionenseignant.php'">
            <h2>Enseignant</h2>
            <p><b>Gerer votre classe , communiquez avec les parents et suivez la progression de vos eleves</b></p>
        </div>
        <div class="parent" onclick="window.location.href='inscriptionparent.php'">
            <h2>Parents</h2>
            <p><b>Suivez la scolarite de vos enfants, recevez les notes et communiquez avec les enseignants</b></p>
        </div>
    </div>
    <div class="fin">
        <p>&copy; 2026, Primconnect.</p>
    </div>
</body>

</html>