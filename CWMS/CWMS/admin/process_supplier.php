<?php
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    // Collect form data
    $name = $_POST["name"];
    $contact_person = $_POST["contact_person"];
    $phone_number = $_POST["phone_number"];
    $email = $_POST["email"];
    $address = $_POST["address"];
    $tax_id = $_POST["tax_id"];
    $bank_info = $_POST["bank_info"];

    // Connect to the database
    $servername = "localhost";
    $username = "root"; // Your MySQL username
    $password = ""; // Your MySQL password
    $dbname = "cwmsdb";

    $conn = new mysqli($servername, $username, $password, $dbname);

    // Check the connection
    if ($conn->connect_error) {
        die("Connection failed: " . $conn->connect_error);
    }

    // Insert data into the database
    $sql = "INSERT INTO suppliers (name, contact_person, phone_number, email, address, tax_id, bank_info)
            VALUES ('$name', '$contact_person', '$phone_number', '$email', '$address', '$tax_id', '$bank_info')";

    if ($conn->query($sql) === TRUE) {
        echo "New record created successfully";
    } else {
        echo "Error: " . $sql . "<br>" . $conn->error;
    }

    // Close the connection
    $conn->close();
} else {
    // Handle invalid requests.
    echo "Invalid request";
}
?>
