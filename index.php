<?php
session_start();

if (!isset($_SESSION['projects'])) {
    $_SESSION['projects'] = [
        ['client' => 'Bright Cafe', 'project' => 'Website Redesign', 'status' => 'In Progress', 'budget' => 400],
        ['client' => 'Meily Apartment', 'project' => 'Rental Website Fixes', 'status' => 'Completed', 'budget' => 250],
    ];
}

$error = '';
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $client = trim($_POST['client'] ?? '');
    $project = trim($_POST['project'] ?? '');
    $status = trim($_POST['status'] ?? 'Pending');
    $budget = (float)($_POST['budget'] ?? 0);

    if ($client === '' || $project === '') {
        $error = 'Client and project name are required.';
    } else {
        $_SESSION['projects'][] = [
            'client' => htmlspecialchars($client, ENT_QUOTES, 'UTF-8'),
            'project' => htmlspecialchars($project, ENT_QUOTES, 'UTF-8'),
            'status' => htmlspecialchars($status, ENT_QUOTES, 'UTF-8'),
            'budget' => $budget,
        ];
        header('Location: index.php');
        exit;
    }
}

$totalBudget = array_sum(array_column($_SESSION['projects'], 'budget'));
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>PHP Client Project Manager</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
    <main class="container">
        <header class="header">
            <div>
                <p class="eyebrow">PHP Portfolio Project</p>
                <h1>Client Project Manager</h1>
                <p>Track freelance client projects, status, and project budgets using PHP sessions.</p>
            </div>
            <div class="summary">
                <span>Total Budget</span>
                <strong>$<?= number_format($totalBudget, 2) ?></strong>
            </div>
        </header>

        <section class="panel">
            <h2>Add New Project</h2>
            <?php if ($error): ?>
                <div class="error"><?= $error ?></div>
            <?php endif; ?>
            <form method="POST" class="form">
                <input type="text" name="client" placeholder="Client name">
                <input type="text" name="project" placeholder="Project name">
                <select name="status">
                    <option>Pending</option>
                    <option>In Progress</option>
                    <option>Completed</option>
                    <option>On Hold</option>
                </select>
                <input type="number" step="0.01" name="budget" placeholder="Budget">
                <button type="submit">Add Project</button>
            </form>
        </section>

        <section class="panel">
            <h2>Project List</h2>
            <div class="table-wrap">
                <table>
                    <thead>
                        <tr>
                            <th>Client</th>
                            <th>Project</th>
                            <th>Status</th>
                            <th>Budget</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php foreach ($_SESSION['projects'] as $item): ?>
                            <tr>
                                <td><?= $item['client'] ?></td>
                                <td><?= $item['project'] ?></td>
                                <td><span class="badge"><?= $item['status'] ?></span></td>
                                <td>$<?= number_format((float)$item['budget'], 2) ?></td>
                            </tr>
                        <?php endforeach; ?>
                    </tbody>
                </table>
            </div>
        </section>
    </main>
</body>
</html>
