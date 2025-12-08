<div class="mb-4">
    <a href="/classes/create"
       class="inline-block px-4 py-2 bg-blue-600 text-white rounded hover:bg-blue-700 text-sm">
        + Thêm lớp
    </a>
</div>

<table class="min-w-full bg-white border border-slate-200 text-sm">
    <thead class="bg-slate-50">
        <tr>
            <th class="px-4 py-2 text-left border-b">Mã lớp</th>
            <th class="px-4 py-2 text-left border-b">Tên khóa</th>
            <th class="px-4 py-2 text-left border-b">Tên ngành</th>
            <th class="px-4 py-2 text-left border-b">Hành động</th>
        </tr>
    </thead>

    <tbody>
        <?php if (!empty($classes)): ?>
            <?php foreach ($classes as $class): ?>
                <tr class="border-b">
                    <td class="px-4 py-2">
                        <?= htmlspecialchars($class['class_code']) ?>
                    </td>

                    <td class="px-4 py-2">
                        <?= htmlspecialchars($class['course_name']) ?>
                    </td>

                    <td class="px-4 py-2">
                        <?= htmlspecialchars($class['major_name']) ?>
                    </td>

                    <td class="px-4 py-2">
                        <a href="/classes/<?= (int)$class['class_id'] ?>/edit"
                           class="text-blue-600 hover:underline text-sm">
                            Sửa
                        </a>

                        <form action="/classes/<?= (int)$class['class_id'] ?>/delete"
                              method="post"
                              class="inline-block ml-2"
                              onsubmit="return confirm('Xóa lớp học này?');">
                            <button type="submit" class="text-red-600 hover:underline text-sm">
                                Xóa
                            </button>
                        </form>
                    </td>
                </tr>
            <?php endforeach; ?>

        <?php else: ?>
            <tr>
                <td colspan="4"
                    class="px-4 py-4 text-center text-slate-500">
                    Không có lớp nào.
                </td>
            </tr>
        <?php endif; ?>
    </tbody>
</table>
