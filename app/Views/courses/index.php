<div class="mb-4">
    <a href="/courses/create"
       class="inline-block px-4 py-2 bg-blue-600 text-white rounded hover:bg-blue-700 text-sm">
        + Thêm
    </a>
</div>

<table class="min-w-full bg-white border border-slate-200 text-sm">
    <thead class="bg-slate-50">
        <tr>
            <th class="px-4 py-2 text-left border-b">Mã khóa</th>
            <th class="px-4 py-2 text-left border-b">Tên khóa</th>
            <th class="px-4 py-2 text-left border-b">Hành động</th>
        </tr>
    </thead>
    <tbody>
        <?php if (!empty($courses)): ?>
            <?php foreach ($courses as $course): ?>
                <tr class="border-b">
                    <td class="px-4 py-2"><?= htmlspecialchars($course['course_code']) ?></td>
                    <td class="px-4 py-2"><?= htmlspecialchars($course['course_name']) ?></td>
                    <td class="px-4 py-2">
                        <a href="/courses/<?= $course['course_id'] ?>/edit"
                           class="text-blue-600 hover:underline text-sm">
                            Sửa
                        </a>

                        <form action="/courses/<?= $course['course_id'] ?>/delete"
                              method="post"
                              class="inline-block ml-2"
                              onsubmit="return confirm('Delete this course?');">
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
                    No courses found.
                </td>
            </tr>
        <?php endif; ?>
    </tbody>
</table>
