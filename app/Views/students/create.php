<form action="/students" method="post" class="space-y-4 bg-white p-4 rounded shadow-sm">
    <div>
        <label class="block text-sm font-medium mb-1">Student Code</label>
        <input type="text" name="student_code"
               class="border rounded w-full px-3 py-2 text-sm"
               required>
    </div>

    <div>
        <label class="block text-sm font-medium mb-1">Student Name</label>
        <input type="text" name="student_name"
               class="border rounded w-full px-3 py-2 text-sm"
               required>
    </div>

    <div>
        <label class="block text-sm font-medium mb-1">Email</label>
        <input type="email" name="email"
               class="border rounded w-full px-3 py-2 text-sm">
    </div>

    <div>
        <label class="block text-sm font-medium mb-1">Phone</label>
        <input type="text" name="phone"
               class="border rounded w-full px-3 py-2 text-sm">
    </div>

    <div>
        <label class="block text-sm font-medium mb-1">Class ID</label>
        <input type="number" name="class_id"
               class="border rounded w-full px-3 py-2 text-sm"
               min="1">
    </div>

    <div class="flex items-center gap-2">
        <button type="submit"
                class="px-4 py-2 bg-green-600 text-white rounded text-sm hover:bg-green-700">
            Save
        </button>
        <a href="/students" class="text-sm text-slate-600 hover:underline">Cancel</a>
    </div>
</form>
