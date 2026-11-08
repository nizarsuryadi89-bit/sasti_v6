<?php if (!empty($sarpras_menu)): ?>
    <?php
    $sarpras_open = $this->uri->segment(1) === 'sarpras';
    $sarpras_section = $this->uri->segment(2) ?: 'dashboard';
    ?>
    <li class="sidebar-item sidebar-dropdown">
        <a class="sidebar-link <?= $sarpras_open ? '' : 'collapsed' ?>" href="#"
            data-bs-toggle="collapse" data-bs-target="#collapseSarpras"
            aria-expanded="<?= $sarpras_open ? 'true' : 'false' ?>" aria-controls="collapseSarpras">
            <i class="bi bi-buildings"></i> SARANA PRASARANA
            <i class="bi bi-chevron-down toggle-icon"></i>
        </a>
        <ul id="collapseSarpras" class="sidebar-submenu collapse <?= $sarpras_open ? 'show' : '' ?>" data-bs-parent="#sidebarAccordion">
            <?php foreach ($sarpras_menu as $key => $item): ?>
                <li>
                    <a class="sidebar-link <?= $sarpras_open && $sarpras_section === $key ? 'active' : '' ?>"
                        href="<?= html_escape(base_url($item['url'])) ?>"
                        <?= $sarpras_open && $sarpras_section === $key ? 'aria-current="page"' : '' ?>>
                        <?= html_escape($item['label']) ?>
                    </a>
                </li>
            <?php endforeach; ?>
        </ul>
    </li>
<?php endif; ?>
