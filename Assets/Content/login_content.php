<div class="form-container">
    <div class="form-wrapper">

<?php
        if ($_SERVER["REQUEST_METHOD"] == "POST") {

            $email = htmlspecialchars(trim($_POST["email"]));
            $password = htmlspecialchars(trim($_POST["password"]));

            try {
                $pdo = new PDO("mysql:host=$db_host;dbname=$db_name", $db_user, $db_pass);
                $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);

                if (empty($email) || empty($password)) {
                    echo "All fields are required.";
                } elseif (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
                    echo "Invalid email format.";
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
                            echo "Incorrect password.";
                        }
                    } else {
                        echo "Email not found.";
                    }
                }
            } catch (PDOException $e) {
                echo "Database error: " . $e->getMessage();
            }
        }
    ?>

        <h1>Login Page</h1>

        <form method="POST" action="login.php">
            <div class="mb-3">
                <label for="email" class="form-label">Email address</label>
                <input type="email" class="form-control" id="email" name="email" required>
            </div>
            <div class="mb-3">
                <label for="password" class="form-label">Password</label>
                <input type="password" class="form-control" id="password" name="password" required>
            </div>
            <button type="submit" class="btn btn-primary">Login</button>
        </form>

        <h2>Don't have an account?</h2>
        <p>Register by pressing the button and creating an account.</p>
        <button onclick="location.href='register.php'" class="btn btn-primary">Register</button>
    </div>
</div>