<?php
require_once "Password_Hashing_logic.php";
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Password Hashing</title>
</head>
<body>

<center>
    <h2>Password Hashing & Verification</h2>

    <form method="post">
        <label>Password:</label>
        <input type="text" name="password" placeholder="Enter password">

        <br><br>

        <label>Hash:</label>
        <input type="text" name="hash_value" placeholder="Paste hash here">

        <br><br>

        <button type="submit" name="hash">Hash Password</button>

        <br><br>

        <button type="submit" name="verify">Verify Password</button>
    </form>

   <?php
if (!empty($hashResult)) {
    echo "<p><b>Hash Result:</b><br>" . htmlspecialchars($hashResult) . "</p>";
}

if (!empty($verifyResult)) {
    echo "<p><b>Verification Result:</b>" . $verifyResult . "</p>";
}
?>

</center>

</body>
</html>
