<table class="task-table">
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
    <?php foreach ($tasks as $task): ?>
        <tr>
            <td><?php echo htmlspecialchars($task['titre']); ?></td>
            <td><?php echo htmlspecialchars($task['statut']); ?></td>
            <td><?php echo htmlspecialchars($task['priorite']); ?></td>
            <td><?php echo htmlspecialchars($task['date_echeance']); ?></td>
            
        </tr>
    <?php endforeach; ?>
<?php echo "</tbody>
</table>"; ?>