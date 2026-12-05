<html>
    <head>
        <meta charset="utf-8">
        <link rel="stylesheet" href="../html/style.css">
    </head>
    <body>
        <?php
            date_default_timezone_set('Europe/Paris');
            $date = date("Y-m-d");

            include "connexion.php";

            if (isset($_POST['idtheme']) && $_POST['idtheme'] != '') { // vérifie que le champ est défini et pas vide
                $idtheme = $_POST['idtheme'];
                echo "<p class='debug'>theme choisi (id) : $idtheme</p>";
            } else {
                echo "<p class='error'>Erreur : le thème est obligatoire</p>";
                mysqli_close($connect);
                exit;
            }

            $query_v = "select * from themes where idtheme = $idtheme"; // recherche du thème choisi dans la BDD pour récupérer le nom
            echo "<p class='debug'>Debug : $query_v</p>";
            $result_v = mysqli_query($connect, $query_v);

            if (!$result_v) {
                echo "<p class='error'>Erreur " . mysqli_error($connect) . "</p>";
                mysqli_close($connect);
                exit;
            }

            // $row[0] : idtheme, $row[1] : nom, $row[2] : supprime, $row[3] : descriptif
            $row = mysqli_fetch_array($result_v, MYSQLI_NUM);
            if (!$row) {
                echo "<p class='error'>Erreur : le thème n'existe pas</p>";
                echo "<center><a class='bouton' href='suppression_theme.php'>Retour au formulaire de suppression</a></center>";
                mysqli_close($connect);
                exit;
            }

            $nom = $row[1];
            $supprime = $row[2];

            if ($supprime == 1) { // si le thème est déjà supprimé (double check)
                echo "<p class='error'>Erreur : le thème $nom est déjà supprimé</p>";
                echo "<center><a class='bouton' href='suppression_theme.php'>Retour au formulaire de suppression</a></center>";
                mysqli_close($connect);
                exit;
            }

            $query = "update themes set supprime = 1 where idtheme = $idtheme"; // passe supprime à 1 et on ne supprime pas les anciennes séances
            echo "<p class='debug'>Debug : $query</p>";
            $result = mysqli_query($connect, $query);

            if (!$result) {
                echo "<p class='error'>Erreur " . mysqli_error($connect) . "</p>";
                mysqli_close($connect);
                exit;
            }

            echo "<center>";
            echo "<h1>Le thème $nom a bien été supprimé</h1>";
            echo "<a class='bouton' href='suppression_theme.php'>Supprimer un autre thème</a>";
            echo "</center>";

            mysqli_close($connect);
        ?>
    </body>
</html>
