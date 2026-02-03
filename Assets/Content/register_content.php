<div class="register-page">
    <div class="register-wrapper">

        <?php
        if ($_SERVER["REQUEST_METHOD"] == "POST") {

            //sanitised
            $first_name = htmlspecialchars(trim($_POST["first_name"])); 
            $last_name = htmlspecialchars(trim($_POST["last_name"]));
            $email = htmlspecialchars(trim($_POST["email"]));
            $password = htmlspecialchars(trim($_POST["password"]));
            $retype_password = htmlspecialchars(trim($_POST["retype_password"]));

            if (empty($first_name) || empty($last_name) || empty($email) || empty($password) || empty($retype_password)) { //checks if all fields are filled
                echo "All fields are required.";
            } elseif (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
                echo "Invalid email format.";
            } elseif ($password !== $retype_password) {
                echo "Passwords do not match.";
            } else {

                $hashed_password = password_hash($password, PASSWORD_DEFAULT);
                
                try {

                    $pdo = new PDO("mysql:host=$db_host;dbname=$db_name", $db_user, $db_pass);
                    $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
                    

                    $check_email = $pdo->prepare("SELECT Email FROM users WHERE Email = ?");
                    $check_email->execute([$email]);
                    
                    if ($check_email->rowCount() > 0) {
                        echo "Email already exists. Please use a different email.";
                    } else {

                        $current_time = time();
                        $stmt = $pdo->prepare("INSERT INTO users (First_Name, Last_Name, Email, Password_Hash, Date_Created) VALUES (?, ?, ?, ?, ?)");
                        $stmt->execute([$first_name, $last_name, $email, $hashed_password, $current_time]);
                        
                        echo "Registration successful! You can now log in.";
                    }
                    
                } catch(PDOException $e) {
                    echo "Error: " . $e->getMessage();
                }
            }
        }
        ?>

        <h1 class="register-title">Register</h1>
        <p class="register-subtitle">Create your account to start tracking energy usage.</p>

        <form method="POST" action="register.php" class="register-form">
            <div class="register-form-group">
                <label for="first_name" class="register-label">First Name</label>
                <input type="text" class="register-input" id="first_name" name="first_name" required>
            </div>
            
            <div class="register-form-group">
                <label for="last_name" class="register-label">Last Name</label>
                <input type="text" class="register-input" id="last_name" name="last_name" required>
            </div>
            
            <div class="register-form-group">
                <label for="email" class="register-label">Email Address</label>
                <input type="email" class="register-input" id="email" name="email" required>
            </div>
            
            <div class="register-form-group">
                <label for="password" class="register-label">Password</label>
                <input type="password" class="register-input" id="password" name="password" required>
            </div>
            
            <div class="register-form-group">
                <label for="confirm_password" class="register-label">Confirm Password</label>
                <input type="password" class="register-input" id="confirm_password" name="confirm_password" required>
            </div>
            
            <button type="submit" class="register-btn-primary">Create Account</button>
        </form>

        <div class="register-footer">
            <h2 class="register-footer-title">Already have an account?</h2>
            <p class="register-footer-text">Sign in to access your dashboard.</p>
            <button onclick="location.href='login.php'" class="register-btn-secondary">Login</button>
        </div>
    </div>
</div>