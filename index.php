<?php
/**
 * Landing Page
 * Campus Complaint and Maintenance Management System
 * COMSATS University Islamabad, Sahiwal Campus
 */

declare(strict_types=1);

require_once __DIR__ . '/includes/auth.php';

// Redirect authenticated users directly to their role dashboard
if (is_logged_in()) {
    redirect_to_dashboard();
}

$pdo   = get_db();
$stats = get_complaint_stats($pdo);

$categoryDetails = [
    ['name' => 'Classroom',             'desc' => 'Projectors, whiteboards, AC units, lighting, and room fixtures.'],
    ['name' => 'Laboratory',            'desc' => 'Lab PCs, hardware faults, software setup, and lab equipment.'],
    ['name' => 'Furniture',             'desc' => 'Broken student chairs, desks, podiums, and seminar seating.'],
    ['name' => 'Electricity',           'desc' => 'Ceiling fans, power sockets, switches, and backup lighting.'],
    ['name' => 'Internet Connectivity', 'desc' => 'Campus Wi-Fi dead zones, slow LAN ports, and network drops.'],
    ['name' => 'Other',                 'desc' => 'Any other facility maintenance issue across the campus.'],
];
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title><?= e(APP_NAME) ?> — COMSATS Sahiwal</title>
  <link rel="stylesheet" href="<?= e(url('assets/css/style.css')) ?>">
</head>
<body>
  <!-- Top Public Navigation -->
  <nav class="public-nav">
    <div class="container public-nav-inner">
      <a href="<?= e(url('index.php')) ?>" class="public-brand">
        <img src="<?= e(url('assets/images/campus-logo.svg')) ?>" alt="COMSATS Crest">
        <div>
          <div class="public-brand-title">COMSATS Complaint Portal</div>
          <div class="public-brand-sub">Sahiwal Campus &bull; Facilities &amp; Maintenance</div>
        </div>
      </a>
      <div class="d-flex align-center gap-2">
        <a href="<?= e(url('auth/login.php')) ?>" class="btn btn-outline-primary btn-sm">Sign In</a>
        <a href="<?= e(url('auth/register.php')) ?>" class="btn btn-primary btn-sm">Student Register</a>
      </div>
    </div>
  </nav>

  <!-- Hero Section -->
  <section class="public-hero">
    <div class="container hero-grid">
      <div>
        <div class="hero-kicker">
          <?= icon('shield', 'icon icon-sm') ?>
          <span><?= e(UNIVERSITY_NAME) ?></span>
        </div>
        <h1>Campus Complaint &amp; Maintenance Management System</h1>
        <p>
          A centralized university portal where students can report classroom, laboratory,
          furniture, electrical, and internet issues online &mdash; and campus administrators
          can track, update, resolve, and report every maintenance request efficiently.
        </p>
        <div class="d-flex flex-wrap gap-2">
          <a href="<?= e(url('auth/register.php')) ?>" class="btn btn-lg" style="background:#f5d061;color:#062542;border-color:#f5d061;">
            <?= icon('plus') ?> <span>Register as Student</span>
          </a>
          <a href="<?= e(url('auth/login.php')) ?>" class="btn btn-outline-light btn-lg">
            <?= icon('lock') ?> <span>Login to Portal</span>
          </a>
        </div>
      </div>

      <div class="hero-panel" aria-label="Live Complaint Overview">
        <h2 class="hero-panel-title">Live Campus Maintenance Overview</h2>
        <div class="hero-stats">
          <div class="hero-stat">
            <strong><?= $stats['total'] ?></strong>
            <span>Total Complaints</span>
          </div>
          <div class="hero-stat">
            <strong><?= $stats['resolved'] ?></strong>
            <span>Issues Resolved</span>
          </div>
          <div class="hero-stat">
            <strong><?= $stats['in_progress'] ?></strong>
            <span>In Progress</span>
          </div>
          <div class="hero-stat">
            <strong><?= $stats['pending'] ?></strong>
            <span>Awaiting Review</span>
          </div>
        </div>
      </div>
    </div>
  </section>

  <!-- 3 Core Functional Modules -->
  <section class="section">
    <div class="container">
      <div class="section-heading">
        <h2>Core System Modules</h2>
        <p>Designed with strict academic scope: 3 focused functional modules, 2 user roles, and 1 MySQL database.</p>
      </div>
      <div class="grid-3">
        <div class="feature-card">
          <div class="feature-icon"><?= icon('user', 'icon icon-lg') ?></div>
          <h3>1. Student Management</h3>
          <p>Students register securely, log in to their personal dashboard, submit detailed facility complaints, and track live status updates and admin remarks.</p>
        </div>
        <div class="feature-card">
          <div class="feature-icon"><?= icon('clipboard', 'icon icon-lg') ?></div>
          <h3>2. Complaint Management</h3>
          <p>Administrators review all submitted complaints, search and filter by category or status, update complaint progress, and record official maintenance remarks.</p>
        </div>
        <div class="feature-card">
          <div class="feature-icon"><?= icon('chart', 'icon icon-lg') ?></div>
          <h3>3. Reports &amp; Monitoring</h3>
          <p>Real-time statistics, category-wise breakdowns, visual charts, CSV export, and printable university-formatted complaint summary reports.</p>
        </div>
      </div>
    </div>
  </section>

  <!-- Supported Categories -->
  <section class="section section-alt">
    <div class="container">
      <div class="section-heading">
        <h2>Supported Complaint Categories</h2>
        <p>Report maintenance needs across every major campus facility category.</p>
      </div>
      <div class="grid-3">
        <?php foreach ($categoryDetails as $cat): ?>
          <div class="cat-card">
            <div class="cat-icon"><?= icon(category_icon_name($cat['name'])) ?></div>
            <div>
              <h4><?= e($cat['name']) ?></h4>
              <p><?= e($cat['desc']) ?></p>
            </div>
          </div>
        <?php endforeach; ?>
      </div>
    </div>
  </section>

  <!-- Public Footer -->
  <footer class="public-footer">
    <div class="container public-footer-inner">
      <div>
        <strong><?= e(UNIVERSITY_NAME) ?></strong> &mdash; <?= e(DEPARTMENT_NAME) ?>
      </div>
      <div>
        <?= e(COURSE_INFO) ?> &bull; <?= e(STUDENT_AUTHOR) ?> (<?= e(STUDENT_ROLL) ?>) &bull; Instructor: <?= e(INSTRUCTOR_NAME) ?>
      </div>
    </div>
  </footer>
</body>
</html>
