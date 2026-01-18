<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dashboard - SecureFinance</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <style>
        @import url('https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700&display=swap');
        body {
            font-family: 'Inter', sans-serif;
        }
        .sidebar-hide {
            transform: translateX(-100%);
        }
        .sidebar-show {
            transform: translateX(0);
        }
        .transition-all {
            transition: all 0.3s ease-in-out;
        }
    </style>
</head>
<body class="bg-gray-50">
<!-- Header -->
<nav class="bg-white shadow-lg sticky top-0 z-50">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="flex justify-between items-center h-16">
            <div class="flex items-center">
                <button onclick="toggleSidebar()" class="md:hidden mr-3 text-gray-600">
                    <i class="fas fa-bars text-xl"></i>
                </button>
                <div class="flex items-center">
                    <i class="fas fa-chart-line text-2xl text-purple-600 mr-3"></i>
                    <span class="text-xl font-bold text-gray-800">SecureFinance</span>
                </div>
            </div>

            <div class="flex items-center space-x-4">
                <div class="text-right hidden md:block">
                    <p class="text-sm font-medium text-gray-700"><?php echo htmlspecialchars($_SESSION['user_name'] ?? 'User'); ?></p>
                    <p class="text-xs text-gray-500"><?php echo htmlspecialchars($_SESSION['user_email'] ?? 'user@example.com'); ?></p>
                </div>
                <div class="relative">
                    <?php
                    $email = $_SESSION['user_email'] ?? 'user@example.com';
                    $gravatar_hash = md5(strtolower(trim($email)));
                    $gravatar_url = "https://www.gravatar.com/avatar/{$gravatar_hash}?s=128&d=identicon";
                    ?>
                    <img src="<?php echo $gravatar_url; ?>"
                         class="w-10 h-10 rounded-full border-2 border-purple-500">
                    <span class="absolute bottom-0 right-0 block h-3 w-3 rounded-full bg-green-500 ring-2 ring-white"></span>
                </div>
            </div>
        </div>
    </div>
</nav>

<!-- Mobile Sidebar -->
<div id="mobileSidebar" class="fixed inset-0 z-40 flex md:hidden transition-all sidebar-hide">
    <div class="fixed inset-0 bg-gray-600 bg-opacity-75" onclick="toggleSidebar()"></div>
    <div class="relative flex-1 flex flex-col max-w-xs w-full bg-white">
        <div class="px-4 py-6">
            <h2 class="text-lg font-semibold text-gray-700 mb-4">Dashboard Menu</h2>
            <ul class="space-y-2">
                <li><a href="#" class="flex items-center px-4 py-3 text-purple-600 bg-purple-50 rounded-lg"><i class="fas fa-tachometer-alt mr-3"></i>Financial Overview</a></li>
                <li><a href="#" class="flex items-center px-4 py-3 text-gray-600 hover:bg-gray-100 rounded-lg"><i class="fas fa-plus-circle mr-3"></i>Add Transaction</a></li>
                <li><a href="#" class="flex items-center px-4 py-3 text-gray-600 hover:bg-gray-100 rounded-lg"><i class="fas fa-chart-pie mr-3"></i>Reports</a></li>
                <li><a href="#" class="flex items-center px-4 py-3 text-gray-600 hover:bg-gray-100 rounded-lg"><i class="fas fa-cog mr-3"></i>Settings</a></li>
                <li><a href="index.php?action=logout" class="flex items-center px-4 py-3 text-red-600 hover:bg-red-50 rounded-lg"><i class="fas fa-sign-out-alt mr-3"></i>Logout</a></li>
            </ul>
        </div>
    </div>
</div>

