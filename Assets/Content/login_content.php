<div class="login-page">
    <div class="login-wrapper">

<?php
        if ($_SERVER["REQUEST_METHOD"] == "POST") {

            $email = htmlspecialchars(trim($_POST["email"]));
            $password = htmlspecialchars(trim($_POST["password"]));

            try {
                $pdo = new PDO("mysql:host=$db_host;dbname=$db_name", $db_user, $db_pass);
                $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);

                if (empty($email) || empty($password)) {
                    echo '<div class="login-alert login-alert-danger">All fields are required.</div>';
                } elseif (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
                    echo '<div class="login-alert login-alert-danger">Invalid email format.</div>';
                } else {
                    $check_user = $pdo->prepare("SELECT ID, Email, Password_Hash FROM users WHERE Email = ?");
                    $check_user->execute([$email]);
                    
                    if ($check_user->rowCount() > 0) {
                        $user = $check_user->fetch(PDO::FETCH_ASSOC);
                        
                        if (password_verify($password, $user['Password_Hash'])) {
                            $_SESSION['user_id'] = $user['ID'];
                            $_SESSION['user_email'] = $user['Email'];
                            
                            header("Location: index.php");
                            exit();
                        } else {
                            echo '<div class="login-alert login-alert-danger">Incorrect password.</div>';
                        }
                    } else {
                        echo '<div class="login-alert login-alert-danger">Email not found.</div>';
                    }
                }
            } catch (PDOException $e) {
                echo '<div class="login-alert login-alert-danger">Database error: ' . $e->getMessage() . '</div>';
            }
        }
    ?>

        <h1 class="login-title">Login</h1>
        <p class="login-subtitle">Welcome back! Please login to your account.</p>

        <form method="POST" action="login.php" class="login-form">
            <div class="login-form-group">
                <label for="email" class="login-label">Email address</label>
                <input type="email" class="login-input" id="email" name="email" required>
            </div>
            <div class="login-form-group">
                <label for="password" class="login-label">Password</label>
                <input type="password" class="login-input" id="password" name="password" required>
            </div>
            <button type="submit" class="login-btn-primary">Login</button>
        </form>

        <div class="login-footer">
            <h2 class="login-footer-title">Don't have an account?</h2>
            <p class="login-footer-text">Create a new account to get started.</p>
            <button onclick="location.href='register.php'" class="login-btn-secondary">Register</button>
        </div>
    </div>
</div>