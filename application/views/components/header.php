<?php
// Dynamic breadcrumb generation based on URL segments
$segments = $this->uri->segment_array();
$breadcrumbs = [];
$url = base_url();

// Add dashboard as first item
if (empty($segments)) {
    $breadcrumbs[] = ['name' => 'Dashboard', 'url' => $url, 'active' => true];
} else {
    $breadcrumbs[] = ['name' => 'Dashboard', 'url' => $url, 'active' => false];
    
    $current_url = base_url();
    $total_segments = count($segments);
    $i = 1;
    
    foreach ($segments as $segment) {
        $current_url .= $segment . '/';
        // Clean segment for display
        $name = ucwords(str_replace(['_', '-'], ' ', $segment));
        $is_active = ($i == $total_segments);
        
        // Skip numeric IDs from breadcrumb usually
        if (!is_numeric($segment)) {
            $breadcrumbs[] = [
                'name' => $name,
                'url' => $current_url,
                'active' => $is_active
            ];
        }
        $i++;
    }
}
?>

<?php
// By default, make all headers full width for consistency with portal page
$hero_classes = 'global-premium-hero d-flex flex-column flex-md-row justify-content-between align-items-center gap-3 rounded-0 px-4 px-md-5';
?>

<div class="<?= $hero_classes ?>" style="margin: -1.5rem -1.5rem 1.5rem -1.5rem; position: sticky; top: 0; z-index: 999;">
    <div>
        <!-- Breadcrumb -->
        <div class="hero-breadcrumb">
            <?php foreach ($breadcrumbs as $idx => $crumb): ?>
                <?php if ($crumb['active']): ?>
                    <span class="current"><?= $crumb['name'] ?></span>
                <?php else: ?>
                    <a href="<?= $crumb['url'] ?>"><?= $crumb['name'] ?></a>
                    <span class="separator"><i class="bi bi-chevron-right"></i></span>
                <?php endif; ?>
            <?php endforeach; ?>
        </div>
        
        <h2 class="fw-bold"><?= isset($title) ? $title : '' ?></h2>
        <p class="mb-0 text-white-50"><?= isset($subtitle) ? $subtitle : '' ?></p>
    </div>
    
    <?php if (!empty($actions)): ?>
        <div class="d-flex gap-2 flex-wrap">
            <?= $actions ?>
        </div>
    <?php endif; ?>
</div>
