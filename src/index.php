<?php require_once __DIR__ . '/config.php'; $title = 'Find your pet';
try { $pets = db()->query("SELECT * FROM pets WHERE status='available' ORDER BY id DESC LIMIT 6")->fetchAll(); } catch (Throwable $x) { $err = true; }
require __DIR__ . '/components/header.php'; ?>
<section class="hero"><h1>Six animals are waiting for a sofa.</h1><p>Browse pets that need a home, read their story, and send a message to the shelter in two minutes.</p>
<a class="btn" href="/pets.php">Meet the pets</a></section>
<?php if (!empty($err)): ?><p class="msg bad">The pet list is unavailable. Reload in a moment.</p>
<?php else: ?><div class="tags"><?php foreach ($pets as $p) echo tag($p); ?></div><?php endif;
require __DIR__ . '/components/footer.php';
