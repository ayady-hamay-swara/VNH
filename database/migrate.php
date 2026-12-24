<?php

$root = dirname(__DIR__);
$pdo = null;

try {
    $config = require $root . '/config.php';
    $database = $config['database'];

    $serverDsn = sprintf(
        '%s:host=%s;port=%d;charset=%s',
        $database['connection'],
        $database['host'],
        $database['port'],
        $database['charset']
    );

    $pdo = new PDO($serverDsn, $database['username'], $database['password'], [
        PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
        PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
        PDO::ATTR_EMULATE_PREPARES => false,
    ]);

    $databaseName = str_replace('`', '``', $database['database']);
    $pdo->exec("CREATE DATABASE IF NOT EXISTS `{$databaseName}` CHARACTER SET utf8mb4 COLLATE {$database['collation']}");
    $pdo->exec("USE `{$databaseName}`");

    $pdo->exec(<<<SQL
CREATE TABLE IF NOT EXISTS users (
    id BIGINT UNSIGNED NOT NULL AUTO_INCREMENT,
    name VARCHAR(100) NULL,
    is_admin TINYINT(1) NOT NULL DEFAULT 0,
    email VARCHAR(191) NOT NULL,
    password VARCHAR(255) NOT NULL,
    remember_token VARCHAR(100) NULL,
    email_verified_at TIMESTAMP NULL,
    is_active TINYINT(1) NOT NULL DEFAULT 1,
    avatar VARCHAR(255) NULL,
    created_at TIMESTAMP NULL DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    UNIQUE KEY users_email_unique (email),
    KEY users_is_admin_index (is_admin),
    PRIMARY KEY (id)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci
SQL);

    $isAdminColumn = $pdo->query("SHOW COLUMNS FROM users LIKE 'is_admin'")->fetch();
    if ($isAdminColumn === false) {
        $pdo->exec('ALTER TABLE users ADD COLUMN is_admin TINYINT(1) NOT NULL DEFAULT 0');
    }

    $pdo->exec(<<<SQL
CREATE TABLE IF NOT EXISTS fans (
    id BIGINT UNSIGNED NOT NULL AUTO_INCREMENT,
    user_id BIGINT UNSIGNED NOT NULL,
    display_name VARCHAR(100) NULL,
    favorite_player VARCHAR(100) NULL,
    bio TEXT NULL,
    created_at TIMESTAMP NULL DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    PRIMARY KEY (id),
    UNIQUE KEY fans_user_id_unique (user_id),
    CONSTRAINT fans_user_id_foreign
        FOREIGN KEY (user_id) REFERENCES users(id) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci
SQL);

    $pdo->exec(<<<SQL
CREATE TABLE IF NOT EXISTS sessions (
    id VARCHAR(128) NOT NULL,
    user_id BIGINT UNSIGNED NULL,
    ip_address VARCHAR(45) NULL,
    user_agent VARCHAR(255) NULL,
    payload LONGTEXT NOT NULL,
    last_activity INT UNSIGNED NOT NULL,
    expires_at TIMESTAMP NULL,
    created_at TIMESTAMP NULL DEFAULT CURRENT_TIMESTAMP,
    PRIMARY KEY (id),
    KEY sessions_user_id_index (user_id),
    KEY sessions_last_activity_index (last_activity),
    CONSTRAINT sessions_user_id_foreign
        FOREIGN KEY (user_id) REFERENCES users(id) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci
SQL);

    $pdo->exec(<<<SQL
CREATE TABLE IF NOT EXISTS news (
    id BIGINT UNSIGNED NOT NULL AUTO_INCREMENT,
    title VARCHAR(255) NOT NULL,
    slug VARCHAR(255) NULL,
    article MEDIUMTEXT NOT NULL,
    content MEDIUMTEXT NULL,
    excerpt VARCHAR(500) NULL,
    author VARCHAR(191) NOT NULL,
    author_id BIGINT UNSIGNED NULL,
    tags JSON NULL,
    featured_image VARCHAR(255) NULL,
    user_id BIGINT UNSIGNED NULL,
    category_id BIGINT UNSIGNED NULL,
    status VARCHAR(20) NOT NULL DEFAULT 'draft',
    published_at TIMESTAMP NULL,
    views BIGINT UNSIGNED NOT NULL DEFAULT 0,
    created_at TIMESTAMP NULL DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    PRIMARY KEY (id),
    UNIQUE KEY news_slug_unique (slug),
    KEY news_author_id_index (author_id),
    KEY news_user_id_index (user_id),
    KEY news_status_published_index (status, published_at),
    CONSTRAINT news_author_id_foreign
        FOREIGN KEY (author_id) REFERENCES users(id) ON DELETE SET NULL,
    CONSTRAINT news_user_id_foreign
        FOREIGN KEY (user_id) REFERENCES users(id) ON DELETE SET NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci
SQL);

    $emptySlugRows = $pdo->query("SELECT id FROM news WHERE slug IS NULL OR TRIM(slug) = ''")->fetchAll();
    $checkSlug = $pdo->prepare('SELECT id FROM news WHERE slug = :slug AND id <> :id LIMIT 1');
    $updateSlug = $pdo->prepare('UPDATE news SET slug = :slug WHERE id = :id');
    foreach ($emptySlugRows as $row) {
        $id = (int) $row['id'];
        $baseSlug = 'story-' . $id;
        $slug = $baseSlug;
        $suffix = 1;

        do {
            $checkSlug->execute(['slug' => $slug, 'id' => $id]);
            $slugExists = $checkSlug->fetch() !== false;
            if ($slugExists) {
                $slug = $baseSlug . '-' . $suffix++;
            }
        } while ($slugExists);

        $updateSlug->execute(['slug' => $slug, 'id' => $id]);
    }

    $pdo->exec(<<<SQL
CREATE TABLE IF NOT EXISTS tags (
    id BIGINT UNSIGNED NOT NULL AUTO_INCREMENT,
    name VARCHAR(100) NOT NULL,
    slug VARCHAR(120) NOT NULL,
    created_at TIMESTAMP NULL DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    PRIMARY KEY (id),
    UNIQUE KEY tags_slug_unique (slug)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci
SQL);

    $pdo->exec(<<<SQL
CREATE TABLE IF NOT EXISTS news_tags (
    news_id BIGINT UNSIGNED NOT NULL,
    tag_id BIGINT UNSIGNED NOT NULL,
    PRIMARY KEY (news_id, tag_id),
    KEY news_tags_tag_id_index (tag_id),
    CONSTRAINT news_tags_news_id_foreign
        FOREIGN KEY (news_id) REFERENCES news(id) ON DELETE CASCADE,
    CONSTRAINT news_tags_tag_id_foreign
        FOREIGN KEY (tag_id) REFERENCES tags(id) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci
SQL);

    echo "Database '{$database['database']}' and tables created successfully.\n";
} catch (Throwable $exception) {
    fwrite(STDERR, 'Migration failed: ' . $exception->getMessage() . PHP_EOL);
    exit(1);
}
