<?php
$adminPage = 'pages';
$pageTitle = 'Pages';
require_once __DIR__ . '/includes/layout-top.php';
require_once __DIR__ . '/includes/bulk.php';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    verify_csrf();
    $action = $_POST['action'] ?? '';
    $id = (int)($_POST['id'] ?? 0);
    $returnQs = $_POST['return_qs'] ?? '';

    if ($action === 'save') {
        $title = trim($_POST['title'] ?? '');
        $content = trim($_POST['content'] ?? '');
        $metaTitle = trim($_POST['meta_title'] ?? '');
        $metaDesc = trim($_POST['meta_description'] ?? '');
        $status = ($_POST['status'] ?? 'draft') === 'published' ? 'published' : 'draft';
        $footer = !empty($_POST['show_in_footer']) ? 1 : 0;
        $sort = (int)($_POST['sort_order'] ?? 0);
        $slug = unique_table_slug('pages', $title ?: 'page', $id ?: null);
        if ($title === '' || $content === '') {
            flash('error', 'Title and content required.');
            redirect('admin/pages.php' . ($id ? '?edit='.$id : '?edit=0'));
        }
        if ($id) {
            db()->prepare('UPDATE pages SET title=?, slug=?, content=?, meta_title=?, meta_description=?, status=?, show_in_footer=?, sort_order=? WHERE id=?')
               ->execute([$title,$slug,$content,$metaTitle,$metaDesc,$status,$footer,$sort,$id]);
            flash('success', 'Page updated.');
        } else {
            db()->prepare('INSERT INTO pages (title,slug,content,meta_title,meta_description,status,show_in_footer,sort_order) VALUES (?,?,?,?,?,?,?,?)')
               ->execute([$title,$slug,$content,$metaTitle,$metaDesc,$status,$footer,$sort]);
            flash('success', 'Page created.');
        }
        redirect('admin/pages.php');
    }

    if ($action === 'delete' && empty($_POST['ids'])) {
        db()->prepare('DELETE FROM pages WHERE id=?')->execute([$id]);
        flash('success', 'Page deleted.');
        redirect('admin/pages.php' . ($returnQs ? '?' . $returnQs : ''));
    }

    $ids = bulk_require_ids();
    if ($ids) {
        $ph = bulk_placeholders($ids);
        if ($action === 'bulk_status' && in_array($_POST['bulk_status'] ?? '', ['draft','published'], true)) {
            db()->prepare("UPDATE pages SET status=? WHERE id IN ($ph)")->execute([$_POST['bulk_status'], ...$ids]);
            flash('success', count($ids) . ' pages updated.');
        } elseif ($action === 'bulk_footer') {
            $val = ($_POST['bulk_value'] ?? '1') === '0' ? 0 : 1;
            db()->prepare("UPDATE pages SET show_in_footer=? WHERE id IN ($ph)")->execute([$val, ...$ids]);
            flash('success', count($ids) . ' pages footer flag updated.');
        } elseif ($action === 'bulk_delete') {
            db()->prepare("DELETE FROM pages WHERE id IN ($ph)")->execute($ids);
            flash('success', count($ids) . ' pages deleted.');
        }
        bulk_redirect('admin/pages.php');
    }
    redirect('admin/pages.php');
}

$edit = null;
if (isset($_GET['edit'])) {
    if ((int)$_GET['edit'] > 0) {
        $stmt = db()->prepare('SELECT * FROM pages WHERE id=?');
        $stmt->execute([(int)$_GET['edit']]);
        $edit = $stmt->fetch() ?: null;
    } else {
        $edit = false;
    }
}

$status = $_GET['status'] ?? '';
$q = trim($_GET['q'] ?? '');
$sql = 'SELECT * FROM pages WHERE 1=1';
$params = [];
if (in_array($status, ['draft','published'], true)) { $sql .= ' AND status=?'; $params[] = $status; }
if ($q !== '') { $sql .= ' AND (title LIKE ? OR slug LIKE ?)'; $like='%'.$q.'%'; array_push($params,$like,$like); }
$sql .= ' ORDER BY sort_order, id';
$stmt = db()->prepare($sql);
$stmt->execute($params);
$rows = $stmt->fetchAll();
$returnQs = http_build_query(array_filter(['status'=>$status,'q'=>$q], fn($v) => $v !== '' && $v !== null));
?>

<div class="sa-filter-card">
  <form method="get" class="sa-filter-grid">
    <div class="sa-field"><label>Search</label><input type="search" name="q" value="<?= e($q) ?>" placeholder="Title or slug"></div>
    <div class="sa-field"><label>Status</label>
      <select name="status">
        <option value="">All</option>
        <option value="published" <?= $status==='published'?'selected':'' ?>>Published</option>
        <option value="draft" <?= $status==='draft'?'selected':'' ?>>Draft</option>
      </select>
    </div>
    <div class="sa-field"><label>&nbsp;</label>
      <div class="sa-actions">
        <button class="sa-btn sa-btn-dark sa-btn-sm" type="submit">Filter</button>
        <a class="sa-btn sa-btn-ghost sa-btn-sm" href="<?= APP_URL ?>/admin/pages.php">Reset</a>
        <a class="sa-btn sa-btn-primary sa-btn-sm" href="?edit=0">+ New page</a>
      </div>
    </div>
  </form>
</div>

