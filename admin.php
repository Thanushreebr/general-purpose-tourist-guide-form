<?php
session_start();
require_once __DIR__ . '/config/db.php';

$conn = get_db_connection();
$flash = $_SESSION['admin_flash'] ?? null;
unset($_SESSION['admin_flash']);

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $action = $_POST['action'] ?? '';
    $id = (int)($_POST['id'] ?? 0);

    if ($id > 0 && in_array($action, ['approve', 'reject', 'pending', 'delete'], true)) {
        if ($action === 'delete') {
            $stmt = $conn->prepare('DELETE FROM tourist_guides WHERE id = ?');
            $stmt->bind_param('i', $id);
            $stmt->execute();
            $stmt->close();
            $_SESSION['admin_flash'] = 'Guide record deleted.';
        } else {
            $statusMap = [
                'approve' => 'Approved',
                'reject'  => 'Rejected',
                'pending' => 'Pending',
            ];
            $newStatus = $statusMap[$action];
            $stmt = $conn->prepare('UPDATE tourist_guides SET status = ? WHERE id = ?');
            $stmt->bind_param('si', $newStatus, $id);
            $stmt->execute();
            $stmt->close();
            $_SESSION['admin_flash'] = "Guide status updated to {$newStatus}.";
        }
    }

    header('Location: admin.php' . (!empty($_GET['status']) ? '?status=' . urlencode($_GET['status']) : ''));
    exit;
}

$statusFilter = $_GET['status'] ?? 'All';
$allowedStatuses = ['All', 'Pending', 'Approved', 'Rejected'];
if (!in_array($statusFilter, $allowedStatuses, true)) {
    $statusFilter = 'All';
}

$counts = ['All' => 0, 'Pending' => 0, 'Approved' => 0, 'Rejected' => 0];
$countRes = $conn->query('SELECT status, COUNT(*) AS cnt FROM tourist_guides GROUP BY status');
while ($row = $countRes->fetch_assoc()) {
    $counts[$row['status']] = (int)$row['cnt'];
    $counts['All'] += (int)$row['cnt'];
}

if ($statusFilter === 'All') {
    $stmt = $conn->prepare('SELECT * FROM tourist_guides ORDER BY created_at DESC');
} else {
    $stmt = $conn->prepare('SELECT * FROM tourist_guides WHERE status = ? ORDER BY created_at DESC');
    $stmt->bind_param('s', $statusFilter);
}
$stmt->execute();
$rows = $stmt->get_result()->fetch_all(MYSQLI_ASSOC);
$stmt->close();
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin Panel - Tourist Guide Registry</title>
    <link rel="stylesheet" href="assets/style.css">
</head>
<body>
    <nav class="top-nav">
        <div class="nav-inner">
            <a href="index.php" class="brand">Tourist Guide Registry</a>
            <div class="nav-links">
                <a href="index.php">Register</a>
                <a href="guides.php">Find a Guide</a>
                <a href="admin.php" class="active">Admin Panel</a>
            </div>
        </div>
    </nav>

    <main class="wide-container">
        <div class="form-header-card">
            <div class="accent-bar"></div>
            <h1>Admin Dashboard &bull; Guide Applications</h1>
            <p class="subtitle">Review, approve, reject, or remove registered tourist guide applications.</p>

            <div class="status-tabs">
                <?php foreach ($allowedStatuses as $st): ?>
                    <a href="admin.php?status=<?= urlencode($st) ?>"
                       class="tab-pill <?= $statusFilter === $st ? 'active' : '' ?>">
                        <?= e($st) ?> (<?= (int)$counts[$st] ?>)
                    </a>
                <?php endforeach; ?>
            </div>
        </div>

        <?php if ($flash): ?>
            <div class="alert alert-success"><?= e($flash) ?></div>
        <?php endif; ?>

        <div class="table-card">
            <?php if (empty($rows)): ?>
                <p class="empty-state">No registrations found for this filter.</p>
            <?php else: ?>
                <div class="table-responsive">
                    <table>
                        <thead>
                            <tr>
                                <th>Code</th>
                                <th>Name &amp; Contact</th>
                                <th>Location</th>
                                <th>Languages &amp; Specialty</th>
                                <th>Exp / Rate</th>
                                <th>Status</th>
                                <th>Actions</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php foreach ($rows as $row): ?>
                                <tr>
                                    <td><strong><?= e($row['registration_code']) ?></strong></td>
                                    <td>
                                        <div><strong><?= e($row['full_name']) ?></strong></div>
                                        <div class="muted"><?= e($row['email']) ?></div>
                                        <div class="muted"><?= e($row['phone']) ?></div>
                                    </td>
                                    <td><?= e($row['city'] . ', ' . $row['state_region']) ?></td>
                                    <td>
                                        <div><?= e($row['languages_spoken']) ?></div>
                                        <div class="muted"><?= e($row['specialization']) ?></div>
                                    </td>
                                    <td>
                                        <div><?= e((string)$row['experience_years']) ?> yrs</div>
                                        <div class="muted">$<?= e(number_format((float)$row['daily_rate_usd'], 2)) ?>/day</div>
                                    </td>
                                    <td>
                                        <span class="badge badge-<?= strtolower(e($row['status'])) ?>">
                                            <?= e($row['status']) ?>
                                        </span>
                                    </td>
                                    <td>
                                        <div class="action-buttons">
                                            <?php if ($row['status'] !== 'Approved'): ?>
                                                <form method="POST" action="admin.php?status=<?= urlencode($statusFilter) ?>">
                                                    <input type="hidden" name="id" value="<?= (int)$row['id'] ?>">
                                                    <input type="hidden" name="action" value="approve">
                                                    <button type="submit" class="btn-sm btn-approve">Approve</button>
                                                </form>
                                            <?php endif; ?>
                                            <?php if ($row['status'] !== 'Rejected'): ?>
                                                <form method="POST" action="admin.php?status=<?= urlencode($statusFilter) ?>">
                                                    <input type="hidden" name="id" value="<?= (int)$row['id'] ?>">
                                                    <input type="hidden" name="action" value="reject">
                                                    <button type="submit" class="btn-sm btn-reject">Reject</button>
                                                </form>
                                            <?php endif; ?>
                                            <form method="POST" action="admin.php?status=<?= urlencode($statusFilter) ?>"
                                                  onsubmit="return confirm('Delete this guide registration permanently?');">
                                                <input type="hidden" name="id" value="<?= (int)$row['id'] ?>">
                                                <input type="hidden" name="action" value="delete">
                                                <button type="submit" class="btn-sm btn-delete">Delete</button>
                                            </form>
                                        </div>
                                    </td>
                                </tr>
                            <?php endforeach; ?>
                        </tbody>
                    </table>
                </div>
            <?php endif; ?>
        </div>
    </main>
</body>
</html>
