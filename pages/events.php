<?php
// Display errors during development
ini_set('display_errors', 1);
error_reporting(E_ALL);

// Start session if not already started
if (session_status() == PHP_SESSION_NONE) {
    session_start();
}



$pageTitle = "RTC Event";
$currentPage = "events";
$additionalCSS = ["event.css"];
$additionalJS = ["event.js", "header-auth.js"];

// Make sure the database is correctly connected
require_once __DIR__ . '/../config/database.php';
$db = getDBConnection();

// Handle event filtering
$category = isset($_GET['category']) ? $_GET['category'] : 'all';
$searchTerm = isset($_GET['search']) ? $_GET['search'] : '';

// Build query based on filters
$query = "SELECT * FROM Events WHERE event_date >= CURDATE()";
$params = [];
$types = "";

if ($category != 'all') {
    $query .= " AND category = ?";
    $params[] = $category;
    $types .= "s";
}

if (!empty($searchTerm)) {
    $query .= " AND (title LIKE ? OR event_description LIKE ? OR location LIKE ?)";
    $searchParam = "%{$searchTerm}%";
    $params[] = $searchParam;
    $params[] = $searchParam;
    $params[] = $searchParam;
    $types .= "sss";
}

$query .= " ORDER BY event_date ASC";

// Prepare and execute query
$stmt = $db->prepare($query);

if (!empty($params)) {
    $stmt->bind_param($types, ...$params);
}

$stmt->execute();
$result = $stmt->get_result();
$events = [];

while ($result && $row = $result->fetch_assoc()) {
    $events[] = $row;
}

$stmt->close();

// Get all distinct categories for filter tabs
$categoryQuery = "SELECT DISTINCT category FROM Events ORDER BY category";
$categoryResult = $db->query($categoryQuery);
$categories = [];

while ($categoryResult && $row = $categoryResult->fetch_assoc()) {
    $categories[] = $row['category'];
}

// Include header
$currentPage = "events";
require_once __DIR__ . '/../includes/check_mentor_header.php';

?>

<section class="page-hero">
    <div class="bg-shapes">
        <div class="bg-shape shape-1"></div>
        <div class="bg-shape shape-2"></div>
        <div class="bg-shape shape-3"></div>
    </div>

    <div class="page-hero-container">
        <h1 class="page-title">Upcoming <span>Events</span></h1>
        <p class="page-description">Join our vibrant community for exciting opportunities to learn, connect, and grow with industry professionals. Browse our calendar of upcoming events designed to inspire innovation and foster meaningful connections.</p>
    </div>

    <svg class="hero-wave" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 1440 100" fill="#ffffff">
        <path d="M0,64L80,69.3C160,75,320,85,480,80C640,75,800,53,960,48C1120,43,1280,53,1360,58.7L1440,64L1440,100L1360,100C1280,100,1120,100,960,100C800,100,640,100,480,100C320,100,160,100,80,100L0,100Z"></path>
    </svg>
</section>

