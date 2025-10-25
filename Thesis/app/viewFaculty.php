<?php
session_start();
require_once __DIR__ . '/../classes/faculty.php';

if (!isset($_SESSION['role']) || $_SESSION['role'] !== 'Admin') {
    header("Location: login.php");
    exit;
}

$faculty = new Faculty();

// Use current system date/time as filter
$filterDate = time(); // Current system timestamp

$facultyList = $faculty->viewFaculty($filterDate);
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>View Faculty</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <script src="https://unpkg.com/lucide@latest"></script>
</head>
<body class="bg-gray-100 flex min-h-screen">

<!-- Sidebar -->
<aside class="bg-blue-800 text-white w-64 p-6 space-y-6">
    <h2 class="text-2xl font-bold mb-8 flex items-center gap-2">
        <i data-lucide="shield"></i> Admin Panel
    </h2>
    <nav class="flex flex-col space-y-3">
        <a href="adminDashboard.php" class="flex items-center gap-2 hover:bg-blue-700 p-2 rounded">
            <i data-lucide="layout-dashboard"></i> Dashboard
        </a>
        <a href="addFaculty.php" class="flex items-center gap-2 hover:bg-blue-700 p-2 rounded">
            <i data-lucide="user-plus"></i> Add Faculty
        </a>
        <a href="viewFaculty.php" class="flex items-center gap-2 bg-blue-700 p-2 rounded">
            <i data-lucide="users"></i> View Faculty
        </a>
        <a href="logout.php" class="flex items-center gap-2 hover:bg-blue-700 p-2 rounded">
            <i data-lucide="log-out"></i> Logout
        </a>
    </nav>
</aside>

<!-- Main content -->
<main class="flex-1 p-10">
    <div class="flex justify-between items-center mb-6">
        <h1 class="text-3xl font-bold text-gray-800 flex items-center gap-2">
            <i data-lucide="users"></i> Faculty List
        </h1>
        <a href="addFaculty.php" class="bg-blue-600 text-white px-4 py-2 rounded-lg hover:bg-blue-700 flex items-center gap-1">
            <i data-lucide="user-plus"></i> Add Faculty
        </a>
    </div>

    <!-- Date Filter -->
    <div class="bg-white shadow-md rounded-xl p-4 mb-6">
        <div class="flex items-center gap-2 text-gray-700">
            <i data-lucide="calendar"></i>
            <p class="font-semibold">System Date Filter:</p>
            <span class="text-blue-600"><?= date('F j, Y \a\t g:i A') ?></span>
        </div>
        <p class="mt-2 text-sm text-gray-600">
            <i data-lucide="info" class="inline w-4 h-4"></i>
            Showing faculty added on or before the current system date/time
        </p>
    </div>

    <div class="bg-white shadow-md rounded-xl p-6 overflow-x-auto">
        <table class="min-w-full border border-gray-200">
            <thead class="bg-blue-600 text-white">
                <tr>
                    <th class="px-6 py-3 text-left">#</th>
                    <th class="px-6 py-3 text-left">First Name</th>
                    <th class="px-6 py-3 text-left">Last Name</th>
                    <th class="px-6 py-3 text-left">Email</th>
                    <th class="px-6 py-3 text-left">Department</th>
                    <th class="px-6 py-3 text-left">Expertise</th>
                    <th class="px-6 py-3 text-left">Date Added</th>
                    <th class="px-6 py-3 text-center">Actions</th>
                </tr>
            </thead>
            <tbody>
                <?php if (!empty($facultyList)): ?>
                    <?php foreach ($facultyList as $index => $row): ?>
                        <?php $pid = htmlspecialchars($row['panelist_id']); ?>
                        <tr class="border-b hover:bg-gray-50">
                            <td class="px-6 py-3"><?= $index + 1 ?></td>
                            <td class="px-6 py-3"><?= htmlspecialchars($row['first_name']) ?></td>
                            <td class="px-6 py-3"><?= htmlspecialchars($row['last_name']) ?></td>
                            <td class="px-6 py-3"><?= htmlspecialchars($row['email']) ?></td>
                            <td class="px-6 py-3"><?= htmlspecialchars($row['department']) ?></td>
                            <td class="px-6 py-3"><?= htmlspecialchars($row['expertise']) ?></td>
                            <td class="px-6 py-3">
                                <?php 
                                // Display timestamp in readable format
                                if (!empty($row['Date'])) {
                                    // Date is already a timestamp string from database
                                    $timestamp = strtotime($row['Date']);
                                    echo date('F j, Y \a\t g:i A', $timestamp);
                                } else {
                                    echo 'N/A';
                                }
                                ?>
                            </td>
                            <td class="px-6 py-3 text-center">
                                <div class="inline-flex items-center gap-3">
                                    <a href="editFaculty.php?id=<?= $pid ?>" class="text-blue-600 hover:text-blue-800 flex items-center gap-1">
                                        <i data-lucide="edit"></i>
                                        <span class="hidden sm:inline">Edit</span>
                                    </a>
                                    <a href="deleteFaculty.php?id=<?= $pid ?>" class="text-red-600 hover:text-red-800 flex items-center gap-1" onclick="return confirm('Are you sure you want to delete this faculty?');">
                                        <i data-lucide="trash-2"></i>
                                        <span class="hidden sm:inline">Delete</span>
                                    </a>
                                </div>
                            </td>
                        </tr>
                    <?php endforeach; ?>
                <?php else: ?>
                    <tr><td colspan="8" class="text-center py-4 text-gray-500">No faculty records found for the selected date.</td></tr>
                <?php endif; ?>
            </tbody>
        </table>
    </div>
</main>

<script>lucide.createIcons();</script>
</body>
</html>