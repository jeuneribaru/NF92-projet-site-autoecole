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
            // INNER JOIN : relie chaque inscription (inscription.ideleve) à l'élève correspondant (eleves.ideleve) pour récupérer le nom et le prénom de l'élève en plus de son identifiant
            echo "<p class='debug'>Debug : $query</p>";
            $result = mysqli_query($connect, $query);

            if (!$result) {
                echo "<p class='error'>Erreur " . mysqli_error($connect) . "</p>";
                mysqli_close($connect);
                exit;
            }

            // $row[0] : idseance, $row[1] : ideleve, $row[2] : note, $row[3] : ideleve, $row[4] : nom, $row[5] : prenom
            while ($row = mysqli_fetch_array($result, MYSQLI_NUM)) { //tant qu'il y a des élèves inscrits à la séance, on les note
                $ideleve = $row[1];
                $nom = $row[4];
                $prenom = $row[5];

                if (isset($_POST[$ideleve]) && $_POST[$ideleve] != '') { //verif que les champs sont définis et pas vides
                    $note = $_POST[$ideleve];
                    if (!is_numeric($note) || $note < 0 || $note > 40) { //verif que la note est un nombre compris entre 0 et 40 (avec !isnumeric)
                        echo "<p class='error'>Erreur : le nombre de fautes doit être compris entre 0 et 40</p>";
                        mysqli_close($connect);
                        exit;
                    }
                } else { //si le champ reste vide on met la note à -1 (non noté)
                    $note = -1;
                }

                $query2 = "update inscription set note = $note where inscription.idseance = $idseance and inscription.ideleve = $ideleve"; //met a jour la note de l'élève dans la BDD
                echo "<p class='debug'>Debug : $query2</p>";
                $result2 = mysqli_query($connect, $query2);

                if (!$result2) {
                    echo "<p class='error'>Erreur " . mysqli_error($connect) . "</p>";
                    mysqli_close($connect);
                    exit;
                }

                if ($note == -1) {
                    echo "<center><h2>L'élève $prenom $nom n'a pas été noté</h2></center>";
                } else {
                    echo "<center><h2>L'élève $prenom $nom a été noté avec $note fautes</h2></center>";
                }
            }

            echo "<br>";
            echo "<center>";
            echo "<h1>Les notes ont été enregistrées</h1>";
            echo "<a class='bouton' href='validation_seance.php'>Noter une autre séance</a>";
            echo "</center>";

            mysqli_close($connect);
        ?>
    </body>
</html>

