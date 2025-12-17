<?php
session_start();
require_once "Password_Hashing_logic.php";

$hashResult = $_SESSION['hashResult'] ?? "";
$verifyResult = "";

if ($_SERVER["REQUEST_METHOD"] === "POST") {

    $password = $_POST["password"] ?? "";

    if (isset($_POST["hash"])) {
        if (!empty($password)) {
            $hashResult = password_hash($password, PASSWORD_BCRYPT);
            $_SESSION['hashResult'] = $hashResult; 
        } else {
            $hashResult = "Please enter a password to hash.";
        }
    }

    if (isset($_POST["verify"])) {
        $hash = $_POST["hash_value"] ?? "";

        if (!empty($password) && !empty($hash)) {
            $hash = trim($hash);
            if (password_verify($password, $hash)) {
                $verifyResult = "Match";
            } else {
                $verifyResult = "No Match";
            }
        } else {
            $verifyResult = "Please enter password and hash.";
        }
    }
}
?>
