<?php
// ============================================================
//  Bike Concept Vault — REST API
//  Endpoints:
//    GET    api.php?action=list[&category=X][&search=X]
//    GET    api.php?action=get&id=X
//    POST   api.php?action=create   (multipart/form-data)
//    POST   api.php?action=update   (multipart/form-data, + id field)
//    POST   api.php?action=delete   (JSON or form: {id})
// ============================================================

require_once __DIR__ . '/config.php';

$action = $_GET['action'] ?? $_POST['action'] ?? '';

// Allow JSON body for delete
$jsonBody = [];
if ($_SERVER['REQUEST_METHOD'] === 'POST' && strpos($_SERVER['CONTENT_TYPE'] ?? '', 'application/json') !== false) {
    $jsonBody = json_decode(file_get_contents('php://input'), true) ?? [];
    $action = $jsonBody['action'] ?? $action;
}

match ($action) {
    'list'   => handleList(),
    'get'    => handleGet(),
    'create' => handleCreate(),
    'update' => handleUpdate(),
    'delete' => handleDelete($jsonBody),
    default  => jsonResponse(['success' => false, 'error' => 'Unknown action'], 400),
};

// ── LIST ─────────────────────────────────────────────────────
function handleList(): void {
    $db  = getDB();
    $cat = $_GET['category'] ?? '';
    $q   = $_GET['search']   ?? '';

    $sql    = 'SELECT m.*, GROUP_CONCAT(cv.color_name ORDER BY cv.sort_order SEPARATOR "||") AS colors,
                      GROUP_CONCAT(cv.emoji        ORDER BY cv.sort_order SEPARATOR "||") AS color_emojis
               FROM motorcycles m
               LEFT JOIN color_variants cv ON cv.motorcycle_id = m.id';
    $params = [];
    $where  = [];

    if ($cat && $cat !== 'All') {
        $where[]  = 'm.category = ?';
        $params[] = $cat;
    }
    if ($q) {
        $where[]  = '(m.name LIKE ? OR m.brand LIKE ?)';
        $params[] = "%$q%";
        $params[] = "%$q%";
    }
    if ($where) $sql .= ' WHERE ' . implode(' AND ', $where);
    $sql .= ' GROUP BY m.id ORDER BY m.id DESC';

    $stmt = $db->prepare($sql);
    $stmt->execute($params);
    $rows = $stmt->fetchAll();

    foreach ($rows as &$row) {
        $row['colors']       = $row['colors']       ? explode('||', $row['colors'])       : [];
        $row['color_emojis'] = $row['color_emojis'] ? explode('||', $row['color_emojis']) : [];
        $row['image_url']    = $row['image_path']   ? UPLOAD_URL . $row['image_path'] : null;
        $row['price']        = (float) $row['price'];
    }
    unset($row);

    jsonResponse(['success' => true, 'data' => $rows]);
}

// ── GET ONE ──────────────────────────────────────────────────
function handleGet(): void {
    $id = (int)($_GET['id'] ?? 0);
    if (!$id) jsonResponse(['success' => false, 'error' => 'Missing id'], 400);

    $db   = getDB();
    $stmt = $db->prepare(
        'SELECT m.*, GROUP_CONCAT(cv.color_name ORDER BY cv.sort_order SEPARATOR "||") AS colors,
                      GROUP_CONCAT(cv.emoji        ORDER BY cv.sort_order SEPARATOR "||") AS color_emojis
         FROM motorcycles m
         LEFT JOIN color_variants cv ON cv.motorcycle_id = m.id
         WHERE m.id = ?
         GROUP BY m.id'
    );
    $stmt->execute([$id]);
    $row = $stmt->fetch();
    if (!$row) jsonResponse(['success' => false, 'error' => 'Not found'], 404);

    $row['colors']       = $row['colors']       ? explode('||', $row['colors'])       : [];
    $row['color_emojis'] = $row['color_emojis'] ? explode('||', $row['color_emojis']) : [];
    $row['image_url']    = $row['image_path']   ? UPLOAD_URL . $row['image_path'] : null;
    $row['price']        = (float) $row['price'];

    jsonResponse(['success' => true, 'data' => $row]);
}

// ── CREATE ───────────────────────────────────────────────────
function handleCreate(): void {
    $data     = collectFormData();
    $imgPath  = handleUpload();

    $db   = getDB();
    $stmt = $db->prepare(
        'INSERT INTO motorcycles (name, brand, edition, category, price, description, emoji, title_red, title_white, image_path)
         VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?)'
    );
    $stmt->execute([
        $data['name'], $data['brand'], $data['edition'], $data['category'],
        $data['price'], $data['description'], $data['emoji'],
        $data['title_red'], $data['title_white'], $imgPath,
    ]);
    $newId = (int)$db->lastInsertId();

    saveColors($db, $newId, $data['colors'], $data['color_emojis']);
    jsonResponse(['success' => true, 'id' => $newId, 'message' => 'Motorcycle created']);
}

