<?php
// Sample data insertion script
require_once 'config.php';

// Only allow admin to run this
if (!isset($_SESSION['user_id']) || getUserRole() !== 'admin') {
    die("Access denied");
}

$message = '';

// Insert sample parents
$parents = [
    ['john_doe', 'John Doe', 'john@example.com', '123-456-7890'],
    ['jane_smith', 'Jane Smith', 'jane@example.com', '123-456-7891'],
    ['bob_johnson', 'Bob Johnson', 'bob@example.com', '123-456-7892']
];

foreach ($parents as $parent) {
    $stmt = $conn->prepare("INSERT IGNORE INTO users (username, password, email, role, full_name, phone) VALUES (?, ?, ?, 'parent', ?, ?)");
    $stmt->bind_param("sssss", $parent[0], hashPassword('password'), $parent[1], $parent[2], $parent[3]);
    $stmt->execute();
}

// Insert sample drivers
$drivers = [
    ['driver1', 'Mike Wilson', 'mike@example.com', '123-456-7893', 'Toyota Camry', 'ABC-123'],
    ['driver2', 'Sarah Davis', 'sarah@example.com', '123-456-7894', 'Honda Civic', 'XYZ-456']
];

foreach ($drivers as $driver) {
    $stmt = $conn->prepare("INSERT IGNORE INTO users (username, password, email, role, full_name, phone) VALUES (?, ?, ?, 'driver', ?, ?)");
    $stmt->bind_param("sssss", $driver[0], hashPassword('password'), $driver[1], $driver[2], $driver[3]);
    $stmt->execute();

    $user_id = $conn->insert_id;
    if ($user_id) {
        $stmt2 = $conn->prepare("INSERT IGNORE INTO drivers (user_id, license_number, vehicle_type, vehicle_plate) VALUES (?, ?, ?, ?)");
        $stmt2->bind_param("isss", $user_id, $driver[4], $driver[5], $driver[6]);
        $stmt2->execute();
    }
}

// Approve drivers
$conn->query("UPDATE drivers SET status = 'approved' WHERE status = 'pending'");

// Get user IDs
$john_id = $conn->query("SELECT id FROM users WHERE username = 'john_doe'")->fetch_assoc()['id'];
$jane_id = $conn->query("SELECT id FROM users WHERE username = 'jane_smith'")->fetch_assoc()['id'];
$mike_id = $conn->query("SELECT id FROM users WHERE username = 'driver1'")->fetch_assoc()['id'];
$sarah_id = $conn->query("SELECT id FROM users WHERE username = 'driver2'")->fetch_assoc()['id'];

// Insert sample students
$students = [
    [$john_id, $mike_id, 'Alice Doe', 'Grade 5', '123 Main St', 'Pickup: 7:00 AM, Dropoff: 4:00 PM'],
    [$john_id, $mike_id, 'Bob Doe', 'Grade 3', '123 Main St', 'Pickup: 7:15 AM, Dropoff: 4:15 PM'],
    [$jane_id, $sarah_id, 'Charlie Smith', 'Grade 4', '456 Oak Ave', 'Pickup: 7:30 AM, Dropoff: 4:30 PM']
];

foreach ($students as $student) {
    $stmt = $conn->prepare("INSERT IGNORE INTO students (parent_id, driver_id, name, grade, address, schedule) VALUES (?, ?, ?, ?, ?, ?)");
    $stmt->bind_param("iissss", $student[0], $student[1], $student[2], $student[3], $student[4], $student[5]);
    $stmt->execute();
}

// Insert sample trips
$trips = [
    [1, date('Y-m-d'), '07:00:00', '15.0750', '120.6500', '15.0800', '120.6600'],
    [2, date('Y-m-d'), '07:15:00', '15.0755', '120.6510', '15.0810', '120.6610'],
    [3, date('Y-m-d'), '07:30:00', '15.0760', '120.6520', '15.0820', '120.6620']
];

foreach ($trips as $trip) {
    $stmt = $conn->prepare("INSERT IGNORE INTO trips (student_id, trip_date, pickup_time, pickup_lat, pickup_lng, dropoff_lat, dropoff_lng) VALUES (?, ?, ?, ?, ?, ?, ?)");
    $stmt->bind_param("issssss", $trip[0], $trip[1], $trip[2], $trip[3], $trip[4], $trip[5], $trip[6]);
    $stmt->execute();
}

$message = "Sample data inserted successfully! You can now login with:<br>
- Admin: admin / password<br>
- Parents: john_doe, jane_smith / password<br>
- Drivers: driver1, driver2 / password";

redirect("admin/dashboard.php?message=" . urlencode($message));
?>