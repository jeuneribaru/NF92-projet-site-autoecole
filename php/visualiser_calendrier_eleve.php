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

            if (isset($_POST['ideleve']) && $_POST['ideleve'] != '') { // vérifie que le champ est défini et pas vide
                $ideleve = $_POST['ideleve'];
                echo "<p class='debug'>Id élève choisi : $ideleve</p>";
            } else {
                echo "<p class='error'>Erreur : l'élève est obligatoire</p>";
                mysqli_close($connect);
                exit;
            }

            $query_e = "select * from eleves where ideleve = $ideleve"; // recherche de l'élève choisi dans la BDD
            echo "<p class='debug'>Debug : $query_e</p>";
            $result_e = mysqli_query($connect, $query_e);

            if (!$result_e) {
                echo "<p class='error'>Erreur " . mysqli_error($connect) . "</p>";
                mysqli_close($connect);
                exit;
            }

            // $row_e[0] : ideleve, $row_e[1] : nom, $row_e[2] : prenom, $row_e[3] : dateNaiss, $row_e[4] : dateInscription
            $row_e = mysqli_fetch_array($result_e, MYSQLI_NUM);
            if (!$row_e) {
                echo "<p class='error'>Erreur : l'élève n'existe pas.</p>";
                echo "<center><a class='bouton' href='visualisation_calendrier_eleve.php'>Retour au formulaire</a></center>";
                mysqli_close($connect);
                exit;
            }

            $nom = $row_e[1];
            $prenom = $row_e[2];

            $query = "select * from inscription inner join seances on inscription.idseance = seances.idseance inner join themes on seances.IdTheme = themes.idtheme where inscription.ideleve = $ideleve and seances.DateSeance >= CURDATE()";
            // INNER JOIN : le premier relie chaque inscription (inscription.idseance) à sa séance (seances.idseance) pour récupérer la date et l'effectif max, et le second relie cette séance (seances.IdTheme) à son thème (themes.idtheme) pour récupérer le nom du thème, en ne gardant que les séances futures de l'élève choisi
            echo "<p class='debug'>Debug : $query</p>";
            $result = mysqli_query($connect, $query);

            if (!$result) {
                echo "<p class='error'>Erreur " . mysqli_error($connect) . "</p>";
                mysqli_close($connect);
                exit;
            }

            echo "<center>";
            echo "<h1>Calendrier des séances futures de $prenom $nom</h1>";

            $n = mysqli_num_rows($result); // nombre de séances futures auxquelles l'élève est inscrit
            if ($n == 0) {
                echo "<p class='error'>Aucune séance future prévue pour cet élève.</p>";
            } else {
                echo "<ul>";

                // $row[0] : idseance, $row[1] : ideleve, $row[2] : note, $row[3] : idseance, $row[4] : DateSeance, $row[5] : EffMax, $row[6] : IdTheme, $row[7] : idtheme, $row[8] : nom, $row[9] : supprime, $row[10] : descriptif
                while ($row = mysqli_fetch_array($result, MYSQLI_NUM)) { // tant qu'il y a des séances futures pour cet élève
                    echo "<li>Séance du $row[4] - Thème : $row[8] (Effectif max : $row[5])</li>";
                }
                echo "</ul>";
            }

            echo "<a class='bouton' href='visualisation_calendrier_eleve.php'>Consulter un autre calendrier</a>";
            echo "</center>";

            mysqli_close($connect);
        ?>
    </body>
</html>
