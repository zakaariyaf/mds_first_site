<?php
$servername = "localhost";
$username = "root";
$password = "";
$dbname = "mds_test0";

// Create connection
$conn = new mysqli($servername, $username, $password, $dbname);
// Check connection
if ($conn->connect_error) {
  die("Connection failed: " . $conn->connect_error);
}
$num_client = $_POST['num_client'];
$nom_client = $_POST['nom_client'];
$prenom_client = $_POST['prenom_client'];
$adresse_livraison = $_POST['adresse_livraison'];
$email_client = $_POST['email_client'];
$mdp_client = $_POST['mdp_client'];

//num_client	nom_client	prenom_client	adresse_livraison	email_client	mdp_client
$sql = "INSERT INTO client (num_client, nom_client, prenom_client, adresse_livraison, email_client, mdp_client)
VALUES ('$num_client', '$nom_client', '$prenom_client', '$adresse_livraison', '$email_client', '$mdp_client')";

if ($conn->query($sql) === TRUE) {
  echo "New record created successfully";
} else {
  echo "Error: " . $sql . "<br>" . $conn->error;
}

$conn->close();
?>