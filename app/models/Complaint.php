<?php
declare(strict_types=1);

function complaint_stats(?int $userId = null): array
{
    $where = $userId === null ? '' : ' WHERE user_id = :user_id';
    $stmt = db()->prepare("SELECT status, COUNT(*) jumlah FROM complaints{$where} GROUP BY status");
    $stmt->execute($userId === null ? [] : ['user_id' => $userId]);
    $stats = ['total' => 0, 'Baru' => 0, 'Diproses' => 0, 'Selesai' => 0];
    foreach ($stmt->fetchAll() as $row) { $stats[$row['status']] = (int)$row['jumlah']; $stats['total'] += (int)$row['jumlah']; }
    return $stats;
}
function list_complaints(?int $userId = null, int $limit = 0): array
{
    $sql = 'SELECT c.*, u.nama AS nama_pelapor, cat.nama_kategori FROM complaints c JOIN users u ON u.id=c.user_id JOIN categories cat ON cat.id=c.category_id';
    if ($userId !== null) $sql .= ' WHERE c.user_id = :user_id';
    $sql .= ' ORDER BY c.tanggal DESC, c.id DESC';
    if ($limit > 0) $sql .= ' LIMIT ' . (int)$limit;
    $stmt = db()->prepare($sql);
    $stmt->execute($userId === null ? [] : ['user_id' => $userId]);
    return $stmt->fetchAll();
}
function find_complaint(int $id, ?int $userId = null): ?array
{
    $sql = 'SELECT c.*, u.nama AS nama_pelapor, u.username, cat.nama_kategori FROM complaints c JOIN users u ON u.id=c.user_id JOIN categories cat ON cat.id=c.category_id WHERE c.id=:id';
    $params = ['id' => $id];
    if ($userId !== null) { $sql .= ' AND c.user_id=:user_id'; $params['user_id'] = $userId; }
    $stmt = db()->prepare($sql); $stmt->execute($params);
    return $stmt->fetch() ?: null;
}
