<?php
include "db_connect.php";

if (isset($_POST["submit"])) {
    $name = trim($_POST["name"] ?? "");
    $email = trim($_POST["email"] ?? "");
    $phone = trim($_POST["phone"] ?? "");
    $topic = trim($_POST["topic"] ?? "");
    $contact_method = trim($_POST["method"] ?? "email");
    $message = trim($_POST["message"] ?? "");

    if ($name === "" || !filter_var($email, FILTER_VALIDATE_EMAIL) || $phone === "" || $topic === "" || $message === "") {
        echo "<h2>Invalid Form Data</h2>";
        echo "<p>Please complete all required fields correctly.</p>";
        echo "<a href='../index.html#contact'>Back to Contact Form</a>";
        exit;
    }

    $sql = "INSERT INTO contacts (name, email, phone, topic, contact_method, message)
            VALUES (?, ?, ?, ?, ?, ?)";
    $statement = mysqli_prepare($connection, $sql);

    if (!$statement) {
        echo "<h2>Contact Not Saved</h2>";
        echo "Error: " . mysqli_error($connection);
        echo "<br><br><a href='../index.html#contact'>Back to Contact Form</a>";
        exit;
    }

    mysqli_stmt_bind_param($statement, "ssssss", $name, $email, $phone, $topic, $contact_method, $message);

    if (mysqli_stmt_execute($statement)) {
        echo "<h2>Successfully Submitted</h2>";
        echo "<p>Your contact information has been saved in the database.</p>";
        echo "<a href='view_contacts.php'>View Saved Contacts</a><br><br>";
        echo "<a href='../index.html#contact'>Back to Contact Form</a>";
    } else {
        echo "<h2>Contact Not Saved</h2>";
        echo "Error: " . mysqli_error($connection);
        echo "<br><br><a href='../index.html#contact'>Back to Contact Form</a>";
    }

    mysqli_stmt_close($statement);
} else {
    header("Location: ../index.html#contact");
}

mysqli_close($connection);
?>
