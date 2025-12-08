<div class="mb-4">
    <a href="/students/create"
       class="inline-block px-4 py-2 bg-blue-600 text-white rounded hover:bg-blue-700 text-sm">
        + Add Student
    </a>
</div>

<table class="min-w-full bg-white border border-slate-200 text-sm">
    <thead class="bg-slate-50">
        <tr>
            <th class="px-4 py-2 text-left border-b">Code</th>
            <th class="px-4 py-2 text-left border-b">Name</th>
            <th class="px-4 py-2 text-left border-b">Email</th>
            <th class="px-4 py-2 text-left border-b">Phone</th>
            <th class="px-4 py-2 text-left border-b">Class</th>
            <th class="px-4 py-2 text-left border-b">Actions</th>
        </tr>
    </thead>
    <tbody>
        <?php if (!empty($students)): ?>
            <?php foreach ($students as $student): ?>
                <tr class="border-b">
                    <td class="px-4 py-2"><?= htmlspecialchars($student['student_code']) ?></td>
                    <td class="px-4 py-2"><?= htmlspecialchars($student['student_name']) ?></td>
                    <td class="px-4 py-2"><?= htmlspecialchars($student['student_email'] ?? '') ?></td>
                    <td class="px-4 py-2"><?= htmlspecialchars($student['student_phone'] ?? '') ?></td>
                    <td class="px-4 py-2"><?= htmlspecialchars((string)$student['class_id']) ?></td>
                    <td class="px-4 py-2">
                        <a href="/students/<?= $student['student_id'] ?>/edit"
                           class="text-blue-600 hover:underline text-sm">
                            Edit
                        </a>

                        <form action="/students/<?= $student['student_id'] ?>/delete"
                              method="post"
                              class="inline-block ml-2"
                              onsubmit="return confirm('Delete this student?');">
                            <button type="submit" class="text-red-600 hover:underline text-sm">
                                Delete
                            </button>
                        </form>
                    </td>
                </tr>
            <?php endforeach; ?>
        <?php else: ?>
            <tr>
                <td class="px-4 py-4 text-center text-slate-500" colspan="6">
                    No students found.
                </td>
            </tr>
        <?php endif; ?>
    </tbody>
</table>
