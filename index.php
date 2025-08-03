<?php
session_start();

// Initialiser les tâches dans la session si elles n'existent pas
if (!isset($_SESSION['tasks'])) {
    $_SESSION['tasks'] = [];
}

// Fonction pour obtenir les tâches par priorité
function getTasksByPriority($priority) {
    global $_SESSION;
    $tasks = [];
    foreach ($_SESSION['tasks'] as $task) {
        if ($task['priority'] === $priority && !$task['completed']) {
            $tasks[] = $task;
        }
    }
    // Trier par date de création (plus récent en premier)
    usort($tasks, function($a, $b) {
        return strtotime($b['created_at']) - strtotime($a['created_at']);
    });
    return $tasks;
}

// Fonction pour afficher une tâche
function displayTask($task) {
    $checked = $task['completed'] ? 'checked' : '';
    $completedClass = $task['completed'] ? 'completed' : '';
    
    echo '<div class="task-item ' . $completedClass . '" data-id="' . $task['id'] . '">';
    echo '<input type="checkbox" class="task-checkbox" ' . $checked . ' onchange="toggleTask(' . $task['id'] . ')">';
    echo '<span class="task-description">' . htmlspecialchars($task['description']) . '</span>';
    echo '<span class="task-date">' . date('d/m/Y H:i', strtotime($task['created_at'])) . '</span>';
    echo '</div>';
}
?>
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>TodoList Collaborative</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
    <div class="container">
        <header>
            <h1>TodoList W.A.D</h1>
        </header>

        <!-- Formulaire d'ajout -->
        <div class="add-task-form">
            <h2>Ajouter une tâche</h2>
            <form action="traitement.php" method="POST">
                <input type="text" name="task_description" placeholder="Description..." required>
                <select name="priority" required>
                    <option value="">Priorité</option>
                    <option value="urgent">Urgent</option>
                    <option value="moins_urgent">Moins urgent</option>
                    <option value="osef">Osef</option>
                </select>
                <button type="submit" name="action" value="add">Ajouter</button>
            </form>
        </div>

        <!-- 3 colonnes -->
        <div class="columns-container">
            <!-- Urgent -->
            <div class="column urgent-column">
                <h3>Urgent</h3>
                <div class="tasks-list" id="urgent-tasks">
                    <?php
                    $urgentTasks = getTasksByPriority('urgent');
                    foreach ($urgentTasks as $task) {
                        displayTask($task);
                    }
                    ?>
                </div>
            </div>

            <!-- Moins urgent -->
            <div class="column moins-urgent-column">
                <h3>Moins urgent</h3>
                <div class="tasks-list" id="moins-urgent-tasks">
                    <?php
                    $moinsUrgentTasks = getTasksByPriority('moins_urgent');
                    foreach ($moinsUrgentTasks as $task) {
                        displayTask($task);
                    }
                    ?>
                </div>
            </div>

            <!-- Osef -->
            <div class="column osef-column">
                <h3>Osef</h3>
                <div class="tasks-list" id="osef-tasks">
                    <?php
                    $osefTasks = getTasksByPriority('osef');
                    foreach ($osefTasks as $task) {
                        displayTask($task);
                    }
                    ?>
                </div>
            </div>
        </div>
    </div>
    
    <!-- partie js --------------------------------------------------------------- -->
</body>
</html>