<?php
declare(strict_types=1);

class Income
{
    private PDO $db;

    public function __construct(PDO $db)
    {
        $this->db = $db;
    }

    private function userId(string $email): int
    {
        $stmt = $this->db->prepare(
            "SELECT id FROM users WHERE email = ? LIMIT 1"
        );
        $stmt->execute([$email]);
        return (int) $stmt->fetchColumn();
    }

    public function add(
        int $amount,
        ?string $category,
        string $description,
        ?string $date,
        string $email
    ): void {
        $userId = $this->userId($email);

        if ($date) {
            $sql = "INSERT INTO incomes_tracker (Incomes, Category, Description, Date, user_id)
                    VALUES (?, ?, ?, ?, ?)";
            $params = [$amount, $category, $description, $date, $userId];
        } else {
            $sql = "INSERT INTO incomes_tracker (Incomes, Category, Description, Date, user_id)
                    VALUES (?, ?, ?, CURRENT_DATE(), ?)";
            $params = [$amount, $category, $description, $userId];
        }

        $stmt = $this->db->prepare($sql);
        $stmt->execute($params);
    }

    public function update(
        int $id,
        int $amount,
        string $description,
        ?string $date
    ): void {
        if ($date) {
            $stmt = $this->db->prepare(
                "UPDATE incomes_tracker SET Incomes = ?, Description = ?, Date = ? WHERE inc_id = ?"
            );
            $stmt->execute([$amount, $description, $date, $id]);
        } else {
            $stmt = $this->db->prepare(
                "UPDATE incomes_tracker SET Incomes = ?, Description = ? WHERE inc_id = ?"
            );
            $stmt->execute([$amount, $description, $id]);
        }
    }

    public function delete(int $id): void
    {
        $stmt = $this->db->prepare(
            "DELETE FROM incomes_tracker WHERE inc_id = ?"
        );
        $stmt->execute([$id]);
    }

    public function listCurrentMonth(string $email): array
    {
        $userId = $this->userId($email);

        $stmt = $this->db->prepare(
            "SELECT * FROM incomes_tracker
             WHERE MONTH(Date) = MONTH(CURRENT_DATE)
               AND YEAR(Date) = YEAR(CURRENT_DATE)
               AND user_id = ?"
        );
        $stmt->execute([$userId]);

        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    public function sum(string $email): float
    {
        $userId = $this->userId($email);

        $stmt = $this->db->prepare(
            "SELECT SUM(Incomes) FROM incomes_tracker WHERE user_id = ?"
        );
        $stmt->execute([$userId]);

        return (float) $stmt->fetchColumn();
    }

    public function byCategory(string $category, string $email): array
    {
        $userId = $this->userId($email);

        $stmt = $this->db->prepare(
            "SELECT * FROM incomes_tracker WHERE Category = ? AND user_id = ?"
        );
        $stmt->execute([$category, $userId]);

        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }
}
