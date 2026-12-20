<?php
session_start();
require_once __DIR__ . '/config/db.php';

$errors = $_SESSION['form_errors'] ?? [];
$old = $_SESSION['form_old'] ?? [];
unset($_SESSION['form_errors'], $_SESSION['form_old']);

$languageOptions = ['English', 'Hindi', 'Kannada', 'Tamil', 'Telugu', 'Malayalam', 'French', 'Spanish', 'German'];
$selectedLanguages = $old['languages'] ?? [];
if (!is_array($selectedLanguages)) {
    $selectedLanguages = [];
}

$specializationOptions = [
    'Heritage & Cultural Tours',
    'Eco-Tourism & Wildlife Trekking',
    'Adventure & Mountain Guiding',
    'Food & Culinary Walks',
    'Archaeological & Photography Tours',
    'City Sightseeing & Museums',
    'Religious & Pilgrimage Tours',
];
$selectedSpecs = $old['specializations'] ?? [];
if (!is_array($selectedSpecs)) {
    $selectedSpecs = [];
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Tourist Guide Registration Form</title>
    <link rel="stylesheet" href="assets/style.css">
</head>
<body>
    <nav class="top-nav">
        <div class="nav-inner">
            <a href="index.php" class="brand">Tourist Guide Registry</a>
            <div class="nav-links">
                <a href="index.php" class="active">Register</a>
                <a href="guides.php">Find a Guide</a>
                <a href="admin.php">Admin Panel</a>
            </div>
        </div>
    </nav>

    <main class="form-container">
        <div class="form-header-card">
            <div class="accent-bar"></div>
            <h1>General Purpose Tourist Guide Registration</h1>
            <p class="subtitle">
                Apply to join the official Tourist Guide Directory. Please fill in all required fields accurately.
            </p>
            <p class="required-note">* Indicates required question</p>
        </div>

        <?php if (!empty($errors)): ?>
            <div class="alert alert-error">
                <strong>Please fix the following errors:</strong>
                <ul>
                    <?php foreach ($errors as $error): ?>
                        <li><?= e($error) ?></li>
                    <?php endforeach; ?>
                </ul>
            </div>
        <?php endif; ?>

        <form action="submit_registration.php" method="POST" class="google-form" novalidate>
            <!-- Section 1: Personal Information -->
            <div class="form-card">
                <div class="section-badge">Section 1 of 3 &bull; Personal Details</div>

                <div class="question-group">
                    <label for="full_name">Full Name <span class="req">*</span></label>
                    <input type="text" id="full_name" name="full_name" required maxlength="120"
                           placeholder="Your full legal name"
                           value="<?= e($old['full_name'] ?? '') ?>">
                </div>

                <div class="question-row">
                    <div class="question-group">
                        <label for="email">Email Address <span class="req">*</span></label>
                        <input type="email" id="email" name="email" required maxlength="150"
                               placeholder="you@example.com"
                               value="<?= e($old['email'] ?? '') ?>">
                    </div>

                    <div class="question-group">
                        <label for="phone">Phone / WhatsApp Number <span class="req">*</span></label>
                        <input type="tel" id="phone" name="phone" required maxlength="25"
                               placeholder="+91-9876543210"
                               value="<?= e($old['phone'] ?? '') ?>">
                    </div>
                </div>

                <div class="question-row">
                    <div class="question-group">
                        <label for="date_of_birth">Date of Birth <span class="req">*</span></label>
                        <input type="date" id="date_of_birth" name="date_of_birth" required
                               max="<?= date('Y-m-d', strtotime('-18 years')) ?>"
                               value="<?= e($old['date_of_birth'] ?? '') ?>">
                    </div>

                    <div class="question-group">
                        <label>Gender <span class="req">*</span></label>
                        <div class="radio-group">
                            <?php foreach (['Male', 'Female', 'Other', 'Prefer not to say'] as $g): ?>
                                <label class="choice-label">
                                    <input type="radio" name="gender" value="<?= e($g) ?>" required
                                        <?= (($old['gender'] ?? '') === $g) ? 'checked' : '' ?>>
                                    <span><?= e($g) ?></span>
                                </label>
                            <?php endforeach; ?>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Section 2: Location -->
            <div class="form-card">
                <div class="section-badge">Section 2 of 3 &bull; Service Location</div>

                <div class="question-row-3">
                    <div class="question-group">
                        <label for="city">Primary City / Town <span class="req">*</span></label>
                        <input type="text" id="city" name="city" required maxlength="100"
                               placeholder="e.g., Mysuru"
                               value="<?= e($old['city'] ?? '') ?>">
                    </div>

                    <div class="question-group">
                        <label for="state_region">State / Province <span class="req">*</span></label>
                        <input type="text" id="state_region" name="state_region" required maxlength="100"
                               placeholder="e.g., Karnataka"
                               value="<?= e($old['state_region'] ?? '') ?>">
                    </div>

                    <div class="question-group">
                        <label for="country">Country <span class="req">*</span></label>
                        <input type="text" id="country" name="country" required maxlength="100"
                               placeholder="e.g., India"
                               value="<?= e($old['country'] ?? 'India') ?>">
                    </div>
                </div>
            </div>

            <!-- Section 3: Guiding Qualifications -->
            <div class="form-card">
                <div class="section-badge">Section 3 of 3 &bull; Guiding Profile &amp; Qualifications</div>

                <div class="question-group">
                    <label>Languages Spoken <span class="req">*</span></label>
                    <div class="checkbox-grid">
                        <?php foreach ($languageOptions as $lang): ?>
                            <label class="choice-label">
                                <input type="checkbox" name="languages[]" value="<?= e($lang) ?>"
                                    <?= in_array($lang, $selectedLanguages, true) ? 'checked' : '' ?>>
                                <span><?= e($lang) ?></span>
                            </label>
                        <?php endforeach; ?>
                    </div>
                    <input type="text" name="other_language" class="mt-sm" maxlength="100"
                           placeholder="Other languages (comma-separated, optional)"
                           value="<?= e($old['other_language'] ?? '') ?>">
                </div>

                <div class="question-group">
                    <label>Tour Specialization <span class="req">*</span></label>
                    <div class="checkbox-grid">
                        <?php foreach ($specializationOptions as $spec): ?>
                            <label class="choice-label">
                                <input type="checkbox" name="specializations[]" value="<?= e($spec) ?>"
                                    <?= in_array($spec, $selectedSpecs, true) ? 'checked' : '' ?>>
                                <span><?= e($spec) ?></span>
                            </label>
                        <?php endforeach; ?>
                    </div>
                </div>

                <div class="question-row-3">
                    <div class="question-group">
                        <label for="experience_years">Years of Experience <span class="req">*</span></label>
                        <input type="number" id="experience_years" name="experience_years"
                               min="0" max="60" required
                               value="<?= e($old['experience_years'] ?? '0') ?>">
                    </div>

                    <div class="question-group">
                        <label for="daily_rate_usd">Expected Daily Rate (USD) <span class="req">*</span></label>
                        <input type="number" id="daily_rate_usd" name="daily_rate_usd"
                               min="0" max="5000" step="0.01" required
                               placeholder="e.g., 50.00"
                               value="<?= e($old['daily_rate_usd'] ?? '') ?>">
                    </div>

                    <div class="question-group">
                        <label for="license_number">Guide License / ID (Optional)</label>
                        <input type="text" id="license_number" name="license_number" maxlength="80"
                               placeholder="e.g., KSTDC-1234"
                               value="<?= e($old['license_number'] ?? '') ?>">
                    </div>
                </div>

                <div class="question-group">
                    <label>Availability <span class="req">*</span></label>
                    <div class="radio-group inline">
                        <?php foreach (['Full-Time', 'Part-Time', 'Weekends Only', 'Seasonal'] as $avail): ?>
                            <label class="choice-label">
                                <input type="radio" name="availability" value="<?= e($avail) ?>" required
                                    <?= (($old['availability'] ?? 'Full-Time') === $avail) ? 'checked' : '' ?>>
                                <span><?= e($avail) ?></span>
                            </label>
                        <?php endforeach; ?>
                    </div>
                </div>

                <div class="question-group">
                    <label for="bio">Short Bio &amp; Guiding Experience <span class="req">*</span></label>
                    <textarea id="bio" name="bio" rows="4" required maxlength="1500"
                              placeholder="Describe the places you cover, certifications, and what makes your tours memorable..."><?= e($old['bio'] ?? '') ?></textarea>
                </div>
            </div>

            <div class="form-actions">
                <button type="submit" class="btn-primary">Submit Registration</button>
                <button type="reset" class="btn-text">Clear form</button>
            </div>
        </form>
    </main>
</body>
</html>
