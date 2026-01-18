<h1>My Expenses</h1>
<ul>
<?php foreach($expenses as $exp): ?>
    <li><?= htmlspecialchars($exp['description']) ?> - <?= $exp['Expences'] ?> $</li>
<?php endforeach; ?>
</ul>

