<?php
/** @var array $errors */
/** @var string $username */
/** @var string $csrfToken */
/** @var \Framework\Support\LinkGenerator $link */
$e = static fn($value) => htmlspecialchars((string)$value, ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8');
?>
<h1>Registrácia</h1>
<p class="lead">Nový účet získa rolu čitateľ. Správa kníh a autorov je vyhradená administrátorom.</p>
<?php if ($errors): ?><div class="form-errors" role="alert"><ul><?php foreach ($errors as $error): ?><li><?= $e($error) ?></li><?php endforeach; ?></ul></div><?php endif; ?>
<form class="book-form" method="post" action="<?= $e($link->url('auth.register')) ?>">
  <input type="hidden" name="csrf_token" value="<?= $e($csrfToken) ?>">
  <div><label for="username">Prihlasovacie meno</label><input id="username" name="username" value="<?= $e($username) ?>" pattern="[a-zA-Z0-9_]{3,30}" minlength="3" maxlength="30" autocomplete="username" required></div>
  <div><label for="password">Heslo (min. 10 znakov)</label><input id="password" name="password" type="password" minlength="10" maxlength="128" autocomplete="new-password" required></div>
  <div><label for="passwordConfirm">Zopakujte heslo</label><input id="passwordConfirm" name="passwordConfirm" type="password" minlength="10" maxlength="128" autocomplete="new-password" required></div>
  <button class="search-button" type="submit">Vytvoriť účet</button>
</form>
