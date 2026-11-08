<?php if (!empty($sarpras_role_options)): ?>
    <?php
    $sarpras_selected_roles = isset($sarpras_selected_roles) ? $sarpras_selected_roles : [];
    $sarpras_role_prefix = isset($sarpras_role_prefix) ? $sarpras_role_prefix : 'sarpras-role';
    ?>
    <div class="col-12"><div class="small fw-bold text-primary mt-2">Sarana Prasarana</div></div>
    <?php foreach ($sarpras_role_options as $key => $option): ?>
        <?php $sarpras_checkbox_id = $sarpras_role_prefix . '-' . $key; ?>
        <div class="col-12 col-md-4">
            <div class="form-check p-card bg-light border-0 p-3 rounded-4" style="box-shadow: none;">
                <input class="form-check-input ms-0 me-2" type="checkbox" name="roles[]"
                    id="<?= html_escape($sarpras_checkbox_id) ?>" value="<?= html_escape($key) ?>"
                    <?= in_array($key, $sarpras_selected_roles, true) ? 'checked' : '' ?>>
                <label class="form-check-label fw-bold" for="<?= html_escape($sarpras_checkbox_id) ?>">
                    <?= html_escape($option['label']) ?>
                </label>
            </div>
        </div>
    <?php endforeach; ?>
<?php endif; ?>
