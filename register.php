<?php

session_start(); 

require_once 'config/db.php';

$error = "";
$success = "";


if (isset($_POST['register'])) {
    
    $username = htmlspecialchars($_POST['username']);
    $email = htmlspecialchars($_POST['email']);
    $password = $_POST['password'];
    $confirm_password = $_POST['repassword'];
    $gender = $_POST['gender'] ?? '';
    $dob = $_POST['birth'];

    
    if (empty($username) || strlen($username) < 4 || strlen($username) > 20) {
        $error = "Username Must Between 4 - 20 Characters.";
    } elseif (!filter_var($email, FILTER_VALIDATE_EMAIL) || !str_ends_with($email, '@gmail.com')) {
        $error = "Email must with @gmail.com'.";
    } elseif (empty($password) || strlen($password) < 8) {
        $error = "Password Minimun 8 Characters.";
    } elseif ($password !== $confirm_password) {
        $error = "Password Not Match.";
    } elseif (empty($gender)) {
        $error = "Gender Must Choose One.";
    } elseif (empty($dob) || $dob >= date('Y-m-d')) {
        $error = "Date Not Valid.";
    } else {
        
        $stmt = mysqli_prepare($conn, "SELECT userid FROM users WHERE username = ? OR email = ?");
        mysqli_stmt_bind_param($stmt, "ss", $username, $email);
        mysqli_stmt_execute($stmt);
        mysqli_stmt_store_result($stmt);

        if (mysqli_stmt_num_rows($stmt) > 0) {
            $error = "Username atau Email sudah terdaftar.";
        } else {
            mysqli_stmt_close($stmt);


            $role = 'member'; 

            $insert_query = "INSERT INTO users (username, email, password, gender, dob, role) VALUES (?, ?, ?, ?, ?, ?)";
            $stmt_insert = mysqli_prepare($conn, $insert_query);
            
            mysqli_stmt_bind_param($stmt_insert, "ssssss", $username, $email, $password, $gender, $dob, $role);

            if (mysqli_stmt_execute($stmt_insert)) {
                
                $new_userid = mysqli_insert_id($conn);
         
                $_SESSION['userid'] = $new_userid;
                $_SESSION['username'] = $username;
                $_SESSION['role'] = $role; 

                $_SESSION['login'] = true;
                
                header("Location: catalog.php"); 
                exit();
                
            } else {
                $error = "Registration failed. Please try again.";
            }
        }
    }
}

include "templates/header.php";
include "templates/navbar.php";
?>

<section class="register">
    <form method="POST" class="form">
        <h1 class="logo">Register</h1> 
            
            <p id="error-message" style="color: red; text-align: center;">
                <?php if($error) echo $error; ?>
            </p>

            <div>
                <label for="username">Username</label>
                <input type="text" id="username" name="username" value="<?php echo isset($_POST['username']) ? $_POST['username'] : ''; ?>" required> <br>
            </div>

            <div>
                <label for="email">Email</label>
                <input type="email" id="email" name="email" value="<?php echo isset($_POST['email']) ? $_POST['email'] : ''; ?>" required> <br>
            </div>

            <div>
                <label for="password">Password</label>
                <input type="password" id="password" name="password" required> <br>
            </div>

            <div>
                <label for="repassword">Re-enter Password</label>
                <input type="password" id="repassword" name="repassword"> <br>
            </div>
            
            <div>
               <label>Gender</label>
                <div class="gender-radio">
                <label class="gender-option">
                    <input type="radio" name="gender" value="Male"
                    <?php if(isset($_POST['gender']) && $_POST['gender'] === "Male") echo "checked"; ?>>Male
                </label>

                <label class="gender-option">
                    <input type="radio" name="gender" value="Female"
                    <?php if(isset($_POST['gender']) && $_POST['gender'] === "Female") echo "checked"; ?>>Female
                </label>
            </div>
            </div> <div>
                <label for="birth">Date of Birth</label>
                <input type="date" name="birth" id="birth" value="<?php echo isset($_POST['birth']) ? $_POST['birth'] : ''; ?>">
            </div>

            <button type="submit" name="register">Register</button>

            <p>Already have an account? <a href="login.php">Login here</a></p>
        </form>
</section>

<script src="js/register.js"></script>

<?php include "templates/footer.php"; ?>