// ── UPDATE ───────────────────────────────────────────────────
function handleUpdate(): void {
    $id = (int)($_POST['id'] ?? 0);
    if (!$id) jsonResponse(['success' => false, 'error' => 'Missing id'], 400);

    $data    = collectFormData();
    $imgPath = handleUpload();   // null if no new file

    $db = getDB();

    if ($imgPath) {
        // delete old image
        $old = $db->prepare('SELECT image_path FROM motorcycles WHERE id = ?');
        $old->execute([$id]);
        $oldImg = $old->fetchColumn();
        if ($oldImg && file_exists(UPLOAD_DIR . $oldImg)) @unlink(UPLOAD_DIR . $oldImg);

        $stmt = $db->prepare(
            'UPDATE motorcycles SET name=?,brand=?,edition=?,category=?,price=?,description=?,
             emoji=?,title_red=?,title_white=?,image_path=?,updated_at=NOW() WHERE id=?'
        );
        $stmt->execute([
            $data['name'], $data['brand'], $data['edition'], $data['category'],
            $data['price'], $data['description'], $data['emoji'],
            $data['title_red'], $data['title_white'], $imgPath, $id,
        ]);
    } else {
        $stmt = $db->prepare(
            'UPDATE motorcycles SET name=?,brand=?,edition=?,category=?,price=?,description=?,
             emoji=?,title_red=?,title_white=?,updated_at=NOW() WHERE id=?'
        );
        $stmt->execute([
            $data['name'], $data['brand'], $data['edition'], $data['category'],
            $data['price'], $data['description'], $data['emoji'],
            $data['title_red'], $data['title_white'], $id,
        ]);
    }

    // Replace colors
    $db->prepare('DELETE FROM color_variants WHERE motorcycle_id = ?')->execute([$id]);
    saveColors($db, $id, $data['colors'], $data['color_emojis']);

    jsonResponse(['success' => true, 'message' => 'Motorcycle updated']);
}

// ── DELETE ───────────────────────────────────────────────────
function handleDelete(array $jsonBody): void {
    $id = (int)($_POST['id'] ?? $jsonBody['id'] ?? 0);
    if (!$id) jsonResponse(['success' => false, 'error' => 'Missing id'], 400);

    $db = getDB();
    // delete image file
    $stmt = $db->prepare('SELECT image_path FROM motorcycles WHERE id = ?');
    $stmt->execute([$id]);
    $imgPath = $stmt->fetchColumn();
    if ($imgPath && file_exists(UPLOAD_DIR . $imgPath)) @unlink(UPLOAD_DIR . $imgPath);

    $db->prepare('DELETE FROM motorcycles WHERE id = ?')->execute([$id]);
    jsonResponse(['success' => true, 'message' => 'Motorcycle deleted']);
}

// ── HELPERS ──────────────────────────────────────────────────
function collectFormData(): array {
    $name   = strtoupper(trim($_POST['name']   ?? ''));
    $brand  = trim($_POST['brand']  ?? '');
    $half   = (int)ceil(strlen($name) / 3);

    // colors & emojis come as JSON arrays
    $colors      = json_decode($_POST['colors']       ?? '[]', true) ?: [];
    $colorEmojis = json_decode($_POST['color_emojis'] ?? '[]', true) ?: [];
    $emoji       = $colorEmojis[0] ?? '🏍️';

    return [
        'name'        => $name,
        'brand'       => $brand,
        'edition'     => trim($_POST['edition']     ?? ''),
        'category'    => $_POST['category']  ?? 'Pinoy',
        'price'       => (float)($_POST['price'] ?? 0),
        'description' => trim($_POST['description'] ?? ''),
        'emoji'       => $emoji,
        'title_red'   => substr($name, 0, $half),
        'title_white' => substr($name, $half, $half),
        'colors'      => $colors,
        'color_emojis'=> $colorEmojis,
    ];
}

function handleUpload(): ?string {
    if (empty($_FILES['image']['tmp_name'])) return null;

    $file = $_FILES['image'];
    if ($file['error'] !== UPLOAD_ERR_OK) return null;
    if ($file['size'] > MAX_FILE_SIZE) jsonResponse(['success' => false, 'error' => 'File too large (max 5 MB)'], 400);

    $mime = mime_content_type($file['tmp_name']);
    if (!in_array($mime, ALLOWED_TYPES, true))
        jsonResponse(['success' => false, 'error' => 'Invalid file type. Use PNG, JPG, or WEBP.'], 400);

    $ext      = pathinfo($file['name'], PATHINFO_EXTENSION);
    $filename = uniqid('bike_', true) . '.' . strtolower($ext);
    $dest     = UPLOAD_DIR . $filename;

    if (!is_dir(UPLOAD_DIR)) mkdir(UPLOAD_DIR, 0755, true);
    if (!move_uploaded_file($file['tmp_name'], $dest))
        jsonResponse(['success' => false, 'error' => 'Upload failed'], 500);

    return $filename;
}

function saveColors(PDO $db, int $motorcycleId, array $colors, array $emojis): void {
    $stmt = $db->prepare(
        'INSERT INTO color_variants (motorcycle_id, color_name, emoji, sort_order) VALUES (?, ?, ?, ?)'
    );
    foreach ($colors as $i => $color) {
        $stmt->execute([$motorcycleId, $color, $emojis[$i] ?? '🏍️', $i]);
    }
}
