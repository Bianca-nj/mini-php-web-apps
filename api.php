<?php
$servername = "localhost";
$username = "root"; // Default XAMPP user
$password = "";     // Default is empty
$dbname = "calculator"; // Database that holds both history & tasks tables

$conn = new mysqli($servername, $username, $password, $dbname);
if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

header("Content-Type: application/json");

// Identify which feature (calculator or todo) the request belongs to
$type = $_GET['type'] ?? $_POST['type'] ?? '';

/* -------------------- CALCULATOR SECTION -------------------- */
if ($type === 'calc') {
    if ($_SERVER["REQUEST_METHOD"] == "POST" && isset($_POST["expression"]) && isset($_POST["result"])) {
        // Save new calculation
        $expression = $conn->real_escape_string($_POST['expression']);
        $result = $conn->real_escape_string($_POST['result']);

        $sql = "INSERT INTO history (expression, result) VALUES ('$expression', '$result')";
        $conn->query($sql);

        echo json_encode(["status" => "saved"]);
        exit;
    }

    // Fetch last 10 calculations
    $result = $conn->query("SELECT * FROM history ORDER BY created_at DESC LIMIT 10");
    $history = [];
    while ($row = $result->fetch_assoc()) {
        $history[] = $row;
    }

    echo json_encode($history);
    exit;
}

/* -------------------- TO-DO LIST SECTION -------------------- */

// Add new task

if ($_SERVER["REQUEST_METHOD"] == "POST" && isset($_POST['task']) && isset($_POST['task_date'])) {
    $task = $_POST['task'];
    $task_date = $_POST['task_date'];

    $sql = "INSERT INTO tasks (task, task_date) VALUES (?, ?)";
    $stmt = $conn->prepare($sql);
    $stmt->bind_param("ss", $task, $task_date);

    if ($stmt->execute()) {
        echo json_encode(["status" => "Task added successfully!"]);
    } else {
        echo json_encode(["error" => $stmt->error]);
    }
    $stmt->close();
    $conn->close();
    exit;
}

// Mark as done/undone
if (isset($_GET['id']) && isset($_GET['done'])) {
    $id = $_GET['id'];
    $done = $_GET['done'];

    $sql = "UPDATE tasks SET done=? WHERE id=?";
    $stmt = $conn->prepare($sql);
    $stmt->bind_param("ii", $done, $id);

    if ($stmt->execute()) {
        echo json_encode(["status" => "Updated successfully!"]);
    } else {
        echo json_encode(["error" => $stmt->error]);
    }

    $stmt->close();
    $conn->close();
    exit;
}

// Delete task
if (isset($_GET['id']) && !isset($_GET['done'])) {
    $id = $_GET['id'];

    $sql = "DELETE FROM tasks WHERE id=?";
    $stmt = $conn->prepare($sql);
    $stmt->bind_param("i", $id);

    if ($stmt->execute()) {
        echo json_encode(["status" => "Deleted successfully!"]);
    } else {
        echo json_encode(["error" => $stmt->error]);
    }

    $stmt->close();
    $conn->close();
    exit;
}

// Fetch all tasks (default)
$sql = "SELECT * FROM tasks ORDER BY task_date ASC, id DESC";
$result = $conn->query($sql);
$tasks = [];
while ($row = $result->fetch_assoc()) {
    $tasks[] = $row;
}

echo json_encode($tasks);
$conn->close();

?>
