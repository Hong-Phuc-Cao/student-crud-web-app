<?php if (!empty($_SESSION['error'])): ?>
    <div class="mb-4 p-3 rounded bg-red-100 text-red-700 text-sm">
        <?= htmlspecialchars($_SESSION['error'], ENT_QUOTES, 'UTF-8') ?>
    </div>
    <?php unset($_SESSION['error']); ?>
<?php endif; ?>

<form action="/majors" method="post" class="space-y-4 bg-white p-4 rounded shadow-sm">

    <div>
        <label class="block text-sm font-medium mb-1">Mã ngành</label>
        <input type="text" name="major_code"
               class="border rounded w-full px-3 py-2 text-sm"
               required>
    </div>

    <div>
        <label class="block text-sm font-medium mb-1">Tên ngành</label>
        <input type="text" name="major_name"
               class="border rounded w-full px-3 py-2 text-sm"
               required>
    </div>

    <div class="flex items-center gap-2">
        <button type="submit"
                class="px-4 py-2 bg-green-600 text-white rounded text-sm hover:bg-green-700">
            Thêm
        </button>

        <a href="/majors" class="text-sm text-slate-600 hover:underline">
            Hủy
        </a>
    </div>

</form>
