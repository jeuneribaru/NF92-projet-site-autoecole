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

            $query = "select * from themes where supprime = 0"; //sélection de tous les thèmes pas supprimés dans la BDD 
            $result = mysqli_query($connect, $query);
            echo "<p class='debug'>Debug : $query </p>"; 

            if (!$result) {
                echo "<p class='error'>Erreur " . mysqli_error($connect) . "</p>";
                mysqli_close($connect);
                exit;
            }

            echo "<center><h1>Formulaire d'ajout d'une séance</h1></center>";

            $n = mysqli_num_rows($result); //nombre de thèmes
            if ($n == 0) { //si il n'y a pas de thèmes dans la BDD
                echo "<p class='error'>Erreur : aucun thème actif disponible pour créer une séance</p>";
                mysqli_close($connect);
                exit;
            }

            echo "<center>";
            echo "<FORM METHOD='POST' ACTION='ajouter_seance.php'>";
            echo "<SELECT name='menuChoixTheme' size='4' required>";

            // $row[0] : idtheme, $row[1] : nom, $row[2] : supprime, $row[3] : descriptif
            while ($row = mysqli_fetch_array($result, MYSQLI_NUM)) { //tant qu'il y a des themes 
                echo "<option value=$row[0]> $row[1] </option>"; //nom du theme, la value est l'id theme
            }

            echo "</SELECT>";
            echo "<BR>";
            echo 'Date de la séance : <input type="date" name="DateSeance" required><BR>';
            echo 'Effectif maximum : <input type="number" name="EffMax" min="1" required><BR>';
            echo "<INPUT type='submit' value='Enregistrer séance'>";
            echo "</FORM>";
            echo "</center>";
            mysqli_close($connect);
        ?>
    </body>
</html>

