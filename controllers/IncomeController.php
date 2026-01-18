<?php
declare(strict_types=1);

require_once __DIR__ . '/../Models/Incomes.php';
require_once __DIR__ . '/../database/Database.php';

class IncomeController
{
    private Income $incomeModel;

    public function __construct()
    {
        $db = Database::getInstance()->getConnection();
        $this->incomeModel = new Income($db);
    }

    public function index(): void
    {
//        $email = $_SESSION['email']; // example
//        $incomes = $this->incomeModel->listCurrentMonth($email);
//        $total = $this->incomeModel->sum($email);

        require __DIR__ . '/../Views/incomes/incomes.php';
    }

    public function store(): void
    {
        $this->incomeModel->add(
            (int) $_POST['amount'],
            $_POST['category'] ?? null,
            $_POST['description'],
            $_POST['date'] ?? null,
            $_SESSION['email']
        );

        header('Location: /incomes');
        exit;
    }

    public function delete(int $id): void
    {
        $this->incomeModel->delete($id);

        header('Location: /incomes');
        exit;
    }
}

