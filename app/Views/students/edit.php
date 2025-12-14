<?php if (!empty($_SESSION['error'])): ?>
    <div class="mb-4 p-3 rounded bg-red-100 text-red-700 text-sm">
        <?= htmlspecialchars($_SESSION['error'], ENT_QUOTES, 'UTF-8') ?>
    </div>
    <?php unset($_SESSION['error']); ?>
<?php endif; ?>

<form action="/students/<?= $student['student_id'] ?>/update" method="post"
      enctype="multipart/form-data"
      class="space-y-4 bg-white p-4 rounded shadow-sm">
    <div>
        <label class="block text-sm font-medium mb-1">MSSV</label>
        <input type="text" name="student_code"
               class="border rounded w-full px-3 py-2 text-sm"
               value="<?= htmlspecialchars($student['student_code']) ?>"
               required>
    </div>

    <div>
        <label class="block text-sm font-medium mb-1">Tên sinh viên</label>
        <input type="text" name="student_name"
               class="border rounded w-full px-3 py-2 text-sm"
               value="<?= htmlspecialchars($student['student_name']) ?>"
               required>
    </div>

    <div>
        <label class="block text-sm font-medium mb-1">Email</label>
        <input type="email" name="student_email"
               class="border rounded w-full px-3 py-2 text-sm"
               value="<?= htmlspecialchars($student['student_email'] ?? '') ?>">
    </div>

    <div>
        <label class="block text-sm font-medium mb-1">Số điện thoại</label>
        <input type="text" name="student_phone"
               class="border rounded w-full px-3 py-2 text-sm"
               value="<?= htmlspecialchars($student['student_phone'] ?? '') ?>">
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
        <label class="block text-sm font-medium mb-1">Ảnh hiện tại</label>
        <?php if (!empty($student['student_avatar'])): ?>
            <?php $mime = htmlspecialchars($student['student_avatar_mime'] ?? 'image/jpeg', ENT_QUOTES, 'UTF-8'); ?>
            <div class="mb-2">
                <img src="data:<?= $mime ?>;base64,<?= $student['student_avatar'] ?>" alt="avatar" style="width:80px;height:80px;object-fit:cover;border-radius:6px;">
            </div>
        <?php else: ?>
            <div class="mb-2">
                <img src="/public/default-avatar.png" alt="no-avatar" style="width:80px;height:80px;object-fit:cover;border-radius:6px;">
            </div>
        <?php endif; ?>
    </div>
    <div>
        <label class="block text-sm font-medium mb-1">Thay ảnh đại diện (nếu muốn)</label>
        <input type="file" name="student_avatar" accept="image/*" class="border rounded w-full px-3 py-2 text-sm">
        <p class="text-xs text-slate-500 mt-1">Bỏ trống để giữ ảnh cũ.</p>
    </div>
    <div class="flex items-center gap-2">
        <button type="submit"
                class="px-4 py-2 bg-blue-600 text-white rounded text-sm hover:bg-blue-700">
            Cập nhật
        </button>
        <a href="/students" class="text-sm text-slate-600 hover:underline">Hủy</a>
    </div>
</form>
