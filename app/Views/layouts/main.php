<!doctype html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <title><?= $title ?? 'Student CRUD' ?></title>

    <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="bg-slate-100 min-h-screen">
    <div class="max-w-5xl mx-auto py-8">
        <h1 class="text-2xl font-semibold mb-6">
            <?= $title ?? 'Student CRUD' ?>
        </h1>

        <?= $content ?>
    </div>
</body>
</html>
