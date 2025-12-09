
<div class="mb-4">
    <a href="/students/create"
       class="inline-block px-4 py-2 bg-blue-600 text-white rounded hover:bg-blue-700 text-sm">
        + Thêm
    </a>
</div>

<table class="min-w-full bg-white border border-slate-200 text-sm">
    <thead class="bg-slate-50">
        <tr>
            <th class="px-4 py-2 text-left border-b">Mã sinh viên</th>
            <th class="px-4 py-2 text-left border-b">Tên sinh viên</th>
            <th class="px-4 py-2 text-left border-b">Email</th>
            <th class="px-4 py-2 text-left border-b">Số điện thoại</th>
            <th class="px-4 py-2 text-left border-b">Mã lớp</th>
            <th class="px-4 py-2 text-left border-b">Ảnh</th>
            <th class="px-4 py-2 text-left border-b">Hành động</th>
        </tr>
    </thead>
    <tbody>
        <?php if (!empty($students)): ?>
            <?php error_log(print_r($students)); ?>
            <?php foreach ($students as $student): ?>
                <tr class="border-b">
                    <td class="px-4 py-2"><?= htmlspecialchars($student['student_code']) ?></td>
                    <td class="px-4 py-2"><?= htmlspecialchars($student['student_name']) ?></td>
                    <td class="px-4 py-2"><?= htmlspecialchars($student['student_email'] ?? '') ?></td>
                    <td class="px-4 py-2"><?= htmlspecialchars($student['student_phone'] ?? '') ?></td>
                    <td class="px-4 py-2"><?= htmlspecialchars((string)$student['class_code']) ?></td>
<td>
    <?php if (!empty($student['student_avatar'])): ?>
        <?php $mime = htmlspecialchars($student['student_avatar_mime'] ?? 'image/jpeg', ENT_QUOTES, 'UTF-8'); ?>
        <img src="data:<?= $mime ?>;base64,<?= $student['student_avatar'] ?>" alt="avatar" class="student-avatar">
    <?php else: ?>
        <img src="/public/default-avatar.png" alt="no-avatar" class="student-avatar">
    <?php endif; ?>
</td>


                    <td class="px-4 py-2">
                        <a href="/students/<?= $student['student_id'] ?>/edit"
                           class="text-blue-600 hover:underline text-sm">
                            Sửa
                        </a>

                        <form action="/students/<?= $student['student_id'] ?>/delete"
                              method="post"
                              class="inline-block ml-2"
                              onsubmit="return confirm('Xóa sinh viên?');">
                            <button type="submit" class="text-red-600 hover:underline text-sm">
                                Xóa
                            </button>
                        </form>
                    </td>
                </tr>
            <?php endforeach; ?>
        <?php else: ?>
            <tr>
                <td class="px-4 py-4 text-center text-slate-500" colspan="6">
                    No students found.
                </td>
            </tr>
        <?php endif; ?>
    </tbody>
</table>
