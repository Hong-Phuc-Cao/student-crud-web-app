<!doctype html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <title><?= $title ?? 'Student CRUD' ?></title>

    <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="bg-slate-100 min-h-screen">

    <!-- Navigation Bar -->
    <nav class="bg-white shadow mb-6 flex space-between">
        <div class="max-w-5xl mx-auto px-4 py-3 flex items-center space-x-6 text-sm">
            <a href="/" class="font-medium text-slate-700 hover:text-blue-600">Trang chủ</a>
            <a href="/students" class="text-slate-600 hover:text-blue-600">Sinh viên</a>
            <a href="/courses" class="text-slate-600 hover:text-blue-600">Khóa</a>
            <a href="/majors" class="text-slate-600 hover:text-blue-600">Ngành</a>
            <a href="/classes" class="text-slate-600 hover:text-blue-600">Lớp</a>
        </div>
        <div class="text-red-500 max-w-5xl mx-auto px-4 py-3 flex items-center space-x-6 text-sm">
            <a href="">Đăng xuất</a>
        </div>
    </nav>

    <div class="max-w-5xl mx-auto py-8">
        <h1 class="text-2xl font-semibold mb-6">
            <?= $title ?? 'Student CRUD' ?>
        </h1>

        <?= $content ?>
    </div>

</body>
</html>
