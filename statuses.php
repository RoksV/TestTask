<?php
declare(strict_types=1);

require_once __DIR__ . '/helpers.php';

$dateFromInput = (string) ($_GET['date_from'] ?? date('Y-m-d', strtotime('-30 days')));
$dateToInput = (string) ($_GET['date_to'] ?? date('Y-m-d'));

$dateFrom = DateTime::createFromFormat('Y-m-d', $dateFromInput);
$dateTo = DateTime::createFromFormat('Y-m-d', $dateToInput);

if (!$dateFrom) {
    $dateFrom = new DateTime('-30 days');
    $dateFromInput = $dateFrom->format('Y-m-d');
}

if (!$dateTo) {
    $dateTo = new DateTime('now');
    $dateToInput = $dateTo->format('Y-m-d');
}

$maxDateFrom = new DateTime('-60 days');
if ($dateFrom < $maxDateFrom) {
    $dateFrom = $maxDateFrom;
    $dateFromInput = $dateFrom->format('Y-m-d');
}

$today = new DateTime('now');
if ($dateTo > $today) {
    $dateTo = $today;
    $dateToInput = $dateTo->format('Y-m-d');
}

if ($dateFrom > $dateTo) {
    $tmp = $dateFrom;
    $dateFrom = $dateTo;
    $dateTo = $tmp;

    $dateFromInput = $dateFrom->format('Y-m-d');
    $dateToInput = $dateTo->format('Y-m-d');
}

$payload = [
    'date_from' => $dateFrom->format('Y-m-d') . ' 00:00:00',
    'date_to' => $dateTo->format('Y-m-d') . ' 23:59:59',
    'page' => 0,
    'limit' => 100,
];

$apiResponse = crmRequest('getstatuses', $payload);
$statuses = [];
$errorMessage = '';

if (isApiSuccess($apiResponse)) {
    $statuses = normalizeStatusesData($apiResponse);
} else {
    $errorMessage = (string) ($apiResponse['error'] ?? 'Could not load statuses.');
}
?>
<!doctype html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Lead statuses</title>
    <link rel="stylesheet" href="styles.css">
</head>
<body>
<div class="wrapper">
    <div class="card">
        <nav class="nav">
            <a href="index.php">Add lead</a>
            <a class="active" href="statuses.php">Lead statuses</a>
        </nav>

        <h1>Lead statuses</h1>
        <p class="sub">Filter and request data from <code>getstatuses</code>.</p>

        <form class="filter" method="get" action="statuses.php">
            <div class="field">
                <label for="date_from">Date from</label>
                <input id="date_from" type="date" name="date_from" value="<?= e($dateFromInput) ?>">
            </div>

            <div class="field">
                <label for="date_to">Date to</label>
                <input id="date_to" type="date" name="date_to" value="<?= e($dateToInput) ?>">
            </div>

            <button type="submit">Apply filter</button>
        </form>

        <?php if ($errorMessage !== ''): ?>
            <div class="message error">
                CRM error: <?= e($errorMessage) ?>
            </div>
        <?php endif; ?>

        <table>
            <thead>
            <tr>
                <th>ID</th>
                <th>Email</th>
                <th>Status</th>
                <th>FTD</th>
            </tr>
            </thead>
            <tbody>
            <?php if (empty($statuses)): ?>
                <tr>
                    <td colspan="4" class="muted">No data for selected date range.</td>
                </tr>
            <?php else: ?>
                <?php foreach ($statuses as $row): ?>
                    <tr>
                        <td><?= e((string) ($row['id'] ?? '')) ?></td>
                        <td><?= e((string) ($row['email'] ?? '')) ?></td>
                        <td><?= e((string) ($row['status'] ?? '')) ?></td>
                        <td><?= e((string) ($row['ftd'] ?? '')) ?></td>
                    </tr>
                <?php endforeach; ?>
            <?php endif; ?>
            </tbody>
        </table>
    </div>
</div>
</body>
</html>
