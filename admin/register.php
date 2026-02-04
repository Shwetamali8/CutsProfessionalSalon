<?php
$servername = "localhost";
$username = "root";
$password = "";
$dbname = "majorproject";

$conn = new mysqli($servername, $username, $password, $dbname);

if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $name = $_POST['name'];
    $email = $_POST['email'];
    $phone = $_POST['phonenumber'];
    $address = $_POST['address'];
    $pin_code = $_POST['pin_code'];
    $dob = $_POST['dob'];
    $password = password_hash($_POST['password'], PASSWORD_DEFAULT);

    $sql = "INSERT INTO registerdata(name, email, phonenumber, address, pincode, dob, password) 
            VALUES ('$name', '$email', '$phone','$address', '$pin_code', '$dob', '$password')";

    if ($conn->query($sql) === TRUE) {
        echo "Registration successful!";
    } else {
        echo "Error: " . $sql . "<br>" . $conn->error;
    }
}

$conn->close();
?>
