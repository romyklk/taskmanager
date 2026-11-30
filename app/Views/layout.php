<!DOCTYPE html>
<html lang="fr">
 
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Liste des tâches - Gestionnaire de Tâches</title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css">
    <link rel="stylesheet" href="style.css">
</head>
 
<body>
    <header>
        <div class="container">
            <h1><i class="fas fa-clipboard-list"></i> Gestionnaire de Tâches</h1>
            <nav>
                <a href="index.html">Toutes les tâches</a>
                <a href="form.html">Nouvelle tâche</a>
            </nav>
        </div>
    </header>
 
    <main class="container">
        <?php echo $content; ?>
    </main>
 
    <footer>
        <div class="container">
            <p>&copy; 2025 - Gestionnaire de Tâches MVC - Formation PHP OO</p>
        </div>
    </footer>
</body>
 
</html>