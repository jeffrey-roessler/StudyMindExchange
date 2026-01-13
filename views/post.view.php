<?php

use Models\Post;

/** 
 * @var Post $post
 */

$user = current_user();
?>
<article class="bg-white border rounded p-4 mb-6">
    <div class="text-sm text-gray-600">Thema: <?= escape($post->topicName) ?></div>
    <h1 class="text-2xl font-semibold break-words"><?= escape($post->subject) ?></h1>
    <div class="prose max-w-none my-3 whitespace-pre-wrap break-words"><?= escape($post->text) ?></div>
    <div class="text-sm text-gray-600">von <?= escape($post->authorName) ?> am <?= escape($post->createdAt) ?></div>
    <div class="mt-3 flex items-center gap-3">
        <?php if ($user && $user->id !== $post->userId): ?>
            <form method="post" action="/post/<?= $post->id ?>/like" class="contents">
                <?= csrf_field() ?>
                <button class="py-1 px-2 border rounded"><?= $post->liked ? '💙' : '🩶' ?> <?= (int)$post->likeCount ?> </button>
            </form>
        <?php else: ?>
            <span class="py-1 px-2">🩶 <?= (int)$post->likeCount ?></span>
        <?php endif; ?>
    </div>
</article>
<section class="mb-6">
    <h2 class="text-xl font-semibold mb-2">Kommentare</h2>
    <?php if (!$post->comments): ?>
        <div class="text-gray-500">Noch keine Kommentare.</div>
    <?php endif; ?>
    <?php foreach ($post->comments as $c): ?>
        <div class="bg-white border rounded p-3 mb-3">
            <div class="whitespace-pre-wrap break-words"><?= escape($c->text) ?></div>
            <div class="text-sm text-gray-500 mt-1">von <?= escape($c->authorName) ?> am <?= escape($c->createdAt) ?></div>
            <div class="mt-2 flex items-center gap-3 text-sm">
                <?php if ($user && $user->id !== $c->userId): ?>
                    <form method="post" action="/post/<?= $post->id ?>/comment/<?= $c->id ?>/like" class="contents">
                        <?= csrf_field() ?>
                        <button class="py-1 px-2 border rounded"><?= $c->liked ? '💙' : '🩶' ?> <?= (int)$c->likeCount ?> </button>
                    </form>
                <?php else: ?>
                    <span class="py-1 px-2"><?= $c->liked ? '💙' : '🩶' ?> <?= (int)$c->likeCount ?></span>
                <?php endif; ?>
                <?php if ($user): ?>
                    <?php if ($user->id !== $c->userId): ?>
                        <form method="post" action="/post/<?= $post->id ?>/comment/<?= $c->id ?>/report" class="contents ml-2">
                            <?= csrf_field() ?>
                            <button <?= $c->reported ? 'disabled' : '' ?> class="px-2 py-1 border rounded disabled:bg-gray-100 disabled:text-gray-500"> <?= $c->reported ? 'gemeldet' : 'Melden' ?></button>
                        </form>
                    <?php endif; ?>
                    <?php if ($user->id === $c->userId): ?>
                        <form method="post" action="/post/<?= $post->id ?>/comment/<?= $c->id ?>/delete" class="contents ml-2">
                            <?= csrf_field() ?>
                            <button class="px-2 py-1 border rounded">Löschen</button>
                        </form>
                    <?php endif; ?>
                <?php endif; ?>
            </div>
        </div>
    <?php endforeach; ?>
</section>

<?php if ($user): ?>
    <section class="mt-6">
        <h3 class="text-lg font-semibold mb-2">Kommentar schreiben</h3>
        <form method="post" action="/post/<?= $post->id ?>/comment" class="space-y-3">
            <?= csrf_field(); ?>
            <textarea name="comment" rows="5" required maxlength="5000" class="w-full border rounded p-2 focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-blue-500"></textarea>
            <button class="px-4 py-2 rounded bg-blue-600 text-white">Absenden</button>
        </form>
    </section>
<?php endif; ?>