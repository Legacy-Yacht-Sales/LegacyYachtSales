<?php

function site_config(): array {
    static $cfg = null;
    if ($cfg === null) {
        $cfg = require __DIR__ . '/../config.php';
    }
    return $cfg;
}

function base_path(): string {
    $cfg = site_config();
    $bp = (string)($cfg['base_path'] ?? '');
    if (php_sapi_name() === 'cli-server') {
        return '';
    }
    return rtrim($bp, '/');
}

function url_path(string $path): string {
    $bp = base_path();
    if ($path === '') {
        $path = '/';
    }
    if ($path[0] !== '/') {
        $path = '/' . $path;
    }
    return $bp . $path;
}

function asset_url(string $assetPath): string {
    $assetPath = ltrim($assetPath, '/');
    return url_path('/assets/' . $assetPath);
}

function e(string $s): string {
    return htmlspecialchars($s, ENT_QUOTES, 'UTF-8');
}

function money($n): string {
    if ($n === null || $n === '') {
        return 'Call for price';
    }
    return '$' . number_format((float)$n, 0);
}

function db(): PDO {
    static $pdo = null;
    if ($pdo instanceof PDO) {
        return $pdo;
    }

    $cfg = site_config();
    $host = (string)($cfg['db_host'] ?? '127.0.0.1');
    $port = (int)($cfg['db_port'] ?? 3306);
    $name = (string)($cfg['db_name'] ?? '');
    $user = (string)($cfg['db_user'] ?? '');
    $pass = (string)($cfg['db_pass'] ?? '');

    $dsn = "mysql:host={$host};port={$port};dbname={$name};charset=utf8mb4";
    $pdo = new PDO($dsn, $user, $pass, [
        PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
        PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
    ]);

    return $pdo;
}

function listings_path(): string {
    return __DIR__ . '/../data/listings.json';
}
function inquiries_path(): string {
    return __DIR__ . '/../data/inquiries.json';
}
function testimonials_path(): string {
    return __DIR__ . '/../data/testimonials.json';
}
function team_path(): string {
    return __DIR__ . '/../data/team.json';
}
function login_attempts_path(): string {
    return __DIR__ . '/../data/login_attempts.json';
}

function load_json(string $path, $default) {
    if ($path === listings_path()) return get_listings();
    if ($path === inquiries_path()) return get_inquiries();
    if ($path === testimonials_path()) return get_testimonials();
    if ($path === team_path()) return get_team_members();
    if ($path === login_attempts_path()) return get_login_attempts_map();
    return $default;
}

function save_json(string $path, $data): void {
    if ($path === listings_path()) {
        save_all_listings($data);
        return;
    }
    if ($path === inquiries_path()) {
        save_all_inquiries($data);
        return;
    }
    if ($path === testimonials_path()) {
        save_all_testimonials($data);
        return;
    }
    if ($path === team_path()) {
        save_all_team_members($data);
        return;
    }
    if ($path === login_attempts_path()) {
        save_login_attempts_map($data);
        return;
    }
}

