<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class BootstrapSchema
{
    private static $bootstrapped = FALSE;
    private $databaseName = 'cbtadmin';

    public function ensure()
    {
        if (self::$bootstrapped) {
            return;
        }

        $connection = $this->connect();
        if (!$connection) {
            http_response_code(503);
            echo 'CBT Admin database is not ready.';
            exit;
        }

        if (!$this->tableExists($connection, 'schema_version')) {
            $this->runSchema($connection);
        }

        $this->runPendingMigrations($connection);
        $this->seedDefaults($connection);
        self::$bootstrapped = TRUE;
        $connection->close();
    }

    private function connect()
    {
        mysqli_report(MYSQLI_REPORT_OFF);

        $host = getenv('CBTADMIN_DB_HOST') ?: 'cbtadmin-db';
        $user = getenv('CBTADMIN_DB_USER') ?: 'cbtadmin';
        $password = getenv('CBTADMIN_DB_PASSWORD') ?: 'cbtadmin_pass';
        $database = getenv('CBTADMIN_DB_NAME') ?: $this->databaseName;
        $port = (int) (getenv('CBTADMIN_DB_PORT') ?: 3306);
        $this->databaseName = $database;

        $connection = @new mysqli($host, $user, $password, $database, $port);

        if ($connection->connect_errno) {
            log_message('error', 'CBT Admin DB bootstrap failed: '.$connection->connect_error);
            return NULL;
        }

        $connection->set_charset('utf8mb4');

        return $connection;
    }

    private function tableExists(mysqli $connection, $tableName)
    {
        $statement = $connection->prepare(
            'SELECT 1 FROM information_schema.tables WHERE table_schema = ? AND table_name = ? LIMIT 1'
        );
        $statement->bind_param('ss', $this->databaseName, $tableName);
        $statement->execute();
        $statement->store_result();
        $exists = $statement->num_rows > 0;
        $statement->close();

        return $exists;
    }

    private function runSchema(mysqli $connection)
    {
        $schemaPath = APPPATH.'schema/base.sql';
        $schemaSql = file_get_contents($schemaPath);
        $statements = $this->splitStatements($schemaSql);

        foreach ($statements as $statement) {
            if (!$connection->query($statement)) {
                log_message('error', 'CBT Admin schema error: '.$connection->error.' | SQL: '.$statement);
                http_response_code(500);
                echo 'Failed to initialize CBT Admin schema.';
                exit;
            }
        }
    }

    private function runPendingMigrations(mysqli $connection)
    {
        $migrationPath = APPPATH.'schema/migrations';
        if (!is_dir($migrationPath)) {
            return;
        }

        $currentVersion = $this->currentVersion($connection);
        $files = glob($migrationPath.DIRECTORY_SEPARATOR.'*.sql');
        sort($files, SORT_NATURAL);

        foreach ($files as $file) {
            $metadata = $this->migrationMetadata($file);
            if (!$metadata || $metadata['version'] <= $currentVersion) {
                continue;
            }

            $schemaSql = file_get_contents($file);
            $statements = $this->splitStatements($schemaSql);

            foreach ($statements as $statement) {
                if (!$connection->query($statement)) {
                    log_message('error', 'CBT Admin migration error: '.$connection->error.' | SQL: '.$statement);
                    http_response_code(500);
                    echo 'Failed to upgrade CBT Admin schema.';
                    exit;
                }
            }

            $this->recordMigration($connection, $metadata['version'], $metadata['label']);
            $currentVersion = $metadata['version'];
        }
    }

    private function currentVersion(mysqli $connection)
    {
        $result = $connection->query('SELECT MAX(version) AS current_version FROM schema_version');
        if (!$result) {
            return 0;
        }

        $row = $result->fetch_assoc();
        $result->free();

        return (int) ($row['current_version'] ?? 0);
    }

    private function migrationMetadata($file)
    {
        if (!preg_match('/^(\d+)_([a-z0-9_]+)\.sql$/i', basename($file), $matches)) {
            return NULL;
        }

        return array(
            'version' => (int) $matches[1],
            'label' => $matches[2],
        );
    }

    private function recordMigration(mysqli $connection, $version, $label)
    {
        $statement = $connection->prepare(
            'INSERT INTO schema_version (version, label, applied_at) VALUES (?, ?, NOW())
             ON DUPLICATE KEY UPDATE label = VALUES(label), applied_at = VALUES(applied_at)'
        );
        $statement->bind_param('is', $version, $label);
        $statement->execute();
        $statement->close();
    }

    private function splitStatements($sql)
    {
        $statements = array();
        $buffer = '';
        $inString = FALSE;
        $stringChar = '';
        $length = strlen($sql);

        for ($i = 0; $i < $length; $i++) {
            $char = $sql[$i];
            $nextChar = $i + 1 < $length ? $sql[$i + 1] : '';

            if (!$inString && $char === '-' && $nextChar === '-') {
                while ($i < $length && $sql[$i] !== "\n") {
                    $i++;
                }
                continue;
            }

            if (!$inString && $char === '/' && $nextChar === '*') {
                $i += 2;
                while ($i < $length - 1 && !($sql[$i] === '*' && $sql[$i + 1] === '/')) {
                    $i++;
                }
                $i++;
                continue;
            }

            if (($char === '"' || $char === "'") && ($i === 0 || $sql[$i - 1] !== '\\')) {
                if ($inString && $stringChar === $char) {
                    $inString = FALSE;
                    $stringChar = '';
                } elseif (!$inString) {
                    $inString = TRUE;
                    $stringChar = $char;
                }
            }

            if (!$inString && $char === ';') {
                $statement = trim($buffer);
                if ($statement !== '') {
                    $statements[] = $statement;
                }
                $buffer = '';
                continue;
            }

            $buffer .= $char;
        }

        $statement = trim($buffer);
        if ($statement !== '') {
            $statements[] = $statement;
        }

        return $statements;
    }

    private function seedDefaults(mysqli $connection)
    {
        $this->seedSettings($connection);
        $this->seedAdminUser($connection);
    }

    private function seedSettings(mysqli $connection)
    {
        $defaults = array(
            'site_name' => getenv('CBTADMIN_APP_NAME') ?: 'CBT Admin',
            'school_name' => getenv('CBTADMIN_SCHOOL_NAME') ?: 'Server CBT',
            'moodle_base_url' => getenv('CBTADMIN_MOODLE_URL') ?: 'http://localhost/',
            'contact_email' => getenv('CBTADMIN_DEFAULT_ADMIN_EMAIL') ?: 'admin@cbt.local',
            'support_phone' => '',
            'timezone' => getenv('CBTADMIN_TIMEZONE') ?: 'Asia/Jakarta',
            'notes' => 'Fresh deployment. Data can be entered from the admin dashboard.',
            'active_exam_activity_id' => '',
            'active_exam_session_id' => '',
            'current_token' => '',
            'token_visible' => '0',
            'login_locked' => '0',
            'resume_timer_enabled' => '1',
            'anti_submit_minutes' => '1000',
            'anti_newtab_enabled' => '0',
            'passing_score' => '75',
            'runtime_notes' => '',
        );

        $sql = 'INSERT IGNORE INTO settings (setting_key, setting_value, updated_at)
            VALUES (?, ?, NOW())';
        $statement = $connection->prepare($sql);

        foreach ($defaults as $key => $value) {
            $statement->bind_param('ss', $key, $value);
            $statement->execute();
        }

        $statement->close();
    }

    private function seedAdminUser(mysqli $connection)
    {
        $email = getenv('CBTADMIN_DEFAULT_ADMIN_EMAIL') ?: 'admin@cbt.local';
        $name = getenv('CBTADMIN_DEFAULT_ADMIN_NAME') ?: 'Administrator CBT';
        $password = getenv('CBTADMIN_DEFAULT_ADMIN_PASSWORD') ?: 'Admin123!Change';
        $username = getenv('CBTADMIN_DEFAULT_ADMIN_USERNAME') ?: $this->defaultUsername($email);
        $role = 'superadmin';
        $passwordHash = password_hash($password, PASSWORD_DEFAULT);

        $sql = 'INSERT IGNORE INTO admin_users (full_name, username, email, password_hash, role, is_active, created_at, updated_at)
            VALUES (?, ?, ?, ?, ?, 1, NOW(), NOW())';

        $statement = $connection->prepare($sql);
        $statement->bind_param('sssss', $name, $username, $email, $passwordHash, $role);
        $statement->execute();
        $statement->close();

        $update = $connection->prepare(
            'UPDATE admin_users
             SET full_name = ?, username = ?, updated_at = NOW()
             WHERE email = ? AND role = ? AND (username IS NULL OR username = "" OR username = CONCAT("user", id))'
        );
        $update->bind_param('ssss', $name, $username, $email, $role);
        $update->execute();
        $update->close();
    }

    private function defaultUsername($email)
    {
        $identity = strtolower(trim((string) strstr($email, '@', TRUE)));
        if ($identity === '') {
            return 'admin';
        }

        $username = preg_replace('/[^a-z0-9]+/', '.', $identity);
        $username = trim($username, '.');

        return $username ?: 'admin';
    }
}
