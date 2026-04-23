<?php
declare(strict_types=1);

require_once __DIR__ . '/helpers.php';

$formData = [
    'firstName' => '',
    'lastName' => '',
    'phone' => '',
    'email' => '',
];

$errors = [];
$apiResponse = null;

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    foreach ($formData as $field => $value) {
        $formData[$field] = trim((string) ($_POST[$field] ?? ''));
    }

    if ($formData['firstName'] === '') {
        $errors['firstName'] = 'First name is required.';
    }

    if ($formData['lastName'] === '') {
        $errors['lastName'] = 'Last name is required.';
    }

    if ($formData['phone'] === '') {
        $errors['phone'] = 'Phone is required.';
    }

    if ($formData['email'] === '') {
        $errors['email'] = 'Email is required.';
    } elseif (!filter_var($formData['email'], FILTER_VALIDATE_EMAIL)) {
        $errors['email'] = 'Email format is invalid.';
    }

    $clientIp = getClientIp();
    if ($clientIp === '') {
        $errors['ip'] = 'Could not detect real client IP address.';
    }

    if (empty($errors)) {
        $payload = [
            'firstName' => $formData['firstName'],
            'lastName' => $formData['lastName'],
            'phone' => $formData['phone'],
            'email' => $formData['email'],
            'countryCode' => CRM_COUNTRY_CODE,
            'box_id' => CRM_BOX_ID,
            'offer_id' => CRM_OFFER_ID,
            'landingUrl' => getLandingUrl(),
            'ip' => $clientIp,
            'password' => CRM_PASSWORD,
            'language' => CRM_LANGUAGE,
        ];

        $apiResponse = crmRequest('addlead', $payload);
    }
}
?>
<!doctype html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Add lead</title>
    <link rel="stylesheet" href="styles.css">
</head>
<body>
<div class="wrapper">
    <div class="card">
        <nav class="nav">
            <a class="active" href="index.php">Add lead</a>
            <a href="statuses.php">Lead statuses</a>
        </nav>

        <h1>Lead sending form</h1>
        <p class="sub">Required fields: firstName, lastName, phone, email.</p>

        <?php if ($apiResponse !== null): ?>
            <?php if (isApiSuccess($apiResponse)): ?>
                <div class="message success">
                    Lead was successfully sent.
                    <?php if (!empty($apiResponse['id'])): ?>
                        ID: <strong><?= e((string) $apiResponse['id']) ?></strong>.
                    <?php endif; ?>
                    <?php if (!empty($apiResponse['email'])): ?>
                        Email: <strong><?= e((string) $apiResponse['email']) ?></strong>.
                    <?php endif; ?>
                </div>
            <?php else: ?>
                <div class="message error">
                    CRM error:
                    <?= e((string) ($apiResponse['error'] ?? 'Unknown error')) ?>
                </div>
            <?php endif; ?>
        <?php endif; ?>

        <?php if (!empty($errors)): ?>
            <div class="message error">
                Please fill all required fields correctly.
                <?php if (!empty($errors['ip'])): ?>
                    <?= e($errors['ip']) ?>
                <?php endif; ?>
            </div>
        <?php endif; ?>

        <form method="post" action="index.php" novalidate>
            <div class="form-row">
                <label for="firstName">First name *</label>
                <input id="firstName" type="text" name="firstName" value="<?= e($formData['firstName']) ?>" required>
                <?php if (!empty($errors['firstName'])): ?>
                    <div class="field-error"><?= e($errors['firstName']) ?></div>
                <?php endif; ?>
            </div>

            <div class="form-row">
                <label for="lastName">Last name *</label>
                <input id="lastName" type="text" name="lastName" value="<?= e($formData['lastName']) ?>" required>
                <?php if (!empty($errors['lastName'])): ?>
                    <div class="field-error"><?= e($errors['lastName']) ?></div>
                <?php endif; ?>
            </div>

            <div class="form-row">
                <label for="phone">Phone *</label>
                <input id="phone" type="text" name="phone" value="<?= e($formData['phone']) ?>" required>
                <?php if (!empty($errors['phone'])): ?>
                    <div class="field-error"><?= e($errors['phone']) ?></div>
                <?php endif; ?>
            </div>

            <div class="form-row">
                <label for="email">Email *</label>
                <input id="email" type="email" name="email" value="<?= e($formData['email']) ?>" required>
                <?php if (!empty($errors['email'])): ?>
                    <div class="field-error"><?= e($errors['email']) ?></div>
                <?php endif; ?>
            </div>

            <button type="submit">Send lead</button>
        </form>
    </div>
</div>
</body>
</html>
