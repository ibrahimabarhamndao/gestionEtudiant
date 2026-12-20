<?php require_once 'datas.php'; ?>
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Niveaux</title>
    <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="min-h-screen bg-slate-100 text-slate-800 antialiased font-[Arial,sans-serif]">

    <?php require_once 'nav.php'; ?>
<main class="w-[90%] max-w-4xl my-[30px] mx-auto px-4 py-8 border border-black">
    <div class="flex items-center justify-between mb-6">
        <div>
            <h1 class="text-2xl font-bold text-gray-900">Niveaux</h1>
            <p class="text-sm text-gray-500"><?= count($_SESSION["niveaux"]) ?> niveaux</p>
        </div>
        <a href="ajoutNiveau.php" class="px-4 py-2 bg-emerald-900 hover:bg-emerald-800 text-white text-sm font-medium rounded-lg transition">Ajouter un niveau</a>
    </div>

    <?php if (empty($_SESSION["niveaux"])): ?>
        <p class="bg-white rounded-xl shadow-sm border border-gray-200 p-6 text-center text-sm text-gray-500">Aucun niveau pour le moment.</p>
    <?php else: ?>
        <ul class="bg-white rounded-xl shadow-sm border border-gray-200 divide-y divide-gray-200">
            <?php foreach ($_SESSION["niveaux"] as $niveau): ?>
                <?php
                $nb = 0;
                foreach ($_SESSION["classes"] as $classe) {
                    if ($classe["niveau"] == $niveau["nom"]) {
                        $nb++;
                    }
                }
                ?>
                <li class="p-4 flex items-center justify-between hover:bg-gray-50 transition">
                    <div class="flex items-center gap-3">
                        <h2 class="text-base font-semibold text-gray-900"><?= htmlspecialchars($niveau["nom"]) ?></h2>
                        <span class="rounded-full bg-emerald-100 px-2.5 py-0.5 text-xs font-medium text-emerald-900"><?= htmlspecialchars($niveau["cycle"]) ?></span>
                    </div>
                    <p class="text-sm text-gray-500"><?= $nb ?> classe<?= $nb > 1 ? "s" : "" ?></p>
                </li>
            <?php endforeach; ?>
        </ul>
    <?php endif; ?>
</main>
</body>
</html>