function listing_from_row(array $r): array {
    $out = [
        'id' => (string)$r['id'],
        'title' => (string)$r['title'],
        'year' => (int)$r['year'],
        'make' => (string)$r['make'],
        'model' => (string)$r['model'],
        'type' => (string)$r['type'],
        'condition' => (string)$r['condition'],
        'price' => $r['price'] === null ? null : (float)$r['price'],
        'status' => (string)$r['status'],
        'featured' => (int)$r['featured'] === 1,
        'price_reduced' => (int)$r['price_reduced'] === 1,
        'length_ft' => (float)$r['length_ft'],
        'engine_hours' => $r['engine_hours'] === null ? null : (int)$r['engine_hours'],
        'engine_type' => (string)($r['engine_type'] ?? ''),
        'fuel_type' => (string)($r['fuel_type'] ?? ''),
        'location' => (string)$r['location'],
        'broker_name' => (string)($r['broker_name'] ?? ''),
        'broker_phone' => (string)($r['broker_phone'] ?? ''),
        'broker_email' => (string)($r['broker_email'] ?? ''),
        'listed_at' => (string)($r['listed_at'] ?? ''),
        'sold_at' => (string)($r['sold_at'] ?? ''),
        'gallery' => [],
        'specs' => [
            'beam_ft' => $r['beam_ft'] === null ? null : (float)$r['beam_ft'],
            'draft_ft' => $r['draft_ft'] === null ? null : (float)$r['draft_ft'],
            'weight_lbs' => $r['weight_lbs'] === null ? null : (int)$r['weight_lbs'],
            'fuel_gal' => $r['fuel_gal'] === null ? null : (int)$r['fuel_gal'],
            'water_gal' => $r['water_gal'] === null ? null : (int)$r['water_gal'],
            'hull' => (string)($r['hull'] ?? ''),
        ],
        'overview' => (string)($r['overview'] ?? ''),
        'description' => [
            'overview' => (string)($r['overview'] ?? ''),
        ],
    ];

    $stmt = db()->prepare("SELECT url FROM listing_images WHERE listing_id = :id ORDER BY sort_order ASC, id ASC");
    $stmt->execute([':id' => $out['id']]);
    $imgs = $stmt->fetchAll();
    foreach ($imgs as $img) {
        $out['gallery'][] = (string)$img['url'];
    }
    if (empty($out['gallery'])) {
        $out['gallery'][] = '/assets/img/placeholder-boat.svg';
    }

    return $out;
}

function get_listings(): array {
    $rows = db()->query("SELECT * FROM listings ORDER BY listed_at DESC, updated_at DESC")->fetchAll();
    $out = [];
    foreach ($rows as $r) {
        $out[] = listing_from_row($r);
    }
    usort($out, fn($a, $b) => strcmp((string)($b['listed_at'] ?? ''), (string)($a['listed_at'] ?? '')));
    return $out;
}

function find_listing(string $id): ?array {
    $stmt = db()->prepare("SELECT * FROM listings WHERE id = :id LIMIT 1");
    $stmt->execute([':id' => $id]);
    $row = $stmt->fetch();
    if (!$row) return null;
    return listing_from_row($row);
}

