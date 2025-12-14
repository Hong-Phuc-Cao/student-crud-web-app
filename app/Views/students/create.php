<?php if (!empty($_SESSION['error'])): ?>
    <div class="mb-4 p-3 rounded bg-red-100 text-red-700 text-sm">
        <?= htmlspecialchars($_SESSION['error'], ENT_QUOTES, 'UTF-8') ?>
    </div>
    <?php unset($_SESSION['error']); ?>
<?php endif; ?>

<form action="/students" enctype="multipart/form-data" method="post"
      class="space-y-4 bg-white p-4 rounded shadow-sm">

    <div>
        <label class="block text-sm font-medium mb-1">MSSV</label>
        <input type="text" name="student_code"
               class="border rounded w-full px-3 py-2 text-sm"
               required>
    </div>

    <div>
        <label class="block text-sm font-medium mb-1">Tên sinh viên</label>
        <input type="text" name="student_name"
               class="border rounded w-full px-3 py-2 text-sm"
               required>
    </div>

    <div>
        <label class="block text-sm font-medium mb-1">Email</label>
        <input type="email" name="student_email"
               class="border rounded w-full px-3 py-2 text-sm">
    </div>

    <div>
        <label class="block text-sm font-medium mb-1">Số điện thoại</label>
        <input type="text" name="student_phone"
               class="border rounded w-full px-3 py-2 text-sm">
    </div>

    <div>
        <label class="block text-sm font-medium mb-1">Lớp</label>
        <select name="class_id"
                class="border rounded w-full px-3 py-2 text-sm"
                required>
            <option value="">-- Chọn lớp --</option>

            <?php if (!empty($classes)): ?>
                <?php foreach ($classes as $class): ?>
                    <option value="<?= (int)$class['class_id'] ?>">
                        <?= htmlspecialchars($class['class_code']) ?>
                    </option>
                <?php endforeach; ?>
            <?php endif; ?>
        </select>
    </div>

    <div>
        <label class="block text-sm font-medium mb-1">Ảnh đại diện</label>
        <input type="file" name="student_avatar"
               class="border rounded w-full px-3 py-2 text-sm"
               accept="image/*">
    </div>

    <div class="flex items-center gap-2">
        <button type="submit"
                class="px-4 py-2 bg-green-600 text-white rounded text-sm hover:bg-green-700">
            Thêm
        </button>
        <a href="/students" class="text-sm text-slate-600 hover:underline">Hủy</a>
    </div>

</form>
