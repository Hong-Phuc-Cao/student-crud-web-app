<form action="/students" method="post" class="space-y-4 bg-white p-4 rounded shadow-sm">
    <div>
        <label class="block text-sm font-medium mb-1">MSSV</label>
        <input type="text" name="student_code"
               class="border rounded w-full px-3 py-2 text-sm"
               required>
    </div>

    <div>
        <label class="block text-sm font-medium mb-1">Tên sinh viên</label>
        <input type="text" name="student_name"
               class="border rounded w-full px-3 py-2 text-sm"
               required>
    </div>

    <div>
        <label class="block text-sm font-medium mb-1">Email</label>
        <input type="email" name="student_email"
               class="border rounded w-full px-3 py-2 text-sm">
    </div>

    <div>
        <label class="block text-sm font-medium mb-1">Số điện thoại</label>
        <input type="text" name="student_phone"
               class="border rounded w-full px-3 py-2 text-sm">
    </div>

    <div>
        <label class="block text-sm font-medium mb-1">Mã lớp</label>
        <input type="number" name="class_id"
               class="border rounded w-full px-3 py-2 text-sm"
               min="1">
    </div>

    <div class="flex items-center gap-2">
        <button type="submit"
                class="px-4 py-2 bg-green-600 text-white rounded text-sm hover:bg-green-700">
            Thêm
        </button>
        <a href="/students" class="text-sm text-slate-600 hover:underline">Hủy</a>
    </div>
</form>
