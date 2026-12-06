<?php
/** @var string $contentHTML */
/** @var \Framework\Auth\AppUser $user */
/** @var \Framework\Support\LinkGenerator $link */
$action = $_GET['a'] ?? 'index';
$controller = $_GET['c'] ?? 'home';
$isCatalog = ($controller === 'home' && $action === 'katalog');
$isBookForm = ($controller === 'book');
$isAuthors = ($controller === 'author');
$isAdmin = \App\Security\Access::isAdmin($user);
$e = static fn($value) => htmlspecialchars((string)$value, ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8');
?>
<!doctype html>
<html lang="sk">
<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <meta name="description" content="Booklist – objavujte knihy a zdieľajte čitateľské skúsenosti.">
  <title>Booklist – <?= $isCatalog ? 'Katalóg kníh' : ($isBookForm ? 'Správa knihy' : ($isAuthors ? 'Autori' : 'Domov')) ?></title>
  <link rel="stylesheet" href="<?= $link->asset('css/style.css') ?>">
  <?php if ($isCatalog): ?>
    <script defer src="<?= $link->asset('js/catalog-live.js') ?>"></script>
  <?php endif; ?>
</head>
<body>
  <div class="page-shell">
    <header class="site-header">
      <a href="<?= $link->url('home.index') ?>" class="brand" aria-label="Booklist – domov"><span class="brand-icon" aria-hidden="true">▣</span> Booklist</a>
      <nav class="main-nav" aria-label="Hlavná navigácia">
        <a href="<?= $link->url('home.index') ?>" <?= $controller === 'home' && $action === 'index' ? 'aria-current="page"' : '' ?>>Domov</a>
        <a href="<?= $link->url('home.katalog') ?>" <?= $isCatalog ? 'aria-current="page"' : '' ?>>Katalóg kníh</a>
        <a href="<?= $link->url('author.index') ?>" <?= $isAuthors ? 'aria-current="page"' : '' ?>>Autori</a>
        <?php if ($isAdmin): ?><a href="<?= $link->url('admin.index') ?>">Administrácia</a><?php endif; ?>
      </nav>
      <div class="account-nav">
        <?php if ($user->isLoggedIn()): ?>
          <span><?= $e($user->getName()) ?> (<?= $isAdmin ? 'admin' : 'čitateľ' ?>)</span>
          <form method="post" action="<?= $e($link->url('auth.logout')) ?>">
            <input type="hidden" name="csrf_token" value="<?= $e(\App\Security\Csrf::token()) ?>">
            <button type="submit" class="action-link">Odhlásiť sa</button>
          </form>
        <?php else: ?>
          <a href="<?= $link->url('auth.login') ?>">Prihlásenie</a>
          <a class="register-placeholder" href="<?= $link->url('auth.register') ?>">Registrácia</a>
        <?php endif; ?>
      </div>
    </header>
    <main>
      <?= $contentHTML ?>
    </main>
    <footer class="site-footer"><small>Booklist</small></footer>
  </div>
</body>
</html>
