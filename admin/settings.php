<?php
declare(strict_types=1);
$pageHeading = 'Settings & SEO';
require_once __DIR__ . '/_header.php';
require_role(['Super Admin','SEO Manager']);

if (isset($_POST['save_settings'])) {
    verify_csrf();
    foreach ($_POST['s'] as $k => $v) {
        db()->prepare('INSERT INTO website_settings (setting_key, setting_value) VALUES (?,?) ON DUPLICATE KEY UPDATE setting_value=VALUES(setting_value)')
            ->execute([$k, trim((string)$v)]);
    }
    audit_log('update','website_settings',0);
    flash('success','Settings saved.');
    redirect(APP_URL.'/admin/settings.php');
}

if (isset($_POST['save_seo'])) {
    verify_csrf();
    $path = trim((string)$_POST['page_path']);
    if ($path) {
        db()->prepare('INSERT INTO seo_metadata (page_path, meta_title, meta_description, canonical, og_image) VALUES (?,?,?,?,?) ON DUPLICATE KEY UPDATE meta_title=VALUES(meta_title), meta_description=VALUES(meta_description), canonical=VALUES(canonical), og_image=VALUES(og_image)')
            ->execute([$path, trim((string)$_POST['meta_title']), trim((string)$_POST['meta_description']), trim((string)$_POST['canonical']), trim((string)$_POST['og_image'])]);
        audit_log('update','seo_metadata',0);
        flash('success','SEO metadata saved.');
    }
    redirect(APP_URL.'/admin/settings.php#seo');
}
if (isset($_POST['delete_seo'])) {
    verify_csrf();
    db()->prepare('DELETE FROM seo_metadata WHERE id=?')->execute([(int)$_POST['delete_seo']]);
    flash('success','SEO entry deleted.');
    redirect(APP_URL.'/admin/settings.php#seo');
}

$settings = [];
foreach (db()->query('SELECT setting_key, setting_value FROM website_settings') as $r) { $settings[$r['setting_key']] = $r['setting_value']; }
$seoRows = db()->query('SELECT * FROM seo_metadata ORDER BY page_path')->fetchAll();
?>
<div class="panel">
  <h2>Website Settings</h2>
  <form method="post"><?= csrf_field() ?>
    <div class="form-2">
      <div class="field"><label>Site Name</label><input name="s[site_name]" value="<?= e($settings['site_name'] ?? '') ?>"></div>
      <div class="field"><label>Appointment Phone</label><input name="s[site_phone]" value="<?= e($settings['site_phone'] ?? '') ?>"></div>
      <div class="field"><label>Surgery Enquiries Phone</label><input name="s[site_phone_surgery]" value="<?= e($settings['site_phone_surgery'] ?? '') ?>"></div>
      <div class="field"><label>Email</label><input name="s[site_email]" value="<?= e($settings['site_email'] ?? '') ?>"></div>
      <div class="field"><label>WhatsApp Number (with country code)</label><input name="s[site_whatsapp]" value="<?= e($settings['site_whatsapp'] ?? '') ?>"></div>
      <div class="field"><label>Primary Colour (hex)</label><input name="s[primary_color]" value="<?= e($settings['primary_color'] ?? '#0d7d84') ?>"></div>
      <div class="field" style="grid-column:1/-1"><label>Appointment Categories (pipe-separated)</label><textarea name="s[appointment_categories]" rows="3"><?= e($settings['appointment_categories'] ?? '') ?></textarea></div>
    </div>
    <button class="btn btn-primary">Save Settings</button>
  </form>
</div>
<div class="panel" id="seo">
  <h2>SEO Metadata</h2>
  <form method="post" style="margin-bottom:26px"><?= csrf_field() ?>
    <div class="form-2">
      <div class="field"><label>Page Path (e.g. /about-dr-ritu-aurora.php)</label><input name="page_path" required placeholder="/page.php"></div>
      <div class="field"><label>Meta Title</label><input name="meta_title"></div>
      <div class="field"><label>Meta Description</label><input name="meta_description"></div>
      <div class="field"><label>Canonical URL</label><input name="canonical" placeholder="https://..."></div>
      <div class="field"><label>OG Image</label><input name="og_image"></div>
    </div>
    <button class="btn btn-primary">Add / Update</button>
  </form>
  <table><tr><th>Page</th><th>Meta Title</th><th></th></tr>
  <?php foreach ($seoRows as $r): ?>
  <tr><td style="font-size:.85rem"><?= e($r['page_path']) ?></td><td><?= e($r['meta_title'] ?? '') ?></td>
  <td><form method="post" onsubmit="return confirm('Delete?')"><?= csrf_field() ?><button class="btn btn-danger btn-sm" name="delete_seo" value="<?= (int)$r['id'] ?>">Del</button></form></td></tr>
  <?php endforeach; ?>
  </table>
</div>
<?php require_once __DIR__ . '/_footer.php'; ?>
