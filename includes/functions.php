<?php
require_once __DIR__ . '/../config/app.php';
require_once __DIR__ . '/../config/database.php';

// PHP 7.4+ polyfills (some shared hosts still lack PHP 8 string helpers)
if (!function_exists('str_starts_with')) {
    function str_starts_with($haystack, $needle): bool
    {
        $haystack = (string)$haystack;
        $needle = (string)$needle;
        return $needle === '' || strncmp($haystack, $needle, strlen($needle)) === 0;
    }
}
if (!function_exists('str_ends_with')) {
    function str_ends_with($haystack, $needle): bool
    {
        $haystack = (string)$haystack;
        $needle = (string)$needle;
        if ($needle === '') return true;
        $len = strlen($needle);
        return substr($haystack, -$len) === $needle;
    }
}
if (!function_exists('str_contains')) {
    function str_contains($haystack, $needle): bool
    {
        $haystack = (string)$haystack;
        $needle = (string)$needle;
        return $needle === '' || strpos($haystack, $needle) !== false;
    }
}

function e(?string $str): string
{
    return htmlspecialchars($str ?? '', ENT_QUOTES, 'UTF-8');
}

function redirect(string $path): void
{
    if (preg_match('#^https?://#i', $path)) {
        $url = $path;
    } else {
        $url = rtrim(APP_URL, '/') . '/' . ltrim($path, '/');
    }
    if (!headers_sent()) {
        header('Location: ' . $url);
    }
    exit;
}

function flash(string $key, ?string $message = null): ?string
{
    if ($message !== null) {
        $_SESSION['flash'][$key] = $message;
        return null;
    }
    if (!empty($_SESSION['flash'][$key])) {
        $msg = $_SESSION['flash'][$key];
        unset($_SESSION['flash'][$key]);
        return $msg;
    }
    return null;
}

function is_logged_in(): bool
{
    return !empty($_SESSION['user_id']);
}

function current_user(): ?array
{
    if (!is_logged_in()) return null;
    static $user = null;
    if ($user === null) {
        try {
            $stmt = db()->prepare('SELECT * FROM users WHERE id = ? AND status = "active"');
            $stmt->execute([$_SESSION['user_id']]);
            $user = $stmt->fetch() ?: null;
            if (!$user) {
                unset($_SESSION['user_id'], $_SESSION['user_role']);
            }
        } catch (Throwable $e) {
            $user = null;
        }
    }
    return $user;
}

function require_login(): void
{
    if (!is_logged_in()) {
        flash('error', 'Please log in to continue.');
        redirect('login.php');
    }
}

function require_role(array $roles): void
{
    require_login();
    $user = current_user();
    if (!$user || !in_array($user['role'], $roles, true)) {
        flash('error', 'You do not have permission to access that page.');
        redirect('index.php');
    }
}

function slugify(string $text): string
{
    $text = strtolower(trim($text));
    $text = preg_replace('/[^a-z0-9]+/', '-', $text);
    return trim($text, '-') ?: 'property-' . time();
}

function unique_slug(string $title, ?int $excludeId = null): string
{
    return unique_table_slug('properties', $title, $excludeId);
}

function unique_table_slug(string $table, string $title, ?int $excludeId = null): string
{
    $allowed = ['properties', 'blogs', 'pages', 'packages'];
    if (!in_array($table, $allowed, true)) {
        $table = 'properties';
    }
    $base = slugify($title);
    $slug = $base;
    $i = 1;
    while (true) {
        $sql = "SELECT id FROM {$table} WHERE slug = ?";
        $params = [$slug];
        if ($excludeId) {
            $sql .= ' AND id != ?';
            $params[] = $excludeId;
        }
        $stmt = db()->prepare($sql);
        $stmt->execute($params);
        if (!$stmt->fetch()) return $slug;
        $slug = $base . '-' . $i++;
    }
}

function money(float $amount): string
{
    return CURRENCY . number_format($amount, 0);
}

function media_url(?string $path): string
{
    if (!$path) return '';
    if (str_starts_with($path, 'http')) return $path;
    if (str_starts_with($path, 'uploads/')) return APP_URL . '/' . ltrim($path, '/');
    return APP_URL . '/uploads/media/' . ltrim($path, '/');
}

function save_setting(string $key, string $value): void
{
    db()->prepare('INSERT INTO settings (setting_key, setting_value) VALUES (?,?) ON DUPLICATE KEY UPDATE setting_value = VALUES(setting_value)')
       ->execute([$key, $value]);
    setting('__forget__', $key);
}

