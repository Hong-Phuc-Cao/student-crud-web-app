<?php if (!empty($_SESSION['error'])): ?>
    <div class="mb-4 p-3 rounded bg-red-100 text-red-700 text-sm">
        <?= htmlspecialchars($_SESSION['error'], ENT_QUOTES, 'UTF-8') ?>
    </div>
    <?php unset($_SESSION['error']); ?>
<?php endif; ?>
<form action="/classes/<?= $class['class_id'] ?>/update"
      method="post"
      class="space-y-4 bg-white p-4 rounded shadow-sm">

    <!-- Class code -->
    <div>
        <label class="block text-sm font-medium mb-1">Mã lớp</label>
        <input type="text" name="class_code"
               class="border rounded w-full px-3 py-2 text-sm"
               value="<?= htmlspecialchars($class['class_code']) ?>"
               required>
    </div>

    <!-- Course select -->
    <div>
        <label class="block text-sm font-medium mb-1">Khóa học</label>
        <select name="course_id"
                class="border rounded w-full px-3 py-2 text-sm"
                required>
            <option value="">-- Chọn khóa học --</option>

            <?php foreach ($courses as $course): ?>
                <option value="<?= (int)$course['course_id'] ?>"
                    <?= $course['course_id'] == $class['course_id'] ? 'selected' : '' ?>>
                    <?= htmlspecialchars($course['course_name']) ?>
                </option>
            <?php endforeach; ?>
        </select>
    </div>

    <!-- Major select -->
    <div>
        <label class="block text-sm font-medium mb-1">Ngành</label>
        <select name="major_id"
                class="border rounded w-full px-3 py-2 text-sm"
                required>
            <option value="">-- Chọn ngành --</option>

            <?php foreach ($majors as $major): ?>
                <option value="<?= (int)$major['major_id'] ?>"
                    <?= $major['major_id'] == $class['major_id'] ? 'selected' : '' ?>>
                    <?= htmlspecialchars($major['major_name']) ?>
                </option>
            <?php endforeach; ?>
        </select>
    </div>

    <div class="flex items-center gap-2">
        <button type="submit"
                class="px-4 py-2 bg-blue-600 text-white rounded text-sm hover:bg-blue-700">
            Cập nhật
        </button>

        <a href="/classes" class="text-sm text-slate-600 hover:underline">
            Hủy
        </a>
    </div>
</form>
