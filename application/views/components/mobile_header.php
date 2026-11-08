<?php
/**
 * Dynamic Mobile Header Component
 * 
 * Expected variables:
 * @param string $header_title      Title of the header (e.g. "Pengajuan Izin")
 * @param string $header_back_url   URL for the back button (e.g. base_url('home'))
 * @param string $header_right_icon Icon for the right button (e.g. "bi-info-circle")
 * @param string $header_right_attrs Attributes for the right button (e.g. 'data-bs-toggle="modal" data-bs-target="#modalSOP"')
 * @param string $header_content    Extra HTML content to display below the title (e.g. Identity Card)
 */
?>
<style>
    .mobile-header-dynamic {
        background: linear-gradient(135deg, #1e293b 0%, #0f172a 100%);
        padding: 40px 20px 50px;
        border-radius: 0 0 40px 40px; 
        position: relative; 
        overflow: hidden;
    }
    .mobile-header-dynamic::after {
        content: ''; position: absolute; top: -50%; left: -50%; width: 200%; height: 200%;
        background: radial-gradient(circle, rgba(255, 255, 255, 0.05) 0%, transparent 70%);
        pointer-events: none;
    }
    .btn-header-action {
        width: 36px; height: 36px; display: flex; align-items: center; justify-content: center;
        background: rgba(255, 255, 255, 0.15); border: none; border-radius: 50%;
        color: white; backdrop-filter: blur(5px); transition: 0.2s; text-decoration: none;
    }
    .btn-header-action:hover {
        background: rgba(255, 255, 255, 0.25); color: white;
    }
    .reveal-header { animation: revealHeader 0.8s cubic-bezier(0.16, 1, 0.3, 1) forwards; opacity: 0; }
    @keyframes revealHeader { from { opacity: 0; transform: translateY(-20px); } to { opacity: 1; transform: translateY(0); } }
</style>

<div class="mobile-header-dynamic reveal-header">
    <div class="d-flex justify-content-between align-items-center mb-4">
        <!-- Left: Back Button -->
        <?php if (!empty($header_back_url)): ?>
            <a href="<?= $header_back_url ?>" class="btn-header-action shadow-sm" style="position: relative; z-index: 10;">
                <i class="bi bi-chevron-left fs-5" style="margin-right:2px;"></i>
            </a>
        <?php else: ?>
            <div style="width: 36px;"></div>
        <?php endif; ?>

        <!-- Center: Title -->
        <h5 class="text-white fw-bold mb-0 outfit" style="font-family: 'Outfit', sans-serif;"><?= isset($header_title) ? $header_title : '' ?></h5>

        <!-- Right: Action Button -->
        <?php if (!empty($header_right_icon)): ?>
            <div style="width: 36px; position: relative; z-index: 10;">
                <button type="button" class="btn-header-action shadow-sm w-100 h-100" <?= isset($header_right_attrs) ? $header_right_attrs : '' ?>>
                    <i class="bi <?= $header_right_icon ?> fs-5"></i>
                </button>
            </div>
        <?php else: ?>
            <div style="width: 36px;"></div>
        <?php endif; ?>
    </div>
    
    <!-- Extra Content (e.g. Cards, Profiles) -->
    <?php if (!empty($header_content)): ?>
        <div style="position: relative; z-index: 10;">
            <?= $header_content ?>
        </div>
    <?php endif; ?>
</div>
