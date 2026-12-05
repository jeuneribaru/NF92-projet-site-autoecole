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

            $query = "select * from themes where supprime = 0"; // sélection de tous les thèmes actifs dans la BDD
            echo "<p class='debug'>Debug : $query</p>";
            $result = mysqli_query($connect, $query);

            if (!$result) {
                echo "<p class='error'>Erreur " . mysqli_error($connect) . "</p>";
                mysqli_close($connect);
                exit;
            }

            echo "<center><h1>Formulaire de suppression d'un thème</h1></center>";

            $n = mysqli_num_rows($result); // nombre de thèmes actifs
            if ($n == 0) { // s'il n'y a aucun thème actif dans la BDD
                echo "<p class='error'>Erreur : aucun thème à supprimer</p>";
                mysqli_close($connect);
                exit;
            }

            echo "<center>";
            echo "<FORM METHOD='POST' ACTION='supprimer_theme.php'>";
            echo "<SELECT name='idtheme' size='4' required>";

            // $row[0] : idtheme, $row[1] : nom, $row[2] : supprime, $row[3] : descriptif
            while ($row = mysqli_fetch_array($result, MYSQLI_NUM)) { // tant qu'il y a des thèmes actifs
                echo "<option value=$row[0]> $row[1] </option>"; // nom du thème, la value est l'idtheme
            }

            echo "</SELECT>";
            echo "<BR>";
            echo "<INPUT type='submit' value='Supprimer le thème'>";
            echo "</FORM>";
            echo "</center>";

            mysqli_close($connect);
        ?>
    </body>
</html>
