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

            if (isset($_POST['ideleve']) && $_POST['ideleve'] != '') { // vérifie que le champ est défini et pas vide
                $ideleve = $_POST['ideleve'];
                echo "<p class='debug'>eleve choisi (id) : $ideleve</p>";
            } else {
                echo "<p class='error'>Erreur : l'élève est obligatoire</p>";
                mysqli_close($connect);
                exit;
            }

            $query = "select * from eleves where ideleve = $ideleve"; // recherche de l'élève choisi
            echo "<p class='debug'>Debug : $query</p>";
            $result = mysqli_query($connect, $query);

            if (!$result) {
                echo "<p class='error'>Erreur " . mysqli_error($connect) . "</p>";
                mysqli_close($connect);
                exit;
            }

            // $row[0] : ideleve, $row[1] : nom, $row[2] : prenom, $row[3] : dateNaiss, $row[4] : dateInscription
            $row = mysqli_fetch_array($result, MYSQLI_NUM);
            if (!$row) {
                echo "<p class='error'>Erreur : l'élève n'existe pas.</p>";
                echo "<center><a class='bouton' href='consultation_eleve.php'>Retour au formulaire de consultation</a></center>";
                mysqli_close($connect);
                exit;
            }

            $nom = $row[1];
            $prenom = $row[2];
            $dateNaiss = $row[3];
            $dateInscription = $row[4];

            echo "<center>";
            echo "<h1>Caractéristiques de l'élève</h1>";
            echo "<ul>";
            echo "<li>Identifiant : $ideleve</li>";
            echo "<li>Nom : $nom</li>";
            echo "<li>Prénom : $prenom</li>";
            echo "<li>Date de naissance : $dateNaiss</li>";
            echo "<li>Date d'inscription : $dateInscription</li>";
            echo "</ul>";
            echo "<a class='bouton' href='consultation_eleve.php'>Consulter un autre élève</a>";
            echo "</center>";

            mysqli_close($connect);
        ?>
    </body>
</html>