function persist_listing(array $entry): void {
    $pdo = db();
    $pdo->beginTransaction();
    try {
        $sql = "INSERT INTO listings
            (id,title,year,make,model,type,`condition`,price,status,featured,price_reduced,length_ft,engine_hours,engine_type,fuel_type,location,broker_name,broker_phone,broker_email,overview,beam_ft,draft_ft,weight_lbs,fuel_gal,water_gal,hull,listed_at,sold_at)
            VALUES
            (:id,:title,:year,:make,:model,:type,:condition,:price,:status,:featured,:price_reduced,:length_ft,:engine_hours,:engine_type,:fuel_type,:location,:broker_name,:broker_phone,:broker_email,:overview,:beam_ft,:draft_ft,:weight_lbs,:fuel_gal,:water_gal,:hull,:listed_at,:sold_at)
            ON DUPLICATE KEY UPDATE
            title=VALUES(title), year=VALUES(year), make=VALUES(make), model=VALUES(model), type=VALUES(type), `condition`=VALUES(`condition`),
            price=VALUES(price), status=VALUES(status), featured=VALUES(featured), price_reduced=VALUES(price_reduced),
            length_ft=VALUES(length_ft), engine_hours=VALUES(engine_hours), engine_type=VALUES(engine_type), fuel_type=VALUES(fuel_type),
            location=VALUES(location), broker_name=VALUES(broker_name), broker_phone=VALUES(broker_phone), broker_email=VALUES(broker_email),
            overview=VALUES(overview), beam_ft=VALUES(beam_ft), draft_ft=VALUES(draft_ft), weight_lbs=VALUES(weight_lbs),
            fuel_gal=VALUES(fuel_gal), water_gal=VALUES(water_gal), hull=VALUES(hull), listed_at=VALUES(listed_at), sold_at=VALUES(sold_at)";
        $stmt = $pdo->prepare($sql);
        $stmt->execute([
            ':id' => (string)$entry['id'],
            ':title' => (string)($entry['title'] ?? ''),
            ':year' => (int)($entry['year'] ?? 0),
            ':make' => (string)($entry['make'] ?? ''),
            ':model' => (string)($entry['model'] ?? ''),
            ':type' => (string)($entry['type'] ?? ''),
            ':condition' => (string)($entry['condition'] ?? 'Used'),
            ':price' => ($entry['price'] ?? null) === '' ? null : ($entry['price'] ?? null),
            ':status' => (string)($entry['status'] ?? 'available'),
            ':featured' => !empty($entry['featured']) ? 1 : 0,
            ':price_reduced' => !empty($entry['price_reduced']) ? 1 : 0,
            ':length_ft' => (float)($entry['length_ft'] ?? 0),
            ':engine_hours' => ($entry['engine_hours'] ?? null) === '' ? null : ($entry['engine_hours'] ?? null),
            ':engine_type' => (string)($entry['engine_type'] ?? ''),
            ':fuel_type' => (string)($entry['fuel_type'] ?? ''),
            ':location' => (string)($entry['location'] ?? ''),
            ':broker_name' => (string)($entry['broker_name'] ?? ''),
            ':broker_phone' => (string)($entry['broker_phone'] ?? ''),
            ':broker_email' => (string)($entry['broker_email'] ?? ''),
            ':overview' => (string)($entry['description']['overview'] ?? ''),
            ':beam_ft' => $entry['specs']['beam_ft'] ?? null,
            ':draft_ft' => $entry['specs']['draft_ft'] ?? null,
            ':weight_lbs' => $entry['specs']['weight_lbs'] ?? null,
            ':fuel_gal' => $entry['specs']['fuel_gal'] ?? null,
            ':water_gal' => $entry['specs']['water_gal'] ?? null,
            ':hull' => (string)($entry['specs']['hull'] ?? ''),
            ':listed_at' => (string)($entry['listed_at'] ?? date('Y-m-d')),
            ':sold_at' => $entry['sold_at'] ?? null,
        ]);

        $pdo->prepare("DELETE FROM listing_images WHERE listing_id = :id")->execute([':id' => (string)$entry['id']]);
        $gallery = $entry['gallery'] ?? [];
        if (!is_array($gallery) || empty($gallery)) {
            $gallery = ['/assets/img/placeholder-boat.svg'];
        }
        $insImg = $pdo->prepare("INSERT INTO listing_images (listing_id, url, sort_order) VALUES (:listing_id,:url,:sort_order)");
        $n = 0;
        foreach ($gallery as $url) {
            $insImg->execute([
                ':listing_id' => (string)$entry['id'],
                ':url' => (string)$url,
                ':sort_order' => $n++,
            ]);
        }

        $pdo->commit();
    } catch (Throwable $e) {
        $pdo->rollBack();
        throw $e;
    }
}

function save_all_listings($data): void {
    if (!is_array($data)) return;
    $pdo = db();
    $ids = [];
    foreach ($data as $row) {
        if (!is_array($row) || empty($row['id'])) continue;
        persist_listing($row);
        $ids[] = (string)$row['id'];
    }
    if (!empty($ids)) {
        $placeholders = implode(',', array_fill(0, count($ids), '?'));
        $stmt = $pdo->prepare("DELETE FROM listings WHERE id NOT IN ($placeholders)");
        $stmt->execute($ids);
    }
}

function get_inquiries(): array {
    $rows = db()->query("SELECT * FROM inquiries ORDER BY created_at DESC")->fetchAll();
    $out = [];
    foreach ($rows as $r) {
        $out[] = [
            'id' => (string)$r['id'],
            'type' => (string)$r['type'],
            'listing_id' => (string)($r['listing_id'] ?? ''),
            'listing_title' => '',
            'name' => (string)$r['name'],
            'email' => (string)$r['email'],
            'phone' => (string)($r['phone'] ?? ''),
            'message' => (string)($r['message'] ?? ''),
            'status' => (string)($r['status'] ?? 'new'),
            'created_at' => (string)$r['created_at'],
        ];
    }
    return $out;
}

