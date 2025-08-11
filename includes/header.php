<?php
/* -------------------------------------------------
   Header – contains logo, site title and hamburger.
   No PHP needed here except for the include guard.
--------------------------------------------------- */
?>
<header class="site-header">
    <div class="logo">
        <a href="index.php"><img src="assets/images/logo.png" alt="London Luxe Events"></a>
    </div>
    <nav class="main-nav">
        <button id="nav-toggle" aria-label="Open navigation menu">
            <span class="bar"></span>
            <span class="bar"></span>
            <span class="bar"></span>
        </button>
        <ul id="nav-menu">
            <li><a href="index.php">Home</a></li>
            <li><a href="gallery.php">Gallery</a></li>
            <li><a href="contact.php">Contact</a></li>
        </ul>
    </nav>
</header>