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

            if (isset($_POST['idseance']) && $_POST['idseance'] != '') {  //verif que les champs sont définis et pas vides
                $idseance = $_POST['idseance'];
            } else {
                echo "<p class='error'>Erreur : la séance est obligatoire</p>";
                mysqli_close($connect);
                exit;
            }

            if (isset($_POST['ideleve']) && $_POST['ideleve'] != '') { //verif que les champs sont définis et pas vides
                $ideleve = $_POST['ideleve'];
            } else {
                echo "<p class='error'>Erreur : l'élève est obligatoire</p>";
                mysqli_close($connect);
                exit;
            }

            $query_e = "select * from eleves where ideleve = $ideleve"; //recherche dans la BDD (table eleves) de l'élève choisi, pour avoir plus d'infos sur lui (nom, prenom) pour l'afficher dans le message de confirmation d'inscription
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
                mysqli_close($connect);
                exit;
            }
            $nom = $row_e[1];
            $prenom = $row_e[2];

            $query_v = "select * from inscription where idseance = $idseance and ideleve = $ideleve"; //recherche dans la BDD (table inscription) si l'élève est déjà inscrit à la séance
            echo "<p class='debug'>debug : $query_v</p>";
            $result_v = mysqli_query($connect, $query_v);
            if (!$result_v) {
                echo "<p class='error'>Erreur " . mysqli_error($connect) . "</p>";
                mysqli_close($connect);
                exit;
            }

            $query_v2 = "select * from seances inner join themes on seances.IdTheme = themes.idtheme where idseance = $idseance"; //recherche dans la BDD (table seances) de la séance choisie avec le nom de son thème (comme ca on peut garder le nom du theme pour l'afficher dans le message de confirmation d'inscription)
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
                mysqli_close($connect);
                exit;
            }

            $date_seance = $row_v2[1];
            $nom_theme = $row_v2[5];
            if ($date_seance < $date) { //verif que la séance n'est pas dans le passé (double check)
                echo "<p class='error'>Erreur : on ne peut pas inscrire un élève à une séance passée</p>";
                mysqli_close($connect);
                exit;
            }

            $effectif_max = $row_v2[2];

            $query_v3 = "select * from inscription where idseance = $idseance"; //recherche dans la BDD (table inscription) des insscrits a la seance pour vérifier si la séance est complète
            echo "<p class='debug'>Debug : $query_v3</p>";
            $result_v3 = mysqli_query($connect, $query_v3);
            if (!$result_v3) {
                echo "<p class='error'>Erreur " . mysqli_error($connect) . "</p>";
                mysqli_close($connect);
                exit;
            }
            $inscrits = mysqli_num_rows($result_v3); //nombre d'inscrits à la séance

            $n = mysqli_num_rows($result_v); //nombre d'inscriptions de l'élève à la séance (0 ou 1)

            if ($n == 0 && $inscrits < $effectif_max) { //si l'élève n'est pas déjà inscrit à la séance et que la séance n'est pas complète, on peut inscrire l'élève
                echo "<p class='debug'>Debug : on peut inscrire l'élève</p>";
                $query = "insert into inscription (idseance, ideleve, note) values ($idseance, $ideleve, -1)";
                echo "<p class='debug'>Debug : $query</p>";
                $result = mysqli_query($connect, $query);
                if (!$result) {
                    echo "<p class='error'>Erreur " . mysqli_error($connect) . "</p>";
                    mysqli_close($connect);
                    exit;

                } else {
                    echo "<center>";
                    echo "<h1>L'élève $prenom $nom a bien été inscrit à la séance du $date_seance sur le thème $nom_theme</h1>"; //affichage des informations de l'inscription
                    echo "<p>Il reste " . ($effectif_max - $inscrits - 1) . " places disponibles pour cette séance.</p>";
                    echo "<a class='bouton' href='inscription_eleve.php'>Inscrire un autre élève</a>"; 
                    echo "</center>";
                }
            } else if ($n > 0) { //si l'élève est déjà inscrit à la séance, on affiche un message d'erreur
                echo "<p class='error'>Erreur : l'élève est déjà inscrit à cette séance</p>";
                echo "<center><a class='bouton' href='inscription_eleve.php'>Retour au formulaire d'inscription</a></center>";
            } else if ($inscrits >= $effectif_max) { //si la séance est complète, on affiche un message d'erreur
                echo "<p class='error'>Erreur : la séance est complète</p>";
                echo "<center><a class='bouton' href='inscription_eleve.php'>Retour au formulaire d'inscription</a></center>";
            }

            mysqli_close($connect);
        ?>
    </body>
</html>

