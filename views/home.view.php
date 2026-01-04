<?php

use Models\Topic;

/**
 * @var Topic[] $topics
 * @var string $filter
 */
?>

<div class="mb-4 flex items-center justify-between">
    <h1 class="text-2xl font-semibold">Themen</h1>
    <form method="get" id="filterForm" action="/home" class="flex items-center">
        <p class="font-normal text-gray-600 mr-2">Beiträge filtern:</p>
        <input type="text" id="filter" name="filter" placeholder="Filter..." class="w-64 p-3 border rounded-lg focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-blue-500 placeholder-gray-400 bg-white shadow-sm" value="<?= escape($filter) ?>">
    </form>
</div>

<!-- JavaScript to auto-submit the filter form after a short delay -->
<script>
    document.addEventListener('DOMContentLoaded', () => {
        const form = document.getElementById('filterForm');
        const input = document.getElementById('filter');
        let t;
        input.addEventListener('input', () => {
            clearTimeout(t);
            t = setTimeout(() => form.submit(), 500);
        });
    });
</script>

<?php if (!$topics): ?>
    <p class="text-gray-600">Noch keine Themen vorhanden. Fragen Sie Themen beim Administrator an.</p>
<?php else: ?>
    <?php foreach ($topics as $t): ?>
        <section class="mb-8">
            <h2 class="text-xl font-semibold mb-2"> <?= escape($t->name); ?> </h2>
            <?php if (!$t->posts): ?>
                <div class="text-gray-500">Keine Beiträge.</div>
            <?php else: ?>
                <div class="space-y-3">
                    <?php foreach ($t->posts as $p): ?>
                        <a class="block border rounded p-3 bg-white hover:bg-gray-50" href="/post/<?= $p->id ?>">
                            <div class="font-medium"> <?= escape($p->subject) ?> </div>
                            <div class="text-sm text-gray-600">von <?= escape($p->authorName) ?> am <?= escape($p->createdAt) ?> </div>
                        </a>
                    <?php endforeach; ?>
                </div>
            <?php endif; ?>
        </section>
    <?php endforeach; ?>
<?php endif; ?>