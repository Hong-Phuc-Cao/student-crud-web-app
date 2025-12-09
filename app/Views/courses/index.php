<div class="mb-4">
    <a href="/courses/create"
       class="inline-block px-4 py-2 bg-blue-600 text-white rounded hover:bg-blue-700 text-sm">
        + Thêm
    </a>
</div>

<table class="min-w-full bg-white rounded-xl shadow-lg overflow-hidden">
    <thead class="bg-gray-600 from-indigo-600 to-purple-600 text-white uppercase text-xs tracking-wider">
        <tr>
            <th class="px-6 py-4 text-left font-semibold">Mã khóa</th>
            <th class="px-6 py-4 text-left font-semibold">Tên khóa học</th>
            <th class="px-6 py-4 text-center font-semibold">Hành động</th>
        </tr>
    </thead>
    <tbody class="divide-y divide-gray-100">
        <?php if (!empty($courses)): ?>
            <?php foreach ($courses as $course): ?>
                <tr class="hover:bg-gray-50 transition-all duration-200 group">
                    <td class="px-6 py-5 font-medium text-gray-900">
                        <?= htmlspecialchars($course['course_code']) ?>
                    </td>
                    <td class="px-6 py-5 text-gray-800">
                        <?= htmlspecialchars($course['course_name']) ?>
                    </td>
                    <td class="px-6 py-5 text-center">
                        <div class="flex items-center justify-center gap-3">
                            <a href="/courses/<?= $course['course_id'] ?>/edit"
                               class="inline-flex items-center gap-1 px-4 py-2 bg-gradient-to-r from-blue-500 to-blue-600 text-white text-xs font-medium rounded-lg hover:from-blue-600 hover:to-blue-700 shadow-md hover:shadow-lg transform hover:-translate-y-0.5 transition-all duration-200">
                                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z"/></svg>
                                Sửa
                            </a>

                            <form action="/courses/<?= $course['course_id'] ?>/delete" method="post" class="inline"
                                  onsubmit="return confirm('Bạn chắc chắn muốn xóa khóa học này?');">
                                <button type="submit"
                                        class="inline-flex items-center gap-1 px-4 py-2 bg-gradient-to-r from-red-500 to-rose-600 text-white text-xs font-medium rounded-lg hover:from-red-600 hover:to-rose-700 shadow-md hover:shadow-lg transform hover:-translate-y-0.5 transition-all duration-200">
                                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"/></svg>
                                    Xóa
                                </button>
                            </form>
                        </div>
                    </td>
                </tr>
            <?php endforeach; ?>
        <?php else: ?>
            <tr>
                <td colspan="3" class="px-6 py-12 text-center text-gray-500 bg-gray-50">
                    <div class="flex flex-col items-center">
                        <svg class="w-16 h-16 text-gray-300 mb-3" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z"/>
                        </svg>
                        <p class="text-lg font-medium">Chưa có khóa học nào</p>
                        <p class="text-sm text-gray-400">Thêm khóa học mới ngay!</p>
                    </div>
                </td>
            </tr>
        <?php endif; ?>
    </tbody>
</table>