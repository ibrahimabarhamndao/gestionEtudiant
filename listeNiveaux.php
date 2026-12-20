<?php
require_once 'datas.php';


$errors = [];
if (isset($_POST["ajout"])) {
    if (empty(trim($_POST["nom"]))) {
        $errors["nom"] = "Le nom du niveau est obligatoire.";
    } else {
        foreach ($_SESSION["niveaux"] as $niveau) {
            if ($niveau["nom"] == trim($_POST["nom"])) {
                $errors["nom"] = "Ce niveau existe déjà.";
            }
        }
    }
   

    if (empty($errors)) {
        $_SESSION["niveaux"][] = [
            "nom" => trim($_POST["nom"]),
        ];
        header("Location: listeNiveaux.php");
        exit;
    }
}

?>
<!DOCTYPE html>
<html lang="fr">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Niveaux</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link rel="stylesheet" href="style.css">

</head>

<body class="min-h-screen bg-slate-100 text-slate-800 antialiased font-[Arial,sans-serif]">

    <?php require_once 'nav.php'; ?>

    <main class="w-[90%] max-w-4xl my-[30px] mx-auto px-4 py-8 border border-black">
        <div class="mb-6">
            <h1 class="text-2xl font-bold text-gray-900">Niveaux</h1>
            <p class="text-sm text-gray-500"><?= count($_SESSION["niveaux"]) ?> niveaux</p>
        </div>

        <div class="overflow-x-auto bg-white rounded-xl shadow-sm border border-gray-200">
            <table class="w-full text-left border-collapse">
                <thead class="bg-slate-50 border-b border-gray-200">
                    <tr>
                        <th colspan="2" class="p-4 font-normal">
                            <form action="" method="post" novalidate class="flex flex-col sm:flex-row gap-3 sm:items-start">
                                <div class="flex-1">
                                    <input
                                        type="text"
                                        name="nom"
                                        id="nom"
                                        value="<?= htmlspecialchars($_POST["nom"] ?? "") ?>"
                                        placeholder="Nom du niveau (Ex. Licence 1)"
                                        class="block w-full rounded-lg border px-3.5 py-2 text-sm text-slate-900 placeholder-slate-400 bg-white transition focus:outline-none focus:ring-2 <?= isset($errors["nom"]) ? 'border-red-500 focus:border-red-500 focus:ring-red-200' : 'border-slate-300 focus:border-emerald-600 focus:ring-emerald-200' ?>">
                                    <?php if (!empty($errors["nom"])): ?>
                                        <p class="mt-1 text-xs font-medium text-red-600">
                                            <?= htmlspecialchars($errors["nom"]) ?>
                                        </p>
                                    <?php endif; ?>
                                </div>
                                <button
                                    type="submit"
                                    name="ajout"
                                    class="cursor-pointer rounded-lg bg-emerald-800 px-4 py-2 text-sm font-semibold text-white shadow-sm transition hover:bg-emerald-900 focus:outline-none focus:ring-2 focus:ring-emerald-500 focus:ring-offset-2 whitespace-nowrap">
                                    Ajouter
                                </button>
                            </form>
                        </th>
                    </tr>
                    <tr class="text-xs font-semibold uppercase tracking-wider text-gray-500 border-b border-gray-200">
                        <th class="px-4 py-3">Niveau</th>
                        <th class="px-4 py-3 text-right">Classes</th>
                    </tr>
                </thead>

                <tbody class="divide-y divide-gray-200">
                    <?php if (empty($_SESSION["niveaux"])): ?>
                        <tr>
                            <td colspan="2" class="p-6 text-center text-sm text-gray-500">
                                Aucun niveau pour le moment.
                            </td>
                        </tr>
                    <?php else: ?>
                        <?php foreach ($_SESSION["niveaux"] as $niveau): ?>
                            <?php
                            $nb = 0;
                            foreach ($_SESSION["classes"] as $classe) {
                                if ($classe["niveau"] == $niveau["nom"]) {
                                    $nb++;
                                }
                            }
                            ?>
                            <tr class="hover:bg-gray-50 transition">
                                <td class="p-4 text-base font-semibold text-gray-900">
                                    <?= htmlspecialchars($niveau["nom"]) ?>
                                </td>
                                <td class="p-4 text-sm text-gray-500 text-right">
                                    <?= $nb ?> classe<?= $nb > 1 ? "s" : "" ?>
                                </td>
                            </tr>
                        <?php endforeach; ?>
                    <?php endif; ?>
                </tbody>
            </table>
        </div>
    </main>
</body>

</html>