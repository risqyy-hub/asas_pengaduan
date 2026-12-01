<?php
declare(strict_types=1);

function list_users(int $limit = 0): array
{
    $sql = 'SELECT id,nama,username,role FROM users ORDER BY id DESC';
    if ($limit > 0) $sql .= ' LIMIT ' . (int)$limit;
    return db()->query($sql)->fetchAll();
}
