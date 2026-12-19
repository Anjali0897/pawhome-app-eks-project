<?php require_once __DIR__ . '/config.php'; $title = 'Meet the pets';
$s = $_GET['species'] ?? ''; $where = in_array($s, SPECIES, true) ? 'AND species = ?' : '';
try { $q = db()->prepare("SELECT * FROM pets WHERE status='available' $where ORDER BY name"); $q->execute($where ? [$s] : []); $pets = $q->fetchAll(); } catch (Throwable $x) { $err = true; }
require __DIR__ . '/components/header.php'; ?>
<h2>Meet the pets</h2><nav class="filters"><a href="/pets.php">All</a><?php foreach (SPECIES as $k): ?><a href="?species=<?= $k ?>"<?= $s === $k ? ' class="on"' : '' ?>><?= ucfirst($k) ?>s</a><?php endforeach ?></nav>
<?php if (!empty($err)): ?><p class="msg bad">The pet list is unavailable. Reload in a moment.</p>
<?php elseif (!$pets): ?><p class="msg">No pets here right now. Check another species.</p>
<?php else: ?><div class="tags"><?php foreach ($pets as $p) echo tag($p); ?></div><?php endif;
require __DIR__ . '/components/footer.php';
