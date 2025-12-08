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
    <title>Đăng ký tài khoản sinh viên</title>
    <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="min-h-screen bg-gray-100 flex items-center justify-center">

<div class="w-full max-w-2xl bg-white shadow-lg rounded-xl p-8">
    <h1 class="text-2xl font-bold text-center text-gray-800 mb-6">
        Đăng ký tài khoản sinh viên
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

    <form method="post"
          action="/register"
          enctype="multipart/form-data"
          class="grid grid-cols-1 md:grid-cols-2 gap-4">
        <?= Csrf::field() ?>

        <div>
            <label class="block text-sm font-medium text-gray-700 mb-1">
                Mã sinh viên
            </label>
            <input
                type="text"
                name="student_code"
                required
                class="w-full rounded-lg border border-gray-300 px-3 py-2 text-sm
                       focus:outline-none focus:ring-2 focus:ring-indigo-500 focus:border-indigo-500"
                placeholder="B2301111"
            >
        </div>

        <div>
            <label class="block text-sm font-medium text-gray-700 mb-1">
                Họ và tên
            </label>
            <input
                type="text"
                name="student_name"
                required
                class="w-full rounded-lg border border-gray-300 px-3 py-2 text-sm
                       focus:outline-none focus:ring-2 focus:ring-indigo-500 focus:border-indigo-500"
                placeholder="Nguyễn Văn A"
            >
        </div>

        <div>
            <label class="block text-sm font-medium text-gray-700 mb-1">
                Email
            </label>
            <input
                type="email"
                name="student_email"
                required
                class="w-full rounded-lg border border-gray-300 px-3 py-2 text-sm
                       focus:outline-none focus:ring-2 focus:ring-indigo-500 focus:border-indigo-500"
                placeholder="a@gmail.com"
            >
        </div>

        <div>
            <label class="block text-sm font-medium text-gray-700 mb-1">
                Số điện thoại
            </label>
            <input
                type="text"
                name="student_phone"
                class="w-full rounded-lg border border-gray-300 px-3 py-2 text-sm
                       focus:outline-none focus:ring-2 focus:ring-indigo-500 focus:border-indigo-500"
                placeholder="0901xxxxxx"
            >
        </div>

        <div>
            <label class="block text-sm font-medium text-gray-700 mb-1">
                Lớp
            </label>
            <select
                name="class_id"
                required
                class="w-full rounded-lg border border-gray-300 px-3 py-2 text-sm bg-white
                       focus:outline-none focus:ring-2 focus:ring-indigo-500 focus:border-indigo-500"
            >
                <option value="">-- Chọn lớp --</option>
                <?php if (!empty($classes)): ?>
                    <?php foreach ($classes as $class): ?>
                        <option value="<?= (int)$class['class_id'] ?>">
                            <?= Security::e($class['class_code']) ?>
                        </option>
                    <?php endforeach; ?>
                <?php endif; ?>
            </select>
        </div>

        <div>
            <label class="block text-sm font-medium text-gray-700 mb-1">
                Ảnh đại diện (avatar)
            </label>
            <input
                type="file"
                name="student_avatar"
                accept="image/*"
                class="block w-full text-sm text-gray-700
                       file:mr-4 file:py-2 file:px-4
                       file:rounded-lg file:border-0
                       file:text-sm file:font-semibold
                       file:bg-indigo-50 file:text-indigo-700
                       hover:file:bg-indigo-100"
            >
            <p class="mt-1 text-xs text-gray-500">
                Chấp nhận các định dạng ảnh phổ biến (jpg, png, webp, ...).
            </p>
        </div>

        <div>
            <label class="block text-sm font-medium text-gray-700 mb-1">
                Mật khẩu
            </label>
            <input
                type="password"
                name="student_password"
                required
                minlength="6"
                class="w-full rounded-lg border border-gray-300 px-3 py-2 text-sm
                       focus:outline-none focus:ring-2 focus:ring-indigo-500 focus:border-indigo-500"
                placeholder="Ít nhất 6 ký tự"
            >
        </div>

        <div>
            <label class="block text-sm font-medium text-gray-700 mb-1">
                Nhập lại mật khẩu
            </label>
            <input
                type="password"
                name="student_password_confirm"
                required
                minlength="6"
                class="w-full rounded-lg border border-gray-300 px-3 py-2 text-sm
                       focus:outline-none focus:ring-2 focus:ring-indigo-500 focus:border-indigo-500"
                placeholder="Nhập lại mật khẩu"
            >
        </div>

        <div class="md:col-span-2 mt-2">
            <button
                type="submit"
                class="w-full py-2.5 rounded-lg bg-indigo-600 text-white text-sm font-semibold
                       hover:bg-indigo-700 transition"
            >
                Đăng ký tài khoản
            </button>

            <p class="text-xs text-center text-gray-500 mt-3">
                Đã có tài khoản?
                <a href="/login" class="text-indigo-600 hover:underline">Đăng nhập</a>
            </p>
        </div>
    </form>
</div>

</body>
</html>
