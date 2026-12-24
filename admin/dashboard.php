<?php
require_once __DIR__ . "/includes/auth.php";
require_once __DIR__ . "/../config/database.php";

// Escape database output before displaying it in HTML.
function e($value): string {
    return htmlspecialchars((string)($value ?? ''), ENT_QUOTES, 'UTF-8');
}

// Dashboard summary counts
$totalBookings = 0;
$activeTours = 0;
$publishedBlogs = 0;

$countResult = $conn->query("SELECT COUNT(*) AS total FROM bookings");
if ($countResult) {
    $totalBookings = (int)$countResult->fetch_assoc()['total'];
}

$countResult = $conn->query("SELECT COUNT(*) AS total FROM tours WHERE status = 'active'");
if ($countResult) {
    $activeTours = (int)$countResult->fetch_assoc()['total'];
}

$countResult = $conn->query("SELECT COUNT(*) AS total FROM blogs WHERE status = 'Published'");
if ($countResult) {
    $publishedBlogs = (int)$countResult->fetch_assoc()['total'];
}

// Latest four bookings (same table relationships used by the booking page)
$recentBookings = $conn->query(
    "SELECT users.full_name, tours.tour_name, bookings.visit_date,
            bookings.number_of_visitors, bookings.booking_status
     FROM bookings
     INNER JOIN users ON bookings.user_id = users.user_id
     INNER JOIN tours ON bookings.tour_id = tours.tour_id
     ORDER BY bookings.created_at DESC
     LIMIT 4"
);

// Show a few tours and published blog posts on the dashboard
$tours = $conn->query(
    "SELECT tour_id, tour_name, price, status
     FROM tours
     ORDER BY created_at DESC
     LIMIT 4"
);

$blogs = $conn->query(
    "SELECT blog_id, title, image, created_at
     FROM blogs
     WHERE status = 'Published'
     ORDER BY created_at DESC
     LIMIT 3"
);

