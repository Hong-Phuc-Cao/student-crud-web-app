<?php if (!empty($_SESSION['error'])): ?>
    <div class="mb-4 p-3 rounded bg-red-100 text-red-700 text-sm">
        <?= htmlspecialchars($_SESSION['error'], ENT_QUOTES, 'UTF-8') ?>
    </div>
    <?php unset($_SESSION['error']); ?>
<?php endif; ?>
<form action="/classes" method="post" class="space-y-4 bg-white p-4 rounded shadow-sm">

    <!-- Class code -->
    <div>
        <label class="block text-sm font-medium mb-1">Mã lớp</label>
        <input type="text" name="class_code"
               class="border rounded w-full px-3 py-2 text-sm"
               required>
    </div>

    <!-- Course select -->
    <div>
        <label class="block text-sm font-medium mb-1">Khóa học</label>
        <select name="course_id"
                class="border rounded w-full px-3 py-2 text-sm"
                required>
            <option value="">-- Chọn khóa học --</option>
            <?php if (!empty($courses)): ?>
                <?php foreach ($courses as $course): ?>
                    <option value="<?= (int)$course['course_id'] ?>">
                        <?= htmlspecialchars($course['course_name']) ?>
                    </option>
                <?php endforeach; ?>
            <?php endif; ?>
        </select>
    </div>

    <!-- Major select -->
    <div>
        <label class="block text-sm font-medium mb-1">Ngành</label>
        <select name="major_id"
                class="border rounded w-full px-3 py-2 text-sm"
                required>
            <option value="">-- Chọn ngành --</option>
            <?php if (!empty($majors)): ?>
                <?php foreach ($majors as $major): ?>
                    <option value="<?= (int)$major['major_id'] ?>">
                        <?= htmlspecialchars($major['major_name']) ?>
                    </option>
                <?php endforeach; ?>
            <?php endif; ?>
        </select>
    </div>

    <div class="flex items-center gap-2">
        <button type="submit"
                class="px-4 py-2 bg-green-600 text-white rounded text-sm hover:bg-green-700">
            Thêm
        </button>
        <a href="/classes" class="text-sm text-slate-600 hover:underline">
            Hủy
        </a>
    </div>
</form>
