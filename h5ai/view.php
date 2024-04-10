<?php

if (isset($_GET['file'])) {
    // echo $_GET['file']
    $fileName = $_GET['file'];

    if (file_exists($fileName)) {
        echo "<h2>Contenu de $fileName :</h2>";
        echo "<pre>";
        echo htmlentities(file_get_contents($fileName));
        echo "</pre>";
    } else {
        echo "Fichier non trouvé.";
    }
} else {
    echo "Aucun fichier spécifié.";
}