<div data-bulk>
  <form method="post" data-bulk-form>
    <?= csrf_field() ?>
    <input type="hidden" name="return_qs" value="<?= e($returnQs) ?>">
    <div data-bulk-id-slot></div>
    <div class="sa-bulk-bar" data-bulk-bar>
      <span><strong data-bulk-count>0</strong> selected</span>
      <select name="bulk_status"><option value="published">Publish</option><option value="draft">Draft</option></select>
      <button class="sa-btn sa-btn-primary sa-btn-sm" name="action" value="bulk_status" type="submit">Set status</button>
      <button class="sa-btn sa-btn-ghost sa-btn-sm" name="action" value="bulk_footer" type="submit" onclick="this.form.bulk_value.value='1'">Show in footer</button>
      <button class="sa-btn sa-btn-ghost sa-btn-sm" name="action" value="bulk_footer" type="submit" onclick="this.form.bulk_value.value='0'">Hide footer</button>
      <input type="hidden" name="bulk_value" value="1">
      <button class="sa-btn sa-btn-danger sa-btn-sm" name="action" value="bulk_delete" type="submit" data-bulk-confirm="Delete selected pages?">Delete</button>
    </div>

    <div class="sa-card">
      <div class="sa-card-head"><h2><?= count($rows) ?> pages</h2></div>
      <div class="sa-table-wrap">
        <table class="sa-table">
          <thead>
            <tr>
              <th class="sa-checkcol"><input type="checkbox" data-bulk-master></th>
              <th>Title</th><th>Slug</th><th>Footer</th><th>Status</th><th>Updated</th><th>Actions</th>
            </tr>
          </thead>
          <tbody>
          <?php foreach ($rows as $r): ?>
            <tr>
              <td class="sa-checkcol"><input type="checkbox" data-bulk-item value="<?= (int)$r['id'] ?>"></td>
              <td class="title"><?= e($r['title']) ?></td>
              <td><code style="font-family:var(--sa-mono);font-size:.75rem"><?= e($r['slug']) ?></code></td>
              <td><?= $r['show_in_footer'] ? 'Yes' : 'No' ?></td>
              <td><span class="sa-badge <?= e($r['status']) ?>"><?= e($r['status']) ?></span></td>
              <td><?= e(date('d M Y', strtotime($r['updated_at']))) ?></td>
              <td class="sa-actions">
                <a class="sa-btn sa-btn-ghost sa-btn-sm" href="?edit=<?= (int)$r['id'] ?>">Edit</a>
                <?php if ($r['status']==='published'): ?><a class="sa-btn sa-btn-ghost sa-btn-sm" href="<?= APP_URL ?>/page.php?slug=<?= e($r['slug']) ?>" target="_blank">View</a><?php endif; ?>
                <button form="page-del-<?= (int)$r['id'] ?>" class="sa-btn sa-btn-danger sa-btn-sm" type="submit" onclick="return confirm('Delete page?')">Delete</button>
              </td>
            </tr>
          <?php endforeach; ?>
          </tbody>
        </table>
      </div>
    </div>
  </form>
  <?php foreach ($rows as $r): ?>
    <form id="page-del-<?= (int)$r['id'] ?>" method="post"><?= csrf_field() ?><input type="hidden" name="return_qs" value="<?= e($returnQs) ?>"><input type="hidden" name="action" value="delete"><input type="hidden" name="id" value="<?= (int)$r['id'] ?>"></form>
  <?php endforeach; ?>
</div>

<?php if ($edit !== null):
  $p = $edit ?: ['title'=>'','content'=>'','meta_title'=>'','meta_description'=>'','status'=>'draft','show_in_footer'=>0,'sort_order'=>0];
?>
<div class="sa-card">
  <div class="sa-card-head"><h2><?= $edit ? 'Edit page' : 'New page' ?></h2><a class="sa-btn sa-btn-ghost sa-btn-sm" href="<?= APP_URL ?>/admin/pages.php">Close</a></div>
  <div class="sa-card-body">
    <form method="post" class="sa-form">
      <?= csrf_field() ?><input type="hidden" name="action" value="save"><input type="hidden" name="id" value="<?= (int)($edit['id'] ?? 0) ?>">
      <div class="sa-field"><label>Title *</label><input name="title" required value="<?= e($p['title']) ?>"></div>
      <div class="sa-field"><label>Content (HTML) *</label><textarea name="content" rows="12" required><?= e($p['content']) ?></textarea></div>
      <div class="sa-form-row">
        <div class="sa-field"><label>Meta title</label><input name="meta_title" value="<?= e($p['meta_title'] ?? '') ?>"></div>
        <div class="sa-field"><label>Meta description</label><input name="meta_description" value="<?= e($p['meta_description'] ?? '') ?>"></div>
      </div>
      <div class="sa-form-row-3">
        <div class="sa-field"><label>Status</label><select name="status"><option value="draft" <?= ($p['status']??'')==='draft'?'selected':'' ?>>Draft</option><option value="published" <?= ($p['status']??'')==='published'?'selected':'' ?>>Published</option></select></div>
        <div class="sa-field"><label>Sort order</label><input type="number" name="sort_order" value="<?= e($p['sort_order'] ?? 0) ?>"></div>
        <div class="sa-field" style="display:flex;align-items:end"><label class="sa-check"><input type="checkbox" name="show_in_footer" value="1" <?= !empty($p['show_in_footer'])?'checked':'' ?>> Show in footer</label></div>
      </div>
      <button class="sa-btn sa-btn-primary" type="submit" style="width:fit-content">Save page</button>
    </form>
  </div>
</div>
<?php endif; ?>

<?php require_once __DIR__ . '/includes/layout-bottom.php'; ?>
