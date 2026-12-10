<?php
require_once "config.php"; 

$message = "";

// Check if form is submitted
if (isset($_POST['save_btn'])) {
    $name = trim($_POST['name']);
    $course = trim($_POST['course']);

    if (!empty($name) && !empty($course)) {
        try {
            // Prepared Statement to insert data safely (Prevents SQL Injection)
            $sql = "INSERT INTO students (name, course) VALUES (?, ?)";
            $stmt = $pdo->prepare($sql);
            $stmt->execute([$name, $course]);
            
            $message = "<p style='color:#10b981;'>Profile saved successfully!</p>";
        } catch (PDOException $e) {
            $message = "<p style='color:#ef4444;'>Error saving profile: " . $e->getMessage() . "</p>";
        }
    } else {
        $message = "<p style='color:#f59e0b;'>Please fill in all fields.</p>";
    }
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Student Profiles</title>
    <style>
        body { font-family: sans-serif; background: #12101c; color: white; padding: 40px; }
        .card { background: #1e1b2f; padding: 20px; border-radius: 8px; margin-bottom: 20px; }
        table { width: 100%; border-collapse: collapse; margin-top: 15px; }
        th, td { text-align: left; padding: 12px; border-bottom: 1px solid #2d2844; }
        th { color: #a09eb0; font-size: 0.8rem; text-transform: uppercase; }
        a { color: #8b5cf6; text-decoration: none; }
    </style>
</head>
<body>

    <div class="card">
        <h2>Student Profiles</h2>
        <?= $message ?>
        <a href="save_profile.php">+ Add New Profile</a>

        <table>
            <thead>
                <tr>
                    <th>ID</th>
                    <th>Name</th>
                    <th>Course</th>
                </tr>
            </thead>
            <tbody>
                <?php
                try {
                    // Fetch all students using PDO
                    $stmt = $pdo->query("SELECT * FROM students");
                    
                    if ($stmt->rowCount() > 0) {
                        while ($row = $stmt->fetch(PDO::FETCH_ASSOC)) {
                            echo "<tr>";
                            echo "<td>" . htmlspecialchars($row['id']) . "</td>";
                            echo "<td>" . htmlspecialchars($row['name']) . "</td>";
                            echo "<td>" . htmlspecialchars($row['course']) . "</td>";
                            echo "</tr>";
                        }
                    } else {
                        echo "<tr><td colspan='3'>No profiles found.</td></tr>";
                    }
                } catch (PDOException $e) {
                    echo "<tr><td colspan='3' style='color:red;'>Failed to load data: " . $e->getMessage() . "</td></tr>";
                }
                ?>
            </tbody>
        </table>
    </div>

</body>
</html>