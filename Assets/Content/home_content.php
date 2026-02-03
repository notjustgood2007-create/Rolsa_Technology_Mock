
<div class="home-page-banner">
    <img src="Assets/Graphics/banner_rotation_1.jpg" alt="Home Banner">
    <div class="banner-overlay-top"></div>
    <div class="banner-overlay-bottom"></div>
</div>

<div class="home-circles circle-1"></div>
<div class="home-circles circle-2"></div>
<div class="home-circles circle-3"></div>
<div class="home-circles circle-4"></div>
<div class="home-circles circle-5"></div>

<div class="home-content-wrapper">
    <div class="home-hero-section">
        <h1 class="home-title"><strong>Welcome to Rolsa Technologies</strong></h1>
        <h2 class="home-subtitle"><strong>Your partner in green energy solutions.</strong></h2>
        
        <div class="hero-box">
            <p class="get-started-text">Get Started Now</p>
            
            <?php
            if (isset($_SESSION['user_id'])) {
                echo '<button class="btn btn-primary tologinbutton" onclick="location.href=\'account.php\'">Go to Account</button>';
            } else {
                echo '<button class="btn btn-primary tologinbutton" onclick="location.href=\'login.php\'">Login</button>';
            }
            ?>
        </div>
    </div>
</div>

<div class="home-features-wrapper">
    <h2 class="features-title">Explore Our Features</h2>
    
    <div class="features-grid">
        <a href="information.php" class="feature-card feature-linked">
            <div class="feature-image">
                <img src="Assets/Graphics/home_select_1.jpg" alt="Information">
            </div>
            <div class="feature-content">
                <h3>Information</h3>
                <p>Green living guides and sustainability tips</p>
                <span class="feature-arrow">→</span>
            </div>
        </a>
        
        <a href="accessibility.php" class="feature-card feature-linked">
            <div class="feature-image">
                <img src="Assets/Graphics/home_select_2.jpg" alt="Accessibility">
            </div>
            <div class="feature-content">
                <h3>Accessibility</h3>
                <p>Inclusive accessibility features & settings can be found here!</p>
                <span class="feature-arrow">→</span>
            </div>
        </a>
        
        <?php if (isset($_SESSION['user_id'])): ?>
            <a href="energy.php" class="feature-card feature-linked">
                <div class="feature-image">
                    <img src="Assets/Graphics/home_select_3.jpg" alt="Energy Usage">
                </div>
                <div class="feature-content">
                    <h3>Energy Usage</h3>
                    <p>Track and monitor your energy consumption</p>
                </div>
            </a>
        <?php else: ?>
            <div class="feature-card feature-disabled">
                <div class="feature-image">
                    <img src="Assets/Graphics/home_select_3.jpg" alt="Energy Usage">
                </div>
                <div class="feature-content">
                    <h3>Energy Usage</h3>
                    <p>Track and monitor your energy consumption</p>
                    <span class="feature-login-required">Need to be logged in</span>
                </div>
            </div>
        <?php endif; ?>
        
        <?php if (isset($_SESSION['user_id'])): ?>
            <a href="carbon.php" class="feature-card feature-linked">
                <div class="feature-image">
                    <img src="Assets/Graphics/home_select_4.jpg" alt="Carbon Footprint">
                </div>
                <div class="feature-content">
                    <h3>Carbon Footprint</h3>
                    <p>Calculate and reduce your carbon emissions</p>
                    <span class="feature-arrow">→</span>
                </div>
            </a>
        <?php else: ?>
            <div class="feature-card feature-disabled">
                <div class="feature-image">
                    <img src="Assets/Graphics/home_select_4.jpg" alt="Carbon Footprint">
                </div>
                <div class="feature-content">
                    <h3>Carbon Footprint</h3>
                    <p>Calculate and reduce your carbon emissions</p>
                    <span class="feature-login-required">Need to be logged in</span>
                </div>
            </div>
        <?php endif; ?>
        
        <?php if (isset($_SESSION['user_id'])): ?>
            <a href="products.php" class="feature-card feature-linked">
                <div class="feature-image">
                    <img src="Assets/Graphics/home_select_5.jpg" alt="Green Products">
                </div>
                <div class="feature-content">
                    <h3>Green Products</h3>
                    <p>Eco-friendly product recommendations</p>
                    <span class="feature-arrow">→</span>
                </div>
            </a>
        <?php else: ?>
            <div class="feature-card feature-disabled">
                <div class="feature-image">
                    <img src="Assets/Graphics/home_select_5.jpg" alt="Green Products">
                </div>
                <div class="feature-content">
                    <h3>Green Products</h3>
                    <p>Eco-friendly product recommendations</p>
                    <span class="feature-login-required">Need to be logged in</span>
                </div>
            </div>
        <?php endif; ?>
        
        <?php if (isset($_SESSION['user_id'])): ?>
            <a href="account.php" class="feature-card feature-linked">
                <div class="feature-image">
                    <img src="Assets/Graphics/home_select_6.jpg" alt="Gardener">
                </div>
                <div class="feature-content">
                    <h3>Your Account</h3>
                    <p>All your details and important features in one place, because you matter.</p>
                    <span class="feature-arrow">→</span>
                </div>
            </a>
        <?php else: ?>
            <div class="feature-card feature-disabled">
                <div class="feature-image">
                    <img src="Assets/Graphics/home_select_6.jpg" alt="Gardener">
                </div>
                <div class="feature-content">
                    <h3>Your Account</h3>
                    <p>All your details and important features in one place, because you matter.</p>
                    <span class="feature-login-required">Need to be logged in</span>
                </div>
            </div>
        <?php endif; ?>
    </div>
</div>