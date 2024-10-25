<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="/css/global.css">
    <link rel="stylesheet" href="/css/navbar.css">
    <link rel="stylesheet" href="/css/error.css" class="rel">
    <title><?= $errorCode ?? '' ?> Error | LinkinPurry</title>
</head>
<body>
    <h2><?= $errorCode . ' | ' . $data['message']?></h2>
</body>
</html>