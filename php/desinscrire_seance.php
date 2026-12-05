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

            if (isset($_POST['idseance']) && $_POST['idseance'] != '') { // vérifie que les champs sont définis et pas vides
                $idseance = $_POST['idseance'];
            } else {
                echo "<p class='error'>Erreur : la séance est obligatoire</p>";
                mysqli_close($connect);
                exit;
            }

            if (isset($_POST['ideleve']) && $_POST['ideleve'] != '') { // vérifie que les champs sont définis et pas vides
                $ideleve = $_POST['ideleve'];
            } else {
                echo "<p class='error'>Erreur : l'élève est obligatoire</p>";
                mysqli_close($connect);
                exit;
            }

            $query_e = "select * from eleves where ideleve = $ideleve"; // recherche dans la BDD (table eleves) de l'élève choisi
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
                echo "<center><a class='bouton' href='desinscription_seance.php'>Retour au formulaire de désinscription</a></center>";
                mysqli_close($connect);
                exit;
            }

            $nom = $row_e[1];
            $prenom = $row_e[2];

            $query_v2 = "select * from seances inner join themes on seances.IdTheme = themes.idtheme where idseance = $idseance"; // recherche de la séance choisie avec le nom de son thème
            // INNER JOIN : relie la séance choisie (seances.IdTheme) à son thème (themes.idtheme) pour récupérer le nom du thème en plus des infos de la séance
            echo "<p class='debug'>Debug : $query_v2</p>";
            $result_v2 = mysqli_query($connect, $query_v2);
            if (!$result_v2) {
                echo "<p class='error'>Erreur " . mysqli_error($connect) . "</p>";
                mysqli_close($connect);
                exit;
            }
            // $row_v2[0] : idseance, $row_v2[1] : DateSeance, $row_v2[2] : EffMax, $row_v2[3] : IdTheme, $row_v2[4] : idtheme, $row_v2[5] : nom
            $row_v2 = mysqli_fetch_array($result_v2, MYSQLI_NUM);
            if (!$row_v2) {
                echo "<p class='error'>Erreur : la séance n'existe pas.</p>";
                echo "<center><a class='bouton' href='desinscription_seance.php'>Retour au formulaire de désinscription</a></center>";
                mysqli_close($connect);
                exit;
            }

            $date_seance = $row_v2[1];
            $nom_theme = $row_v2[5];

            $query_v = "select * from inscription where idseance = $idseance and ideleve = $ideleve"; // vérifie si l'élève est bien inscrit à cette séance
            echo "<p class='debug'>Debug : $query_v</p>";
            $result_v = mysqli_query($connect, $query_v);
            if (!$result_v) {
                echo "<p class='error'>Erreur " . mysqli_error($connect) . "</p>";
                mysqli_close($connect);
                exit;
            }

            $n = mysqli_num_rows($result_v); // 1 si l'élève est inscrit, 0 sinon
            if ($n == 0) { // si l'élève n'est pas inscrit à cette séance
                echo "<p class='error'>Erreur : l'élève $prenom $nom n'est pas inscrit à cette séance</p>";
                echo "<center><a class='bouton' href='desinscription_seance.php'>Retour au formulaire de désinscription</a></center>";
            } else { // si l'élève est inscrit, on supprime l'inscription
                $query = "delete from inscription where idseance = $idseance and ideleve = $ideleve";
                echo "<p class='debug'>Debug : $query</p>";
                $result = mysqli_query($connect, $query);

                if (!$result) {
                    echo "<p class='error'>Erreur " . mysqli_error($connect) . "</p>";
                    mysqli_close($connect);
                    exit;
                }

                echo "<center>";
                echo "<h1>L'élève $prenom $nom a bien été désinscrit de la séance du $date_seance sur le thème $nom_theme</h1>";
                echo "<a class='bouton' href='desinscription_seance.php'>Désinscrire un autre élève</a>";
                echo "</center>";
            }

            mysqli_close($connect);
        ?>
    </body>
</html>
