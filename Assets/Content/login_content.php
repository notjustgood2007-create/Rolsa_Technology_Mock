<div class="form-container">
    <div class="form-wrapper">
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