function upload_media_file(array $file, string $folder = 'general', ?int $userId = null): ?array
{
    if (($file['error'] ?? UPLOAD_ERR_NO_FILE) !== UPLOAD_ERR_OK) return null;
    $allowed = ['image/jpeg', 'image/png', 'image/webp', 'image/gif', 'image/jpg'];
    $mime = mime_content_type($file['tmp_name']);
    if (!in_array($mime, $allowed, true)) return null;
    if (($file['size'] ?? 0) > 8 * 1024 * 1024) return null;

    $dir = APP_ROOT . '/uploads/media/';
    if (!is_dir($dir)) mkdir($dir, 0755, true);
    $ext = strtolower(pathinfo($file['name'], PATHINFO_EXTENSION) ?: 'jpg');
    $filename = 'media_' . time() . '_' . bin2hex(random_bytes(4)) . '.' . $ext;
    if (!move_uploaded_file($file['tmp_name'], $dir . $filename)) return null;

    db()->prepare('INSERT INTO media (filename, original_name, mime, size, folder, uploaded_by) VALUES (?,?,?,?,?,?)')
       ->execute([$filename, $file['name'], $mime, (int)$file['size'], $folder, $userId]);

    return [
        'id' => (int) db()->lastInsertId(),
        'filename' => $filename,
        'url' => APP_URL . '/uploads/media/' . $filename,
    ];
}

