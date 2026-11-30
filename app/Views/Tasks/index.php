<?php

echo "
<table class=\"task-table\">
<thead>
    <tr>
        <th>Titre</th>
        <th>Statut</th>
        <th>Priorité</th>
        <th>Date d'échéance</th>
        <th>Actions</th>
    </tr>
</thead>
<tbody>
    <?php foreach (\$tasks as \$task): ?>
        <tr>
            <td><?php echo htmlspecialchars($task->getTitre()); ?></td>
            <td><?php echo htmlspecialchars($task->getStatus()); ?></td>
            <td><?php echo htmlspecialchars($task->getPriority()); ?></td>
            <td><?php echo htmlspecialchars($task->getDueDate()); ?></td>
            <td>
                <a href=\"edit.php?id=<?php echo $task->getId(); ?>\" class=\"btn btn-edit\">Modifier</a>
                <a href=\"delete.php?id=<?php echo $task->getId(); ?>\" class=\"btn btn-delete\">Supprimer</a>
            </td>
        </tr>
    <?php endforeach; ?>
</tbody>
</table>";