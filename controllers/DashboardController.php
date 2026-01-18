<?php
// controllers/DashboardController.php

class DashboardController {

    private $db;

    public function __construct($database) {
        $this->db = $database;
    }

    public function showDashboard() {
        session_start();

        // Check if user is logged in
        if (!isset($_SESSION['user_id'])) {
            header('Location: index.php?action=login');
            exit;
        }

        // Get user data from session
        $userData = [
            'user_id' => $_SESSION['user_id'],
            'user_name' => $_SESSION['user_name'] ?? 'User',
            'user_email' => $_SESSION['user_email'] ?? 'user@example.com'
        ];

        // Get financial summary
        $summary = $this->getFinancialSummary($userData['user_id']);

        // Get recent transactions
        $recentTransactions = $this->getRecentTransactions($userData['user_id']);

        // Prepare data for view
        $data = [
            'user' => $userData,
            'summary' => $summary,
            'transactions' => $recentTransactions,
            'current_month' => date('F Y'),
            'current_time' => date('H:i')
        ];

        // Load the dashboard view
        require_once 'views/dashboard/Dashboard.php';
    }

    private function getFinancialSummary($userId) {
        // In a real app, this would query the database
        // For now, return mock data

        $currentMonth = date('m');
        $currentYear = date('Y');

        // Mock data - replace with actual DB queries
        return [
            'total_income' => 12450.75,
            'total_expenses' => 8230.50,
            'net_profit' => 4220.25,
            'income_change' => 15,
            'expense_change' => 8,
            'profit_margin' => 22,
            'avg_daily_income' => 415.03,
            'avg_daily_expense' => 274.35,
            'largest_income' => 4500.00,
            'largest_expense' => 1200.00
        ];
    }

    private function getRecentTransactions($userId) {
        // Mock transaction data
        return [
            'incomes' => [
                [
                    'description' => 'Salary Payment',
                    'date' => '2024-01-15',
                    'category' => 'Salary',
                    'amount' => 4500.00
                ],
                [
                    'description' => 'Freelance Project',
                    'date' => '2024-01-12',
                    'category' => 'Freelance',
                    'amount' => 2300.00
                ],
                [
                    'description' => 'Investment Dividends',
                    'date' => '2024-01-10',
                    'category' => 'Investment',
                    'amount' => 1200.00
                ],
                [
                    'description' => 'Consulting Fee',
                    'date' => '2024-01-08',
                    'category' => 'Consulting',
                    'amount' => 1800.00
                ],
                [
                    'description' => 'Online Course Sales',
                    'date' => '2024-01-05',
                    'category' => 'Digital Products',
                    'amount' => 850.75
                ]
            ],
            'expenses' => [
                [
                    'description' => 'Monthly Rent',
                    'date' => '2024-01-14',
                    'category' => 'Housing',
                    'amount' => 1200.00
                ],
                [
                    'description' => 'Grocery Shopping',
                    'date' => '2024-01-13',
                    'category' => 'Food',
                    'amount' => 350.50
                ],
                [
                    'description' => 'Electricity Bill',
                    'date' => '2024-01-12',
                    'category' => 'Utilities',
                    'amount' => 120.75
                ],
                [
                    'description' => 'Internet Service',
                    'date' => '2024-01-11',
                    'category' => 'Utilities',
                    'amount' => 89.99
                ],
                [
                    'description' => 'Gas Station',
                    'date' => '2024-01-10',
                    'category' => 'Transportation',
                    'amount' => 65.25
                ]
            ]
        ];
    }

    public function handleDashboardRequest() {
        $action = $_GET['action'] ?? 'dashboard';

        switch ($action) {
            case 'dashboard':
                $this->showDashboard();
                break;
            case 'addTransaction':
                $this->addTransaction();
                break;
            case 'deleteTransaction':
                $this->deleteTransaction();
                break;
            case 'getDashboardData':
                $this->getDashboardData();
                break;
            default:
                $this->showDashboard();
                break;
        }
    }

    private function addTransaction() {
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            session_start();

            // Get form data
            $type = $_POST['type'] ?? '';
            $description = $_POST['description'] ?? '';
            $amount = $_POST['amount'] ?? 0;
            $category = $_POST['category'] ?? '';
            $date = $_POST['date'] ?? date('Y-m-d');

            // Validate data
            if (empty($type) || empty($description) || empty($amount) || empty($category)) {
                $_SESSION['error'] = 'Please fill all required fields.';
                header('Location: index.php?action=dashboard');
                exit;
            }

            // Here you would save to database
            // For now, just redirect with success message

            $_SESSION['success'] = 'Transaction added successfully!';
            header('Location: index.php?action=dashboard');
            exit;
        }
    }

    private function deleteTransaction() {
        session_start();

        $transactionId = $_GET['id'] ?? 0;

        if ($transactionId) {
            // Here you would delete from database
            // For now, just redirect with success message

            $_SESSION['success'] = 'Transaction deleted successfully!';
            header('Location: index.php?action=dashboard');
            exit;
        }
    }

    private function getDashboardData() {
        // This would be called via AJAX
        session_start();

        if (!isset($_SESSION['user_id'])) {
            echo json_encode(['error' => 'Not authenticated']);
            exit;
        }

        $userId = $_SESSION['user_id'];

        // Get data from methods above
        $summary = $this->getFinancialSummary($userId);
        $transactions = $this->getRecentTransactions($userId);

        // Prepare response
        $response = [
            'success' => true,
            'summary' => $summary,
            'transactions' => $transactions,
            'last_updated' => date('Y-m-d H:i:s')
        ];

        header('Content-Type: application/json');
        echo json_encode($response);
        exit;
    }
}
