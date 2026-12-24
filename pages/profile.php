
<?php
// pages/profile.php

// Check visitor login
require_once "../includes/auth_user.php";

// Database connection
require_once "../config/database.php";

$user_id = (int) $_SESSION["user_id"];

// Get visitor details
$user_sql = "SELECT full_name, email, phone
             FROM users
             WHERE user_id = ?";

$user_stmt = $conn->prepare($user_sql);
$user_stmt->bind_param("i", $user_id);
$user_stmt->execute();

$user = $user_stmt->get_result()->fetch_assoc();
$user_stmt->close();

// Get only this visitor's bookings
$booking_sql = "
    SELECT
        bookings.booking_id,
        tours.tour_name,
        bookings.visit_date,
        bookings.number_of_visitors,
        bookings.booking_status,
        bookings.created_at
    FROM bookings
    INNER JOIN tours
        ON bookings.tour_id = tours.tour_id
    WHERE bookings.user_id = ?
    ORDER BY bookings.created_at DESC
";

$booking_stmt = $conn->prepare($booking_sql);
$booking_stmt->bind_param("i", $user_id);
$booking_stmt->execute();

$bookings = $booking_stmt->get_result();

// Page title
$pageTitle = "My Profile | Sea Turtle Conservation";

require_once "../includes/header.php";
?>

<section class="profile-section">

    <div class="profile-container">

        <div class="profile-heading">
            <h2>My Profile</h2>
            <p>Welcome to your Sea Turtle visitor account.</p>
        </div>

        <!-- USER DETAILS -->
        <div class="profile-card">

            <h3>Personal Information</h3>

            <div class="profile-details">

                <p>
                    <strong>Full Name:</strong>
                    <?= htmlspecialchars($user["full_name"] ?? "") ?>
                </p>

                <p>
                    <strong>Email Address:</strong>
                    <?= htmlspecialchars($user["email"] ?? "") ?>
                </p>

                <p>
                    <strong>Contact Number:</strong>
                    <?= htmlspecialchars($user["phone"] ?? "") ?>
                </p>

            </div>

        </div>

        <!-- BOOKING DETAILS -->
        <div class="profile-card">

            <h3>My Bookings</h3>

            <?php if ($bookings->num_rows > 0): ?>

                <div class="booking-table-wrapper">

                    <table class="profile-booking-table">

                        <thead>
                            <tr>
                                <th>Booking ID</th>
                                <th>Tour Name</th>
                                <th>Visit Date</th>
                                <th>Visitors</th>
                                <th>Status</th>
                            </tr>
                        </thead>

                        <tbody>

                        <?php while ($row = $bookings->fetch_assoc()): ?>

                            <?php
                            $status = strtolower($row["booking_status"]);

                            $status_label = [
                                "pending" => "Pending",
                                "confirmed" => "Accepted",
                                "cancelled" => "Cancelled"
                            ];

                            $display_status =
                                $status_label[$status] ?? ucfirst($status);
                            ?>

                            <tr>

                                <td>
                                    #<?= (int) $row["booking_id"] ?>
                                </td>

                                <td>
                                    <?= htmlspecialchars($row["tour_name"]) ?>
                                </td>

                                <td>
                                    <?= htmlspecialchars($row["visit_date"]) ?>
                                </td>

                                <td>
                                    <?= (int) $row["number_of_visitors"] ?>
                                </td>

                                <td>
                                    <span class="booking-status <?= htmlspecialchars($status) ?>">
                                        <?= htmlspecialchars($display_status) ?>
                                    </span>
                                </td>

                            </tr>

                        <?php endwhile; ?>

                        </tbody>

                    </table>

                </div>

            <?php else: ?>

                <p class="no-bookings">
                    You have not made any bookings yet.
                </p>

                <a href="booking.php" class="profile-book-btn">
                    Book a Visit
                </a>

            <?php endif; ?>

        </div>

        <a href="../index.php" class="profile-back-btn">
            Back to Home
        </a>

    </div>

</section>

<?php
$booking_stmt->close();
require_once "../includes/footer.php";
?>
