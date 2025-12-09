<?php
include "db.php";

if (isset($_POST["action"])) {

    // REGISTER
    if ($_POST["action"] == "register") {
        $username = $_POST["username"];
        $password = $_POST["password"]; // plain text
        mysqli_query($conn, "INSERT INTO users (username, password) VALUES ('$username', '$password')");
        echo "registered";
    }

    // LOGIN
    if ($_POST["action"] == "login") {
        $username = $_POST["username"];
        $password = $_POST["password"];
        $result = mysqli_query($conn, "SELECT * FROM users WHERE username='$username' AND password='$password'");
        echo (mysqli_num_rows($result) > 0) ? "success" : "failed";
    }

    // SEND MESSAGE
    if ($_POST["action"] == "send") {
        $username = $_POST["username"];
        $message = $_POST["message"];
        mysqli_query($conn, "INSERT INTO messages (username, message) VALUES ('$username', '$message')");
        echo "sent";
    }

    // GET MESSAGES
    if ($_POST["action"] == "get_messages") {
        $res = mysqli_query($conn, "SELECT * FROM messages ORDER BY id DESC");
        $data = [];
        while ($row = mysqli_fetch_assoc($res)) {
            $data[] = $row;
        }
        echo json_encode($data);
    }
}
?>
