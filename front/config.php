<?php
include '../../../inc/includes.php';
Session::checkRight('config', READ);

$defaults = [
   'skip_when_user_empty' => 1,
   'trigger_when_group_empty' => 1,
   'trigger_when_user_changed' => 1,
   'skip_when_both_empty' => 1,
   'enabled_itemtypes' => ['Computer','Monitor','Peripheral','Phone','Printer','NetworkEquipment'],
   'enable_logging' => 1,
   'respect_locked_fields' => 1,
   'protected_group_ids' => ''
];
$config = [];
if (class_exists('Config')) {
   $config = Config::getConfigurationValues('plugin:autogroupfromuser');
}
foreach ($defaults as $k => $v) {
   if (!isset($config[$k])) { $config[$k] = $v; }
}
// normalize enabled_itemtypes to array for rendering
$enabled_types = [];
if (isset($config['enabled_itemtypes'])) {
   if (is_array($config['enabled_itemtypes'])) {
      $enabled_types = $config['enabled_itemtypes'];
   } else {
      $enabled_types = array_filter(array_map('trim', explode(',', (string)$config['enabled_itemtypes'])));
   }
} else {
   $enabled_types = $defaults['enabled_itemtypes'];
}
if (isset($_POST['update'])) {
   Session::checkRight('config', UPDATE);
   $values = [
      'skip_when_user_empty' => isset($_POST['skip_when_user_empty']) ? 1 : 0,
      'trigger_when_group_empty' => isset($_POST['trigger_when_group_empty']) ? 1 : 0,
      'trigger_when_user_changed' => isset($_POST['trigger_when_user_changed']) ? 1 : 0,
      'skip_when_both_empty' => isset($_POST['skip_when_both_empty']) ? 1 : 0,
      'enabled_itemtypes' => isset($_POST['enabled_itemtypes']) && is_array($_POST['enabled_itemtypes']) ? implode(',', $_POST['enabled_itemtypes']) : '',
      'enable_logging' => isset($_POST['enable_logging']) ? 1 : 0,
      'respect_locked_fields' => isset($_POST['respect_locked_fields']) ? 1 : 0,
      'protected_group_ids' => isset($_POST['protected_group_ids'])
         ? implode(',', array_values(array_filter(array_map('intval', explode(',', (string)$_POST['protected_group_ids'])))))
         : ''
   ];
   if (class_exists('Config')) {
      Config::setConfigurationValues('plugin:autogroupfromuser', $values);
   }
   Html::redirect($CFG_GLPI['root_doc'].'/plugins/autogroupfromuser/front/config.php');
}
$protected_display = is_array($config['protected_group_ids'] ?? null)
   ? implode(',', $config['protected_group_ids'])
   : (string)($config['protected_group_ids'] ?? '');

