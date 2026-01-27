<?php
    session_start();
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.1.3/dist/css/bootstrap.min.css">
    <link rel="stylesheet" href='/Assets/Styles/style.css'>
    <title>Rolsa Technologies</title>
</head>
<body>

<nav class="navbar navbar-expand-lg navbar-light bg-light">
  <div class="container-fluid">
    <a class="navbar-brand" href="#">Rolsa Technologies</a>
    <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav" aria-controls="navbarNav" aria-expanded="false" aria-label="Toggle navigation">
      <span class="navbar-toggler-icon"></span>
    </button>
    <div class="collapse navbar-collapse" id="navbarNav">
      <ul class="navbar-nav">
        <li class="nav-item">
          <a class="nav-link active" aria-current="page" href="index.php">Home |</a>
        </li>
        <li class="nav-item">
          <a class="nav-link" href="information.php">Information |</a>
        </li>
        <li class="nav-item">
          <a class="nav-link" href="accessibility.php">Accessibility |</a>
        </li>
      </ul>
      
      <ul class="navbar-nav ms-auto">
        <?php
        if (isset($_SESSION['user_id'])) {
            echo '<li class="nav-item">
                    <a class="nav-link" href="schedulingdashboard.php">Schedule an appointment |</a>
                  </li>
                  <li class="nav-item">
                    <a class="nav-link" href="account.php">Account</a>
                  </li>';
        } else {
            echo '<li class="nav-item">
                    <a class="nav-link" href="login.php">Login</a>
                  </li>';
        }
        ?>
      </ul>
    </div>
  </div>
</nav>
