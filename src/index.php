<?php

require_once __DIR__ . '/db.php';

// Handle form submissions
if ($_SERVER['REQUEST_METHOD'] === 'POST') {

    $action = $_POST['action'] ?? '';

    // Add a task
    if ($action === 'add') {

        $title = trim($_POST['title'] ?? '');
        $description = trim($_POST['description'] ?? '');

        if ($title !== '') {
            $stmt = $pdo->prepare(
                "INSERT INTO tasks (title, description)
                 VALUES (:title, :description)"
            );

            $stmt->execute([
                'title' => $title,
                'description' => $description
            ]);
        }
    }

    // Mark task as completed or pending
    elseif ($action === 'toggle') {

        $id = (int) ($_POST['id'] ?? 0);

        $stmt = $pdo->prepare(
            "UPDATE tasks
             SET is_completed = NOT is_completed
             WHERE id = :id"
        );

        $stmt->execute(['id' => $id]);
    }

    // Delete a task
    elseif ($action === 'delete') {

        $id = (int) ($_POST['id'] ?? 0);

        $stmt = $pdo->prepare(
            "DELETE FROM tasks WHERE id = :id"
        );

        $stmt->execute(['id' => $id]);
    }

    header('Location: index.php');
    exit;
}

// Retrieve all tasks
$stmt = $pdo->query(
    "SELECT * FROM tasks ORDER BY created_at DESC"
);

$tasks = $stmt->fetchAll(PDO::FETCH_ASSOC);

function escape($value) {
    return htmlspecialchars(
        (string) $value,
        ENT_QUOTES,
        'UTF-8'
    );
}

?>

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Task Manager</title>

    <style>
        * {
            box-sizing: border-box;
        }

        body {
            font-family: Arial, sans-serif;
            background: #f4f6f9;
            margin: 0;
            padding: 40px 20px;
        }

        .container {
            max-width: 650px;
            margin: auto;
            background: white;
            padding: 30px;
            border-radius: 12px;
            box-shadow: 0 4px 15px rgba(0,0,0,.06);
        }

        h1 {
            color: #1e293b;
            margin-top: 0;
        }

        input, textarea {
            width: 100%;
            padding: 12px;
            margin-bottom: 12px;
            border: 1px solid #ddd;
            border-radius: 6px;
            font: inherit;
        }

        button {
            border: none;
            padding: 10px 15px;
            border-radius: 6px;
            cursor: pointer;
        }

        .add-btn {
            background: #2563eb;
            color: white;
            width: 100%;
        }

        .task {
            padding: 15px;
            border: 1px solid #e5e7eb;
            border-radius: 8px;
            margin-top: 15px;
        }

        .completed {
            text-decoration: line-through;
            color: #9ca3af;
        }

        .actions {
            display: flex;
            gap: 8px;
            margin-top: 12px;
        }

        .complete-btn {
            background: #dcfce7;
            color: #166534;
        }

        .delete-btn {
            background: #fee2e2;
            color: #991b1b;
        }

        .empty {
            color: #64748b;
            text-align: center;
            padding: 25px;
        }
    </style>
</head>

<body>

<div class="container">

    <h1>My Task Manager</h1>

    <p>Organise your day, one task at a time.</p>

    <form method="POST">

        <input type="hidden" name="action" value="add">

        <input
            type="text"
            name="title"
            placeholder="Enter task title"
            required
        >

        <textarea
            name="description"
            placeholder="Task description (optional)"
            rows="3"
        ></textarea>

        <button type="submit" class="add-btn">
            Add Task
        </button>

    </form>

    <h2>My Tasks (<?= count($tasks) ?>)</h2>

    <?php if (empty($tasks)): ?>

        <div class="empty">
            No tasks yet. Add your first task!
        </div>

    <?php else: ?>

        <?php foreach ($tasks as $task): ?>

            <div class="task">

                <h3 class="<?= $task['is_completed'] ? 'completed' : '' ?>">
                    <?= escape($task['title']) ?>
                </h3>

                <p><?= escape($task['description']) ?></p>

                <small>
                    <?= $task['is_completed'] ? 'Completed' : 'Pending' ?>
                </small>

                <div class="actions">

                    <form method="POST">

                        <input type="hidden" name="action" value="toggle">
                        <input type="hidden" name="id" value="<?= (int) $task['id'] ?>">

                        <button class="complete-btn">
                            <?= $task['is_completed'] ? 'Undo' : 'Complete' ?>
                        </button>

                    </form>

                    <form method="POST">

                        <input type="hidden" name="action" value="delete">
                        <input type="hidden" name="id" value="<?= (int) $task['id'] ?>">

                        <button class="delete-btn">
                            Delete
                        </button>

                    </form>

                </div>

            </div>

        <?php endforeach; ?>

    <?php endif; ?>

</div>

</body>
</html>