Html::header(__('Plugin configuration'), $_SERVER['PHP_SELF'], 'config', 'plugins');
echo '<style>';
echo '.ldapgov-guide{background:var(--tblr-bg-surface-secondary,transparent);border:1px solid var(--tblr-border-color,#d8dee4);border-radius:.375rem;padding:.75rem 1rem;color:var(--tblr-body-color,#1d1d1f);line-height:1.55}';
echo '.ldapgov-guide strong,.ldapgov-guide b{color:var(--tblr-body-color,#1d1d1f)}';
echo '.ldapgov-section{margin:1.25rem 0 .5rem;padding-bottom:.35rem;border-bottom:1px solid var(--tblr-border-color,#d8dee4);font-size:1.05rem;font-weight:600;color:var(--tblr-body-color,#1d1d1f)}';
echo '.ldapgov-field{padding:.45rem 0}';
echo '.ldapgov-field>label,.ldapgov-label{display:inline-flex;align-items:center;gap:.5rem;margin:0;font-weight:500;color:var(--tblr-body-color,#1d1d1f);cursor:pointer}';
echo '.ldapgov-help{margin:.2rem 0 0 1.6rem;color:var(--tblr-body-color,#1d1d1f);opacity:.85;font-size:.875rem;line-height:1.5}';
echo '.ldapgov-grid{display:grid;grid-template-columns:repeat(auto-fit,minmax(180px,1fr));gap:.45rem 1rem;margin:.35rem 0 0 1.6rem}';
echo '.ldapgov-grid label{display:inline-flex;align-items:center;gap:.5rem;margin:0;color:var(--tblr-body-color,#1d1d1f);cursor:pointer}';
echo '.ldapgov-input{margin:.35rem 0 0 1.6rem;max-width:28rem}';
echo '.ldapgov-input .form-control{width:100%}';
echo '.ldapgov-actions{margin-top:1.25rem;padding-top:.75rem;border-top:1px solid var(--tblr-border-color,#d8dee4)}';
echo '.ldapgov-form code,.ldapgov-guide code,.ldapgov-help code{color:var(--tblr-body-color,#1d1d1f);background:color-mix(in srgb,var(--tblr-body-color,#1d1d1f) 12%,transparent);padding:.05rem .25rem;border-radius:.2rem}';
echo '</style>';
echo '<div class="card"><div class="card-body">';
echo '<h3 class="card-title">'.__('Plugin configuration').' — Auto Group from User</h3>';
echo '<div class="ldapgov-guide mb-3">';
echo '<strong>配置说明：</strong>本插件在资产<strong>新增或更新前</strong>触发，读取资产使用人（<code>users_id</code>）在 <code>glpi_users.groups_id</code> 中的默认分组，并据此设置资产群组（<code>groups_id</code>）。';
echo '它只写资产群组，不修改用户默认分组，也不创建或调整群组层级。';
echo '在 LDAP 治理链中位于最后一环：<code>Full path of organizational structure（群组层级）</code> → <code>LDAP Default Group（用户默认分组）</code> → <strong>Auto Group from User（资产群组）</strong>。';
echo '</div>';

echo '<form method="post" class="ldapgov-form">';
echo '<input type="hidden" name="_glpi_csrf_token" value="'.Session::getNewCSRFToken().'">';

echo '<div class="ldapgov-section">'.__('Rules').'</div>';
echo '<div class="ldapgov-field">';
echo '<label><input type="checkbox" class="form-check-input" name="skip_when_user_empty"'.($config['skip_when_user_empty']?' checked':'').'>'.__('Skip when user empty').'</label>';
echo '<div class="ldapgov-help">资产使用人为空时直接跳过，不改动资产当前群组。默认开启，避免清空资产领用人时误改归属。</div></div>';

echo '<div class="ldapgov-field">';
echo '<label><input type="checkbox" class="form-check-input" name="trigger_when_group_empty"'.($config['trigger_when_group_empty']?' checked':'').'>'.__('Trigger when group empty').'</label>';
echo '<div class="ldapgov-help">资产群组为 0（空）时，用使用人的默认分组补齐。默认开启；资产已有群组时不覆盖。</div></div>';

echo '<div class="ldapgov-field">';
echo '<label><input type="checkbox" class="form-check-input" name="trigger_when_user_changed"'.($config['trigger_when_user_changed']?' checked':'').'>'.__('Trigger when user changed').'</label>';
echo '<div class="ldapgov-help">更新资产时若 <code>users_id</code> 发生变化，按新使用人的默认分组重设资产群组（领用/调拨场景）。受下方「群组保护」约束。默认开启。</div></div>';

echo '<div class="ldapgov-field">';
echo '<label><input type="checkbox" class="form-check-input" name="skip_when_both_empty"'.($config['skip_when_both_empty']?' checked':'').'>'.__('Skip when both user and group empty').'</label>';
echo '<div class="ldapgov-help">使用人与资产群组同时为空时跳过（优先级高于「当用户为空时跳过」）。默认开启。</div></div>';

echo '<div class="ldapgov-section">'.__('Apply to assets').'</div>';
echo '<div class="ldapgov-help" style="margin-left:0">仅对勾选的资产类型生效；未勾选类型在触发时直接跳过并记录 <code>cfg_skip_itemtype_disabled</code>。可多选。</div>';
$itemtypes = [
   'Computer' => __('Computer'),
   'Monitor' => __('Monitor'),
   'Peripheral' => __('Peripheral'),
   'Phone' => __('Phone'),
   'Printer' => __('Printer'),
   'NetworkEquipment' => __('Network equipment')
];
echo '<div class="ldapgov-grid">';
foreach ($itemtypes as $type => $label) {
   $checked = in_array($type, (array)$enabled_types) ? ' checked' : '';
   echo '<label><input type="checkbox" class="form-check-input" name="enabled_itemtypes[]" value="'.$type.'"'.$checked.'>'.$label.'</label>';
}
echo '</div>';

