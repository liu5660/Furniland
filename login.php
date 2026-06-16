<?php
session_start();
require_once 'config/db.php';

if (isset($_COOKIE['id']) && isset($_COOKIE['key'])) {
    $id = $_COOKIE['id']; 
    $key = $_COOKIE['key'];

    $stmt_cookie = mysqli_prepare($conn, "SELECT userid, username, role FROM users WHERE userid = ?");
    mysqli_stmt_bind_param($stmt_cookie, "i", $id);
    mysqli_stmt_execute($stmt_cookie);
    $result_cookie = mysqli_stmt_get_result($stmt_cookie);
    
    if ($row = mysqli_fetch_assoc($result_cookie)) {
        
        if ($key === hash('sha256', $row['username'])) {
            $_SESSION['login'] = true;
            $_SESSION['userid'] = $row['userid']; 
            $_SESSION['username'] = $row['username'];
            $_SESSION['role'] = $row['role'];
        }
    }
    mysqli_stmt_close($stmt_cookie);
}

if (isset($_SESSION['login'])) {
    header("Location: index.php"); 
    exit;
}

$error = "";

if (isset($_POST['login'])) { 
    
    $email = $_POST['email'];
    $password = $_POST['password'];
    $remember = isset($_POST['remember']);

    // Query sudah benar (mencari by email)
    $stmt = mysqli_prepare($conn, "SELECT * FROM users WHERE email = ?");
    mysqli_stmt_bind_param($stmt, "s", $email);
    mysqli_stmt_execute($stmt);
    $result = mysqli_stmt_get_result($stmt);
    
    if (mysqli_num_rows($result) > 0) {
        $row = mysqli_fetch_assoc($result);
        
        if ($password === $row['password']) {
            
            $_SESSION['login'] = true;
            $_SESSION['userid'] = $row['userid']; 
            $_SESSION['username'] = $row['username'];
            $_SESSION['role'] = $row['role']; 

            if ($remember) {
                setcookie('id', $row['userid'], time() + (7 * 24 * 60 * 60), "/"); 
                setcookie('key', hash('sha256', $row['username']), time() + (7 * 24 * 60 * 60), "/");
            }

            if ($row['role'] == 'admin') {
                header("Location: admin/dashboard.php");
            } else {
                header("Location: catalog.php");
            }
            exit;
        }
         $error = "Wrong Email and Password!"; 
    }
    
 
}

include "templates/header.php";
include "templates/navbar.php"; 
?>
<link rel="stylesheet" href="furniland.css">

<section class="login">
    <form method="post" class="form">
        <h1 class="logo">Login</h1>

        <p id="error-message" style="color: red; text-align: center; font-style: italic;">
            <?php if ($error) echo $error; ?>
        </p>

        <div>
            <label for="email">Email</label>
            <input type="email" id="email" name="email" value="<?php echo isset($_POST['email']) ? htmlspecialchars($_POST['email']) : ''; ?>" required> <br>
        </div>
    
        <div>
            <label for="password">Password</label>
            <input type="password" name="password" id="password" required> <br>
        </div>
        
        <div style="margin-top: 10px;">
            <input type="checkbox" id="remember" name="remember"> 
            <label for="remember" style="display:inline;">Remember me</label> <br>
        </div>
    
        <button type="submit" name="login" style="margin-top: 20px;">Login</button>

        <p>Don't have an account? <a href="register.php">Register here</a></p>
    </form>
</section>

<script src="login.js"></script>

<?php include "templates/footer.php"; ?>