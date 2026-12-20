<?php require_once 'datas.php'; ?>
<!DOCTYPE html>
<html lang="fr">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Filières</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link rel="stylesheet" href="style.css">


</head>

<body class="min-h-screen bg-slate-100 text-slate-800 antialiased font-[Arial,sans-serif]">

    <?php require_once 'nav.php'; ?>
    <main class="w-[90%] max-w-4xl my-[30px] mx-auto px-4 py-8 border border-black">
        <div class="flex items-center justify-between mb-6">
            <div>
                <h1 class="text-2xl font-bold text-gray-900">Filières</h1>
                <p class="text-sm text-gray-500"><?= count($_SESSION["filieres"]) ?> filières</p>
            </div>
            <a href="ajoutFiliere.php" class="px-4 py-2 bg-emerald-900 hover:bg-emerald-800 text-white text-sm font-medium rounded-lg transition">Ajouter une filière</a>
        </div>

        <?php if (empty($_SESSION["filieres"])): ?>
            <p class="bg-white rounded-xl shadow-sm border border-gray-200 p-6 text-center text-sm text-gray-500">Aucune filière pour le moment.</p>
        <?php else: ?>
            <div class="grid grid-cols-1 gap-4 sm:grid-cols-2">
                <?php foreach ($_SESSION["filieres"] as $filiere): ?>
                    <?php
                    $nb = 0;
                    foreach ($_SESSION["classes"] as $classe) {
                        if ($classe["filiere"] == $filiere["nom"]) {
                            $nb++;
                        }
                    }
                    ?>
                    <div class="bg-white rounded-xl shadow-sm border border-gray-200 p-4 flex items-center gap-4 hover:bg-gray-50 transition">
                        <span class="flex h-12 w-12 shrink-0 items-center justify-center rounded-lg bg-emerald-900 text-sm font-bold text-white"><?= htmlspecialchars($filiere["code"]) ?></span>
                        <div>
                            <h2 class="text-base font-semibold text-gray-900"><?= htmlspecialchars($filiere["nom"]) ?></h2>
                            <p class="text-sm text-gray-500"><?= $nb ?> classe<?= $nb > 1 ? "s" : "" ?></p>
                        </div>
                    </div>
                <?php endforeach; ?>
            </div>
        <?php endif; ?>
    </main>
</body>

</html>