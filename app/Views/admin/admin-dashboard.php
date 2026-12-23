<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin dashboard</title>
</head>
<body>
    <main>
        <h1>Admin dashboard</h1>
        <p>Signed in as <?= htmlspecialchars($_SESSION['user_name'] ?? 'Administrator', ENT_QUOTES, 'UTF-8') ?>.</p>
        <p>Administrator access confirmed.</p>
        <p><a href="/VNH/admin/news/create">Write or publish a news story</a></p>
        <p><a href="/VNH/news">View published news</a></p>
        <p><a href="/VNH/newshub">View News Hub</a></p>
    </main>
</body>
</html>