// Keep the existing secure logout flow.
if (empty($_SESSION['admin_logout_csrf'])) {
    $_SESSION['admin_logout_csrf'] = bin2hex(random_bytes(32));
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Admin Dashboard | Sea Turtle</title>
<style>
    * { box-sizing: border-box; }
    body { margin: 0; font-family: Arial, sans-serif; background: #f1f5f3; color: #263b35; }
    .sidebar { width: 210px; background: #103f31; min-height: 100vh; position: fixed; top: 0; left: 0; padding: 0 0 20px; color: #fff; }
    .brand { height: 60px; display: flex; align-items: center; padding: 0 20px; font-size: 20px; font-weight: bold; background: #0d382c; }
    .brand span { margin-right: 8px; }
    .sidebar a { display: block; color: #fff; text-decoration: none; padding: 13px 20px; font-size: 14px; }
    .sidebar a:hover, .sidebar a.active { background: #23785a; border-left: 4px solid #e4c86b; padding-left: 16px; }
    .logout-form { padding: 14px 13px; }
    .logout-form button { width: 100%; border: 0; border-radius: 8px; padding: 11px 13px; background: #287d60; color: #fff; text-align: left; cursor: pointer; font-size: 14px; }
    .logout-form button:hover { background: #32916f; }
    .main { margin-left: 210px; padding: 26px 24px 35px; }
    .welcome h1 { margin: 0 0 9px; font-size: 25px; color: #243b34; }
    .welcome p { margin: 0; color: #77827e; font-size: 14px; }
    .stats { display: grid; grid-template-columns: repeat(3, minmax(0, 1fr)); gap: 14px; margin-top: 18px; }
    .stat-card { background: #fff; border-radius: 14px; padding: 22px 20px 18px; box-shadow: 0 4px 15px #183c2d0b; border-top: 4px solid #176b50; }
    .stat-card:nth-child(2) { border-top-color: #3caa99; }
    .stat-card:nth-child(3) { border-top-color: #e4c56a; }
    .stat-label { color: #78827e; font-size: 13px; }
    .stat-number { font-size: 29px; font-weight: bold; margin-top: 10px; color: #263b35; }
    .panel { background: #fff; border-radius: 14px; padding: 20px; margin-top: 16px; box-shadow: 0 4px 15px #183c2d0b; }
    .panel h2 { font-size: 17px; margin: 0 0 16px; color: #263b35; }
    .table-wrap { overflow-x: auto; }
    table { width: 100%; border-collapse: collapse; min-width: 620px; font-size: 13px; }
    th { background: #f0f4f2; color: #40534c; text-align: left; font-weight: bold; }
    th, td { padding: 12px 9px; border-bottom: 1px solid #e8eeeb; }
    tbody tr:last-child td { border-bottom: 0; }
    .status { display: inline-block; padding: 5px 10px; border-radius: 20px; font-size: 11px; background: #fff3cd; color: #856404; }
    .status.confirmed { background: #d9f0e2; color: #27734a; }
    .status.cancelled { background: #f8dddd; color: #a33b3b; }
    .view-btn { display: inline-block; margin-top: 14px; background: #176b50; color: #fff; text-decoration: none; padding: 9px 13px; border-radius: 7px; font-size: 12px; }
    .view-btn:hover { background: #23785a; }
    .bottom-grid { display: grid; grid-template-columns: 1fr 1fr; gap: 16px; }
    .tour-item { display: flex; justify-content: space-between; gap: 12px; align-items: center; padding: 13px 12px; margin-top: 9px; border-radius: 9px; background: #f7faf8; font-size: 13px; }
    .tour-name { font-weight: bold; }
    .tour-price { white-space: nowrap; color: #176b50; font-weight: bold; }
    .blog-grid { display: grid; grid-template-columns: repeat(3, minmax(0, 1fr)); gap: 10px; }
    .blog-card { min-width: 0; border: 1px solid #edf1ef; border-radius: 9px; overflow: hidden; background: #fff; }
    .blog-card img { width: 100%; height: 105px; object-fit: cover; display: block; background: #e8efeb; }
    .blog-card .no-image { height: 105px; display: flex; align-items: center; justify-content: center; background: #e8efeb; color: #718078; font-size: 12px; }
    .blog-title { padding: 9px; font-size: 12px; font-weight: bold; line-height: 1.4; }
    .empty { color: #7b8580; text-align: center; padding: 18px 8px; font-size: 13px; }
    @media (max-width: 900px) { .stats { grid-template-columns: 1fr; } .bottom-grid { grid-template-columns: 1fr; } }
    @media (max-width: 650px) {
        .sidebar { position: static; width: 100%; min-height: auto; }
        .brand { height: 55px; }
        .sidebar a { display: inline-block; padding: 11px 12px; }
        .sidebar a:hover, .sidebar a.active { padding-left: 12px; border-left: 0; border-bottom: 3px solid #e4c86b; }
        .logout-form { display: inline-block; padding: 5px; }
        .logout-form button { width: auto; }
        .main { margin-left: 0; padding: 20px 14px; }
        .blog-grid { grid-template-columns: 1fr 1fr; }
    }
</style>
</head>
<body>
<aside class="sidebar">
    <div class="brand"><span>🐢</span> SeaTurtle</div>
    <a class="active" href="dashboard.php">Dashboard</a>
    <a href="bookings/index.php">Bookings</a>
    <a href="tours/index.php">Manage Tours</a>
    <a href="blogs/index.php">Manage Blogs</a>
    <form action="logout.php" method="POST" class="logout-form">
        <input type="hidden" name="csrf_token" value="<?= e($_SESSION['admin_logout_csrf']) ?>">
        <button type="submit">Logout</button>
    </form>
</aside>

<main class="main">
    <div class="welcome">
        <h1>Welcome, <?= e($_SESSION['admin_username'] ?? 'Admin') ?>!</h1>
        <p>Welcome to your Sea Turtle Conservation Admin Dashboard.</p>
    </div>

    <section class="stats">
        <div class="stat-card"><div class="stat-label">📅 Total Bookings</div><div class="stat-number"><?= $totalBookings ?></div></div>
        <div class="stat-card"><div class="stat-label">🌊 Active Tours</div><div class="stat-number"><?= $activeTours ?></div></div>
        <div class="stat-card"><div class="stat-label">📝 Published Blogs</div><div class="stat-number"><?= $publishedBlogs ?></div></div>
    </section>

    <section class="panel">
        <h2>Recent Bookings</h2>
        <div class="table-wrap">
            <table>
                <thead><tr><th>Guest</th><th>Tour</th><th>Date</th><th>People</th><th>Status</th></tr></thead>
                <tbody>
                <?php if ($recentBookings && $recentBookings->num_rows > 0): ?>
                    <?php while ($booking = $recentBookings->fetch_assoc()): ?>
                        <?php $bookingStatus = strtolower((string)$booking['booking_status']); ?>
                        <tr>
                            <td><?= e($booking['full_name']) ?></td>
                            <td><?= e($booking['tour_name']) ?></td>
                            <td><?= e(date('M d', strtotime($booking['visit_date']))) ?></td>
                            <td><?= (int)$booking['number_of_visitors'] ?></td>
                            <td><span class="status <?= e($bookingStatus) ?>"><?= e(ucfirst($bookingStatus)) ?></span></td>
                        </tr>
                    <?php endwhile; ?>
                <?php else: ?>
                    <tr><td colspan="5" class="empty">No bookings found.</td></tr>
                <?php endif; ?>
                </tbody>
            </table>
        </div>
        <a class="view-btn" href="bookings/index.php">View All Bookings →</a>
    </section>

    <section class="bottom-grid">
        <div class="panel">
            <h2>Manage Tours</h2>
            <?php if ($tours && $tours->num_rows > 0): ?>
                <?php while ($tour = $tours->fetch_assoc()): ?>
                    <div class="tour-item">
                        <span class="tour-name">🌊 <?= e($tour['tour_name']) ?></span>
                        <span class="tour-price">Rs. <?= number_format((float)$tour['price'], 2) ?></span>
                    </div>
                <?php endwhile; ?>
            <?php else: ?><div class="empty">No tours added yet.</div><?php endif; ?>
            <a class="view-btn" href="tours/index.php">Manage Tours →</a>
        </div>

        <div class="panel">
            <h2>Manage Blogs</h2>
            <div class="blog-grid">
                <?php if ($blogs && $blogs->num_rows > 0): ?>
                    <?php while ($blog = $blogs->fetch_assoc()): ?>
                        <div class="blog-card">
                            <?php if (!empty($blog['image'])): ?>
                                <img src="../uploads/blogs/<?= rawurlencode(basename($blog['image'])) ?>" alt="<?= e($blog['title']) ?>">
                            <?php else: ?><div class="no-image">No image</div><?php endif; ?>
                            <div class="blog-title"><?= e($blog['title']) ?></div>
                        </div>
                    <?php endwhile; ?>
                <?php else: ?><div class="empty">No published blogs yet.</div><?php endif; ?>
            </div>
            <a class="view-btn" href="blogs/index.php">Manage Blogs →</a>
        </div>
    </section>
</main>
</body>
</html>
