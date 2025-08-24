<?php
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
  // Retrieve form data
  $id = htmlspecialchars($_POST['id']);
  $username = htmlspecialchars($_POST['username']);
  $email = htmlspecialchars($_POST['email']);
  $phoneno = htmlspecialchars($_POST['phoneno']);
  $dob = htmlspecialchars($_POST['dob']);
  $gender = htmlspecialchars($_POST['gender']);
  $address = htmlspecialchars($_POST['address']);

  // Database connection
  $servername = "localhost";
  $dbusername = "root"; // Default username for XAMPP
  $password = ""; // Default password for XAMPP
  $dbname = "Registration";

  // Create connection
  $conn = new mysqli($servername, $dbusername, $password, $dbname);

  // Check connection
  if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
  }

  // Insert data into the database
  $sql = "INSERT INTO users (id, username, email, phoneno, dob,gender, address) 
          VALUES ('$id', '$username', '$email', '$phoneno', '$dob','$gender', '$address')";

  if ($conn->query($sql) === TRUE) {
    echo "<!DOCTYPE html>
    <html lang='en'>
    <head>
      <meta charset='UTF-8'>
      <meta name='viewport' content='width=device-width, initial-scale=1.0'>
      <title>Submission Successful</title>
      <link rel='stylesheet' href='styles.css'>
    </head>
    <body>
      <div class='form-container'>
        <h1>Registration Successful</h1>
        <p><strong>ID:</strong> $id</p>
        <p><strong>Name:</strong> $username</p>
        <p><strong>Email:</strong> $email</p>
        <p><strong>Phone No:</strong> $phoneno</p>
        <p><strong>Date of Birth:</strong> $dob</p>
        <p><strong>Gender:</strong> $gender</p>
        <p><strong>Address:</strong> $address</p>
        
      </div>
    </body>
    </html>";
  } else {
    echo "Error: " . $sql . "<br>" . $conn->error;
  }

  // Close connection
  $conn->close();
}
?>
