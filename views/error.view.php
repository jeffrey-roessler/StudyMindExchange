<?php 
/**
 * @var string $error
 * @var string $redirectUrl
 */
?>

<script language="javascript">
alert("<?= escape($error) ?> \n\n Sie werden auf <?= escape($redirectUrl) ?> weitergeleitet.");
window.location.href = "<?= escape($redirectUrl) ?>";
</script>