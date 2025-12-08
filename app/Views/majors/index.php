<div class="mb-4">
    <a href="/majors/create"
       class="inline-block px-4 py-2 bg-blue-600 text-white rounded hover:bg-blue-700 text-sm">
        + Thêm ngành
    </a>
</div>

<table class="min-w-full bg-white border border-slate-200 text-sm">
    <thead class="bg-slate-50">
        <tr>
            <th class="px-4 py-2 text-left border-b">Mã ngành</th>
            <th class="px-4 py-2 text-left border-b">Tên ngành</th>
            <th class="px-4 py-2 text-left border-b">Hành động</th>
        </tr>
    </thead>

    <tbody>
        <?php if (!empty($majors)): ?>
            <?php foreach ($majors as $major): ?>
                <tr class="border-b">
                    <td class="px-4 py-2"><?= htmlspecialchars($major['major_code']) ?></td>
                    <td class="px-4 py-2"><?= htmlspecialchars($major['major_name']) ?></td>

                    <td class="px-4 py-2">
                        <a href="/majors/<?= (int)$major['major_id'] ?>/edit"
                           class="text-blue-600 hover:underline text-sm">
                            Sửa
                        </a>

                        <form action="/majors/<?= (int)$major['major_id'] ?>/delete"
                              method="post"
                              class="inline-block ml-2"
                              onsubmit="return confirm('Xóa ngành này?');">
                            <button type="submit" class="text-red-600 hover:underline text-sm">
                                Xóa
                            </button>
                        </form>
                    </td>
                </tr>
            <?php endforeach; ?>

        <?php else: ?>
            <tr>
                <td class="px-4 py-4 text-center text-slate-500" colspan="3">
                    Không có ngành nào.
                </td>
            </tr>
        <?php endif; ?>
    </tbody>
</table>
