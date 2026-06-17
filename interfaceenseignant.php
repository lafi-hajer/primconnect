<!DOCTYPE html>
<html lang="fr">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
    <link rel="stylesheet" href="interfaceenseignant.css">

</head>

<body>
    <nav class="navigateur">
        <h3>Tableau de bord</h3>
        <div class="search-container">
            <a href="#" onclick="deconnexion()">🔒</a>
        </div>
    </nav>
    <div class="main-content ">
        <div class="tabs">
            <span class="tab active" onclick="showTab('Emploi du temps')">Emploi du temps</span>
            <span class="tab" onclick="showTab('Emploi de devoirs', this)">Emploi de devoirs</span>
            <span class="tab" onclick="showTab('Notes examens', this)">Notes examens</span>
            <span class="tab" onclick="showTab('Remarque', this)">Remarque</span>
            <span class="tab" onclick="showTab('Cours&devoirs(pdf)', this)">Cours&devoirs(pdf)</span>
        </div>
        <div id="Emploi du temps" class="tab-content active">
            <h3>Remarques</h3>
            <p>Contenu remarques...</p>
        </div>

        <div id="Emploi de devoirs" class="tab-content">
            <h3>Notes du trimestre</h3>
            <p>Table des notes...</p>
        </div>
        <div id="Notes examens" class="tab-content">
            <h3>Remarques</h3>
            <p>Contenu remarques...</p>
        </div>

        <div id="Remarque" class="tab-content">
            <h3>Notes du trimestre</h3>
            <p>Table des notes...</p>
        </div>
        <div id="Cours&devoirs(pdf)" class="tab-content">
            <h3>Remarques</h3>
            <p>Contenu remarques...</p>
        </div><!--
        <table border="2">
            <tr>
                <td>Classe</td>
                <td>Nom de l'eleve</td>
                <td>Nom de parent</td>
            </tr>
            <tr>
                <td>&nbsp</td>
                <td>&nbsp</td>
                <td>&nbsp</td>
            </tr>
        </table>
        <div class="carres1">
            <div class="carre">
                <h2>Nouvelle remarque</h2>
                <p>Publier une remarque pour un eleve</p>
            </div>
            <div class="carre">
                <h2>Suivi des Notes</h2>
                <p>Enregistrer les notes des eleves</p>
            </div>
            <div class="carre">
                <h2>Publier devoirs</h2>
                <p>Ajouter des devoirs a faire</p>
            </div>
        </div>
        <table border="1" name="tab1">
            <tr>
                <td>ajouter un devoirs:</td>
                <td><a href="ajouter un devoirs" class="devoirs">ajouter un devoirs</a></td>
            </tr>
            <tr>
                <td>Ajouter un cours:</td>
                <td><a href="ajouter un cours">ajouter un cours</a></td>
            </tr>
        </table>-->
    </div>
    <script>
        function showTab(tabId, el) {

            var contents = document.querySelectorAll(".tab-content"); /*tous les elements ayant la classe tab-content*/
            contents.forEach(function(c) {
                /*boucle for*/
                c.classList.remove("active"); /*mettre tous les elements desactive*/
            });

            var tabs = document.querySelectorAll(".tab"); /*tous les bouttons(remarque,note..)*/
            tabs.forEach(function(t) {
                /*boucle for*/
                t.classList.remove("active");
            });

            document.getElementById(tabId).classList.add("active"); /*afficher l'element choisi*/

            el.classList.add("active"); /*mettre le bouttons choisi en couleur"bleu"*/
        }

        function deconnexion() {
            let deconnexion = confirm("tu veux déconnecter?");
            if (deconnexion) {
                window.location.href = 'inscription.html';
            }
        }

        function rechercher() {

        }
    </script>
</body>

</html>