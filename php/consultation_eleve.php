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

            $query = "select * from eleves"; // requête pour sélectionner tous les élèves
            echo "<p class='debug'>Debug : $query</p>";
            $result = mysqli_query($connect, $query);

            if (!$result) {
                echo "<p class='error'>Erreur " . mysqli_error($connect) . "</p>";
                mysqli_close($connect);
                exit;
            }

            echo "<center><h1>Formulaire de consultation d'un élève</h1></center>";

            if (mysqli_num_rows($result) == 0) { // vérifie qu'il y a des élèves dans la BDD
                echo "<p class='error'>Erreur : aucun élève enregistré</p>";
                mysqli_close($connect);
                exit;
            }

            echo "<center>";
            echo "<FORM METHOD='POST' ACTION='consulter_eleve.php'>";
            echo "<SELECT name='ideleve' size='4' required>";

            // $row[0] : ideleve, $row[1] : nom, $row[2] : prenom, $row[3] : dateNaiss, $row[4] : dateInscription
            while ($row = mysqli_fetch_array($result, MYSQLI_NUM)) { // tant qu'il y a des élèves dans la BDD
                echo "<option value=$row[0]> $row[1] $row[2] </option>"; // nom et prénom de l'élève, la value est l'id de l'élève
            }

            echo "</SELECT>";
            echo "<BR>";
            echo "<INPUT type='submit' value='Consulter élève'>";
            echo "</FORM>";
            echo "</center>";

            mysqli_close($connect);
        ?>
    </body>
</html>
