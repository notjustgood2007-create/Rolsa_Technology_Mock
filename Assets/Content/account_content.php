<?php
$accountinfograbbed = false;
$accountsettingsgrabbed = false;

if (isset($_SESSION['user_id'])) {
    try {
        $pdo = new PDO("mysql:host=$db_host;dbname=$db_name", $db_user, $db_pass);
        $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);

        $stmt = $pdo->prepare("SELECT First_Name, Last_Name, Email FROM users WHERE ID = :user_id");
        $stmt->execute(['user_id' => $_SESSION['user_id']]);
        $user = $stmt->fetch(PDO::FETCH_ASSOC);

        if ($user) {
            $accountinfograbbed = true;
            $first_name = $user['First_Name'];
            $last_name = $user['Last_Name'];
            $email = $user['Email'];
        }

    } catch (PDOException $e) {
        echo "Error: " . $e->getMessage();
    }
}
?>

<h1>WELCOME, <?php echo htmlspecialchars($first_name); ?>!</h1>

<h3><strong>Here's your personalised dashboard:</strong></h3>

<div class="Account-container">
    <div class="account-wrapper">
        <?php if ($accountinfograbbed): ?>
            <div class="account-info">
                <h2>Your Details</h2>
                <p>First Name: <?php echo htmlspecialchars($first_name); ?></p>
                <p>Last Name: <?php echo htmlspecialchars($last_name); ?></p>
                <p>Email: <?php echo htmlspecialchars($email); ?></p>
            </div>
        <?php endif; ?>

<div class="features-container">
    <div class="features-wrapper">
        <h2>Account Features</h2>
        <h3>Energy Usage</h3>
        <button class="btn btn-primary" onclick="location.href='energyusage.php'">To Energy Usage</button>
    </div>
</div>

        <div class="account-settings">
            <h2>Account Settings</h2>
            <button class="btn btn-primary">Change Password</button>
            <button class="btn btn-primary">Delete Account</button>
            <a href="logout.php" class="btn btn-primary">Logout</a>
        </div>
    </div>
