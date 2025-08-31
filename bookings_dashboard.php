<?php
$host = "sql101.byethost14.com";
$dbname = "b14_38991357_hideout_booking";
$username = "b14_38991357";
$password = "sobb1243V!";

try {
    $pdo = new PDO("mysql:host=$host;dbname=$dbname;charset=utf8mb4", $username, $password);
    $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);

    $stmt = $pdo->query("SELECT id, order_number, name, email, checkin, checkout, created_at 
                         FROM bookings 
                         ORDER BY created_at DESC");
    $bookings = $stmt->fetchAll(PDO::FETCH_ASSOC);

} catch (PDOException $e) {
    die("Database connection failed: " . $e->getMessage());
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <title>Bookings Dashboard</title>
  <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;500;700&display=swap" rel="stylesheet">
  <style>
    body {
      font-family: 'Poppins', sans-serif;
      background: #fdfdfd;
      color: #333;
      margin: 0;
      padding: 0;
    }

    /* 🔥 Header bar */
    .header {
      display: flex;
      align-items: center;
      justify-content: space-between;
      background: #ff6f61;
      padding: 1rem 2rem;
      color: #fff;
      box-shadow: 0 4px 10px rgba(0,0,0,0.1);
    }

    .header .logo {
      display: flex;
      align-items: center;
      gap: 1rem;
      font-size: 1.5rem;
      font-weight: 700;
      letter-spacing: 1px;
    }

    .header .logo img {
      height: 40px;
      width: auto;
      border-radius: 6px;
      box-shadow: 0 2px 6px rgba(0,0,0,0.2);
    }

    .header .nav {
      display: flex;
      gap: 1rem;
    }

    .header .nav a {
      color: #fff;
      text-decoration: none;
      font-weight: 500;
      padding: .4rem .8rem;
      border-radius: 6px;
      transition: background 0.3s;
    }

    .header .nav a:hover {
      background: rgba(255,255,255,0.2);
    }

    h1 {
      color: #ff6f61;
      text-align: center;
      margin: 2rem auto 1rem auto;
      font-size: 2.2rem;
    }

    .countdown-container {
      max-width: 600px;
      margin: 1rem auto 2rem auto;
      text-align: center;
    }

    .progress-wrapper {
      width: 100%;
      background: #eee;
      border-radius: 10px;
      overflow: hidden;
      margin-bottom: .5rem;
      box-shadow: inset 0 2px 5px rgba(0,0,0,0.1);
    }

    .progress-bar {
      height: 20px;
      background: #ff6f61;
      border-radius: 10px;
      transition: width 1s linear, background 0.5s;
    }

    table {
      width: 95%;
      margin: auto;
      border-collapse: collapse;
      background: #fff;
      border-radius: 12px;
      overflow: hidden;
      box-shadow: 0 8px 20px rgba(0,0,0,.08);
    }

    th, td {
      padding: 1rem;
      text-align: left;
      vertical-align: top;
    }

    th {
      background: #ff6f61;
      color: #fff;
      font-weight: 600;
    }

    tr:nth-child(even) { background: #f9f9f9; }
    tr:hover { background: #ffe8e5; }

    .controls {
      display: flex;
      justify-content: center;
      flex-wrap: wrap;
      gap: 1rem;
      margin: 2rem auto;
    }

    .btn {
      background: #ff6f61;
      color: #fff;
      padding: .75rem 1.5rem;
      border-radius: 8px;
      text-decoration: none;
      font-weight: bold;
      transition: background .3s, transform .2s;
      cursor: pointer;
      border: none;
      box-shadow: 0 4px 10px rgba(0,0,0,0.1);
    }

    .btn:hover {
      background: #e65c50;
      transform: translateY(-2px);
    }

    select {
      padding: .6rem 1rem;
      border-radius: 8px;
      border: 1px solid #ddd;
      background: #fff;
      color: #333;
      font-weight: 500;
      cursor: pointer;
      box-shadow: 0 2px 6px rgba(0,0,0,0.05);
    }

    select:focus { outline: none; border-color: #ff6f61; }
  </style>
</head>
<body>

  <!-- 🔥 Glamorous Header -->
  <div class="header">
    <div class="logo">
      <img src="your-logo.png" alt="Logo">
      Hideout Retreats
    </div>
    <div class="nav">
      <a href="index.php">Home</a>
      <a href="bookings_dashboard.php">Dashboard</a>
      <a href="#">Settings</a>
    </div>
  </div>

  <h1>Bookings Dashboard</h1>

  <div class="countdown-container">
    <div class="progress-wrapper">
      <div id="progressBar" class="progress-bar"></div>
    </div>
    <p id="countdownText">Refreshing in 7200s</p>
  </div>

  <table>
    <thead>
      <tr>
        <th>ID</th>
        <th>Order Number</th>
        <th>Name</th>
        <th>Email</th>
        <th>Check-in</th>
        <th>Check-out</th>
        <th>Created At</th>
      </tr>
    </thead>
    <tbody>
      <?php if (count($bookings) > 0): ?>
        <?php foreach ($bookings as $row): ?>
          <tr>
            <td><?= htmlspecialchars($row['id']) ?></td>
            <td><?= htmlspecialchars($row['order_number']) ?></td>
            <td><?= htmlspecialchars($row['name']) ?></td>
            <td><?= htmlspecialchars($row['email']) ?></td>
            <td><?= htmlspecialchars($row['checkin']) ?></td>
            <td><?= htmlspecialchars($row['checkout']) ?></td>
            <td><?= htmlspecialchars($row['created_at']) ?></td>
          </tr>
        <?php endforeach; ?>
      <?php else: ?>
        <tr><td colspan="7" style="text-align:center;">No bookings yet</td></tr>
      <?php endif; ?>
    </tbody>
  </table>

  <div class="controls">
    <a href="index.php" class="btn">← Back to Home</a>
    <button class="btn" onclick="exportTableToCSV('bookings.csv')">Export CSV</button>
    <button class="btn" onclick="location.reload()">🔄 Manual Refresh</button>
    <select id="refreshInterval" onchange="changeInterval()">
      <option value="300">⏱ 5 min</option>
      <option value="1800">⏱ 30 min</option>
      <option value="3600">⏱ 1 hour</option>
      <option value="7200" selected>⏱ 2 hours</option>
    </select>
  </div>

  <script>
    let totalTime = 7200;
    let timeLeft = totalTime;
    let progressBar = document.getElementById("progressBar");
    let countdownText = document.getElementById("countdownText");
    let timer;

    function updateCountdown() {
      timeLeft--;
      let percent = (timeLeft / totalTime) * 100;
      progressBar.style.width = percent + "%";
      progressBar.style.background = timeLeft <= 60 ? "#ef4444" : "#ff6f61";
      countdownText.textContent = "Refreshing in " + timeLeft + "s";
      if (timeLeft <= 0) { location.reload(); }
    }

    function startTimer() {
      clearInterval(timer);
      timeLeft = totalTime;
      updateCountdown();
      timer = setInterval(updateCountdown, 1000);
    }

    function changeInterval() {
      let newInterval = document.getElementById("refreshInterval").value;
      totalTime = parseInt(newInterval);
      startTimer();
    }

    startTimer();

    function downloadCSV(csv, filename) {
      let csvFile = new Blob([csv], { type: "text/csv" });
      let downloadLink = document.createElement("a");
      downloadLink.download = filename;
      downloadLink.href = window.URL.createObjectURL(csvFile);
      downloadLink.style.display = "none";
      document.body.appendChild(downloadLink);
      downloadLink.click();
    }

    function exportTableToCSV(filename) {
      let csv = [];
      let rows = document.querySelectorAll("table tr");
      for (let i
