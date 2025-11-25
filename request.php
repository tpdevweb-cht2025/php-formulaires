<?php

// if (!empty($_POST) && !empty($_SERVER["HTTP_REFERER"])) {
//     if ($_POST["submit"] === "Envoyer" && $_SERVER["HTTP_REFERER"] === "http://localhost:8000/") {
//         $nom = htmlspecialchars($_POST["nom"]);
//         $prenom = htmlspecialchars($_POST["prenom"]);
//         $email = htmlspecialchars($_POST["email"]);
//         $message = htmlspecialchars($_POST["message"]);

//         echo $nom;
//         echo "<br>";
//         echo $prenom;
//         echo "<br>";
//         echo $email;
//         echo "<br>";
//         echo $message;
//     }
// }


$email = filter_var($_POST["email"], FILTER_VALIDATE_EMAIL);
if ($email === false) {
    header("Location: index.php?email=error");
    die;
}
echo "coucou";
// var_dump($email);
