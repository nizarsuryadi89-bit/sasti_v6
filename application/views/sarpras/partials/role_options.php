<?php if (!empty($sarpras_role_options)): ?>
    <?php
    $sarpras_selected_roles = isset($sarpras_selected_roles) ? $sarpras_selected_roles : [];
    $sarpras_role_prefix = isset($sarpras_role_prefix) ? $sarpras_role_prefix : 'sarpras-role';
    $sarpras_desc_map = [
        'admin_sarpras' => 'Kelola penuh master, aset & mutasi',
        'petugas_sarpras' => 'Input aset & update kondisi barang',
        'viewer_sarpras' => 'Lihat data & laporan sarpras',
    ];
    ?>
    <div class="col-12 mt-2">
        <div class="role-group-label text-primary">
            <i class="bi bi-buildings-fill me-1"></i> Sarana Prasarana
        </div>
    </div>
    <?php foreach ($sarpras_role_options as $key => $option): ?>
        <?php
        $sarpras_checkbox_id = $sarpras_role_prefix . '-' . $key;
        $is_checked = in_array($key, $sarpras_selected_roles, true);
        $desc = isset($sarpras_desc_map[$key]) ? $sarpras_desc_map[$key] : 'Akses modul sarana prasarana';
        ?>
        <div class="col-12 col-sm-6 col-md-4">
            <label class="role-tile <?= $is_checked ? 'is-selected' : '' ?>" for="<?= html_escape($sarpras_checkbox_id) ?>">
                <input class="form-check-input role-checkbox" type="checkbox" name="roles[]"
                    id="<?= html_escape($sarpras_checkbox_id) ?>" value="<?= html_escape($key) ?>"
                    <?= $is_checked ? 'checked' : '' ?>>
                <span class="role-tile-content">
                    <span class="role-tile-title"><?= html_escape($option['label']) ?></span>
                    <span class="role-tile-desc"><?= html_escape($desc) ?></span>
                </span>
            </label>
        </div>
    <?php endforeach; ?>
<?php endif; ?>
