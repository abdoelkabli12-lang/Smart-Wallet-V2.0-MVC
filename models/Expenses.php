<?php
class Expenses {
private PDO $db;

public function __construct(PDO $db){
$this->db = $db;
}

// Get all expenses for a user
public function getByUser(int $user_id): array {
$stmt = $this->db->prepare("SELECT * FROM expences_tracker WHERE user_id = ?");
$stmt->execute([$user_id]);
return $stmt->fetchAll(PDO::FETCH_ASSOC);
}

// Add a new expense
public function add(int $user_id, array $data): void {
$stmt = $this->db->prepare(
"INSERT INTO expences_tracker (Expences, category, description, Date, user_id)
VALUES (?, ?, ?, ?, ?)"
);
$stmt->execute([
$data['amount'],
$data['category'],
$data['description'],
$data['date'] ?? date('Y-m-d'),
$user_id
]);
}

// Update an expense
public function update(int $id, array $data): void {
$stmt = $this->db->prepare(
"UPDATE expences_tracker SET Expences = ?, category = ?, description = ?, Date = ? WHERE exp_id = ?"
);
$stmt->execute([
$data['amount'],
$data['category'],
$data['description'],
$data['date'] ?? date('Y-m-d'),
$id
]);
}

// Delete an expense
public function delete(int $id, int $user_id): void {
$stmt = $this->db->prepare("DELETE FROM expences_tracker WHERE exp_id = ? AND user_id = ?");
$stmt->execute([$id, $user_id]);
}
}

