<?php
class ExpenseController {
private PDO $db;

public function __construct($db) {
$this->db = $db;
}

public function listExpenses() {
//$user_id = (new User($this->model))->getIdByEmail();
//$expenses = $this->model->getByUser($user_id);
include '../views/expenses/expenses.php';
}
}


