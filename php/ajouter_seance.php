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

            if (isset($_POST['menuChoixTheme']) && $_POST['menuChoixTheme'] != '') { //verif que les champs sont définis et pas vides 
                $idtheme = $_POST['menuChoixTheme'];
                echo "<p class='debug'>Idtheme choisi $idtheme</p>";
            } else {
                echo "<p class='error'>Erreur : le thème est obligatoire</p>";
                mysqli_close($connect);
                exit;
            }

            if (isset($_POST['DateSeance']) && $_POST['DateSeance'] != '') { //verif que les champs sont définis et pas vides 
                $dateseance = $_POST['DateSeance'];
                echo "<p class='debug'>La date est $dateseance</p>";
            } else {
                echo "<p class='error'>Erreur : la date est obligatoire</p>";
                mysqli_close($connect);
                exit;
            }

            if (isset($_POST['EffMax']) && $_POST['EffMax'] != '') { //verif que les champs sont définis et pas vides 
                $effmax = $_POST['EffMax'];
                echo "<p class='debug'>L'effectif max est $effmax</p>";
            } else {
                echo "<p class='error'>Erreur : l'effectif maximum est obligatoire</p>";
                mysqli_close($connect);
                exit;
            }

            if ($effmax <= 0) { //verif que l'effectif n'est pas négatif
                echo "<p class='error'>Erreur : l'effectif maximum doit être supérieur à 0</p>";
                mysqli_close($connect);
                exit;
            }

            if ($dateseance < $date) { // verif si la date est dans le passé
                echo "<p class='error'>Erreur : la date doit etre dans le futur</p>";
                mysqli_close($connect);
                exit;
            }

            $query_v = "select * from seances where DateSeance = '$dateseance' and IdTheme = $idtheme"; //recherche des seances qui ont le même thème et la même date
            echo "<p class='debug'>debug : $query_v</p>";
            $result_v = mysqli_query($connect, $query_v);

            if (!$result_v) {
                echo "<p class='error'>Erreur " . mysqli_error($connect) . "</p>";
                mysqli_close($connect);
                exit;
            }

            $n = mysqli_num_rows($result_v); //nombre de séances avec le même thème et la même date
            if ($n == 0) { //si il n'y a pas de séances avec le même thème et la même date, on ajoute normalement
                $query = "insert into seances values (NULL, '$dateseance', $effmax, $idtheme)";
                echo "<p class='debug'>Debug : $query</p>";
                $result = mysqli_query($connect, $query);

                if (!$result) {
                    echo "<p class='error'>Erreur " . mysqli_error($connect) . "</p>";
                    mysqli_close($connect);
                    exit;
                }

                echo "<center>";
                echo "<h1>La séance a bien été enregistrée</h1>";
                echo "<h2>Date : $dateseance — Effectif maximum : $effmax</h2>"; //affichage des informations de la séance
                echo "<a class='bouton' href='ajout_seance.php'>Enregistrer une nouvelle séance</a>";
                echo "</center>";
            } else {
                echo "<p class='error'>On ne peut pas creer deux séances sur le même theme le meme jour</p>"; //message d'erreur si il y a déjà une séance avec le même thème et la même date
                echo "<center><a class='bouton' href='ajout_seance.php'>Retour au formulaire d'ajout</a></center>";
            }

            mysqli_close($connect);
        ?>
    </body>
</html>