<!-- Main Content -->
<div class="flex">
    <!-- Desktop Sidebar -->
    <div class="hidden md:flex md:w-64 bg-white shadow-lg flex-col h-[calc(100vh-4rem)]">
        <div class="px-4 py-6">
            <h2 class="text-lg font-semibold text-gray-700 mb-4">Dashboard Menu</h2>
            <ul class="space-y-2">
                <li><a href="#" class="flex items-center px-4 py-3 text-purple-600 bg-purple-50 rounded-lg"><i class="fas fa-tachometer-alt mr-3"></i>Financial Overview</a></li>
                <li><a href="#" class="flex items-center px-4 py-3 text-gray-600 hover:bg-gray-100 rounded-lg"><i class="fas fa-plus-circle mr-3"></i>Add Transaction</a></li>
                <li><a href="#" class="flex items-center px-4 py-3 text-gray-600 hover:bg-gray-100 rounded-lg"><i class="fas fa-chart-pie mr-3"></i>Reports</a></li>
                <li><a href="#" class="flex items-center px-4 py-3 text-gray-600 hover:bg-gray-100 rounded-lg"><i class="fas fa-cog mr-3"></i>Settings</a></li>
                <li><a href="index.php?action=logout" class="flex items-center px-4 py-3 text-red-600 hover:bg-red-50 rounded-lg"><i class="fas fa-sign-out-alt mr-3"></i>Logout</a></li>
            </ul>
        </div>
        <div class="mt-auto p-4 border-t border-gray-200">
            <h3 class="text-sm font-semibold text-gray-600 mb-2">Current Period</h3>
            <p class="text-lg font-bold text-gray-800"><?php echo date('F Y'); ?></p>
            <p class="text-sm text-gray-500">Updated: <?php echo date('H:i'); ?></p>
        </div>
    </div>

    <!-- Dashboard Content -->
    <div class="flex-1 p-4 md:p-8">
        <!-- Summary Cards -->
        <div class="grid grid-cols-1 md:grid-cols-3 gap-6 mb-8">
            <div class="bg-gradient-to-r from-green-50 to-green-100 border-l-4 border-green-500 p-6 rounded-xl shadow">
                <div class="flex items-center justify-between">
                    <div>
                        <p class="text-sm text-gray-600">Total Income</p>
                        <p class="text-3xl font-bold text-gray-800">$12,450.75</p>
                        <p class="text-sm text-green-600 mt-2"><i class="fas fa-arrow-up mr-1"></i>15% from last month</p>
                    </div>
                    <div class="p-4 bg-green-500 rounded-full">
                        <i class="fas fa-money-bill-wave text-white text-2xl"></i>
                    </div>
                </div>
            </div>

            <div class="bg-gradient-to-r from-red-50 to-red-100 border-l-4 border-red-500 p-6 rounded-xl shadow">
                <div class="flex items-center justify-between">
                    <div>
                        <p class="text-sm text-gray-600">Total Expenses</p>
                        <p class="text-3xl font-bold text-gray-800">$8,230.50</p>
                        <p class="text-sm text-red-600 mt-2"><i class="fas fa-arrow-up mr-1"></i>8% from last month</p>
                    </div>
                    <div class="p-4 bg-red-500 rounded-full">
                        <i class="fas fa-shopping-cart text-white text-2xl"></i>
                    </div>
                </div>
            </div>

            <div class="bg-gradient-to-r from-blue-50 to-blue-100 border-l-4 border-blue-500 p-6 rounded-xl shadow">
                <div class="flex items-center justify-between">
                    <div>
                        <p class="text-sm text-gray-600">Net Profit</p>
                        <p class="text-3xl font-bold text-gray-800">$4,220.25</p>
                        <p class="text-sm text-blue-600 mt-2"><i class="fas fa-chart-line mr-1"></i>22% profit margin</p>
                    </div>
                    <div class="p-4 bg-blue-500 rounded-full">
                        <i class="fas fa-chart-bar text-white text-2xl"></i>
                    </div>
                </div>
            </div>
        </div>

        <!-- Transaction Tables -->
        <div class="grid grid-cols-1 lg:grid-cols-2 gap-8 mb-8">
            <!-- Income Table -->
            <div class="bg-white rounded-xl shadow">
                <div class="px-6 py-4 bg-green-50 border-b">
                    <div class="flex items-center justify-between">
                        <h3 class="text-lg font-semibold text-gray-800"><i class="fas fa-arrow-down text-green-600 mr-2"></i>Recent Income</h3>
                        <span class="px-3 py-1 bg-green-100 text-green-800 rounded-full text-sm">8 Transactions</span>
                    </div>
                </div>
                <div class="overflow-x-auto">
                    <table class="w-full">
                        <thead class="bg-gray-50">
                        <tr>
                            <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Description</th>
                            <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Date</th>
                            <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Category</th>
                            <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Amount</th>
                        </tr>
                        </thead>
                        <tbody>
                        <tr class="hover:bg-green-50">
                            <td class="px-6 py-4 text-sm font-medium text-gray-900">Salary Payment</td>
                            <td class="px-6 py-4 text-sm text-gray-500">2024-01-15</td>
                            <td class="px-6 py-4"><span class="px-3 py-1 bg-green-100 text-green-800 rounded-full text-xs font-medium">Salary</span></td>
                            <td class="px-6 py-4 text-sm font-bold text-green-600">$4,500.00</td>
                        </tr>
                        <tr class="hover:bg-green-50">
                            <td class="px-6 py-4 text-sm font-medium text-gray-900">Freelance Project</td>
                            <td class="px-6 py-4 text-sm text-gray-500">2024-01-12</td>
                            <td class="px-6 py-4"><span class="px-3 py-1 bg-green-100 text-green-800 rounded-full text-xs font-medium">Freelance</span></td>
                            <td class="px-6 py-4 text-sm font-bold text-green-600">$2,300.00</td>
                        </tr>
                        <tr class="hover:bg-green-50">
                            <td class="px-6 py-4 text-sm font-medium text-gray-900">Investment Dividends</td>
                            <td class="px-6 py-4 text-sm text-gray-500">2024-01-10</td>
                            <td class="px-6 py-4"><span class="px-3 py-1 bg-green-100 text-green-800 rounded-full text-xs font-medium">Investment</span></td>
                            <td class="px-6 py-4 text-sm font-bold text-green-600">$1,200.00</td>
                        </tr>
                        </tbody>
                    </table>
                </div>
            </div>

            <!-- Expense Table -->
            <div class="bg-white rounded-xl shadow">
                <div class="px-6 py-4 bg-red-50 border-b">
                    <div class="flex items-center justify-between">
                        <h3 class="text-lg font-semibold text-gray-800"><i class="fas fa-arrow-up text-red-600 mr-2"></i>Recent Expenses</h3>
                        <span class="px-3 py-1 bg-red-100 text-red-800 rounded-full text-sm">12 Transactions</span>
                    </div>
                </div>
                <div class="overflow-x-auto">
                    <table class="w-full">
                        <thead class="bg-gray-50">
                        <tr>
                            <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Description</th>
                            <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Date</th>
                            <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Category</th>
                            <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Amount</th>
                        </tr>
                        </thead>
                        <tbody>
                        <tr class="hover:bg-red-50">
                            <td class="px-6 py-4 text-sm font-medium text-gray-900">Monthly Rent</td>
                            <td class="px-6 py-4 text-sm text-gray-500">2024-01-14</td>
                            <td class="px-6 py-4"><span class="px-3 py-1 bg-red-100 text-red-800 rounded-full text-xs font-medium">Housing</span></td>
                            <td class="px-6 py-4 text-sm font-bold text-red-600">$1,200.00</td>
                        </tr>
                        <tr class="hover:bg-red-50">
                            <td class="px-6 py-4 text-sm font-medium text-gray-900">Grocery Shopping</td>
                            <td class="px-6 py-4 text-sm text-gray-500">2024-01-13</td>
                            <td class="px-6 py-4"><span class="px-3 py-1 bg-red-100 text-red-800 rounded-full text-xs font-medium">Food</span></td>
                            <td class="px-6 py-4 text-sm font-bold text-red-600">$350.50</td>
                        </tr>
                        <tr class="hover:bg-red-50">
                            <td class="px-6 py-4 text-sm font-medium text-gray-900">Electricity Bill</td>
                            <td class="px-6 py-4 text-sm text-gray-500">2024-01-12</td>
                            <td class="px-6 py-4"><span class="px-3 py-1 bg-red-100 text-red-800 rounded-full text-xs font-medium">Utilities</span></td>
                            <td class="px-6 py-4 text-sm font-bold text-red-600">$120.75</td>
                        </tr>
                        </tbody>
                    </table>
                </div>
            </div>
        </div>

        <!-- Statistics -->
        <div class="bg-white p-6 rounded-xl shadow">
            <h3 class="text-lg font-semibold text-gray-800 mb-4">Monthly Statistics</h3>
            <div class="grid grid-cols-2 md:grid-cols-4 gap-4">
                <div class="text-center p-4 border-r">
                    <p class="text-sm text-gray-600">Avg Daily Income</p>
                    <p class="text-2xl font-bold text-gray-800">$415.03</p>
                </div>
                <div class="text-center p-4 border-r">
                    <p class="text-sm text-gray-600">Avg Daily Expense</p>
                    <p class="text-2xl font-bold text-gray-800">$274.35</p>
                </div>
                <div class="text-center p-4 border-r">
                    <p class="text-sm text-gray-600">Largest Income</p>
                    <p class="text-2xl font-bold text-green-600">$4,500.00</p>
                </div>
                <div class="text-center p-4">
                    <p class="text-sm text-gray-600">Largest Expense</p>
                    <p class="text-2xl font-bold text-red-600">$1,200.00</p>
                </div>
            </div>
        </div>

        <!-- Recent Activity -->
        <div class="mt-8 bg-white p-6 rounded-xl shadow">
            <h3 class="text-lg font-semibold text-gray-800 mb-4">Recent Activity</h3>
            <div class="space-y-4">
                <div class="flex items-center p-3 bg-blue-50 rounded-lg">
                    <div class="p-3 bg-blue-100 rounded-full mr-4">
                        <i class="fas fa-plus text-blue-600"></i>
                    </div>
                    <div>
                        <p class="font-medium text-gray-800">New income added</p>
                        <p class="text-sm text-gray-600">Consulting Fee - $1,800.00 • 2 hours ago</p>
                    </div>
                </div>
                <div class="flex items-center p-3 bg-red-50 rounded-lg">
                    <div class="p-3 bg-red-100 rounded-full mr-4">
                        <i class="fas fa-minus text-red-600"></i>
                    </div>
                    <div>
                        <p class="font-medium text-gray-800">New expense recorded</p>
                        <p class="text-sm text-gray-600">Internet Bill - $89.99 • 5 hours ago</p>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- Mobile Bottom Nav -->
<div class="md:hidden fixed bottom-0 left-0 right-0 bg-white border-t">
    <div class="flex justify-around items-center h-16">
        <a href="#" class="flex flex-col items-center text-purple-600">
            <i class="fas fa-tachometer-alt"></i>
            <span class="text-xs mt-1">Dashboard</span>
        </a>
        <a href="#" class="flex flex-col items-center text-gray-600">
            <i class="fas fa-plus-circle"></i>
            <span class="text-xs mt-1">Add</span>
        </a>
        <a href="#" class="flex flex-col items-center text-gray-600">
            <i class="fas fa-chart-pie"></i>
            <span class="text-xs mt-1">Reports</span>
        </a>
        <a href="#" class="flex flex-col items-center text-gray-600">
            <i class="fas fa-cog"></i>
            <span class="text-xs mt-1">Settings</span>
        </a>
    </div>
</div>

<script>
    function toggleSidebar() {
        const sidebar = document.getElementById('mobileSidebar');
        sidebar.classList.toggle('sidebar-hide');
        sidebar.classList.toggle('sidebar-show');
    }
</script>
</body>
</html>