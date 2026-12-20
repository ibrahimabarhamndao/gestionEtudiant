<?php
require_once 'datas.php';

$errors = [];
if (isset($_POST["ajout"])) {
    if (empty(trim($_POST["nom"]))) {
        $errors["nom"] = "Le nom de la filière est obligatoire.";
    } else {
        foreach ($_SESSION["filieres"] as $filiere) {
            if ($filiere["nom"] == trim($_POST["nom"])) {
                $errors["nom"] = "Cette filière existe déjà.";
            }
        }
    }
    if (empty(trim($_POST["code"]))) {
        $errors["code"] = "Le code est obligatoire.";
    } else {
        foreach ($_SESSION["filieres"] as $filiere) {
            if ($filiere["code"] == trim($_POST["code"])) {
                $errors["code"] = "Ce code est déjà utilisé.";
            }
        }
    }

    if (empty($errors)) {
        $_SESSION["filieres"][] = [
            "nom" => trim($_POST["nom"]),
            "code" => trim($_POST["code"])
        ];
        header("Location: listefiliere.php");
        exit;
    }
}


?>
<!DOCTYPE html>
<html lang="fr">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Ajouter une filière</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link rel="stylesheet" href="style.css">

</head>

<body class="min-h-screen bg-slate-100 text-slate-800 antialiased font-[Arial,sans-serif]">
    <?php require_once 'nav.php'; ?>

    <main class="flex w-[90%] max-w-[900px] my-[30px] mx-auto min-h-[calc(100vh-4rem)] items-center justify-center px-4 py-10 border border-black">
        <form action="ajoutFiliere.php" method="post" novalidate
            class="w-full max-w-md rounded-2xl border border-slate-200 bg-white p-6 shadow-sm sm:p-8">
            <div class="mb-6">
                <h1 class="text-2xl font-bold tracking-tight text-slate-900">
                    Ajouter une filière
                </h1>
                <p class="mt-1 text-sm text-slate-500">
                    Renseignez les informations de la nouvelle filière.
                </p>
            </div>

            <div class="space-y-5">
                <!-- Nom de la filière -->
                <div>
                    <label for="nom" class="mb-1.5 block text-sm font-medium text-slate-700">
                        Nom de la filière
                    </label>
                    <input type="text" name="nom" id="nom" value="<?= htmlspecialchars($_POST["nom"] ?? "") ?>" placeholder="Ex. Génie Logiciel"
                        class="block mt-[5px] w-full rounded-lg border px-3.5 py-2.5 text-sm text-slate-900 placeholder-slate-400 transition focus:outline-none focus:ring-2 <?= isset($errors["nom"]) ? 'border-red-500 focus:border-red-500 focus:ring-red-200' : 'border-slate-300 focus:border-emerald-600 focus:ring-emerald-200' ?>">
                    <?php if (!empty($errors["nom"])): ?>
                        <p class="mt-1.5 text-xs font-medium text-red-600">
                            <?= htmlspecialchars($errors["nom"]) ?>
                        </p>
                    <?php endif; ?>
                </div>

                <!-- Code -->
                <div>
                    <label for="code" class="mb-1.5 block text-sm font-medium text-slate-700">
                        Code
                    </label>
                    <input type="text" name="code" id="code" value="<?= htmlspecialchars($_POST["code"] ?? "") ?>" placeholder="Ex. GL"
                        class="block mt-[5px] w-full rounded-lg border px-3.5 py-2.5 text-sm text-slate-900 placeholder-slate-400 transition focus:outline-none focus:ring-2 <?= isset($errors["code"]) ? 'border-red-500 focus:border-red-500 focus:ring-red-200' : 'border-slate-300 focus:border-emerald-600 focus:ring-emerald-200' ?>">
                    <?php if (!empty($errors["code"])): ?>
                        <p class="mt-1.5 text-xs font-medium text-red-600">
                            <?= htmlspecialchars($errors["code"]) ?>
                        </p>
                    <?php endif; ?>
                </div>
            </div>

            <button
                type="submit"
                name="ajout"
                class="mt-6 w-full cursor-pointer rounded-lg bg-emerald-800 px-4 py-2.5 text-sm font-semibold text-white shadow-sm transition hover:bg-emerald-900 focus:outline-none focus:ring-2 focus:ring-emerald-500 focus:ring-offset-2">
                Enregistrer
            </button>
        </form>
    </main>
</body>

</html>