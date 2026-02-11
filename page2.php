<?php
$page = "Page 2";
$time = date("Y-m-d H:i:s");

setcookie("lastPage", $page, time() + 86400, "/");
setcookie("lastVisit", $time, time() + 86400, "/");
?>

<!DOCTYPE html>
<html>
<head>
    <title>User Activity Tracker</title>
    <link rel="stylesheet" href="styles.css">
</head>
<body>

<div class="card">
    <h2>🌐 Real-Time User Activity Tracker</h2>

    <p class="page-title">You are currently on <b>Page 2</b></p>

    <a href="page1.php" class="btn">← Go to Page 1</a>

    <div class="activity-box">
        <h3>📊 Your Activity</h3>
        <p id="activity"></p>
    </div>

    <div class="clock">
        🕒 Current Time: <span id="liveClock"></span>
    </div>
</div>

<script src="scripts.js"></script>
</body>
</html>
