<?php
declare(strict_types=1);
require_once dirname(__DIR__) . '/includes/bootstrap.php';
$adminPageTitle = mideye_t('admin_cities');

if ($_SERVER['REQUEST_METHOD'] === 'POST' && mideye_csrf_verify($_POST['csrf'] ?? null)) {
    $name = trim((string) ($_POST['name'] ?? ''));
    $country = trim((string) ($_POST['country'] ?? 'Somalia'));
    if ($name !== '') {
        try {
            $ins = mideye_db()->prepare('INSERT INTO cities (name, country) VALUES (?,?)');
            $ins->execute([$name, $country === '' ? 'Somalia' : $country]);
            $cid = (int) mideye_db()->lastInsertId();
            mideye_db()->prepare('INSERT INTO cargo_rates (city_id, price_per_kg_usd) VALUES (?,2.50)')->execute([$cid]);
            $_SESSION['flash_admin'] = 'City added.';
        } catch (PDOException $e) {
            $_SESSION['flash_admin'] = 'Could not add (duplicate name?).';
        }
    }
    mideye_redirect('/admin/cities.php');
}

$flash = $_SESSION['flash_admin'] ?? null;
unset($_SESSION['flash_admin']);
$rows = mideye_db()->query('SELECT * FROM cities ORDER BY country, name')->fetchAll();

require_once __DIR__ . '/includes/a_header.php';
?>
<div class="container">
    <h1><?= mideye_h(mideye_t('admin_cities')) ?></h1>
    <?php if ($flash): ?><div class="alert alert-info"><?= mideye_h($flash) ?></div><?php endif; ?>
    <div class="panel">
        <h2 style="margin-top:0">Add city</h2>
        <form method="post" class="form-grid cols-2">
            <input type="hidden" name="csrf" value="<?= mideye_h(mideye_csrf_token()) ?>">
            <div>
                <label for="name">Name</label>
                <input id="name" name="name" required maxlength="120">
            </div>
            <div>
                <label for="country">Country</label>
                <input id="country" name="country" value="Somalia" maxlength="80">
            </div>
            <div style="grid-column:1/-1"><button class="btn btn-primary" type="submit">Save</button></div>
        </form>
    </div>
    <div class="panel">
        <div class="table-wrap">
            <table>
                <thead><tr><th>ID</th><th>Name</th><th>Country</th></tr></thead>
                <tbody>
                    <?php foreach ($rows as $r): ?>
                        <tr>
                            <td><?= (int) $r['id'] ?></td>
                            <td><?= mideye_h($r['name']) ?></td>
                            <td><?= mideye_h($r['country']) ?></td>
                        </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
        </div>
    </div>
</div>
<?php require_once __DIR__ . '/includes/a_footer.php'; ?>