<section class="events-section">
    <div class="section-container">
        <div class="section-heading">
            <h2 class="section-title">Browse Events</h2>
        </div>

        <div class="filter-tabs">
            <button class="filter-tab <?php echo $category === 'all' ? 'active' : ''; ?>" data-filter="all">All Events</button>
            <?php if (!empty($categories)): ?>
                <?php foreach ($categories as $cat): ?>
                    <button class="filter-tab <?php echo $category === strtolower($cat) ? 'active' : ''; ?>" data-filter="<?php echo strtolower($cat); ?>"><?php echo ucfirst($cat); ?></button>
                <?php endforeach; ?>
            <?php else: ?>
                <button class="filter-tab <?php echo $category === 'tech' ? 'active' : ''; ?>" data-filter="tech">Technology</button>
                <button class="filter-tab <?php echo $category === 'workshop' ? 'active' : ''; ?>" data-filter="workshop">Workshops</button>
                <button class="filter-tab <?php echo $category === 'conference' ? 'active' : ''; ?>" data-filter="conference">Conferences</button>
                <button class="filter-tab <?php echo $category === 'networking' ? 'active' : ''; ?>" data-filter="networking">Networking</button>
            <?php endif; ?>
        </div>

        <div class="events-grid">
            <?php if (empty($events)): ?>
                <!-- Tech Event Card -->
                <div class="event-card" data-category="tech">
                    <div class="card-header">
                        <div class="card-header-content">
                            <div class="header-top">
                                <div class="event-date-badge">
                                    <span class="date-month">May</span>
                                    <span class="date-day">15</span>
                                </div>
                                <div class="event-category-badge">Tech</div>
                            </div>
                            <h3 class="event-title">Tech Innovation Summit</h3>
                        </div>
                    </div>
                    <div class="card-body">
                        <div class="event-details">
                            <div class="event-detail">
                                <div class="detail-icon">📍</div>
                                <div class="detail-text">RTC Main Hall</div>
                            </div>
                            <div class="event-detail">
                                <div class="detail-icon">🕒</div>
                                <div class="detail-text">09:00 AM - 05:00 PM</div>
                            </div>
                        </div>
                        <div class="event-description">
                            Join industry leaders for inspiring talks on emerging technologies and innovations that are shaping our future.
                        </div>
                    </div>
                    <div class="card-footer">
                        <div class="event-price">$100</div>
                        <a href="event_details.php?id=1" class="details-btn">
                            Details
                            <span class="btn-icon">→</span>
                        </a>
                    </div>
                </div>

                <!-- Workshop Event Card -->
                <div class="event-card" data-category="workshop">
                    <div class="card-header">
                        <div class="card-header-content">
                            <div class="header-top">
                                <div class="event-date-badge">
                                    <span class="date-month">May</span>
                                    <span class="date-day">22</span>
                                </div>
                                <div class="event-category-badge">Workshop</div>
                            </div>
                            <h3 class="event-title">UI/UX Design Workshop</h3>
                        </div>
                    </div>
                    <div class="card-body">
                        <div class="event-details">
                            <div class="event-detail">
                                <div class="detail-icon">📍</div>
                                <div class="detail-text">Creative Lab</div>
                            </div>
                            <div class="event-detail">
                                <div class="detail-icon">🕒</div>
                                <div class="detail-text">10:00 AM - 03:00 PM</div>
                            </div>
                        </div>
                        <div class="event-description">
                            A hands-on workshop to master user experience design principles with expert guidance and practical exercises.
                        </div>
                    </div>
                    <div class="card-footer">
                        <div class="event-price">$90</div>
                        <a href="event_details.php?id=2" class="details-btn">
                            Details
                            <span class="btn-icon">→</span>
                        </a>
                    </div>
                </div>

                <!-- Conference Event Card -->
                <div class="event-card" data-category="conference">
                    <div class="card-header">
                        <div class="card-header-content">
                            <div class="header-top">
                                <div class="event-date-badge">
                                    <span class="date-month">Jun</span>
                                    <span class="date-day">05</span>
                                </div>
                                <div class="event-category-badge">Conference</div>
                            </div>
                            <h3 class="event-title">Annual RTC Conference</h3>
                        </div>
                    </div>
                    <div class="card-body">
                        <div class="event-details">
                            <div class="event-detail">
                                <div class="detail-icon">📍</div>
                                <div class="detail-text">RTC Conference Center</div>
                            </div>
                            <div class="event-detail">
                                <div class="detail-icon">🕒</div>
                                <div class="detail-text">12:00 PM - 4:00 PM</div>
                            </div>
                        </div>
                        <div class="event-description">
                            RTC (Rewriting The Code) Annual Conference, to gain insightful knowledge on RTC
                        </div>
                    </div>
                    <div class="card-footer">
                        <div class="event-price">$60</div>
                        <a href="event_details.php?id=3" class="details-btn">
                            Details
                            <span class="btn-icon">→</span>
                        </a>
                    </div>
                </div>
            <?php else: ?>
                <?php foreach ($events as $event): ?>
                    <div class="event-card" data-category="<?php echo strtolower($event['category']); ?>">
                        <div class="card-header">
                            <div class="card-header-content">
                                <div class="header-top">
                                    <div class="event-date-badge">
                                        <span class="date-month"><?php echo date('M', strtotime($event['event_date'])); ?></span>
                                        <span class="date-day"><?php echo date('d', strtotime($event['event_date'])); ?></span>
                                    </div>
                                    <div class="event-category-badge"><?php echo $event['category']; ?></div>
                                </div>
                                <h3 class="event-title"><?php echo $event['title']; ?></h3>
                            </div>
                        </div>
                        <div class="card-body">
                            <div class="event-details">
                                <div class="event-detail">
                                    <div class="detail-icon">📍</div>
                                    <div class="detail-text"><?php echo $event['location']; ?></div>
                                </div>
                                <div class="event-detail">
                                    <div class="detail-icon">🕒</div>
                                    <div class="detail-text"><?php echo date('h:i A', strtotime($event['event_date'])); ?></div>
                                </div>
                            </div>
                            <div class="event-description">
                                <?php echo substr($event['event_description'], 0, 100) . (strlen($event['event_description']) > 100 ? '...' : ''); ?>
                            </div>
                        </div>
                        <div class="card-footer">
                            <?php if (isset($event['price'])): ?>
                                <div class="event-price">$<?php echo $event['price']; ?></div>
                            <?php else: ?>
                                <div class="event-price">Free</div>
                            <?php endif; ?>
                            <a href="event_details.php?id=<?php echo $event['event_id']; ?>" class="details-btn">
                                Details
                                <span class="btn-icon">→</span>
                            </a>
                        </div>
                    </div>
                <?php endforeach; ?>
            <?php endif; ?>
        </div>
    </div>
