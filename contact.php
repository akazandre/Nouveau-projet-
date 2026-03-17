<?php

$conn = new mysqli("localhost","root","","portfolio");

if($conn->connect_error){
die("Connexion échouée");
}

if($_SERVER["REQUEST_METHOD"] == "POST"){

$nom = $_POST['nom'];
$email = $_POST['email'];
$message = $_POST['message'];

$sql = "INSERT INTO messages (nom,email,message)
VALUES ('$nom','$email','$message')";

if($conn->query($sql) === TRUE){

echo "<h2>Message envoyé avec succès !</h2>";
echo "Nom : $nom <br>";
echo "Email : $email <br>";
echo "Message : $message <br>";

}else{

echo "Erreur : Aucune donnée envoyée" . $conn->error;

}

}

$conn->close();

?>