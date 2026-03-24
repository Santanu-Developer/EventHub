<?php include 'header.php'; ?>
<!-- Splash Animation Start -->
<div id="splash-screen">
    <div class="splash-text">PLANIT</div>
</div>

<style>
    /* Fullscreen splash container */
    #splash-screen {
        position: fixed;
        top: 0; left: 0; right: 0; bottom: 0;
        background: linear-gradient(-45deg, #0f2027, #203a43, #2c5364);
        background-size: 300% 300%;
        animation: bgMove 1s ease-in-out;
        display: flex;
        justify-content: center;
        align-items: center;
        z-index: 9999;
        transition: opacity 0.8s ease, visibility 0.8s ease;
    }

    /* PLAINIT text styling */
    .splash-text {
        font-size: 64px;
        font-weight: bold;
        background: linear-gradient(45deg, #ffffff, #f2f2f2, #dddddd);
        background-size: 300% 300%;
        -webkit-background-clip: text;
        -webkit-text-fill-color: transparent;
        animation: textMove 3s ease-in-out;
        font-family: 'Roboto', sans-serif;
        text-align: center;
    }

    /* Background moves in one direction */
    @keyframes bgMove {
        0% { background-position: 0% 50%; }
        100% { background-position: 100% 50%; }
    }

    /* Text gradient moves in the opposite direction */
    @keyframes textMove {
        0% { background-position: 100% 50%; }
        100% { background-position: 0% 50%; }
    }
</style>

<script>
    // Remove splash after 3 seconds
    window.addEventListener('load', () => {
        const splash = document.getElementById('splash-screen');
        setTimeout(() => {
            splash.style.opacity = '0';
            splash.style.visibility = 'hidden';
            setTimeout(() => splash.remove(), 800);
        }, 2000); // 3s animation
    });
</script>
<!-- Splash Animation End -->

<div id="layoutSidenav">
    <?php include 'sidebar.php'; ?>
    <div id="layoutSidenav_content">
        <main class="container mt-4">

        </main>
        <?php include 'footer.php'; ?>
    </div>
</div>