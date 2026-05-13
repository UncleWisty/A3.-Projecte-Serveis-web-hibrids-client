-- auth_users: stores users authenticated via Google OAuth2 or local password
CREATE TABLE IF NOT EXISTS auth_users (
    id         VARCHAR(36)  NOT NULL PRIMARY KEY,
    email      VARCHAR(255) NOT NULL UNIQUE,
    password   VARCHAR(255) NULL,          -- NULL for Google-only accounts
    role       VARCHAR(20)  NOT NULL DEFAULT 'STUDENT',
    google_id  VARCHAR(255) NULL,
    name       VARCHAR(255) NULL,
    created_at TIMESTAMP    NOT NULL DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;
