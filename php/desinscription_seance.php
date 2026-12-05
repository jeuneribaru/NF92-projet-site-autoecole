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

            $query2 = "select * from seances inner join themes on seances.IdTheme = themes.idtheme where DateSeance >= CURDATE()"; // requête pour sélectionner toutes les séances futures avec le nom du thème
            // INNER JOIN : relie chaque séance (seances.IdTheme) à son thème (themes.idtheme) pour récupérer le nom du thème en plus des infos de la séance, en filtrant sur les séances futures (DateSeance >= CURDATE())
            echo "<p class='debug'>Debug : $query2</p>";
            $result2 = mysqli_query($connect, $query2);

            if (!$result2) {
                echo "<p class='error'>Erreur " . mysqli_error($connect) . "</p>";
                mysqli_close($connect);
                exit;
            }

            if (mysqli_num_rows($result) == 0) { // vérifie qu'il y a des élèves dans la BDD
                echo "<p class='error'>Erreur : aucun élève</p>";
                mysqli_close($connect);
                exit;
            }

            if (mysqli_num_rows($result2) == 0) { // vérifie qu'il y a des séances futures dans la BDD
                echo "<p class='error'>Erreur : pas de séance future</p>";
                mysqli_close($connect);
                exit;
            }

            echo "<center><h1>Formulaire désinscription d'une séance</h1></center>";
            echo "<center>";
            echo "<FORM METHOD='POST' ACTION='desinscrire_seance.php'>";
            echo "<SELECT name='ideleve' size='4' required>";

            // $row[0] : ideleve, $row[1] : nom, $row[2] : prenom, $row[3] : dateNaiss, $row[4] : dateInscription
            while ($row = mysqli_fetch_array($result, MYSQLI_NUM)) {
                echo "<option value=$row[0]> $row[1] $row[2] </option>"; // nom et prénom de l'élève, la value est l'id de l'élève
            }
            echo "</SELECT>";

            echo "<SELECT name='idseance' size='4' required>";

            // $row2[0] : idseance, $row2[1] : DateSeance, $row2[2] : EffMax, $row2[3] : IdTheme, $row2[4] : idtheme, $row2[5] : nom       (vient du inner join avec themes)
            while ($row2 = mysqli_fetch_array($result2, MYSQLI_NUM)) {
                echo "<option value=$row2[0]> $row2[1] $row2[2] $row2[5] </option>"; // date de la séance, effectif max et nom du thème, la value est l'id de la séance
            }
            echo "</SELECT>";

            echo "<BR>";

            echo "<INPUT type='submit' value='Désinscrire élève'>";
            echo "</FORM>";
            echo "</center>";

            mysqli_close($connect);
        ?>
    </body>
</html>
