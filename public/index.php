<?php
declare(strict_types=1);

define('BASE_URL', rtrim(str_replace('\\', '/', dirname($_SERVER['SCRIPT_NAME'] ?? '/')), '/'));
if (BASE_URL === '/') define('BASE_URL', '');
session_set_cookie_params(['httponly' => true, 'secure' => !empty($_SERVER['HTTPS']) && $_SERVER['HTTPS'] !== 'off', 'samesite' => 'Lax']);
session_start();

require dirname(__DIR__) . '/app/config/database.php';
require dirname(__DIR__) . '/app/helpers/helpers.php';
require dirname(__DIR__) . '/app/models/Complaint.php';
require dirname(__DIR__) . '/app/models/User.php';

$path = trim(parse_url($_SERVER['REQUEST_URI'] ?? '/', PHP_URL_PATH) ?: '/', '/');
$basePath = trim(BASE_URL, '/');
if ($basePath !== '' && str_starts_with($path, $basePath)) $path = trim(substr($path, strlen($basePath)), '/');
$method = $_SERVER['REQUEST_METHOD'] ?? 'GET';
$user = current_user();

try {
    if ($path === '' || $path === 'index.php') {
        if ($user) redirect(dashboard_path($user['role']));
        redirect('login');
    }

    if ($path === 'login' && $method === 'GET') {
        if ($user) redirect(dashboard_path($user['role']));
        render('auth/login', ['title' => 'Masuk']);
    } elseif ($path === 'login' && $method === 'POST') {
        verify_csrf();
        $username = trim((string)($_POST['username'] ?? ''));
        $password = (string)($_POST['password'] ?? '');
        $stmt = db()->prepare('SELECT id,nama,username,password,role FROM users WHERE username=:username LIMIT 1');
        $stmt->execute(['username' => $username]);
        $account = $stmt->fetch();
        if (!$account || !password_verify($password, $account['password'])) {
            flash('danger', 'Username atau password tidak sesuai.');
            redirect('login');
        }
        session_regenerate_id(true);
        unset($account['password']);
        $_SESSION['user'] = $account;
        $_SESSION['_csrf'] = bin2hex(random_bytes(32));
        redirect(dashboard_path($account['role']));
    } elseif ($path === 'logout' && $method === 'POST') {
        require_login();
        verify_csrf();
        $_SESSION = [];
        if (ini_get('session.use_cookies')) {
            $params = session_get_cookie_params();
            setcookie(session_name(), '', time() - 42000, $params['path'], $params['domain'], $params['secure'], $params['httponly']);
        }
        session_destroy();
        redirect('login');
    } elseif ($path === 'pelapor') {
        require_role('pelapor');
        render('pelapor/dashboard', ['title' => 'Dashboard Pelapor', 'stats' => complaint_stats((int)$user['id']), 'complaints' => list_complaints((int)$user['id'], 5)]);
    } elseif ($path === 'pelapor/pengaduan') {
        require_role('pelapor');
        render('pelapor/complaints', ['title' => 'Pengaduan Saya', 'complaints' => list_complaints((int)$user['id'])]);
    } elseif ($path === 'pelapor/pengaduan/buat' && $method === 'GET') {
        require_role('pelapor');
        render('pelapor/create', ['title' => 'Buat Pengaduan', 'categories' => db()->query('SELECT id,nama_kategori FROM categories ORDER BY nama_kategori')->fetchAll(), 'errors' => []]);
    } elseif ($path === 'pelapor/pengaduan/buat' && $method === 'POST') {
        require_role('pelapor');
        verify_csrf();
        $categoryId = filter_input(INPUT_POST, 'category_id', FILTER_VALIDATE_INT);
        $title = trim((string)($_POST['judul'] ?? ''));
        $body = trim((string)($_POST['isi'] ?? ''));
        $errors = [];
        if (!$categoryId) $errors[] = 'Kategori wajib dipilih.';
        else {
            $check = db()->prepare('SELECT id FROM categories WHERE id = :id');
            $check->execute(['id' => $categoryId]);
            if (!$check->fetch()) $errors[] = 'Kategori tidak valid.';
        }
        if ($title === '' || mb_strlen($title) > 150) $errors[] = 'Judul wajib diisi (maksimal 150 karakter).';
        if (mb_strlen($body) < 10 || mb_strlen($body) > 10000) $errors[] = 'Isi pengaduan minimal 10 dan maksimal 10.000 karakter.';
        if ($errors) {
            render('pelapor/create', [
                'title' => 'Buat Pengaduan',
                'categories' => db()->query('SELECT id, nama_kategori FROM categories ORDER BY nama_kategori')->fetchAll(),
                'errors' => $errors,
            ]);
        }
        else {
            $pdo = db(); $pdo->beginTransaction();
            try {
                $month = date('Ym');
                $insert = $pdo->prepare("INSERT INTO complaints (nomor_pengaduan,user_id,category_id,judul,isi,tanggal,status) VALUES (:number,:user,:category,:title,:body,NOW(),'Baru')");
                $attempt = 0;
                do {
                    $seq = $pdo->prepare("SELECT COALESCE(MAX(CAST(SUBSTRING(nomor_pengaduan, 12) AS UNSIGNED)),0)+1 AS next_no FROM complaints WHERE nomor_pengaduan LIKE :prefix");
                    $seq->execute(['prefix' => 'PGD-' . $month . '-%']);
                    $number = (int)$seq->fetchColumn();
                    $complaintNo = sprintf('PGD-%s-%06d', $month, $number);
                    try {
                        $insert->execute([
                            'number' => $complaintNo,
                            'user' => $user['id'],
                            'category' => $categoryId,
                            'title' => $title,
                            'body' => $body,
                        ]);
                        break;
                    } catch (PDOException $insertError) {
                        if ($insertError->getCode() !== '23000' || ++$attempt >= 3) throw $insertError;
                    }
                } while (true);
                $pdo->commit();
                flash('success', 'Pengaduan berhasil dikirim. Nomor: ' . $complaintNo);
                redirect('pelapor/pengaduan');
            } catch (Throwable $e) {
                if ($pdo->inTransaction()) $pdo->rollBack();
                throw $e;
            }
        }
    } elseif (preg_match('~^pelapor/pengaduan/(\d+)$~', $path, $m)) {
        require_role('pelapor');
        $complaint = find_complaint((int)$m[1], (int)$user['id']);
        if (!$complaint) {
            http_response_code(404);
            render('errors/message', ['title' => 'Pengaduan tidak ditemukan', 'message' => 'Data tidak ditemukan atau Anda tidak memiliki akses.']);
        } else {
            render('pelapor/detail', ['title' => 'Detail Pengaduan', 'complaint' => $complaint]);
        }
    } elseif ($path === 'petugas') {
        require_role('petugas');
        render('petugas/dashboard',['title'=>'Dashboard Petugas','stats'=>complaint_stats(),'complaints'=>list_complaints(null,6)]);
    } elseif ($path === 'petugas/pengaduan') {
        require_role('petugas');
        render('petugas/complaints',['title'=>'Semua Pengaduan','complaints'=>list_complaints()]);
    } elseif (preg_match('~^petugas/pengaduan/(\d+)$~', $path, $m) && $method === 'GET') {
        require_role('petugas');
        $complaint = find_complaint((int)$m[1]);
        if (!$complaint) {
            http_response_code(404);
            render('errors/message', ['title' => 'Pengaduan tidak ditemukan', 'message' => 'Data pengaduan tidak tersedia.']);
        } else {
            render('petugas/detail', ['title' => 'Detail Pengaduan', 'complaint' => $complaint]);
        }
    } elseif (preg_match('~^petugas/pengaduan/(\d+)/status$~', $path, $m) && $method === 'POST') {
        require_role('petugas');
        verify_csrf();
        $status = (string)($_POST['status'] ?? '');
        if (!in_array($status, ['Baru', 'Diproses', 'Selesai'], true)) {
            flash('danger', 'Status tidak valid.');
            redirect('petugas/pengaduan/' . $m[1]);
        }
        $exists = db()->prepare('SELECT id FROM complaints WHERE id = :id');
        $exists->execute(['id' => (int)$m[1]]);
        if (!$exists->fetch()) {
            http_response_code(404);
            render('errors/message', ['title' => 'Pengaduan tidak ditemukan', 'message' => 'Data pengaduan tidak tersedia.']);
        } else {
            $stmt = db()->prepare('UPDATE complaints SET status = :status WHERE id = :id');
            $stmt->execute(['status' => $status, 'id' => (int)$m[1]]);
            flash('success', 'Status pengaduan berhasil diperbarui.');
            redirect('petugas/pengaduan/' . $m[1]);
        }
    } elseif ($path === 'admin') {
        require_role('admin');
        $counts = db()->query('SELECT role, COUNT(*) jumlah FROM users GROUP BY role')->fetchAll();
        $usersCount = ['pelapor' => 0, 'petugas' => 0, 'admin' => 0];
        foreach ($counts as $row) {
            $usersCount[$row['role']] = (int)$row['jumlah'];
        }
        render('admin/dashboard', [
            'title' => 'Dashboard Admin',
            'stats' => complaint_stats(),
            'usersCount' => $usersCount,
            'users' => list_users(5),
        ]);
    } elseif ($path === 'admin/akun') {
        require_role('admin');
        render('admin/users', ['title' => 'Kelola Akun', 'users' => list_users()]);
    } elseif ($path === 'admin/akun/tambah' && $method === 'GET') {
        require_role('admin');
        render('admin/user-form', ['title' => 'Tambah Akun', 'account' => null, 'errors' => []]);
    } elseif ($path === 'admin/akun/tambah' && $method === 'POST') {
        require_role('admin');
        verify_csrf();
        $data = [
            'nama' => trim((string)($_POST['nama'] ?? '')),
            'username' => trim((string)($_POST['username'] ?? '')),
            'role' => (string)($_POST['role'] ?? ''),
            'password' => (string)($_POST['password'] ?? ''),
        ];
        $errors = [];
        if ($data['nama'] === '' || mb_strlen($data['nama']) > 100) {
            $errors[] = 'Nama wajib diisi (maksimal 100 karakter).';
        }
        if (!preg_match('/^[A-Za-z0-9_.-]{3,50}$/', $data['username'])) {
            $errors[] = 'Username 3–50 karakter (huruf, angka, titik, garis bawah, atau strip).';
        }
        if (!in_array($data['role'], ['pelapor', 'petugas', 'admin'], true)) {
            $errors[] = 'Role tidak valid.';
        }
        if (strlen($data['password']) < 8) {
            $errors[] = 'Password minimal 8 karakter.';
        }
        $query = db()->prepare('SELECT id FROM users WHERE username = :username');
        $query->execute(['username' => $data['username']]);
        if ($query->fetch()) $errors[] = 'Username sudah digunakan.';

        if ($errors) {
            render('admin/user-form', ['title' => 'Tambah Akun', 'account' => $data, 'errors' => $errors]);
        } else {
            $query = db()->prepare('INSERT INTO users (nama, username, password, role) VALUES (:nama, :username, :password, :role)');
            $query->execute([
                'nama' => $data['nama'],
                'username' => $data['username'],
                'password' => password_hash($data['password'], PASSWORD_DEFAULT),
                'role' => $data['role'],
            ]);
            flash('success', 'Akun berhasil ditambahkan.');
            redirect('admin/akun');
        }
    } elseif (preg_match('~^admin/akun/(\d+)/edit$~', $path, $m) && $method === 'GET') {
        require_role('admin');
        $query = db()->prepare('SELECT id, nama, username, role FROM users WHERE id = :id');
        $query->execute(['id' => (int)$m[1]]);
        $account = $query->fetch();
        if (!$account) {
            http_response_code(404);
            render('errors/message', ['title' => 'Akun tidak ditemukan', 'message' => 'Akun yang diminta tidak tersedia.']);
        } else {
            render('admin/user-form', ['title' => 'Ubah Akun', 'account' => $account, 'errors' => []]);
        }
    } elseif (preg_match('~^admin/akun/(\d+)/edit$~', $path, $m) && $method === 'POST') {
        require_role('admin');
        verify_csrf();
        $id = (int)$m[1];
        $data = [
            'nama' => trim((string)($_POST['nama'] ?? '')),
            'username' => trim((string)($_POST['username'] ?? '')),
            'role' => (string)($_POST['role'] ?? ''),
            'password' => (string)($_POST['password'] ?? ''),
        ];
        $errors = [];
        $query = db()->prepare('SELECT id, nama, username, role FROM users WHERE id = :id');
        $query->execute(['id' => $id]);
        $account = $query->fetch();
        if (!$account) {
            http_response_code(404);
            render('errors/message', ['title' => 'Akun tidak ditemukan', 'message' => 'Akun yang diminta tidak tersedia.']);
        }
        if ($data['nama'] === '' || mb_strlen($data['nama']) > 100) {
            $errors[] = 'Nama wajib diisi (maksimal 100 karakter).';
        }
        if (!preg_match('/^[A-Za-z0-9_.-]{3,50}$/', $data['username'])) {
            $errors[] = 'Format username tidak valid.';
        }
        if (!in_array($data['role'], ['pelapor', 'petugas', 'admin'], true)) {
            $errors[] = 'Role tidak valid.';
        }
        if ($data['password'] !== '' && strlen($data['password']) < 8) {
            $errors[] = 'Password baru minimal 8 karakter.';
        }
        $query = db()->prepare('SELECT id FROM users WHERE username = :username AND id <> :id');
        $query->execute(['username' => $data['username'], 'id' => $id]);
        if ($query->fetch()) $errors[] = 'Username sudah digunakan.';

        if ($errors) {
            render('admin/user-form', ['title' => 'Ubah Akun', 'account' => array_merge($account, $data), 'errors' => $errors]);
        } else {
            if ($id === (int)$user['id'] && $data['role'] !== 'admin') {
                flash('danger', 'Role akun admin yang sedang digunakan tidak dapat diubah.');
                redirect('admin/akun');
            }
            $sql = 'UPDATE users SET nama = :nama, username = :username, role = :role';
            $params = ['nama' => $data['nama'], 'username' => $data['username'], 'role' => $data['role'], 'id' => $id];
            if ($data['password'] !== '') {
                $sql .= ', password = :password';
                $params['password'] = password_hash($data['password'], PASSWORD_DEFAULT);
            }
            $sql .= ' WHERE id = :id';
            $query = db()->prepare($sql);
            $query->execute($params);
            if ($id === (int)$user['id']) {
                $_SESSION['user']['nama'] = $data['nama'];
                $_SESSION['user']['username'] = $data['username'];
            }
            flash('success', 'Akun berhasil diperbarui.');
            redirect('admin/akun');
        }
    } else {
        http_response_code(404); render('errors/message',['title'=>'Halaman tidak ditemukan','message'=>'Halaman yang diminta tidak tersedia.']);
    }
} catch (Throwable $exception) {
    error_log(date('[Y-m-d H:i:s] ') . $exception . PHP_EOL, 3, dirname(__DIR__) . '/storage/logs/app.log');
    http_response_code(500);
    render('errors/message',['title'=>'Terjadi gangguan','message'=>'Permintaan belum dapat diproses. Silakan periksa konfigurasi database atau coba kembali.']);
}
