<?php
    session_start();

    require 'backend/functions.php';
    if (isset($_POST['login'])){
       $data = login($_POST['email'], $_POST['password']);
       if ($data){
           $_SESSION['id'] = $data[1];
           if ($data[2] == -1){
               $_SESSION['logged-in'] = -1;
               header('Location:  /frontend/Admin/dashboard.php');
           }
           else if ($data[2] == 0) {
               $_SESSION['logged-in'] = 0;
               header('Location:  /frontend/Student/dashboard.php');
           }
           else if($data[2] == 1){
               $_SESSION['logged-in'] = 1;
               header('Location:  /frontend/Teacher/dashboard.php');
           }
           else if($data[2] == 2 || $data[2] == 3){/* password has been reset by admin and user needs to update the password */
               //$_SESSION['logged-in'] = $data[2];
               header('Location:  /frontend/account/update_password.php?email=' . $_POST['email'] . '&user=' . $data[2]);
           }
           exit;
       }
    }
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login</title>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;600;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="index_register.css">
    <script src="https://unpkg.com/@tailwindcss/browser@latest"></script>
    <script src="https://kit.fontawesome.com/8a9d95834d.js" crossorigin="anonymous"></script>
</head>
<body class="bg-gradient-to-br from-green-400 to-blue-500">
<?php
    if (isset($_GET['error'])){
        echo "<div class='error-message'><span class='fa-solid fa-circle-info'></span> You must log in first !</div>";
    }
    if (isset($_GET['password_change'])){
        if ($_GET['password_change'] === 'successful'){
        echo "<div class='error-message'><span class='fa-solid fa-circle-check'></span>
       <b>Password changed successfully! </b> Please login to your account again. </div>";
        }
    }
if (!$data && isset($_POST['login'])){
    unset($_POST['login']);
    echo "<div class='error-message'><span class='fa-solid fa-circle-info'></span> Wrong Credentials! Please Try Again</div>";
}
?>
    <div class="container">
        <img class="app_icon" src="view/resources/Take%20attendance.svg" alt="app_icon">
        <form action="" method="post">
            <div class="input-group">
                <label for="email">Email</label>
                <input type="email" id="email" name="email" placeholder="Enter your email" required>
            </div>
            <div class="input-group">
                <label for="password">Password</label>
                <input type="password" id="password" name="password" placeholder="Enter your password" required>
            </div>
            <div class="checkbox-group">
                <label>
                    <input type="checkbox" id="remember" name="remember">
                    Remember me
                </label>
                <a href="/frontend/login/identify.php" class="forgot-password">Forgot Password?</a>
            </div>
            <button type="submit" name="login" class="login-button">Log In</button>
            <div class="register-link">
                Don't have an account? <a href="register.php">Register</a>
            </div>
        </form>
    </div>

    <script>
        const closeButton = document.getElementById('closeButton'); // Get the close button

        closeButton.addEventListener('click', () => {
             // In a real application, you would close the modal or navigate to a different page.
             alert('Close button clicked!');
        });
    </script>
</body>
</html>
