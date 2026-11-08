<?php
// Base Variables
$title = isset($title) ? $title : 'SAS-TI Apps';
$back_url = isset($back_url) ? $back_url : base_url('home');
$show_menu = isset($show_menu) ? $show_menu : true;
?>
<style>
    /* Shared Mobile Header Component */
    .mobile-header-shared {
        background: #3b82f6; /* Solid bright blue */
        position: relative;
        padding: 40px 20px 80px; /* More padding at bottom to allow overlap */
        border-radius: 0 0 40px 40px;
        overflow: hidden;
        margin-bottom: 25px;
    }

    /* Subtle Dot Pattern */
    .mobile-header-shared::before {
        content: '';
        position: absolute;
        top: 0; left: 0; right: 0; bottom: 0;
        background-image: radial-gradient(rgba(255, 255, 255, 0.15) 2px, transparent 2px);
        background-size: 15px 15px;
        opacity: 0.6;
        z-index: 1;
    }

    /* Gradient overlay for depth */
    .mobile-header-shared::after {
        content: '';
        position: absolute;
        bottom: 0; left: 0; right: 0;
        height: 60%;
        background: linear-gradient(to top, rgba(37, 99, 235, 0.6), transparent);
        z-index: 1;
        pointer-events: none;
    }

    .mhs-content {
        position: relative;
        z-index: 2;
        display: flex;
        justify-content: space-between;
        align-items: center;
    }

    .mhs-btn {
        width: 45px;
        height: 45px;
        border-radius: 50%;
        background: rgba(255, 255, 255, 0.15);
        display: flex;
        align-items: center;
        justify-content: center;
        color: white;
        text-decoration: none;
        transition: 0.2s;
        backdrop-filter: blur(4px);
        border: 1px solid rgba(255, 255, 255, 0.1);
    }
    
    .mhs-btn:hover {
        background: rgba(255, 255, 255, 0.25);
        color: white;
    }

    .mhs-title {
        color: white;
        font-weight: 700;
        font-size: 1.1rem;
        margin: 0;
        letter-spacing: 0.5px;
    }

    /* Content wrapper to pull up content into the header */
    .mhs-overlap-container {
        margin-top: -55px; /* Overlap amount */
        position: relative;
        z-index: 10;
        padding: 0 10px;
    }
</style>

<div class="mobile-header-shared reveal">
    <div class="mhs-content">
        <!-- Back Button -->
        <a href="<?= $back_url ?>" class="mhs-btn">
            <i class="bi bi-chevron-left fs-5" style="margin-left: -2px;"></i>
        </a>
        
        <!-- Center Title -->
        <h5 class="mhs-title outfit text-center"><?= htmlspecialchars($title) ?></h5>
        
        <!-- Right Action Button -->
        <?php if ($show_menu): ?>
            <a href="#" class="mhs-btn" onclick="event.preventDefault()">
                <i class="bi bi-three-dots-vertical fs-5"></i>
            </a>
        <?php else: ?>
            <div style="width: 45px;"></div>
        <?php endif; ?>
    </div>
</div>
