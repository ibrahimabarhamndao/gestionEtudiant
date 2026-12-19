<?php require_once 'datas.php'; ?>
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Étudiants</title>
    <script src="https://cdn.tailwindcss.com"></script>
        <link rel="stylesheet" href="style.css">

    
</head>
<body class="min-h-screen bg-slate-100 text-slate-800 antialiased">

    <?php require_once 'nav.php'; ?>
<main class="max-w-4xl mx-auto px-4 py-8">
    <div class="flex items-center justify-between mb-6">
        <div>
            <h1 class="text-2xl font-bold text-gray-900">Étudiants</h1>
            <p class="text-sm text-gray-500"><?= count($_SESSION["etudiants"]) ?> inscrits</p>
        </div>
        <a href="ajoutEtu.php" class="px-4 py-2 bg-emerald-900 hover:bg-emerald-800 text-white text-sm font-medium rounded-lg transition">Inscrire un étudiant</a>
    </div>

    <ul class="bg-white rounded-xl shadow-sm border border-gray-200 divide-y divide-gray-200">
        <?php foreach ($_SESSION["etudiants"] as $etudiant): ?>
            <li class="p-4 flex items-center justify-between hover:bg-gray-50 transition">
                <h2 class="text-base font-semibold text-gray-900"><?= htmlspecialchars($etudiant["prenom"]) ?> <?= htmlspecialchars($etudiant["nom"]) ?></h2>
                <p class="text-sm text-gray-500"><?= htmlspecialchars($etudiant["email"]) ?></p>
            </li>
        <?php endforeach; ?>
    </ul>
</main>
</body>
</html>