echo '<div class="ldapgov-section">群组保护（与工单资产同步协同）</div>';
echo '<div class="ldapgov-help" style="margin-left:0">以下两项任一命中即跳过写入 <code>groups_id</code>，并记日志 <code>skip_group_protected</code>（含 <code>reason=locked</code> / <code>reason=protected_group</code>），用于避免覆盖 aiagent TicketSync 等规则维护的保管群组。</div>';
echo '<div class="ldapgov-field">';
echo '<label><input type="checkbox" class="form-check-input" name="respect_locked_fields"'.(!empty($config['respect_locked_fields'])?' checked':'').'>尊重资产群组字段锁</label>';
echo '<div class="ldapgov-help">若 <code>glpi_lockedfields</code> 中存在该资产 <code>groups_id</code> 的锁行则跳过，与 TicketSync <code>isLocked()</code> 同口径（存在锁行即受保护）。默认开启。</div></div>';

echo '<div class="ldapgov-field">';
echo '<label class="ldapgov-label" for="protected_group_ids">受保护保管群组 ID</label>';
echo '<div class="ldapgov-input"><input type="text" class="form-control" id="protected_group_ids" name="protected_group_ids" value="'.htmlspecialchars($protected_display, ENT_QUOTES, 'UTF-8').'" placeholder="例如：162">';
echo '<div class="ldapgov-help" style="margin-left:0">逗号分隔的群组 ID 白名单；当资产当前群组命中任一 ID 时跳过覆盖。用于保护由保管规则指定的群组（测试环境当前为 162「信息管理组」）。留空表示不启用白名单。</div></div></div>';

echo '<div class="ldapgov-section">'.__('Logging').'</div>';
echo '<div class="ldapgov-field">';
echo '<label><input type="checkbox" class="form-check-input" name="enable_logging"'.($config['enable_logging']?' checked':'').'>'.__('Enable logging').'</label>';
echo '<div class="ldapgov-help">写入 GLPI 日志文件 <code>files/_log/autogroupfromuser.log</code>，记录触发/跳过原因及目标群组；排障时先按时间戳与 <code>itemid</code> 检索。默认开启。</div></div>';

echo '<div class="ldapgov-actions"><button type="submit" name="update" class="btn btn-primary">'.__('Save').'</button></div>';
echo '</form>';
echo '</div></div>';

echo '<div class="card mt-3"><div class="card-body">';
echo '<h5 class="card-title">排障与协同要点</h5>';
echo '<ul class="mb-2 small ldapgov-help" style="margin-left:0">';
echo '<li>本插件依赖使用人的默认分组；若用户 <code>glpi_users.groups_id=0</code>，本插件会记 <code>skip_no_default_group</code>，需先检查 LDAP Default Group 与 LDAP 成员关系。</li>';
echo '<li>资产已有群组且使用人未变更时不会覆盖（<code>skip_group_present</code>）；如需重算，请先确认字段锁与保管群组白名单口径。</li>';
echo '<li>配置保存后立即生效（读取 <code>glpi_configs</code>），无需停用或重装插件。</li>';
echo '</ul>';
global $DB, $CFG_GLPI;
$gov_active = false;
$gov_it = $DB->request([
   'SELECT' => ['state'],
   'FROM'   => 'glpi_plugins',
   'WHERE'  => ['directory' => 'fullpathoforganizationalstructure'],
   'LIMIT'  => 1
]);
foreach ($gov_it as $gov_row) {
   $gov_active = ((int)$gov_row['state'] === 1);
}
if ($gov_active) {
   echo '<a href="'.htmlspecialchars($CFG_GLPI['root_doc'], ENT_QUOTES, 'UTF-8').'/plugins/fullpathoforganizationalstructure/governance" class="btn btn-outline-primary btn-sm">LDAP 用户与群组治理总览</a>';
}
echo '</div></div>';
Html::footer();
