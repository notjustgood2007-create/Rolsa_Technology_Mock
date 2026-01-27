<div class="home-circles circle-1"></div>
<div class="home-circles circle-2"></div>
<div class="home-circles circle-3"></div>
<div class="home-circles circle-4"></div>
<div class="home-circles circle-5"></div>

<div class="titles">
    <h1><strong>Welcome to Rolsa Technologies</strong></h1>
</div>

<div class="subtitles">
    <h2><strong>Your partner in green energy solutions.</strong></h2>
</div>

<?php
if (isset($_SESSION['user_id'])) {
    echo '<div class="tologinbutton" column="1">
            <div class="button">
                <div class="container m-lg-1">
                    <button class="btn btn-primary" onclick="location.href=\'account.php\'">Account</button>
                </div>
            </div>
          </div>';
} else {
    echo '<div class="tologinbutton" column="1">
            <div class="button">
                <div class="container m-lg-1">
                    <button class="btn btn-primary" onclick="location.href=\'login.php\'">Login</button>
                </div>
            </div>
          </div>';
}
?>
