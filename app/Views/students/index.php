<div class="mb-4">
    <a href="/students/create"
        class="inline-block px-4 py-2 bg-blue-600 text-white rounded hover:bg-blue-700 text-sm">
        + Thêm
    </a>
</div>

<table class="min-w-full bg-white rounded-xl shadow-lg overflow-hidden">
    <thead class="bg-gray-600 from-indigo-600 to-purple-600 text-white uppercase text-xs tracking-wider">
        <tr>
            <th class="px-6 py-4 text-left font-semibold">Mã SV</th>
            <th class="px-6 py-4 text-left font-semibold">Họ và tên</th>
            <th class="px-6 py-4 text-left font-semibold">Email</th>
            <th class="px-6 py-4 text-left font-semibold">Điện thoại</th>
            <th class="px-6 py-4 text-left font-semibold">Lớp</th>
            <th class="px-6 py-4 text-center font-semibold">Ảnh đại diện</th>
            <th class="px-6 py-4 text-center font-semibold">Hành động</th>
        </tr>
    </thead>
    <tbody class="divide-y divide-gray-100">
        <?php if (!empty($students)): ?>
            <?php foreach ($students as $student): ?>
                <tr class="hover:bg-gray-50 transition-all duration-200 group">
                    <td class="px-6 py-5 font-medium text-gray-900">
                        <?= htmlspecialchars($student['student_code']) ?>
                    </td>
                    <td class="px-6 py-5 font-medium text-gray-900">
                        <?= htmlspecialchars($student['student_name']) ?>
                    </td>
                    <td class="px-6 py-5 text-gray-600">
                        <?= htmlspecialchars($student['student_email'] ?? '-') ?>
                    </td>
                    <td class="px-6 py-5 text-gray-600">
                        <?= htmlspecialchars($student['student_phone'] ?? '-') ?>
                    </td>
                    <td class="px-6 py-5">
                        <span class="inline-flex items-center px-3 py-1 rounded-full text-xs font-medium bg-indigo-100 text-indigo-800">
                            <?= htmlspecialchars($student['class_code']) ?>
                        </span>
                    </td>
                    <td class="px-6 py-5 text-center">
                        <?php if (!empty($student['student_avatar'])): ?>
                            <?php $mime = htmlspecialchars($student['student_avatar_mime'] ?? 'image/jpeg', ENT_QUOTES, 'UTF-8'); ?>
                            <img src="data:<?= $mime ?>;base64,<?= $student['student_avatar'] ?>"
                                 alt="Avatar"
                                 class="w-12 h-12 rounded-full object-cover mx-auto ring-4 ring-white shadow-md hover:scale-150 transition-transform duration-300 cursor-zoom-in">
                        <?php else: ?>
                            <img src="/public/default-avatar.png"
                                 alt="No avatar"
                                 class="w-12 h-12 rounded-full object-cover mx-auto ring-4 ring-white shadow-md">
                        <?php endif; ?>
                    </td>
                    <td class="px-6 py-5 text-center">
                        <div class="flex items-center justify-center gap-3">
                            <a href="/students/<?= $student['student_id'] ?>/edit"
                               class="inline-flex items-center gap-1 px-4 py-2 bg-gradient-to-r from-blue-500 to-blue-600 text-white text-xs font-medium rounded-lg hover:from-blue-600 hover:to-blue-700 shadow-md hover:shadow-lg transform hover:-translate-y-0.5 transition-all duration-200">
                                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z"/></svg>
                                Sửa
                            </a>

                            <form action="/students/<?= $student['student_id'] ?>/delete" method="post" class="inline"
                                  onsubmit="return confirm('Bạn chắc chắn muốn xóa sinh viên này?');">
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
                <td colspan="7" class="px-6 py-12 text-center text-gray-500 bg-gray-50">
                    <div class="flex flex-col items-center">
                        <svg class="w-16 h-16 text-gray-300 mb-3" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M12 4.354a4 4 0 110 5.292M15 21H3v-1a6 6 0 0112 0v1zm0 0h6v-1a6 6 0 00-9-5.197M13 7a4 4 0 11-8 0 4 4 0 018 0z"/>
                        </svg>
                        <p class="text-lg font-medium">Chưa có sinh viên nào</p>
                        <p class="text-sm text-gray-400">Hãy thêm sinh viên đầu tiên!</p>
                    </div>
                </td>
            </tr>
        <?php endif; ?>
    </tbody>
</table>