<?php
session_start();
require_once __DIR__ . '/../classes/database.php';

if (!isset($_SESSION['panelist_id'])) {
    header("Location: ../app/login.php");
    exit;
}

$db = new Database();
$conn = $db->connect();
$panelist_id = $_SESSION['panelist_id'];


$stmt = $conn->prepare("SELECT * FROM panelist WHERE panelist_id = ?");
$stmt->execute([$panelist_id]);
$panelist = $stmt->fetch(PDO::FETCH_ASSOC);

$stmt2 = $conn->prepare("SELECT * FROM availability WHERE panelist_id = ?");
$stmt2->execute([$panelist_id]);
$availability = $stmt2->fetchAll(PDO::FETCH_ASSOC);


$stmt3 = $conn->prepare("
    SELECT 
        t.group_id,
        t.title,
        t.leader_name,
        t.course,
        t.status AS thesis_status,
        s.date AS schedule_date,
        s.time AS schedule_time,
        s.venue AS venue,
        s.status AS schedule_status
    FROM assignment a
    INNER JOIN thesis t ON a.group_id = t.group_id
    LEFT JOIN schedule s ON a.schedule_id = s.schedule_id
    WHERE a.panelist_id = ?
");
$stmt3->execute([$panelist_id]);
$thesisGroups = $stmt3->fetchAll(PDO::FETCH_ASSOC);
?>
<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<title>Panelist Dashboard</title>
<script src="https://cdn.tailwindcss.com"></script>
<script src="https://unpkg.com/lucide@latest"></script>
</head>
<body class="bg-gray-100 min-h-screen">
<nav class="bg-blue-600 text-white p-4 flex justify-between items-center shadow-md">
  <div class="flex items-center gap-2">
    <i data-lucide="layout-dashboard" class="w-6 h-6"></i>
    <h1 class="font-semibold text-lg">Panelist Dashboard</h1>
  </div>
  <div class="flex items-center gap-3">
    <span><?= htmlspecialchars($panelist['first_name'] . ' ' . $panelist['last_name']) ?></span>
    <a href="../app/logout.php" class="bg-red-500 px-3 py-1 rounded-lg hover:bg-red-600 flex items-center gap-1">
      <i data-lucide="log-out" class="w-4 h-4"></i> Logout
    </a>
  </div>
</nav>

<div class="p-8 space-y-8">

  <!-- Profile -->
  <div class="bg-white p-6 rounded-2xl shadow-lg flex items-center gap-6">
    <div class="bg-blue-100 p-4 rounded-full">
      <i data-lucide="user-circle" class="w-10 h-10 text-blue-600"></i>
    </div>
    <div>
      <h2 class="text-2xl font-semibold text-gray-800"><?= htmlspecialchars($panelist['first_name'] . ' ' . $panelist['last_name']) ?></h2>
      <p class="text-gray-600"><?= htmlspecialchars($panelist['designation'] ?? 'Panelist') ?></p>
      <p class="text-sm text-gray-500"><?= htmlspecialchars($panelist['email']) ?></p>
    </div>
  </div>

  <!-- Availability -->
  <div class="bg-white p-6 rounded-2xl shadow-lg">
    <h3 class="text-xl font-semibold mb-4 flex items-center gap-2 text-green-600">
      <i data-lucide="calendar" class="w-5 h-5"></i> My Availability
    </h3>
    <?php if ($availability): ?>
    <table class="w-full border border-gray-200 text-sm text-left">
      <thead class="bg-green-50">
        <tr>
          <th class="p-3 border-b">Day</th>
          <th class="p-3 border-b">Start</th>
          <th class="p-3 border-b">End</th>
        </tr>
      </thead>
      <tbody>
        <?php foreach ($availability as $a): ?>
        <tr class="hover:bg-gray-50">
          <td class="p-3 border-b"><?= htmlspecialchars($a['day']) ?></td>
          <td class="p-3 border-b"><?= htmlspecialchars($a['start_time']) ?></td>
          <td class="p-3 border-b"><?= htmlspecialchars($a['end_time']) ?></td>
        </tr>
        <?php endforeach; ?>
      </tbody>
    </table>
    <?php else: ?>
    <p class="text-gray-500">No availability records found.</p>
    <?php endif; ?>
    <div class="mt-5 flex gap-4">
      <a href="view_availability.php" class="bg-green-500 text-white px-4 py-2 rounded-lg hover:bg-blue-600 flex items-center gap-2">
        <i data-lucide="edit" class="w-4 h-4"></i> Update
      </a>
      <a href="update_availability.php" class="bg-blue-500 text-white px-4 py-2 rounded-lg hover:bg-green-600 flex items-center gap-2">
        <i data-lucide="eye" class="w-4 h-4"></i> View
      </a>
    </div>
  </div>

  <!-- Thesis and Schedule -->
  <div class="bg-white p-6 rounded-2xl shadow-lg">
    <h3 class="text-xl font-semibold mb-4 flex items-center gap-2 text-blue-600">
      <i data-lucide="book-open" class="w-5 h-5"></i> Assigned Thesis Groups
    </h3>
    <?php if ($thesisGroups): ?>
    <table class="w-full border border-gray-200 text-sm text-left">
      <thead class="bg-blue-50">
        <tr>
          <th class="p-3 border-b">Group ID</th>
          <th class="p-3 border-b">Title</th>
          <th class="p-3 border-b">Leader</th>
          <th class="p-3 border-b">Course</th>
          <th class="p-3 border-b">Status</th>
          <th class="p-3 border-b">Date</th>
          <th class="p-3 border-b">Time</th>
          <th class="p-3 border-b">Venue</th>
          <th class="p-3 border-b">Schedule Status</th>
        </tr>
      </thead>
      <tbody>
        <?php foreach ($thesisGroups as $t): ?>
        <tr class="hover:bg-gray-50">
          <td class="p-3 border-b"><?= htmlspecialchars($t['group_id']) ?></td>
          <td class="p-3 border-b"><?= htmlspecialchars($t['title']) ?></td>
          <td class="p-3 border-b"><?= htmlspecialchars($t['leader_name']) ?></td>
          <td class="p-3 border-b"><?= htmlspecialchars($t['course']) ?></td>
          <td class="p-3 border-b"><?= htmlspecialchars($t['thesis_status']) ?></td>
          <td class="p-3 border-b"><?= htmlspecialchars($t['schedule_date'] ?? 'TBA') ?></td>
          <td class="p-3 border-b"><?= htmlspecialchars($t['schedule_time'] ?? 'TBA') ?></td>
          <td class="p-3 border-b"><?= htmlspecialchars($t['venue'] ?? 'TBA') ?></td>
          <td class="p-3 border-b"><?= htmlspecialchars($t['schedule_status'] ?? 'Pending') ?></td>
        </tr>
        <?php endforeach; ?>
      </tbody>
    </table>
    <?php else: ?>
    <p class="text-gray-500">No assigned thesis groups yet.</p>
    <?php endif; ?>
  </div>

</div>
<script>lucide.createIcons();</script>
</body>
</html>
