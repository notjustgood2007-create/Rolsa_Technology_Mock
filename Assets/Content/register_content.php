<div class="form-container">
    <div class="form-wrapper">
        <h1>Register Page</h1>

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

        <form method="POST" action="register.php">
            <div class="mb-3">
                <label for="first_name" class="form-label">First Name</label>
                <input type="text" class="form-control" id="first_name" name="first_name" aria-describedby="firstNameHelp" required>
            </div>
            <div class="mb-3">
                <label for="last_name" class="form-label">Last Name</label>
                <input type="text" class="form-control" id="last_name" name="last_name" aria-describedby="lastNameHelp" required>
            </div>
            <div class="mb-3">
                <label for="email" class="form-label">Email address</label>
                <input type="email" class="form-control" id="email" name="email" aria-describedby="emailHelp" required>
            </div>
            <div class="mb-3">
                <label for="password" class="form-label">Password</label>
                <input type="password" class="form-control" id="password" name="password" required>
            </div>
            <div class="mb-3">
                <label for="retype_password" class="form-label">Re-type same Password</label>
                <input type="password" class="form-control" id="retype_password" name="retype_password" required>
            </div>
            <button type="submit" class="btn btn-primary">Register</button>
        </form>

        <h2>Already have an account?</h2>
        <p>Login by pressing the button and entering your credentials.</p>
        
        <button onclick="location.href='login.php'" class="btn btn-primary">Login</button>
    </div>
</div>