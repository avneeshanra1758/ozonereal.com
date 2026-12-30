<?php
$adminPage = 'media';
$pageTitle = 'Media library';
require_once __DIR__ . '/includes/layout-top.php';
require_once __DIR__ . '/includes/bulk.php';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    verify_csrf();
    $action = $_POST['action'] ?? '';
    $returnQs = $_POST['return_qs'] ?? '';

    if ($action === 'upload') {
        $folder = trim($_POST['folder'] ?? 'general') ?: 'general';
        $count = 0;
        if (!empty($_FILES['files']['name'][0])) {
            $n = count($_FILES['files']['name']);
            for ($i = 0; $i < $n; $i++) {
                $file = [
                    'name' => $_FILES['files']['name'][$i],
                    'type' => $_FILES['files']['type'][$i],
                    'tmp_name' => $_FILES['files']['tmp_name'][$i],
                    'error' => $_FILES['files']['error'][$i],
                    'size' => $_FILES['files']['size'][$i],
                ];
                if (upload_media_file($file, $folder, (int)$user['id'])) $count++;
            }
        }
        flash($count ? 'success' : 'error', $count ? "$count file(s) uploaded." : 'Upload failed. Use JPG/PNG/WebP under 8MB.');
        redirect('admin/media.php');
    }

    if ($action === 'delete' && empty($_POST['ids'])) {
        $id = (int)($_POST['id'] ?? 0);
        $stmt = db()->prepare('SELECT filename FROM media WHERE id=?');
        $stmt->execute([$id]);
        $row = $stmt->fetch();
        if ($row) {
            $path = APP_ROOT . '/uploads/media/' . $row['filename'];
            if (is_file($path)) @unlink($path);
            db()->prepare('DELETE FROM media WHERE id=?')->execute([$id]);
            flash('success', 'Media deleted.');
        }
        redirect('admin/media.php' . ($returnQs ? '?' . $returnQs : ''));
    }

    if ($action === 'bulk_folder') {
        $ids = bulk_require_ids();
        $folder = trim($_POST['bulk_folder'] ?? 'general') ?: 'general';
        if ($ids) {
            $ph = bulk_placeholders($ids);
            db()->prepare("UPDATE media SET folder=? WHERE id IN ($ph)")->execute([$folder, ...$ids]);
            flash('success', count($ids) . ' files moved to "' . $folder . '".');
            bulk_redirect('admin/media.php');
        }
    }

    if ($action === 'bulk_delete') {
        $ids = bulk_require_ids();
        if ($ids) {
            $ph = bulk_placeholders($ids);
            $stmt = db()->prepare("SELECT id, filename FROM media WHERE id IN ($ph)");
            $stmt->execute($ids);
            foreach ($stmt->fetchAll() as $row) {
                $path = APP_ROOT . '/uploads/media/' . $row['filename'];
                if (is_file($path)) @unlink($path);
            }
            db()->prepare("DELETE FROM media WHERE id IN ($ph)")->execute($ids);
            flash('success', count($ids) . ' files deleted.');
            bulk_redirect('admin/media.php');
        }
    }
    redirect('admin/media.php');
}

$folder = trim($_GET['folder'] ?? '');
$q = trim($_GET['q'] ?? '');
$sql = 'SELECT * FROM media WHERE 1=1';
$params = [];
if ($folder !== '') { $sql .= ' AND folder=?'; $params[] = $folder; }
if ($q !== '') { $sql .= ' AND (original_name LIKE ? OR filename LIKE ? OR alt_text LIKE ?)'; $like='%'.$q.'%'; array_push($params,$like,$like,$like); }
$sql .= ' ORDER BY created_at DESC';
$stmt = db()->prepare($sql);
$stmt->execute($params);
$rows = $stmt->fetchAll();
$folders = db()->query('SELECT DISTINCT folder FROM media ORDER BY folder')->fetchAll(PDO::FETCH_COLUMN);
$returnQs = http_build_query(array_filter(['folder'=>$folder,'q'=>$q], fn($v) => $v !== '' && $v !== null));
?>

