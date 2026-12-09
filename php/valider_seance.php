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

            if (isset($_POST['idseance']) && $_POST['idseance'] != '') { //verif que les champs sont définis et pas vides
                $idseance = $_POST['idseance'];
            } else {
                echo "<p class='error'>Erreur : la séance est obligatoire</p>";
                mysqli_close($connect);
                exit;
            }

            $query = "select * from inscription inner join eleves on eleves.ideleve = inscription.ideleve where idseance = $idseance"; // Sélectionne les élèves inscrits à la séance
            // INNER JOIN : relie chaque inscription (inscription.ideleve) à l'élève correspondant (eleves.ideleve) pour récupérer le nom et le prénom de l'élève en plus de sa note pour la séance choisie (idseance = $idseance)
            echo "<p class='debug'>Debug : $query</p>";
            $result = mysqli_query($connect, $query);

            if (!$result) {
                echo "<p class='error'>Erreur " . mysqli_error($connect) . "</p>";
                mysqli_close($connect);
                exit;
            }

            $n = mysqli_num_rows($result); //nombre d'élèves inscrits à la séance
            if ($n == 0) { //si il n'y a pas d'élèves inscrits à la séance
                echo "<p class='error'>Erreur : Aucun élève inscrit à cette séance.</p>";
                mysqli_close($connect);
                exit;
            }

            echo "<center><h1>Formulaire noter une séance : saisie des fautes (sur 40)</h1></center>";
            echo "<center>";
            echo "<FORM METHOD='POST' ACTION='noter_eleves.php'>";

            // $row[0] : idseance, $row[1] : ideleve, $row[2] : note, $row[3] : ideleve, $row[4] : nom, $row[5] : prenom
            while ($row = mysqli_fetch_array($result, MYSQLI_NUM)) { // pour chaque élève de la séance
                if ($row[2] == -1) { //si la note est -1, c'est que l'élève n'a pas encore été noté
                    $note = '';
                } else {
                    $note = $row[2]; //sinon, on affiche la note que l'élève a déjà
                }

                echo "$row[5] $row[4] <input type='number' name='$row[1]' value='$note' min='0' max='40' placeholder='Fautes (0-40)'>"; //affiche le nom et le prénom de l'élève et un champ pour saisir les fautes de l'élève, la value est la note que l'élève a déjà (-1 si pas encore noté)
                echo "<br>";
            }

            echo "<input type='hidden' name='idseance' value='$idseance'>";
            echo "<INPUT TYPE='submit' VALUE='Valider'>";
            echo "</FORM>";
            echo "</center>";

            mysqli_close($connect);
        ?>
    </body>
</html>

