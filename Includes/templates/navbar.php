<?php
// You don't need session_start() here if it's already in index.php and this is included.
// If this navbar is ever used on its own, you might need it.
// For now, assume index.php handles session_start().
?>



<header id="header" class="header-section">
    
    <div class="container">
        <nav class="navbar">
            <a href="#" class="navbar-brand">
                <img src="Design/images/barbershop_logo.png" alt="Barbershop Logo">
            </a>
            <div class="d-flex menu-wrap align-items-center main-menu-container">
                <div class="mainmenu" id="mainmenu">
                    <ul class="nav">
                        <li><a href="./#home-section">HOME</a></li>
                        <li><a href="./#about">ABOUT</a></li>
                        <li><a href="./#services">SERVICES</a></li>
                        <li><a href="./#gallery">GALLERY</a></li>
                        <li><a href="./#pricing">PRICING</a></li>
                        <li><a href="./#contact-us">CONTACT</a></li>
                        <?php if (isset($_SESSION['client_id'])): // !!! CHECK THIS LINE !!! ?>
                            <li><a href="my_appointment.php">MY APPOINTMENTS</a></li>
                        <?php endif; ?>
                    </ul>
                </div>
                <div class="header-btn" style="margin-left:10px">
                    <?php if (isset($_SESSION['client_id'])): // !!! CHECK THIS LINE !!! ?>
                        <a href="appointment.php" class="menu-btn">Make Appointment</a>
                    <?php else: ?>
                        <a href="login.php" onclick="return alert('Please login to make an appointment.')" class="menu-btn">Make Appointment</a>
                    <?php endif; ?>
                </div>
                <?php if (isset($_SESSION['client_id'])): // !!! CHECK THIS LINE !!! ?>
                    &nbsp;&nbsp;&nbsp;
                    <div>
                        <a href="logout.php" class="menu-btn">Log Out</a>
                    </div>
                <?php endif; ?>
            </div>
            <a class="mob-menu-toggle">
                <i class="fa fa-bars"></i>
            </a>
        </nav>
    </div>
</header>

<div class="header-height" style="height: 80px;"></div>

<div id="menu_mobile" class="menu-mobile-menu-container">
    <ul class="mob-menu-top">
        <li class="menu-header">
            <a href="#">MENU</a>
        </li>
        <li style="display: inline-block;">
            <a class="mob-close-toggle" style="cursor: pointer;width: 75px;">
                <i class="fas fa-times" style="color: white;"></i>
            </a>
        </li>
    </ul>
    <div class="menu-tab-div">
        <ul id="mobile-menu" class="menu">
            <li>
                <a href="index.php#home-section" class="a-mob-menu">
                    HOME
                </a>
            </li>
            <li>
                <a href="index.php#about" class="a-mob-menu">
                    About Us
                </a>
            </li>
            <li>
                <a href="index.php#services" class="a-mob-menu">
                    Services
                </a>
            </li>
            <?php if (isset($_SESSION['client_id'])): // !!! CHECK THIS LINE for mobile menu !!! ?>
                <li>
                    <a href="appointment.php" class="a-mob-menu">
                        Book Now
                    </a>
                </li>
            <?php else: ?>
                <li>
                    <a href="login.php" class="a-mob-menu" onclick="return alert('Please login to make an appointment.')">
                        Book Now
                    </a>
                </li>
            <?php endif; ?>
            <li>
                <a href="index.php#gallery" class="a-mob-menu">
                    GALLERY
                </a>
            </li>
            <li>
                <a href="index.php#pricing" class="a-mob-menu">
                    PRICING
                </a>
            </li>
            <li>
                <a href="index.php#contact-us" class="a-mob-menu">
                    Contact US
                </a>
            </li>
            <?php if (isset($_SESSION['client_id'])): // !!! CHECK THIS LINE for mobile menu !!! ?>
                <li>
                    <a href="my_appointment.php" class="a-mob-menu">
                        MY APPOINTMENTS
                    </a>
                </li>
                <li>
                    <a href="logout.php" class="a-mob-menu">
                        Log Out
                    </a>
                </li>
            <?php endif; ?>
        </ul>
    </div>
</div>