</section>

<!-- Event Modal -->
<div class="event-modal" id="eventModal">
    <div class="modal-overlay"></div>
    <div class="modal-content">
        <div class="modal-close">&times;</div>
        <div class="modal-header">
            <div class="modal-category" id="modalCategory">Tech</div>
            <h2 class="modal-title" id="modalTitle">Event Title</h2>
            <p class="modal-date" id="modalDate">May 15, 2025</p>
        </div>
        <div class="modal-body">
            <div class="modal-info">
                <div class="info-item">
                    <div class="info-icon">📍</div>
                    <div class="info-content">
                        <span class="info-label">Location</span>
                        <span class="info-value" id="modalLocation">Location</span>
                    </div>
                </div>
                <div class="info-item">
                    <div class="info-icon">🕒</div>
                    <div class="info-content">
                        <span class="info-label">Time</span>
                        <span class="info-value" id="modalTime">Time</span>
                    </div>
                </div>
                <div class="info-item">
                    <div class="info-icon">💰</div>
                    <div class="info-content">
                        <span class="info-label">Price</span>
                        <span class="info-value" id="modalPrice">Price</span>
                    </div>
                </div>
            </div>

            <div class="modal-section">
                <h3 class="modal-section-title">About This Event</h3>
                <p id="modalDescription">Event description</p>

                <div class="register-action">
                    <a href="event_registration.php?id=<?php echo $event['event_id']; ?>" class="modal-register-btn" id="modalRegisterBtn">Register Now</a>
                </div>
            </div>
        </div>
    </div>
</div>

<?php include_once __DIR__ . '/../includes/footer.php'; ?>

<<!-- DIRECT NAVIGATION FIX -->
    <script>
        document.addEventListener('DOMContentLoaded', function() {
            // Find all details buttons
            document.querySelectorAll('.details-btn').forEach(function(button) {
                // Remove all existing click events and replace with direct navigation
                const newButton = button.cloneNode(true);
                button.parentNode.replaceChild(newButton, button);

                // Force direct navigation on click
                newButton.onclick = function() {
                    window.location.href = this.getAttribute('href');
                    return false;
                };
            });
        });
    </script>