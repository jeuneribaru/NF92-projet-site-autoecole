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

            if (isset($_POST['nom']) && $_POST['nom'] != '') { // verif que les champs sont définis et pas vides
                $nom = $_POST['nom'];
                echo "<p class='debug'>Le nom saisi est : $nom</p>";
            } else {
                echo "<p class='error'>Erreur : le nom est obligatoire</p>";
                mysqli_close($connect);
                exit;
            }

            if (isset($_POST['prenom']) && $_POST['prenom'] != '') { // verif que les champs sont définis et pas vides
                $prenom = $_POST['prenom'];
                echo "<p class='debug'>Le prénom saisi est : $prenom</p>";
            } else {
                echo "<p class='error'>Erreur : le prénom est obligatoire</p>";
                mysqli_close($connect);
                exit;
            }

            if (isset($_POST['dateNaiss']) && $_POST['dateNaiss'] != '') { // verif que les champs sont définis et pas vides
                $dateNaiss = $_POST['dateNaiss'];
                echo "<p class='debug'>La date de naissance saisie est : $dateNaiss</p>";
            } else {
                echo "<p class='error'>Erreur : la date est obligatoire</p>";
                mysqli_close($connect);
                exit;
            }

            if ($dateNaiss > $date) { // verif que la date n'est pas dans le futur 
                echo "<p class='error'>Erreur : la date de naissance ne peut pas être dans le futur</p>";
                mysqli_close($connect);
                exit; // sinon erreur et on sort du traitement
            }

            $query_v = "select * from eleves where nom = '$nom' and prenom = '$prenom'"; // recherche dans la BDD (table eleves) d'un homonyme
            echo "<p class='debug'>debug : $query_v</p>";
            $result_v = mysqli_query($connect, $query_v); 

            if (!$result_v) { // verif si le résultat n'a pas abouti
                echo "<p class='error'>Erreur " . mysqli_error($connect) . "</p>";
                mysqli_close($connect);
                exit; 
            }

            $n = mysqli_num_rows($result_v); //nombre d'homonymes
            if ($n == 0) { // si il n'y a pas d'homonymes, on ajoute normalement
                $query = "insert into eleves values (NULL, '$nom', '$prenom', '$dateNaiss', '$date')";
                echo "<p class='debug'>debug : $query</p>";
                $result = mysqli_query($connect, $query);

                if (!$result) { // verif si le résultat n'a pas abouti
                    echo "<p class='error'>Erreur " . mysqli_error($connect) . "</p>";
                    mysqli_close($connect);
                    exit;
                }

                echo "<center><h1>L'élève a bien été enregistré</h1></center>";
            } else { //sinon, si il y a des homonymes, on lance le form de choix parmi les homonymes
                echo "<center>";
                echo "<FORM METHOD='POST' ACTION='valider_eleve.php'><BR>";
                echo "<input type='hidden' name='nom' value='$nom'><BR>";
                echo "<input type='hidden' name='prenom' value='$prenom'><BR>";
                echo "<input type='hidden' name='date' value='$dateNaiss'><BR>";

                echo "<p class='error'>Il existe déjà dans la base un élève qui a le même nom $nom et prénom $prenom. Confirmez vous la saisie ?</p>";
                echo "<input type='radio' name='ok' value='non' checked> NON";
                echo "<input type='radio' name='ok' value='oui'> OUI";

                echo "<INPUT type='submit' value='Confirmer'>";
                echo "</FORM>";
                echo "</center>";
            }

            mysqli_close($connect);
        ?>
    </body>
</html>

