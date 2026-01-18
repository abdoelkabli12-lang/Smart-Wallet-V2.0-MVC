<?php

$incomes = [
        [
                'description' => 'Salaire',
                'amount' => 5000,
                'date' => '2026-01-01'
        ],
        [
                'description' => 'Freelance project',
                'amount' => 1200,
                'date' => '2026-01-05'
        ],
        [
                'description' => 'Bonus',
                'amount' => 800,
                'date' => '2026-01-12'
        ]
];
$total = 123;

?>

<h1>Incomes</h1>

<p>Total incomes: <?= htmlspecialchars((string) $total) ?></p>


<ul>
    <?php foreach ($incomes as $income): ?>
        <li>
            <?= htmlspecialchars($income['description']) ?>
            (<?= htmlspecialchars((string)$income['amount']) ?>)
        </li>
    <?php endforeach; ?>
</ul>

