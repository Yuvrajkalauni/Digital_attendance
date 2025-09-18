<?php

?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0"/>
    <title>Change Password</title>
    <link rel="stylesheet" href="/frontend/Admin/css/addNew.css" />
</head>
<body>
<div class="container">
    <form class="form" action="/frontend/account/change_password.php" method="post">
        <h2>Change your password</h2>

        <label for="email">Please enter email for your account.</label>
        <input type="text" id="email" name="email" placeholder="Email" required>

        <div class="buttons">
            <button type="button" onclick="window.location.href = '../../index.php';">Cancel</button>
            <button type="submit" name="send_code" class="continue">Continue</button>
        </div>
    </form>
</div>
</body>
</html>