function save_all_inquiries($data): void {
    if (!is_array($data)) return;
    $pdo = db();
    $pdo->beginTransaction();
    try {
        $keep = [];
        $upsert = $pdo->prepare("INSERT INTO inquiries (id,type,listing_id,name,email,phone,message,status,created_at)
            VALUES (:id,:type,:listing_id,:name,:email,:phone,:message,:status,:created_at)
            ON DUPLICATE KEY UPDATE
            type=VALUES(type), listing_id=VALUES(listing_id), name=VALUES(name), email=VALUES(email), phone=VALUES(phone), message=VALUES(message), status=VALUES(status)");
        foreach ($data as $i) {
            if (!is_array($i)) continue;
            $id = (string)($i['id'] ?? uniqid('inq_'));
            $keep[] = $id;
            $upsert->execute([
                ':id' => $id,
                ':type' => (string)($i['type'] ?? 'general'),
                ':listing_id' => (($i['listing_id'] ?? '') === '' ? null : (string)$i['listing_id']),
                ':name' => (string)($i['name'] ?? ''),
                ':email' => (string)($i['email'] ?? ''),
                ':phone' => (string)($i['phone'] ?? ''),
                ':message' => (string)($i['message'] ?? ''),
                ':status' => (string)($i['status'] ?? 'new'),
                ':created_at' => (string)($i['created_at'] ?? date('Y-m-d H:i:s')),
            ]);
        }
        if (!empty($keep)) {
            $pl = implode(',', array_fill(0, count($keep), '?'));
            $stmt = $pdo->prepare("DELETE FROM inquiries WHERE id NOT IN ($pl)");
            $stmt->execute($keep);
        }
        $pdo->commit();
    } catch (Throwable $e) {
        $pdo->rollBack();
        throw $e;
    }
}

function get_testimonials(): array {
    $rows = db()->query("SELECT id,name,location,customer_type,rating,text,is_visible,created_at FROM testimonials ORDER BY id DESC")->fetchAll();
    $out = [];
    foreach ($rows as $r) {
        $out[] = [
            'id' => (int)$r['id'],
            'name' => (string)$r['name'],
            'location' => (string)($r['location'] ?? ''),
            'type' => (string)($r['customer_type'] ?? ''),
            'rating' => (int)$r['rating'],
            'text' => (string)$r['text'],
            'is_visible' => (int)$r['is_visible'] === 1,
        ];
    }
    return $out;
}

function save_all_testimonials($data): void {
    if (!is_array($data)) return;
    $pdo = db();
    $pdo->beginTransaction();
    try {
        $pdo->exec("DELETE FROM testimonials");
        $stmt = $pdo->prepare("INSERT INTO testimonials (name,location,customer_type,rating,text,is_visible) VALUES (:name,:location,:customer_type,:rating,:text,:is_visible)");
        foreach ($data as $r) {
            if (!is_array($r)) continue;
            $stmt->execute([
                ':name' => (string)($r['name'] ?? ''),
                ':location' => (string)($r['location'] ?? ''),
                ':customer_type' => (string)($r['type'] ?? ''),
                ':rating' => (int)($r['rating'] ?? 5),
                ':text' => (string)($r['text'] ?? ''),
                ':is_visible' => !isset($r['is_visible']) || !empty($r['is_visible']) ? 1 : 0,
            ]);
        }
        $pdo->commit();
    } catch (Throwable $e) {
        $pdo->rollBack();
        throw $e;
    }
}

function get_team_members(): array {
    $rows = db()->query("SELECT id,name,role,bio,photo,display_order FROM team ORDER BY display_order ASC, name ASC")->fetchAll();
    $out = [];
    foreach ($rows as $r) {
        $out[] = [
            'id' => (string)$r['id'],
            'name' => (string)$r['name'],
            'role' => (string)$r['role'],
            'bio' => (string)($r['bio'] ?? ''),
            'photo' => (string)($r['photo'] ?? ''),
            'order' => (int)$r['display_order'],
        ];
    }
    return $out;
}

function save_all_team_members($data): void {
    if (!is_array($data)) return;
    $pdo = db();
    $pdo->beginTransaction();
    try {
        $keep = [];
        $stmt = $pdo->prepare("INSERT INTO team (id,name,role,bio,photo,display_order)
            VALUES (:id,:name,:role,:bio,:photo,:display_order)
            ON DUPLICATE KEY UPDATE name=VALUES(name), role=VALUES(role), bio=VALUES(bio), photo=VALUES(photo), display_order=VALUES(display_order)");
        foreach ($data as $m) {
            if (!is_array($m) || empty($m['id'])) continue;
            $id = (string)$m['id'];
            $keep[] = $id;
            $stmt->execute([
                ':id' => $id,
                ':name' => (string)($m['name'] ?? ''),
                ':role' => (string)($m['role'] ?? ''),
                ':bio' => (string)($m['bio'] ?? ''),
                ':photo' => (string)($m['photo'] ?? ''),
                ':display_order' => (int)($m['order'] ?? 0),
            ]);
        }
        if (!empty($keep)) {
            $pl = implode(',', array_fill(0, count($keep), '?'));
            $del = $pdo->prepare("DELETE FROM team WHERE id NOT IN ($pl)");
            $del->execute($keep);
        }
        $pdo->commit();
    } catch (Throwable $e) {
        $pdo->rollBack();
        throw $e;
    }
}

function get_login_attempts_map(): array {
    $rows = db()->query("SELECT ip,attempt_count,first_at,locked_until FROM login_attempts")->fetchAll();
    $out = [];
    foreach ($rows as $r) {
        $out[(string)$r['ip']] = [
            'count' => (int)$r['attempt_count'],
            'first_at' => (int)$r['first_at'],
            'locked_until' => (int)$r['locked_until'],
        ];
    }
    return $out;
}

function save_login_attempts_map(array $data): void {
    if (!is_array($data)) return;
    $pdo = db();
    $pdo->beginTransaction();
    try {
        $pdo->exec("DELETE FROM login_attempts");
        $stmt = $pdo->prepare("INSERT INTO login_attempts (ip,attempt_count,first_at,locked_until) VALUES (:ip,:attempt_count,:first_at,:locked_until)");
        foreach ($data as $ip => $r) {
            $stmt->execute([
                ':ip' => (string)$ip,
                ':attempt_count' => (int)($r['count'] ?? 0),
                ':first_at' => (int)($r['first_at'] ?? 0),
                ':locked_until' => (int)($r['locked_until'] ?? 0),
            ]);
        }
        $pdo->commit();
    } catch (Throwable $e) {
        $pdo->rollBack();
        throw $e;
    }
}

function filter_listings(array $list, array $q): array {
    $needle = trim((string) ($q['q'] ?? ''));
    $cond = $q['condition'] ?? '';
    $type = $q['type'] ?? '';
    $make = $q['make'] ?? '';
    $minPrice = $q['min_price'] ?? '';
    $maxPrice = $q['max_price'] ?? '';
    $minLen = $q['min_len'] ?? '';
    $maxLen = $q['max_len'] ?? '';
    $minYear = $q['min_year'] ?? '';
    $maxYear = $q['max_year'] ?? '';
    $featured = ($q['featured'] ?? '') === '1';
    $reduced = ($q['reduced'] ?? '') === '1';
    $hidePending = ($q['hide_pending'] ?? '') === '1';

    $out = [];
    foreach ($list as $l) {
        if ($hidePending && ($l['status'] ?? '') === 'pending') continue;

        if ($needle !== '') {
            $hay = strtolower(($l['year'] . ' ' . $l['make'] . ' ' . $l['model'] . ' ' . ($l['location'] ?? '') . ' ' . ($l['title'] ?? '')));
            if (strpos($hay, strtolower($needle)) === false) continue;
        }
        if ($cond && strtolower($l['condition'] ?? '') !== strtolower($cond)) continue;
        if ($type && strtolower($l['type'] ?? '') !== strtolower($type)) continue;
        if ($make && strtolower($l['make'] ?? '') !== strtolower($make)) continue;

        $price = (float) ($l['price'] ?? 0);
        $len = (float) ($l['length_ft'] ?? 0);
        $year = (int) ($l['year'] ?? 0);

        if ($minPrice !== '' && $price < (float) $minPrice) continue;
        if ($maxPrice !== '' && $price > (float) $maxPrice) continue;
        if ($minLen !== '' && $len < (float) $minLen) continue;
        if ($maxLen !== '' && $len > (float) $maxLen) continue;
        if ($minYear !== '' && $year < (int) $minYear) continue;
        if ($maxYear !== '' && $year > (int) $maxYear) continue;
        if ($featured && empty($l['featured'])) continue;
        if ($reduced && empty($l['price_reduced'])) continue;

        $out[] = $l;
    }

    $sort = $q['sort'] ?? 'newest';
    usort($out, function ($a, $b) use ($sort) {
        return match ($sort) {
            'price_asc' => ((float) ($a['price'] ?? 0) <=> (float) ($b['price'] ?? 0)),
            'price_desc' => ((float) ($b['price'] ?? 0) <=> (float) ($a['price'] ?? 0)),
            'length' => ((float) ($b['length_ft'] ?? 0) <=> (float) ($a['length_ft'] ?? 0)),
            'year' => ((int) ($b['year'] ?? 0) <=> (int) ($a['year'] ?? 0)),
            default => strcmp($b['listed_at'] ?? '', $a['listed_at'] ?? ''),
        };
    });

    return $out;
}

function paginate(array $items, int $page, int $perPage): array {
    $total = count($items);
    $pages = max(1, (int)ceil($total / $perPage));
    $page = max(1, min($pages, $page));
    $offset = ($page - 1) * $perPage;
    return [
        'items' => array_slice($items, $offset, $perPage),
        'page' => $page,
        'pages' => $pages,
        'total' => $total,
    ];
}

function current_url_path(): string {
    $uri = strtok($_SERVER['REQUEST_URI'] ?? '/', '?');
    $uri = $uri ?: '/';
    $bp = base_path();
    if ($bp !== '' && strpos($uri, $bp) === 0) {
        $uri = substr($uri, strlen($bp));
        if ($uri === '') $uri = '/';
    }
    return $uri;
}

function nav_active(string $path): string {
    $cur = current_url_path();
    return ($cur === $path) ? ' aria-current="page"' : '';
}

function post_json_ok(): bool {
    return ($_SERVER['REQUEST_METHOD'] ?? 'GET') === 'POST';
}

function ensure_session(): void {
    if (session_status() !== PHP_SESSION_ACTIVE) {
        session_set_cookie_params([
            'lifetime' => 0,
            'path'     => '/',
            'secure'   => isset($_SERVER['HTTPS']),
            'httponly' => true,
            'samesite' => 'Strict',
        ]);
        session_start();
    }
}

function is_admin(): bool {
    ensure_session();
    return !empty($_SESSION['admin_logged_in']);
}

function require_admin(): void {
    if (!is_admin()) {
        header('Location: ' . url_path('/admin/login.php'));
        exit;
    }
}

function bcrypt_hash(string $plain): string {
    return password_hash($plain, PASSWORD_BCRYPT);
}

function verify_password(string $plain, string $hash): bool {
    return password_verify($plain, $hash);
}

function csrf_token(): string {
    ensure_session();
    if (empty($_SESSION['csrf_token'])) {
        $_SESSION['csrf_token'] = bin2hex(random_bytes(32));
    }
    return $_SESSION['csrf_token'];
}

function csrf_field(): string {
    return '<input type="hidden" name="csrf_token" value="' . e(csrf_token()) . '">';
}

function verify_csrf(): void {
    ensure_session();
    $submitted = $_POST['csrf_token'] ?? '';
    $expected  = $_SESSION['csrf_token'] ?? '';
    if ($expected === '' || !hash_equals($expected, $submitted)) {
        http_response_code(403);
        die('Invalid or missing security token. Please go back and try again.');
    }
}

function _get_attempt_record(string $ip): array {
    $stmt = db()->prepare("SELECT attempt_count, first_at, locked_until FROM login_attempts WHERE ip = :ip LIMIT 1");
    $stmt->execute([':ip' => $ip]);
    $r = $stmt->fetch();
    if (!$r) return ['count' => 0, 'first_at' => 0, 'locked_until' => 0];
    return ['count' => (int)$r['attempt_count'], 'first_at' => (int)$r['first_at'], 'locked_until' => (int)$r['locked_until']];
}

function _save_attempt_record(string $ip, array $record): void {
    $stmt = db()->prepare("INSERT INTO login_attempts (ip,attempt_count,first_at,locked_until)
        VALUES (:ip,:attempt_count,:first_at,:locked_until)
        ON DUPLICATE KEY UPDATE attempt_count=VALUES(attempt_count), first_at=VALUES(first_at), locked_until=VALUES(locked_until)");
    $stmt->execute([
        ':ip' => $ip,
        ':attempt_count' => (int)($record['count'] ?? 0),
        ':first_at' => (int)($record['first_at'] ?? 0),
        ':locked_until' => (int)($record['locked_until'] ?? 0),
    ]);

    $now = time();
    $prune = db()->prepare("DELETE FROM login_attempts WHERE first_at < :cutoff");
    $prune->execute([':cutoff' => $now - 3600]);
}

function check_brute_force(): string {
    $ip = $_SERVER['REMOTE_ADDR'] ?? '0.0.0.0';
    $record = _get_attempt_record($ip);
    $now = time();
    if (($record['locked_until'] ?? 0) > $now) {
        $wait = (int)ceil((($record['locked_until'] ?? 0) - $now) / 60);
        return "Too many failed attempts. Please wait {$wait} minute(s) before trying again.";
    }
    return '';
}

function record_failed_login(): void {
    $ip = $_SERVER['REMOTE_ADDR'] ?? '0.0.0.0';
    $record = _get_attempt_record($ip);
    $now = time();
    $window = 15 * 60;
    $max = 5;

    if (($record['first_at'] ?? 0) < $now - $window) {
        $record = ['count' => 0, 'first_at' => $now, 'locked_until' => 0];
    }

    $record['count'] = (int)($record['count'] ?? 0) + 1;
    if ($record['count'] >= $max) {
        $record['locked_until'] = $now + $window;
    }

    _save_attempt_record($ip, $record);
}

function clear_login_attempts(): void {
    $ip = $_SERVER['REMOTE_ADDR'] ?? '0.0.0.0';
    $stmt = db()->prepare("DELETE FROM login_attempts WHERE ip = :ip");
    $stmt->execute([':ip' => $ip]);
}

function send_inquiry_notification(array $listing, array $inquiry): void {
    $cfg = site_config();

    $brokerEmail = trim((string)($listing['broker_email'] ?? ''));
    $fallbackEmail = trim((string)($cfg['email'] ?? ''));

    $to = filter_var($brokerEmail, FILTER_VALIDATE_EMAIL) ? $brokerEmail : $fallbackEmail;
    if (!filter_var($to, FILTER_VALIDATE_EMAIL)) {
        return;
    }

    $listingTitle = (string)($listing['title'] ?? 'Listing');
    $listingId    = (string)($listing['id'] ?? '');
    $createdAt    = (string)($inquiry['created_at'] ?? date('c'));

    $subject = 'New Inquiry: ' . $listingTitle . ($listingId !== '' ? " ({$listingId})" : '');

    $bodyLines = [
        "A new listing inquiry was submitted.",
        "",
        "Listing: {$listingTitle}",
        "Listing ID: {$listingId}",
        "Submitted: {$createdAt}",
        "",
        "Name: " . (string)($inquiry['name'] ?? ''),
        "Email: " . (string)($inquiry['email'] ?? ''),
        "Phone: " . (string)($inquiry['phone'] ?? ''),
        "",
        "Message:",
        (string)($inquiry['message'] ?? ''),
    ];
    $message = implode("\r\n", $bodyLines);

    $fromEmail = filter_var($fallbackEmail, FILTER_VALIDATE_EMAIL) ? $fallbackEmail : 'noreply@localhost';
    $headers = [
        'MIME-Version: 1.0',
        'Content-Type: text/plain; charset=UTF-8',
        'From: Legacy Yacht Sales <' . $fromEmail . '>',
        'Reply-To: ' . (string)($inquiry['email'] ?? $fromEmail),
    ];

    @mail($to, $subject, $message, implode("\r\n", $headers));
}

function send_security_headers(): void {
    header('X-Frame-Options: DENY');
    header('X-Content-Type-Options: nosniff');
    header('X-XSS-Protection: 1; mode=block');
    header('Referrer-Policy: strict-origin-when-cross-origin');
    header(
        "Content-Security-Policy: " .
        "default-src 'self'; " .
        "script-src 'self' 'unsafe-inline'; " .
        "style-src 'self' 'unsafe-inline' https://fonts.googleapis.com; " .
        "font-src 'self' https://fonts.gstatic.com; " .
        "img-src 'self' data: blob:; " .
        "connect-src 'self'; " .
        "frame-ancestors 'none';"
    );
    header('Cache-Control: no-store, no-cache, must-revalidate');
    header('Pragma: no-cache');
}
