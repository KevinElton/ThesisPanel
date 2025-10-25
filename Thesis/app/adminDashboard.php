<?php
session_start();

if (!isset($_SESSION['role']) || $_SESSION['role'] !== 'Admin') {
    header("Location: login.php");
    exit;
}

// correct include path to your Faculty class in the classes folder
require_once __DIR__ . '/../classes/faculty.php';

$faculty = new Faculty();

try {
    $totalFaculty = (int) $faculty->getFacultyCount();
} catch (Exception $e) {
    $totalFaculty = 0;
}

$totalSchedules = 6;
$totalGroups = 12;
$totalCompleted = 8;
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8" />
    <title>Admin Dashboard</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <script src="https://unpkg.com/lucide@latest"></script>
</head>
<body class="bg-gray-100 min-h-screen flex">

    <!-- Sidebar -->
    <aside class="w-64 bg-blue-700 text-white flex flex-col fixed h-full">
        <div class="flex items-center justify-center py-6 border-b border-blue-600">
            <i data-lucide="shield" class="w-8 h-8 text-white mr-2"></i>
            <h1 class="text-xl font-bold">Admin Panel</h1>
        </div>

        <nav class="flex-1 p-4 space-y-2">
            <a href="adminDashboard.php" class="flex items-center gap-3 px-4 py-2 rounded-lg bg-blue-800 hover:bg-blue-600 transition">
                <i data-lucide="home" class="w-5 h-5"></i> Dashboard
            </a>
            <a href="addFaculty.php" class="flex items-center gap-3 px-4 py-2 rounded-lg hover:bg-blue-600 transition">
                <i data-lucide="user-plus" class="w-5 h-5"></i> Add Faculty
            </a>
            <a href="viewFaculty.php" class="flex items-center gap-3 px-4 py-2 rounded-lg hover:bg-blue-600 transition">
                <i data-lucide="users" class="w-5 h-5"></i> View Faculty
            </a>
            <a href="reports.php" class="flex items-center gap-3 px-4 py-2 rounded-lg hover:bg-blue-600 transition">
                <i data-lucide="file-text" class="w-5 h-5"></i> Reports
            </a>
            <a href="settings.php" class="flex items-center gap-3 px-4 py-2 rounded-lg hover:bg-blue-600 transition">
                <i data-lucide="settings" class="w-5 h-5"></i> Settings
            </a>
        </nav>

        <div class="p-4 border-t border-blue-600">
            <a href="logout.php" class="flex items-center gap-3 px-4 py-2 rounded-lg hover:bg-red-600 transition bg-red-500">
                <i data-lucide="log-out" class="w-5 h-5"></i> Logout
            </a>
        </div>
    </aside>

    <!-- Main Content -->
    <main class="flex-1 ml-64 p-8">
        <h1 class="text-3xl font-bold text-gray-800 mb-6 flex items-center gap-2">
            <i data-lucide="layout-dashboard" class="w-8 h-8 text-blue-600"></i>
            Dashboard Overview
        </h1>

        <!-- Stats Cards -->
        <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-6 mb-8">
            <!-- Total Faculty -->
            <div class="bg-white shadow-md rounded-xl p-6 flex items-center gap-4 hover:shadow-lg transition">
                <i data-lucide="users" class="w-10 h-10 text-blue-600"></i>
                <div>
                    <p class="text-gray-500 text-sm">Total Faculty</p>
                    <p class="text-2xl font-bold text-gray-800"><?= htmlspecialchars($totalFaculty) ?></p>
                </div>
            </div>

            <!-- Upcoming Schedules -->
            <div class="bg-white shadow-md rounded-xl p-6 flex items-center gap-4 hover:shadow-lg transition">
                <i data-lucide="calendar" class="w-10 h-10 text-green-600"></i>
                <div>
                    <p class="text-gray-500 text-sm">Upcoming Schedules</p>
                    <p class="text-2xl font-bold text-gray-800"><?= htmlspecialchars($totalSchedules) ?></p>
                </div>
            </div>

            <!-- Thesis Groups -->
            <div class="bg-white shadow-md rounded-xl p-6 flex items-center gap-4 hover:shadow-lg transition">
                <i data-lucide="book-open" class="w-10 h-10 text-yellow-600"></i>
                <div>
                    <p class="text-gray-500 text-sm">Thesis Groups</p>
                    <p class="text-2xl font-bold text-gray-800"><?= htmlspecialchars($totalGroups) ?></p>
                </div>
            </div>

            <!-- Completed Defenses -->
            <div class="bg-white shadow-md rounded-xl p-6 flex items-center gap-4 hover:shadow-lg transition">
                <i data-lucide="check-circle" class="w-10 h-10 text-purple-600"></i>
                <div>
                    <p class="text-gray-500 text-sm">Completed Defenses</p>
                    <p class="text-2xl font-bold text-gray-800"><?= htmlspecialchars($totalCompleted) ?></p>
                </div>
            </div>
        </div>

        <!-- Recent Activities -->
        <div class="bg-white shadow-md rounded-xl p-6">
            <h2 class="text-xl font-semibold mb-4 flex items-center gap-2">
                <i data-lucide="activity" class="w-6 h-6 text-blue-600"></i>
                Recent Activities
            </h2>
            <ul class="divide-y divide-gray-200">
                <li class="py-3 flex justify-between">
                    <span>New faculty added: <strong>Dr. Cruz</strong></span>
                    <span class="text-gray-500 text-sm">2 hours ago</span>
                </li>
                <li class="py-3 flex justify-between">
                    <span>Thesis defense scheduled for Group A</span>
                    <span class="text-gray-500 text-sm">5 hours ago</span>
                </li>
                <li class="py-3 flex justify-between">
                    <span>Panelist <strong>Prof. Reyes</strong> updated availability</span>
                    <span class="text-gray-500 text-sm">1 day ago</span>
                </li>
            </ul>
        </div>
    </main>

    <script>lucide.createIcons();</script>
</body>
</html>
