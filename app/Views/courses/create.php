<form action="/courses" method="post" class="space-y-4 bg-white p-4 rounded shadow-sm">
    <div>
        <label class="block text-sm font-medium mb-1">Mã khóa</label>
        <input type="text" name="course_code"
               class="border rounded w-full px-3 py-2 text-sm"
               required>
    </div>

    <div>
        <label class="block text-sm font-medium mb-1">Tên khóa</label>
        <input type="text" name="course_name"
               class="border rounded w-full px-3 py-2 text-sm"
               required>
    </div>

    <div class="flex items-center gap-2">
        <button type="submit"
                class="px-4 py-2 bg-green-600 text-white rounded text-sm hover:bg-green-700">
            Thêm
        </button>
        <a href="/courses" class="text-sm text-slate-600 hover:underline">Hủy</a>
    </div>
</form>
