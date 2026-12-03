<html>
    <head>
        <meta charset="utf-8">
        <link rel="stylesheet" href="../html/style.css">
    </head>
    <body>
        <?php
            date_default_timezone_set('Europe/Paris');
            $dateInscription = date("Y-m-d");
            echo "<p class='debug'>la date est : $dateInscription</p>";

            include "connexion.php";

            if (!isset($_POST['nom']) || $_POST['nom'] == '' || !isset($_POST['prenom']) || $_POST['prenom'] == '' || !isset($_POST['date']) || $_POST['date'] == '' || !isset($_POST['ok'])) {
                echo "<p class='error'>Erreur : données manquantes</p>"; // verif qu'il n'y a pas de champ vide ou de données manquantes
                mysqli_close($connect);
                exit;
            }

            $nom = $_POST['nom'];
            echo "<p class='debug'>nom $nom</p>";
            $prenom = $_POST['prenom'];
            echo "<p class='debug'>prenom $prenom</p>";
            $dateNaiss = $_POST['date'];
            echo "<p class='debug'>date naissance $dateNaiss</p>";

            $ok = $_POST['ok'];
            echo "<p class='debug'>Debug : ok $ok</p>";

            if ($ok == 'oui') { //ajout de l'élève si l'utilisateur a confirmé la saisie
                $query = "insert into eleves values (NULL, '$nom', '$prenom', '$dateNaiss', '$dateInscription')";
                echo "<p class='debug'>Debug : $query</p>";
                $result = mysqli_query($connect, $query);

                if (!$result) { // verif si le résultat n'a pas abouti
                    echo "<p class='error'>Erreur " . mysqli_error($connect) . "</p>";
                    mysqli_close($connect);
                    exit;
                }

                echo "<center>";
                echo "<h1>L'élève a bien été enregistré</h1>";
                echo "<h2>$prenom $nom (né(e) le $dateNaiss)</h2>"; // affichage des informations de l'élève
                echo "<a class='bouton' href='../html/ajout_eleve.html'>Enregistrer un nouvel élève</a>";
                echo "</center>";
            } else {
                echo "<center>";
                echo "<h1>Enregistrement de l'élève annulé</h1>"; // si l'utilisateur n'a pas confirmé la saisie
                echo "<a class='bouton' href='../html/ajout_eleve.html'>Retour au formulaire d'ajout</a>";
                echo "</center>";
            }

            mysqli_close($connect);
        ?>
    </body>
</html>