function active_subscription(?int $userId): ?array
{
    if (!$userId) return null;
    $stmt = db()->prepare('SELECT s.*, p.name AS package_name, p.listing_limit, p.featured_limit, p.urgent_limit
      FROM subscriptions s
      JOIN packages p ON p.id = s.package_id
      WHERE s.user_id = ? AND s.payment_status = "paid" AND s.starts_at <= NOW() AND s.ends_at >= NOW()
      ORDER BY s.ends_at DESC LIMIT 1');
    $stmt->execute([$userId]);
    return $stmt->fetch() ?: null;
}

function format_price(float $price, string $period = 'total'): string
{
    $formatted = CURRENCY . number_format($price, 0);
    if ($period === 'monthly') return $formatted . '/mo';
    if ($period === 'yearly') return $formatted . '/yr';
    return $formatted;
}

function property_image(array $property): string
{
    if (!empty($property['primary_image'])) {
        $img = $property['primary_image'];
        if (str_starts_with($img, 'http')) return $img;
        return UPLOAD_URL . $img;
    }
    return 'https://images.unsplash.com/photo-1600596542815-ffad4c1539a9?w=800&q=80';
}

function setting(string $key, string $default = ''): string
{
    static $cache = [];
    if ($key === '__forget__') {
        if ($default === '') $cache = [];
        else unset($cache[$default]);
        return '';
    }
    if (!array_key_exists($key, $cache)) {
        try {
            $stmt = db()->prepare('SELECT setting_value FROM settings WHERE setting_key = ?');
            $stmt->execute([$key]);
            $row = $stmt->fetch();
            $cache[$key] = $row ? (string)$row['setting_value'] : $default;
        } catch (Throwable $e) {
            // Incomplete DB import / missing settings table should not white-screen the site
            $cache[$key] = $default;
        }
    }
    return $cache[$key];
}

function csrf_token(): string
{
    if (empty($_SESSION['csrf'])) {
        $_SESSION['csrf'] = bin2hex(random_bytes(32));
    }
    return $_SESSION['csrf'];
}

function csrf_field(): string
{
    return '<input type="hidden" name="csrf" value="' . e(csrf_token()) . '">';
}

function verify_csrf(): void
{
    if ($_SERVER['REQUEST_METHOD'] === 'POST') {
        $token = $_POST['csrf'] ?? '';
        if (!$token || !hash_equals($_SESSION['csrf'] ?? '', $token)) {
            flash('error', 'Invalid form submission. Please try again.');
            redirect($_SERVER['HTTP_REFERER'] ?? 'index.php');
        }
    }
}

function upload_images(array $files, int $propertyId): void
{
    if (empty($files['name'][0])) return;
    if (!is_dir(UPLOAD_DIR)) mkdir(UPLOAD_DIR, 0755, true);

    $allowed = ['image/jpeg', 'image/png', 'image/webp', 'image/jpg'];
    $count = count($files['name']);
    $hasPrimary = db()->prepare('SELECT id FROM property_images WHERE property_id = ? AND is_primary = 1');
    $hasPrimary->execute([$propertyId]);
    $primaryExists = (bool) $hasPrimary->fetch();

    $ins = db()->prepare('INSERT INTO property_images (property_id, image_path, is_primary, sort_order) VALUES (?,?,?,?)');

    for ($i = 0; $i < $count; $i++) {
        if ($files['error'][$i] !== UPLOAD_ERR_OK) continue;
        $type = mime_content_type($files['tmp_name'][$i]);
        if (!in_array($type, $allowed, true)) continue;
        if ($files['size'][$i] > 5 * 1024 * 1024) continue;

        $ext = pathinfo($files['name'][$i], PATHINFO_EXTENSION) ?: 'jpg';
        $name = 'prop_' . $propertyId . '_' . time() . '_' . $i . '.' . strtolower($ext);
        if (move_uploaded_file($files['tmp_name'][$i], UPLOAD_DIR . $name)) {
            $isPrimary = (!$primaryExists && $i === 0) ? 1 : 0;
            $ins->execute([$propertyId, $name, $isPrimary, $i]);
            if ($isPrimary) $primaryExists = true;
        }
    }
}

function property_types(): array
{
    return [
        'apartment'  => 'Apartment',
        'house'      => 'House',
        'villa'      => 'Villa',
        'plot'       => 'Plot',
        'commercial' => 'Commercial',
        'office'     => 'Office',
        'pg'         => 'PG / Hostel',
    ];
}

/**
 * Ozone service map — Gurugram, Faridabad & Bahadurgarh localities
 * @return array<string, list<string>>
 */
function service_locations(): array
{
    return [
        'Gurugram' => [
            'DLF Phase 1', 'DLF Phase 2', 'DLF Phase 3', 'DLF Phase 4', 'DLF Phase 5',
            'Golf Course Road', 'Golf Course Extension', 'MG Road', 'Cyber City', 'Cyber Hub',
            'Sohna Road', 'Southern Peripheral Road', 'Dwarka Expressway', 'NH-48',
            'Sector 14', 'Sector 15', 'Sector 21', 'Sector 22', 'Sector 23', 'Sector 27',
            'Sector 28', 'Sector 29', 'Sector 30', 'Sector 31', 'Sector 37C', 'Sector 37D',
            'Sector 40', 'Sector 41', 'Sector 42', 'Sector 43', 'Sector 45', 'Sector 46',
            'Sector 47', 'Sector 48', 'Sector 49', 'Sector 50', 'Sector 51', 'Sector 52',
            'Sector 53', 'Sector 54', 'Sector 55', 'Sector 56', 'Sector 57',
            'Sector 58', 'Sector 59', 'Sector 60', 'Sector 61', 'Sector 62', 'Sector 63',
            'Sector 65', 'Sector 66', 'Sector 67', 'Sector 68', 'Sector 69', 'Sector 70',
            'Sector 71', 'Sector 72', 'Sector 73', 'Sector 74', 'Sector 75', 'Sector 76',
            'Sector 77', 'Sector 78', 'Sector 79', 'Sector 80', 'Sector 81', 'Sector 82',
            'Sector 83', 'Sector 84', 'Sector 85', 'Sector 86', 'Sector 88', 'Sector 89',
            'Sector 90', 'Sector 91', 'Sector 92', 'Sector 93', 'Sector 95', 'Sector 99',
            'Sector 102', 'Sector 103', 'Sector 104', 'Sector 106', 'Sector 107', 'Sector 108',
            'Sector 109', 'Sector 110', 'Sector 111', 'Sector 112', 'Sector 113',
            'Palam Vihar', 'Sushant Lok 1', 'Sushant Lok 2', 'Sushant Lok 3',
            'South City 1', 'South City 2', 'Nirvana Country', 'Malibu Town',
            'New Gurgaon', 'Manesar', 'IMT Manesar', 'Badshahpur', 'Kadarpur',
            'Bhondsi', 'Gwal Pahari', 'Wazirabad', 'Fazilpur', 'Islampur',
            'Udyog Vihar', 'Industrial Area', 'Old Gurgaon', 'Civil Lines',
            'Ardee City', 'Vatika City', 'Emerald Hills', 'Central Park',
        ],
        'Faridabad' => [
            'Sector 15', 'Sector 16', 'Sector 17', 'Sector 18', 'Sector 19', 'Sector 21',
            'Sector 28', 'Sector 29', 'Sector 30', 'Sector 31', 'Sector 37',
            'Sector 45', 'Sector 46', 'Sector 48', 'Sector 49', 'Sector 55',
            'Sector 70', 'Sector 75', 'Sector 76', 'Sector 77', 'Sector 78',
            'Sector 79', 'Sector 81', 'Sector 82', 'Sector 85', 'Sector 86',
            'Sector 87', 'Sector 88', 'Sector 89',
            'Greater Faridabad', 'Neharpar', 'Ballabgarh', 'Surajkund',
            'Greenfield Colony', 'NIT Faridabad', 'Old Faridabad', 'Charmwood Village',
            'Springfield Colony', 'Crown Plaza Area', 'Palla', 'Tigaon',
        ],
        'Bahadurgarh' => [
            'Sector 2', 'Sector 3', 'Sector 4', 'Sector 5', 'Sector 6',
            'Sector 7', 'Sector 8', 'Sector 9', 'Sector 9A', 'Sector 10',
            'Sector 11', 'Sector 12', 'Sector 13', 'Sector 14', 'Sector 15',
            'Line Par', 'Bus Stand Area', 'Model Town', 'Nahra', 'Asaudha',
            'Sankhol', 'Jhajjar Road', 'Rohtak Road', 'Modern Industrial Estate',
            'IMT Bahadurgarh', 'Barahi', 'Kharhar', 'Mandothi',
        ],
    ];
}

function location_count(): int
{
    $n = 0;
    foreach (service_locations() as $list) {
        $n += count($list);
    }
    return $n;
}

function amenity_list(): array
{
    return ['Swimming Pool','Gym','Clubhouse','Garden','Parking','Security','Power Backup','Lift','AC','WiFi','Park','Servant Room','Gated Community'];
}

function fetch_properties(array $filters = [], int $limit = 9, int $offset = 0): array
{
    try {
        $where = ['p.status = "approved"'];
        $params = [];

        if (!empty($filters['listing_type']) && in_array($filters['listing_type'], ['sale','rent'], true)) {
            $where[] = 'p.listing_type = ?';
            $params[] = $filters['listing_type'];
        }
        if (!empty($filters['property_type'])) {
            $where[] = 'p.property_type = ?';
            $params[] = $filters['property_type'];
        }
        if (!empty($filters['city'])) {
            $where[] = 'p.city LIKE ?';
            $params[] = '%' . $filters['city'] . '%';
        }
        if (!empty($filters['bedrooms'])) {
            $where[] = 'p.bedrooms >= ?';
            $params[] = (int) $filters['bedrooms'];
        }
        if (!empty($filters['min_price'])) {
            $where[] = 'p.price >= ?';
            $params[] = (float) $filters['min_price'];
        }
        if (!empty($filters['max_price'])) {
            $where[] = 'p.price <= ?';
            $params[] = (float) $filters['max_price'];
        }
        if (!empty($filters['featured'])) {
            $where[] = 'p.featured = 1';
        }
        if (!empty($filters['urgent'])) {
            $where[] = 'p.urgent = 1';
        }
        if (!empty($filters['q'])) {
            $where[] = '(p.title LIKE ? OR p.address LIKE ? OR p.city LIKE ? OR p.description LIKE ?)';
            $q = '%' . $filters['q'] . '%';
            array_push($params, $q, $q, $q, $q);
        }

        $sql = 'SELECT p.*, u.name AS agent_name, u.phone AS agent_phone,
                (SELECT image_path FROM property_images WHERE property_id = p.id ORDER BY is_primary DESC, sort_order ASC LIMIT 1) AS primary_image
                FROM properties p
                JOIN users u ON u.id = p.user_id
                WHERE ' . implode(' AND ', $where) . '
                ORDER BY p.featured DESC, p.created_at DESC
                LIMIT ' . (int)$limit . ' OFFSET ' . (int)$offset;

        $stmt = db()->prepare($sql);
        $stmt->execute($params);
        return $stmt->fetchAll();
    } catch (Throwable $e) {
        return [];
    }
}

function count_properties(array $filters = []): int
{
    try {
        $where = ['p.status = "approved"'];
        $params = [];
        if (!empty($filters['listing_type']) && in_array($filters['listing_type'], ['sale','rent'], true)) {
            $where[] = 'p.listing_type = ?';
            $params[] = $filters['listing_type'];
        }
        if (!empty($filters['property_type'])) {
            $where[] = 'p.property_type = ?';
            $params[] = $filters['property_type'];
        }
        if (!empty($filters['city'])) {
            $where[] = 'p.city LIKE ?';
            $params[] = '%' . $filters['city'] . '%';
        }
        if (!empty($filters['bedrooms'])) {
            $where[] = 'p.bedrooms >= ?';
            $params[] = (int) $filters['bedrooms'];
        }
        if (!empty($filters['min_price'])) {
            $where[] = 'p.price >= ?';
            $params[] = (float) $filters['min_price'];
        }
        if (!empty($filters['max_price'])) {
            $where[] = 'p.price <= ?';
            $params[] = (float) $filters['max_price'];
        }
        if (!empty($filters['featured'])) $where[] = 'p.featured = 1';
        if (!empty($filters['urgent'])) $where[] = 'p.urgent = 1';
        if (!empty($filters['q'])) {
            $where[] = '(p.title LIKE ? OR p.address LIKE ? OR p.city LIKE ? OR p.description LIKE ?)';
            $q = '%' . $filters['q'] . '%';
            array_push($params, $q, $q, $q, $q);
        }
        $stmt = db()->prepare('SELECT COUNT(*) FROM properties p WHERE ' . implode(' AND ', $where));
        $stmt->execute($params);
        return (int) $stmt->fetchColumn();
    } catch (Throwable $e) {
        return 0;
    }
}
