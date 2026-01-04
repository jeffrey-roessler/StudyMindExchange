<?php 
/**
 * @var string|null $error
 * @var string|null $userName
 */
?>

<h1 class="text-2xl font-semibold mb-4">Registrieren</h1>
<?php if ($error): ?>
    <div class="mb-4 p-3 bg-red-100 border border-red-200 text-red-700"><?= escape($error) ?></div>
<?php endif; ?>
<form method="post" class="space-y-4 max-w-md">
<?= csrf_field(); ?>
<div><label class="block text-sm">Nutzername</label><input name="name" required minlength="3" class="mt-1 w-full border rounded p-2" value="<?= escape($userName) ?>"/></div>
<div><label class="block text-sm">Passwort</label><input type="password" name="password" required minlength="6" class="mt-1 w-full border rounded p-2"/></div>
<div><label class="block text-sm">Passwort bestätigen</label><input type="password" name="passwordConfirm" required minlength="6" class="mt-1 w-full border rounded p-2"/></div>
<button class="px-4 py-2 rounded bg-blue-600 text-white">Registrieren</button>
</form>

