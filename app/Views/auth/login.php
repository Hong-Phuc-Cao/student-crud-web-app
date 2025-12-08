<?php
use StudentCRUDApp\Src\Core\Session;
use StudentCRUDApp\Src\Core\Security;
use StudentCRUDApp\Src\Core\Csrf;

Session::start();
$error   = Session::flash('error');
$success = Session::flash('success');
?>
<!doctype html>
<html lang="vi">
<head>
    <meta charset="UTF-8">
    <title>Đăng nhập hệ thống</title>
    <!-- Nếu bạn đã nhúng Tailwind ở layout chung thì có thể bỏ dòng dưới -->
   <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="min-h-screen bg-gray-100 flex items-center justify-center">
<div class="w-full max-w-md bg-white shadow-lg rounded-xl p-8">
    <h1 class="text-2xl font-bold text-center text-gray-800 mb-6">
        Đăng nhập hệ thống sinh viên
    </h1>

    <?php if ($error): ?>
        <div class="mb-4 rounded-lg bg-red-100 text-red-700 px-4 py-3 text-sm">
            <?= Security::e($error) ?>
        </div>
    <?php endif; ?>

    <?php if ($success): ?>
        <div class="mb-4 rounded-lg bg-emerald-100 text-emerald-700 px-4 py-3 text-sm">
            <?= Security::e($success) ?>
        </div>
    <?php endif; ?>

    <form method="post" action="/login" class="space-y-4">
        <?= Csrf::field() ?>
        <div>
            <label class="block text-sm font-medium text-gray-700 mb-1">
                Email sinh viên
            </label>
            <input
                type="email"
                name="student_email"
                required
                class="w-full rounded-lg border border-gray-300 px-3 py-2 text-sm focus:outline-none focus:ring-2 focus:ring-indigo-500 focus:border-indigo-500"
                placeholder="vd: b2301111@sv.yourschool.edu"
            >
        </div>

        <div>
            <label class="block text-sm font-medium text-gray-700 mb-1">
                Mật khẩu
            </label>
            <input
                type="password"
                name="student_password"
                required
                class="w-full rounded-lg border border-gray-300 px-3 py-2 text-sm focus:outline-none focus:ring-2 focus:ring-indigo-500 focus:border-indigo-500"
                placeholder="Nhập mật khẩu"
            >
        </div>

        <button
            type="submit"
            class="w-full py-2.5 rounded-lg bg-indigo-600 text-white text-sm font-semibold hover:bg-indigo-700 transition"
        >
            Đăng nhập
        </button>

        <p class="text-xs text-center text-gray-500 mt-3">
            Chưa có tài khoản?
            <a href="/register" class="text-indigo-600 hover:underline">Đăng ký</a>
        </p>
    </form>
</div>

</body>
</html>
