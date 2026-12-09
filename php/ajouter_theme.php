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

            if (isset($_POST['nom']) && $_POST['nom'] != '') { //verif que le champ est défini ou pas vide
                $nom = $_POST['nom'];
                echo "<p class='debug'>Le nom saisi est : $nom</p>";
            } else {
                echo "<p class='error'>Erreur : le nom est obligatoire</p>";
                mysqli_close($connect);
                exit;
            }

            if (isset($_POST['desc']) && $_POST['desc'] != '') {  //verif que le champ est défini ou pas vide
                $desc = $_POST['desc'];
                echo "<p class='debug'>La description est : $desc</p>";
            } else {
                echo "<p class='error'>Erreur : la description est obligatoire</p>";
                mysqli_close($connect);
                exit;
            }

            $query_v = "select * from themes where nom = '$nom'";  //recherche dans la BDD de thèmes qui ont le même nom
            echo "<p class='debug'>Debug : $query_v</p>";
            $result_v = mysqli_query($connect, $query_v);

            if (!$result_v) {
                echo "<p class='error'>Erreur " . mysqli_error($connect) . "</p>";
                mysqli_close($connect);
                exit;
            }

            $n = mysqli_num_rows($result_v);  //nombre de thèmes homonymes
            if ($n == 0) {  //si il n'y a pas d'homonymesn on ajoute normalement
                $query = "insert into themes values (NULL, '$nom', 0, '$desc')";
                echo "<p class='debug'>Debug : $query</p>";
                $result = mysqli_query($connect, $query);

                if (!$result) {
                    echo "<p class='error'>Erreur " . mysqli_error($connect) . "</p>";
                    mysqli_close($connect);
                    exit;
                }

                echo "<center>";
                echo "<h1>Le thème a bien été enregistré</h1>";
                echo "<h2>$nom</h2>"; //affichage des informations du thème
                echo "<p>$desc</p>";
                echo "<a class='bouton' href='../html/ajout_theme.html'>Enregistrer un nouveau thème</a>";
                echo "</center>";
            } else {  //si il y a des homonymes
            
                // $row[0] : idtheme, $row[1] : nom, $row[2] : supprime, $row[3] : descriptif
                $row = mysqli_fetch_array($result_v, MYSQLI_NUM);
                if ($row[2] == 1) { //si supprime est égal à 1
                    $query_u = "update themes set supprime = 0, descriptif = '$desc' where idtheme = $row[0]"; // On fait réapparaitre le thème (on le désupprime)
                    echo "<p class='debug'>Debug : $query_u</p>";
                    $result_u = mysqli_query($connect, $query_u);

                    if (!$result_u) {
                        echo "<p class='error'>Erreur " . mysqli_error($connect) . "</p>";
                        mysqli_close($connect);
                        exit;
                    }

                    echo "<center>";
                    echo "<h1>Le thème a bien été réactivé</h1>";
                    echo "<h2>$nom</h2>"; //affichage des informations du thème
                    echo "<p>$desc</p>";
                    echo "<a class='bouton' href='../html/ajout_theme.html'>Enregistrer un nouveau thème</a>";
                    echo "</center>";
                } else {
                    echo "<p class='error'>Erreur : un thème portant ce nom existe déjà</p>"; // Message qui apparait si un thème homonyme existe déja et qu'il n'est pas supprimé
                    echo "<center><a class='bouton' href='../html/ajout_theme.html'>Retour au formulaire d'ajout</a></center>";
                }
            }

            mysqli_close($connect);
        ?>
    </body>
</html>

