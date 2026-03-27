<nav class="main-navbar">
    <div class="nav-brand">
        <a href="main_view.php">BSU ORG-TRACK</a>
    </div>
    <ul class="nav-links">
        <li><a href="main_view.php">Home</a></li>
        <li><a href="pending_form.php">Pending Forms</a></li>
        <li><a href="profile.php">Profile</a></li>
        <li><a href="index.php" class="signout-btn">Sign Out</a></li>
    </ul>
</nav>

<style>
    .main-navbar {
        background: #2d6a4f;
        height: 60px;
        display: flex;
        align-items: center;
        justify-content: space-between;
        padding: 0 5%;
        box-shadow: 0 2px 8px rgba(0,0,0,0.15);
        font-family: system-ui, sans-serif;
        /* Fix to top */
        position: fixed;
        top: 0;
        left: 0;
        right: 0;
        z-index: 1000;
    }

    .nav-brand a {
        color: white;
        text-decoration: none;
        font-weight: bold;
        font-size: 1.25rem;
        letter-spacing: 1px;
    }

    .nav-links {
        list-style: none;
        display: flex;
        align-items: center;
        gap: 20px;
        margin: 0;
        padding: 0;
    }

    .nav-links li a {
        color: rgba(255,255,255,0.9);
        text-decoration: none;
        font-size: 0.9rem;
        transition: color 0.2s;
    }

    .nav-links li a:hover {
        color: white;
    }

    .signin-btn {
        background: white;
        color: #2d6a4f !important;
        padding: 8px 18px;
        border-radius: 4px;
        font-weight: bold;
    }

    /* Important: Adds space so the card doesn't hide under the nav */
    .nav-spacer {
        height: 80px; 
    }
</style>
<div class="nav-spacer"></div>