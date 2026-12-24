
<?php
// Shared header for all pages

if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

// CSRF token
if (empty($_SESSION["csrf_token"])) {
    $_SESSION["csrf_token"] = bin2hex(random_bytes(32));
}

// Automatic base URL
if (!isset($base)) {
    $projectRoot = str_replace("\\", "/", realpath(__DIR__ . "/.."));
    $docRoot = str_replace("\\", "/", realpath($_SERVER["DOCUMENT_ROOT"]));
    $base = rtrim(substr($projectRoot, strlen($docRoot)), "/");
}

$currentPage = basename($_SERVER["PHP_SELF"]);
$pageTitle = $pageTitle ?? "Sea Turtle Conservation Centre";

if (!function_exists('navActive')) {
    function navActive(string $file, string $current): string
    {
        return $file === $current ? "active" : "";
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title><?= htmlspecialchars($pageTitle) ?></title>

    <link rel="stylesheet"
          href="<?= $base ?>/assets/css/style.css?v=4">

    <link rel="stylesheet"
href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.7.2/css/all.min.css">
</head>

<body>

<header class="header">
    <div class="container navbar">

        <!-- LOGO -->
        <a href="<?= $base ?>/index.php" class="logo">
            <img src="<?= $base ?>/assets/images/logo.jpg"
                 alt="Sea Turtle Logo"
                 class="logo-img">

            <span>Sea Turtle</span>
        </a>

        <!-- NAVIGATION -->
        <nav>
            <ul class="nav-links">

                <li>
                    <a href="<?= $base ?>/index.php"
                       class="<?= navActive('index.php', $currentPage) ?>">
                       Home
                    </a>
                </li>

                <li>
                    <a href="<?= $base ?>/pages/about.php"
                       class="<?= navActive('about.php', $currentPage) ?>">
                       About Us
                    </a>
                </li>

                <li>
                    <a href="<?= $base ?>/pages/blogs.php"
                       class="<?= navActive('blogs.php', $currentPage) ?>">
                       Blogs
                    </a>
                </li>

                <li>
                    <a href="<?= $base ?>/pages/tours.php"
                       class="<?= navActive('tours.php', $currentPage) ?>">
                       Tours &amp; Booking
                    </a>
                </li>

                <li>
                    <a href="<?= $base ?>/pages/contact.php"
                       class="<?= navActive('contact.php', $currentPage) ?>">
                       Contact Us
                    </a>
                </li>

            </ul>
        </nav>

        <!-- USER ACCOUNT -->
        <div class="header-account">

<?php if (isset($_SESSION["user_id"])): ?>

    <span class="welcome-user">
        Welcome, <?= htmlspecialchars($_SESSION["user_name"] ?? "User") ?>
    </span>

    <a href="<?= $base ?>/pages/profile.php" class="profile-nav-btn">
        <i class="fas fa-user-circle"></i> My Profile
    </a>



                <form action="<?= $base ?>/pages/logout.php"
                      method="POST"
                      class="logout-form">

                    <input type="hidden"
                           name="csrf_token"
                           value="<?= htmlspecialchars($_SESSION["csrf_token"]) ?>">

                    <button type="submit" class="login-btn">
                        Logout
                    </button>
                </form>

            <?php else: ?>

                <a href="<?= $base ?>/pages/login.php" class="login-btn">
                    Login
                </a>

                <a href="<?= $base ?>/pages/register.php" class="register-btn">
                    Register
                </a>

            <?php endif; ?>

            <a href="<?= $base ?>/pages/booking.php" class="nav-btn">
                Book a Visit
            </a>

        </div>

    </div>
</header>
</body>
</html>
