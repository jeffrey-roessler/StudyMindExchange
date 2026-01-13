<?php

use Models\Topic;

/**
 * @var string|null $error
 * @var Topic[] $topics
 */
?>

<h1 class="text-2xl font-semibold mb-4">Neuen Beitrag erstellen</h1>
<?php if ($error): ?>
    <div class="mb-4 p-3 bg-red-100 border border-red-200 text-red-700"><?= escape($error) ?></div>
<?php endif; ?>
<form method="post" class="space-y-4 max-w-2xl">
    <?= csrf_field(); ?>
    <div>
        <label class="block text-sm">Thema</label>
        <select name="topic" class="mt-1 w-full border rounded p-2 focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-blue-500">
            <?php foreach ($topics as $t): ?>
                <option value="<?= (int)$t->id ?>"><?= escape($t->name) ?></option>
            <?php endforeach; ?>
        </select>
    </div>
    <div>
        <label class="block text-sm">Betreff</label>
        <input name="subject" required maxlength="200" class="mt-1 w-full border rounded p-2 focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-blue-500" />
    </div>
    <div>
        <label class="block text-sm">Text</label>
        <textarea name="text" required maxlength="10000" rows="8" class="mt-1 w-full border rounded p-2 focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-blue-500"></textarea>
    </div>
    <button class="px-4 py-2 rounded bg-blue-600 text-white">Veröffentlichen</button>
</form>