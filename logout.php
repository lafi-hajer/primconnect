<?php
session_start();

// supprimer toutes les variables de session
session_unset();

// détruire la session
session_destroy();

// rediriger vers page login ou index
header("Location: login.php");
exit();
