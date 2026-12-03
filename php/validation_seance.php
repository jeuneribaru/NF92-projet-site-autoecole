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

            $query = "select * from seances inner join themes on seances.IdTheme = themes.idtheme where DateSeance < CURDATE()"; // Sélectionne les séances passées
            // INNER JOIN : relie chaque séance (seances.IdTheme) à son thème (themes.idtheme) pour récupérer le nom du thème en plus des infos de la séance avec filtre sur les séances passées (DateSeance < CURDATE())
            echo "<p class='debug'>debug : $query</p>";
            $result = mysqli_query($connect, $query);

            if (!$result) {
                echo "<p class='error'>Erreur " . mysqli_error($connect) . "</p>";
                mysqli_close($connect);
                exit;
            }

            if (mysqli_num_rows($result) == 0) { //si il n'y a pas de séances passées à noter
                echo "<p class='error'>Erreur : aucune séance passée à noter</p>";
                mysqli_close($connect);
                exit;
            }

            echo "<center><h1>Formulaire noter une séance : veuillez choisir une séance</h1></center>";
            echo "<center>";
            echo "<FORM METHOD='POST' ACTION='valider_seance.php'>";
            echo "<SELECT name='idseance' size='4' required>";

            // $row[0] : idseance, $row[1] : DateSeance, $row[2] : EffMax, $row[3] : IdTheme, $row[4] : idtheme, $row[5] : nom
            while ($row = mysqli_fetch_array($result, MYSQLI_NUM)) { //tant qu'il y a des séances passées, on les affiche
                echo "<option value=$row[0]> $row[1] $row[2] $row[5] </option>"; //affiche la date, l'effectif max et le nom du thème de la séance, la value est l'id de la séance
            }
            echo "</SELECT>";

            echo "<BR>";

            echo "<INPUT type='submit' value='Noter la séance'>";
            echo "</FORM>";
            echo "</center>";

            mysqli_close($connect);
        ?>
    </body>
</html>

