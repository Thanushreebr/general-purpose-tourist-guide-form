<?php
require_once __DIR__ . '/config/db.php';

$conn = get_db_connection();

$search = trim($_GET['q'] ?? '');
$cityFilter = trim($_GET['city'] ?? '');
$langFilter = trim($_GET['lang'] ?? '');

$sql = "SELECT registration_code, full_name, email, phone, city, state_region, country,
               languages_spoken, specialization, experience_years, daily_rate_usd,
               availability, bio
        FROM tourist_guides
        WHERE status = 'Approved'";
$params = [];
$types = '';

if ($search !== '') {
    $sql .= " AND (full_name LIKE ? OR specialization LIKE ? OR bio LIKE ?)";
    $like = '%' . $search . '%';
    $params[] = $like;
    $params[] = $like;
    $params[] = $like;
    $types .= 'sss';
}
if ($cityFilter !== '') {
    $sql .= " AND city LIKE ?";
    $params[] = '%' . $cityFilter . '%';
    $types .= 's';
}
if ($langFilter !== '') {
    $sql .= " AND languages_spoken LIKE ?";
    $params[] = '%' . $langFilter . '%';
    $types .= 's';
}

$sql .= " ORDER BY experience_years DESC, full_name ASC";

$stmt = $conn->prepare($sql);
if ($types !== '') {
    $stmt->bind_param($types, ...$params);
}
$stmt->execute();
$guides = $stmt->get_result()->fetch_all(MYSQLI_ASSOC);
$stmt->close();
?>
<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Approved Tourist Guides Directory</title>
    <link rel="stylesheet" href="assets/style.css">
</head>

<body>
    <nav class="top-nav">
        <div class="nav-inner">
            <a href="index.php" class="brand">Tourist Guide Registry</a>
            <div class="nav-links">
                <a href="index.php">Register</a>
                <a href="guides.php" class="active">Find a Guide</a>
                <a href="admin.php">Admin Panel</a>
            </div>
        </div>
    </nav>

    <main class="wide-container">
        <div class="form-header-card">
            <div class="accent-bar"></div>
            <h1>Find a Certified Tourist Guide</h1>
            <p class="subtitle">Browse approved tourist guides by city, language, or tour specialization.</p>

            <form method="GET" action="guides.php" class="filter-bar">
                <input type="text" name="q" placeholder="Search name, keyword, or specialty..."
                    value="<?= e($search) ?>">
                <input type="text" name="city" placeholder="City (e.g., Mysuru)" value="<?= e($cityFilter) ?>">
                <input type="text" name="lang" placeholder="Language (e.g., Kannada)" value="<?= e($langFilter) ?>">
                <button type="submit" class="btn-primary">Search</button>
                <a href="guides.php" class="btn-text">Reset</a>
            </form>
        </div>

        <?php if (empty($guides)): ?>
            <div class="form-card empty-state">
                <p>No approved guides matched your search criteria.</p>
            </div>
        <?php else: ?>
            <div class="cards-grid">
                <?php foreach ($guides as $guide): ?>
                    <article class="guide-card">
                        <div class="guide-card-top">
                            <div>
                                <h2>
                                    <?= e($guide['full_name']) ?>
                                </h2>
                                <p class="guide-location">
                                    <?= e($guide['city'] . ', ' . $guide['state_region'] . ', ' . $guide['country']) ?>
                                </p>
                            </div>
                            <span class="rate-pill">$
                                <?= e(number_format((float) $guide['daily_rate_usd'], 2)) ?>/day
                            </span>
                        </div>

                        <p class="guide-bio">
                            <?= e($guide['bio']) ?>
                        </p>

                        <dl class="guide-meta">
                            <div>
                                <dt>Code</dt>
                                <dd>
                                    <?= e($guide['registration_code']) ?>
                                </dd>
                            </div>
                            <div>
                                <dt>Experience</dt>
                                <dd>
                                    <?= e((string) $guide['experience_years']) ?> yrs
                                </dd>
                            </div>
                            <div>
                                <dt>Availability</dt>
                                <dd>
                                    <?= e($guide['availability']) ?>
                                </dd>
                            </div>
                            <div>
                                <dt>Languages</dt>
                                <dd>
                                    <?= e($guide['languages_spoken']) ?>
                                </dd>
                            </div>
                            <div>
                                <dt>Specialization</dt>
                                <dd>
                                    <?= e($guide['specialization']) ?>
                                </dd>
                            </div>
                            <div>
                                <dt>Contact</dt>
                                <dd>
                                    <?= e($guide['phone']) ?> &bull;
                                    <?= e($guide['email']) ?>
                                </dd>
                            </div>
                        </dl>
                    </article>
                <?php endforeach; ?>
            </div>
        <?php endif; ?>
    </main>
</body>

</html>