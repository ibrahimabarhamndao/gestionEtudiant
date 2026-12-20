<?php require_once 'datas.php'; ?>
<!DOCTYPE html>
<html lang="fr">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Classes</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link rel="stylesheet" href="style.css">

</head>

<body class="min-h-screen bg-slate-100 text-slate-800 antialiased font-[Arial,sans-serif]">

    <?php require_once 'nav.php'; ?>
    <main class="w-[90%] max-w-4xl my-[30px] mx-auto px-4 py-8 border border-black">
        <div class="flex items-center justify-between mb-6">
            <div>
                <h1 class="text-2xl font-bold text-gray-900">Classes</h1>
                <p class="text-sm text-gray-500"><?= count($_SESSION["classes"]) ?> classes</p>
            </div>
            <a href="ajoutClasse.php" class="px-4 py-2 bg-emerald-900 hover:bg-emerald-800 text-white text-sm font-medium rounded-lg transition">Ajouter une classe</a>
        </div>

        <?php if (empty($_SESSION["classes"])): ?>
            <p class="bg-white rounded-xl shadow-sm border border-gray-200 p-6 text-center text-sm text-gray-500">Aucune classe pour le moment.</p>
        <?php else: ?>
            <div class="grid grid-cols-1 gap-4 sm:grid-cols-2 lg:grid-cols-3">
                <?php foreach ($_SESSION["classes"] as $classe): ?>
                    <div class="bg-white rounded-xl shadow-sm border border-gray-200 p-4 hover:bg-gray-50 transition">
                        <h2 class="text-base font-semibold text-gray-900"><?= htmlspecialchars($classe["nom"]) ?></h2>
                        <p class="mt-1 text-sm text-gray-500"><?= htmlspecialchars($classe["filiere"]) ?></p>
                        <span class="mt-3 inline-block rounded-full bg-emerald-100 px-2.5 py-0.5 text-xs font-medium text-emerald-900"><?= htmlspecialchars($classe["niveau"]) ?></span>
                    </div>
                <?php endforeach; ?>
            </div>
        <?php endif; ?>
    </main>
</body>

</html>