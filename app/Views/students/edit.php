<form action="/students/<?= $student['student_id'] ?>/update" method="post"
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
        <input type="number" name="class_id"
               class="border rounded w-full px-3 py-2 text-sm"
               value="<?= htmlspecialchars((string)$student['class_id']) ?>"
               min="1">
    </div>

    <div class="flex items-center gap-2">
        <button type="submit"
                class="px-4 py-2 bg-blue-600 text-white rounded text-sm hover:bg-blue-700">
            Cập nhật
        </button>
        <a href="/students" class="text-sm text-slate-600 hover:underline">Hủy</a>
    </div>
</form>
