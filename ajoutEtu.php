<?php
require_once 'datas.php';

$errors = [];
if (isset($_POST["ajout"])) {
    if (empty(trim($_POST["prenom"]))) {
        $errors["prenom"] = "Le prénom est obligatoire.";
    }
    if (empty(trim($_POST["nom"]))) {
        $errors["nom"] = "Le nom est obligatoire.";
    }
    if (empty(trim($_POST["email"]))) {
        $errors["email"] = "L'email est obligatoire.";
    } elseif (!filter_var(trim($_POST["email"]), FILTER_VALIDATE_EMAIL)) {
        $errors["email"] = "L'adresse email n'est pas valide.";
    }

    if (empty($errors)) {
        $_SESSION["etudiants"][] = [
            "nom" => trim($_POST["nom"]),
            "prenom" => trim($_POST["prenom"]),
            "email" => trim($_POST["email"])
        ];
        header("Location: listeEtu.php");
        exit;
    }
}
?>
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Inscrire un étudiant</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link rel="stylesheet" href="style.css">

</head>
<body class="min-h-screen bg-slate-100 text-slate-800 antialiased">
    <?php require_once 'nav.php'; ?>

    <main class="flex min-h-[calc(100vh-4rem)] items-center justify-center px-4 py-10">
        <form action="ajoutEtu.php" method="post" novalidate
              class="w-full max-w-md rounded-2xl border border-slate-200 bg-white p-6 shadow-sm sm:p-8">
            <div class="mb-6">
                <h1 class="text-2xl font-bold tracking-tight text-slate-900">
                    Inscrire un étudiant
                </h1>
                <p class="mt-1 text-sm text-slate-500">
                    Remplissez les informations pour ajouter un nouvel étudiant.
                </p>
            </div>

            <div class="space-y-5">
                <!-- Prénom -->
                <div>
                    <label for="prenom" class="mb-1.5 block text-sm font-medium text-slate-700">
                        Prénom
                    </label>
                    <input
                        type="text"
                        name="prenom"
                        id="prenom"
                        value="<?= htmlspecialchars($_POST["prenom"] ?? "") ?>"
                        placeholder="Ex. Sidy"
                        class="w-full rounded-lg border px-3.5 py-2.5 text-sm text-slate-900 placeholder-slate-400 transition focus:outline-none focus:ring-2 <?= isset($errors["prenom"]) ? 'border-red-500 focus:border-red-500 focus:ring-red-200' : 'border-slate-300 focus:border-emerald-600 focus:ring-emerald-200' ?>"
                    >
                    <?php if (!empty($errors["prenom"])): ?>
                        <p class="mt-1.5 text-xs font-medium text-red-600">
                            <?= htmlspecialchars($errors["prenom"]) ?>
                        </p>
                    <?php endif; ?>
                </div>

                <!-- Nom -->
                <div>
                    <label for="nom" class="mb-1.5 block text-sm font-medium text-slate-700">
                        Nom
                    </label>
                    <input
                        type="text"
                        name="nom"
                        id="nom"
                        value="<?= htmlspecialchars($_POST["nom"] ?? "") ?>"
                        placeholder="Ex. Ndao"
                        class="w-full rounded-lg border px-3.5 py-2.5 text-sm text-slate-900 placeholder-slate-400 transition focus:outline-none focus:ring-2 <?= isset($errors["nom"]) ? 'border-red-500 focus:border-red-500 focus:ring-red-200' : 'border-slate-300 focus:border-emerald-600 focus:ring-emerald-200' ?>"
                    >
                    <?php if (!empty($errors["nom"])): ?>
                        <p class="mt-1.5 text-xs font-medium text-red-600">
                            <?= htmlspecialchars($errors["nom"]) ?>
                        </p>
                    <?php endif; ?>
                </div>

                <!-- Email -->
                <div>
                    <label for="email" class="mb-1.5 block text-sm font-medium text-slate-700">
                        Email
                    </label>
                    <input
                        type="email"
                        name="email"
                        id="email"
                        value="<?= htmlspecialchars($_POST["email"] ?? "") ?>"
                        placeholder="etudiant@exemple.com"
                        class="w-full rounded-lg border px-3.5 py-2.5 text-sm text-slate-900 placeholder-slate-400 transition focus:outline-none focus:ring-2 <?= isset($errors["email"]) ? 'border-red-500 focus:border-red-500 focus:ring-red-200' : 'border-slate-300 focus:border-emerald-600 focus:ring-emerald-200' ?>"
                    >
                    <?php if (!empty($errors["email"])): ?>
                        <p class="mt-1.5 text-xs font-medium text-red-600">
                            <?= htmlspecialchars($errors["email"]) ?>
                        </p>
                    <?php endif; ?>
                </div>
            </div>

            <button
                type="submit"
                name="ajout"
                class="mt-6 w-full cursor-pointer rounded-lg bg-emerald-800 px-4 py-2.5 text-sm font-semibold text-white shadow-sm transition hover:bg-emerald-900 focus:outline-none focus:ring-2 focus:ring-emerald-500 focus:ring-offset-2"
            >
                Enregistrer
            </button>
        </form>
    </main>
</body>
</html>