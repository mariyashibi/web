<?php
// submit.php
// Configure DB connection — change these to your own values
$db_host = 'localhost';
$db_user = 'root';
$db_pass = '';        // set your MySQL password
$db_name = 'quizdb';

// Connect
$mysqli = new mysqli($db_host, $db_user, $db_pass, $db_name);
if ($mysqli->connect_errno) {
    http_response_code(500);
    echo "Database connection failed: " . htmlspecialchars($mysqli->connect_error);
    exit;
}

// Ensure request method is POST
if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    header('Location: quiz.html');
    exit;
}

// Helper to safely fetch a single-char answer and normalize
function get_post_answer($key) {
    if (!isset($_POST[$key])) return null;
    $v = trim($_POST[$key]);
    // allow only single lowercase letter answers (a,b,c)
    if (preg_match('/^[abc]$/', $v)) return $v;
    return null;
}

$q1 = get_post_answer('q1');
$q2 = get_post_answer('q2');
$q3 = get_post_answer('q3');

if ($q1 === null || $q2 === null || $q3 === null) {
    echo "Invalid submission. Please go back and choose options for all questions.";
    exit;
}

// Define correct answers server-side (do not trust client)
$correct = [
    'q1' => 'a', // Hyper Text Markup Language
    'q2' => 'b', // CSS
    'q3' => 'b'  // <script>
];

// Calculate score
$score = 0;
if ($q1 === $correct['q1']) $score++;
if ($q2 === $correct['q2']) $score++;
if ($q3 === $correct['q3']) $score++;

// Insert into DB using prepared statement
$stmt = $mysqli->prepare("INSERT INTO results (q1,q2,q3,score) VALUES (?, ?, ?, ?)");
if (!$stmt) {
    echo "Prepare failed: " . htmlspecialchars($mysqli->error);
    exit;
}
$stmt->bind_param('sssi', $q1, $q2, $q3, $score);
$ok = $stmt->execute();
if (!$ok) {
    echo "Database insert failed: " . htmlspecialchars($stmt->error);
    $stmt->close();
    exit;
}
$stmt->close();

// Show the result to the user
?>
<!DOCTYPE html>
<html>
<head>
    <meta charset="utf-8">
    <title>Quiz Result</title>
</head>
<body>
    <h2>Your Result</h2>
    <p>Your total score: <strong><?php echo intval($score); ?>/3</strong></p>

    <h3>Answers you submitted</h3>
    <ul>
        <li>Q1: <?php echo htmlspecialchars($q1); ?></li>
        <li>Q2: <?php echo htmlspecialchars($q2); ?></li>
        <li>Q3: <?php echo htmlspecialchars($q3); ?></li>
    </ul>

    <p><a href="quiz.html">Take again</a></p>
</body>
</html>
<?php
$mysqli->close();