<div class="sa-grid-2">
  <div class="sa-card">
    <div class="sa-card-head"><h2>Upload assets</h2></div>
    <div class="sa-card-body">
      <form method="post" enctype="multipart/form-data" class="sa-form">
        <?= csrf_field() ?><input type="hidden" name="action" value="upload">
        <div class="sa-field"><label>Folder</label>
          <input name="folder" list="folders" value="general" placeholder="general / blog / hero">
          <datalist id="folders"><?php foreach ($folders as $f): ?><option value="<?= e($f) ?>"><?php endforeach; ?></datalist>
        </div>
        <div class="sa-field"><label>Images</label><input type="file" name="files[]" accept="image/*" multiple required></div>
        <button class="sa-btn sa-btn-primary" type="submit" style="width:fit-content">Upload</button>
      </form>
    </div>
  </div>
  <div class="sa-card">
    <div class="sa-card-head"><h2>Filter library</h2></div>
    <div class="sa-card-body">
      <form method="get" class="sa-form">
        <div class="sa-field"><label>Search</label><input type="search" name="q" value="<?= e($q) ?>" placeholder="File name"></div>
        <div class="sa-field"><label>Folder</label>
          <select name="folder">
            <option value="">All folders</option>
            <?php foreach ($folders as $f): ?>
              <option value="<?= e($f) ?>" <?= $folder===$f?'selected':'' ?>><?= e($f) ?></option>
            <?php endforeach; ?>
          </select>
        </div>
        <div class="sa-actions">
          <button class="sa-btn sa-btn-dark sa-btn-sm" type="submit">Filter</button>
          <a class="sa-btn sa-btn-ghost sa-btn-sm" href="<?= APP_URL ?>/admin/media.php">Reset</a>
        </div>
      </form>
    </div>
  </div>
</div>

<div data-bulk>
  <form method="post" data-bulk-form>
    <?= csrf_field() ?>
    <input type="hidden" name="return_qs" value="<?= e($returnQs) ?>">
    <div data-bulk-id-slot></div>
    <div class="sa-bulk-bar" data-bulk-bar>
      <span><strong data-bulk-count>0</strong> selected</span>
      <input type="text" name="bulk_folder" placeholder="Move to folder" list="folders" style="padding:.4rem .65rem;border-radius:8px;border:1px solid rgba(255,255,255,.15);background:rgba(255,255,255,.08);color:#fff;min-width:140px">
      <button class="sa-btn sa-btn-ghost sa-btn-sm" name="action" value="bulk_folder" type="submit">Move folder</button>
      <button class="sa-btn sa-btn-danger sa-btn-sm" name="action" value="bulk_delete" type="submit" data-bulk-confirm="Delete selected media files?">Delete</button>
    </div>

    <div class="sa-card">
      <div class="sa-card-head">
        <h2><?= count($rows) ?> files</h2>
        <label class="sa-check" style="font-size:.8rem;color:var(--sa-muted)"><input type="checkbox" data-bulk-master> Select all</label>
      </div>
      <div class="sa-card-body">
        <?php if (!$rows): ?>
          <div class="sa-empty"><strong>No media yet</strong>Upload photography, logos, and covers.</div>
        <?php else: ?>
          <div class="sa-media-grid">
            <?php foreach ($rows as $m):
              $url = APP_URL . '/uploads/media/' . $m['filename'];
            ?>
              <div class="sa-media-item">
                <div class="thumb" style="position:relative">
                  <label style="position:absolute;top:8px;left:8px;z-index:2;background:rgba(255,255,255,.9);border-radius:6px;padding:4px;display:flex">
                    <input type="checkbox" data-bulk-item value="<?= (int)$m['id'] ?>">
                  </label>
                  <img src="<?= e($url) ?>" alt="<?= e($m['alt_text'] ?: $m['original_name']) ?>">
                </div>
                <div class="meta">
                  <strong title="<?= e($m['original_name']) ?>"><?= e($m['original_name']) ?></strong>
                  <small><?= e($m['folder']) ?> · <?= number_format(($m['size'] ?? 0)/1024, 0) ?> KB</small>
                  <div class="sa-actions" style="margin-top:.5rem">
                    <button class="sa-btn sa-btn-ghost sa-btn-sm" type="button" onclick="navigator.clipboard.writeText('<?= e($url) ?>');this.textContent='Copied';">Copy URL</button>
                    <button form="media-del-<?= (int)$m['id'] ?>" class="sa-btn sa-btn-danger sa-btn-sm" type="submit" onclick="return confirm('Delete file?')">Delete</button>
                  </div>
                </div>
              </div>
            <?php endforeach; ?>
          </div>
        <?php endif; ?>
      </div>
    </div>
  </form>
  <?php foreach ($rows as $m): ?>
    <form id="media-del-<?= (int)$m['id'] ?>" method="post"><?= csrf_field() ?><input type="hidden" name="return_qs" value="<?= e($returnQs) ?>"><input type="hidden" name="action" value="delete"><input type="hidden" name="id" value="<?= (int)$m['id'] ?>"></form>
  <?php endforeach; ?>
</div>

<?php require_once __DIR__ . '/includes/layout-bottom.php'; ?>
