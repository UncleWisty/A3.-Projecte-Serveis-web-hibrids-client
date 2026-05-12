#!/usr/bin/env sh
set -e

if [ -f /var/www/backend/.env.docker ] && [ ! -f /var/www/backend/.env ]; then
    cp /var/www/backend/.env.docker /var/www/backend/.env
fi

php -r '
$host = getenv("DB_HOST") ?: "mysql";
$port = getenv("DB_PORT") ?: "3306";
$db = getenv("DB_NAME") ?: "school";
$user = getenv("DB_USER") ?: "root";
$pass = getenv("DB_PASSWORD") ?: "";
$attempts = 60;
while ($attempts-- > 0) {
    try {
        new PDO("mysql:host={$host};port={$port};dbname={$db}", $user, $pass);
        exit(0);
    } catch (Throwable $e) {
        usleep(500000);
    }
}
fwrite(STDERR, "Database not ready\n");
exit(1);
';

php /var/www/backend/bin/doctrine orm:schema-tool:update --force

php -r '
$host = getenv("DB_HOST") ?: "mysql";
$port = getenv("DB_PORT") ?: "3306";
$db = getenv("DB_NAME") ?: "school";
$user = getenv("DB_USER") ?: "root";
$pass = getenv("DB_PASSWORD") ?: "";
$clientId = getenv("OAUTH_DEFAULT_CLIENT_ID") ?: "school-spa-client";
$clientSecret = getenv("OAUTH_DEFAULT_CLIENT_SECRET") ?: "school-spa-secret";

$pdo = new PDO("mysql:host={$host};port={$port};dbname={$db};charset=utf8mb4", $user, $pass, [
    PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
    PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
]);

$pdo->exec("CREATE TABLE IF NOT EXISTS oauth_clients (
    id VARCHAR(100) NOT NULL,
    name VARCHAR(255) NOT NULL,
    secret VARCHAR(255) NOT NULL,
    PRIMARY KEY (id)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci");

$pdo->exec("CREATE TABLE IF NOT EXISTS oauth_access_tokens (
    id BIGINT UNSIGNED NOT NULL AUTO_INCREMENT,
    client_id VARCHAR(100) NOT NULL,
    token_hash CHAR(64) NOT NULL,
    expires_at DATETIME NOT NULL,
    revoked TINYINT(1) NOT NULL DEFAULT 0,
    created_at DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
    PRIMARY KEY (id),
    UNIQUE KEY uniq_oauth_access_tokens_token_hash (token_hash),
    KEY idx_oauth_access_tokens_client_id (client_id),
    KEY idx_oauth_access_tokens_expires_at (expires_at),
    CONSTRAINT fk_oauth_access_tokens_client_id FOREIGN KEY (client_id) REFERENCES oauth_clients (id) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci");

$stmt = $pdo->prepare("INSERT INTO oauth_clients (id, name, secret) VALUES (:id, :name, :secret) ON DUPLICATE KEY UPDATE name = VALUES(name), secret = VALUES(secret)");
$stmt->execute([
    "id" => $clientId,
    "name" => "School SPA Client",
    "secret" => $clientSecret,
]);
';

exec apache2-foreground
