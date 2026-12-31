<?php
if(!defined('CF_ACCOUNT_ID')){
    require_once(__DIR__ . "/../initialize.php");
}
if (!defined('MYSQLI_ASSOC')) define('MYSQLI_ASSOC', 1);
if (!defined('MYSQLI_NUM')) define('MYSQLI_NUM', 2);
if (!defined('MYSQLI_BOTH')) define('MYSQLI_BOTH', 3);

class D1Result {
    private $rows = [];
    private $index = 0;
    public $num_rows = 0;

    public function __construct($rows = []) {
        $this->rows = is_array($rows) ? array_values($rows) : [];
        $this->num_rows = count($this->rows);
    }

    public function fetch_assoc() {
        if ($this->index >= $this->num_rows) {
            return null;
        }
        return $this->rows[$this->index++];
    }

    public function fetch_array($mode = MYSQLI_BOTH) {
        $row = $this->fetch_assoc();
        if ($row === null) {
            return null;
        }
        if ($mode === MYSQLI_ASSOC) {
            return $row;
        }
        $num = array_values($row);
        if ($mode === MYSQLI_NUM) {
            return $num;
        }
        return array_merge($row, $num);
    }

    public function fetch_all($mode = MYSQLI_ASSOC) {
        if ($mode === MYSQLI_ASSOC) {
            return $this->rows;
        }
        $out = [];
        foreach ($this->rows as $row) {
            if ($mode === MYSQLI_NUM) {
                $out[] = array_values($row);
            } else {
                $out[] = array_merge($row, array_values($row));
            }
        }
        return $out;
    }

    public function data_seek($offset = 0) {
        $this->index = max(0, min((int)$offset, $this->num_rows));
        return true;
    }
}

class D1Connection {
    private $accountId;
    private $databaseId;
    private $apiToken;

    public $error = '';
    public $errno = 0;
    public $insert_id = 0;
    public $affected_rows = 0;

    public function __construct($accountId, $databaseId, $apiToken) {
        $this->accountId = trim((string)$accountId);
        $this->databaseId = trim((string)$databaseId);
        $this->apiToken = trim((string)$apiToken);
    }

    public function real_escape_string($str) {
        return str_replace("'", "''", (string)$str);
    }

    public function escape_string($str) {
        return $this->real_escape_string($str);
    }

    public function query($sql) {
        $this->error = '';
        $this->errno = 0;
        $this->affected_rows = 0;

        if (empty($this->accountId) || empty($this->databaseId) || empty($this->apiToken)) {
            $this->error = 'Cloudflare D1 credentials are not configured.';
            return false;
        }

        $trimmed = ltrim((string)$sql);
        $isRead = preg_match('/^(SELECT|PRAGMA|WITH|EXPLAIN)\b/i', $trimmed) === 1;

        // Enable foreign key cascades for DELETE statements
        $payloadSql = $sql;
        $hasPrefix = false;
        if (preg_match('/^DELETE\b/i', $trimmed) === 1) {
            $payloadSql = "PRAGMA foreign_keys = ON; " . $sql;
            $hasPrefix = true;
        }

        $url = "https://api.cloudflare.com/client/v4/accounts/{$this->accountId}/d1/database/{$this->databaseId}/query";
        $body = json_encode(['sql' => $payloadSql]);

        $ch = curl_init($url);
        curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
        curl_setopt($ch, CURLOPT_POST, true);
        curl_setopt($ch, CURLOPT_POSTFIELDS, $body);
        curl_setopt($ch, CURLOPT_TIMEOUT, 30);
        curl_setopt($ch, CURLOPT_HTTPHEADER, [
            'Authorization: Bearer ' . $this->apiToken,
            'Content-Type: application/json'
        ]);

        $response = curl_exec($ch);
        if ($response === false) {
            $this->error = 'cURL error: ' . curl_error($ch);
            curl_close($ch);
            return false;
        }
        $httpCode = curl_getinfo($ch, CURLINFO_HTTP_CODE);
        curl_close($ch);

        $data = json_decode($response, true);
        if (!is_array($data) || empty($data['success'])) {
            $msg = 'Cloudflare D1 query failed';
            if (!empty($data['errors'][0]['message'])) {
                $msg = $data['errors'][0]['message'];
            } elseif ($httpCode >= 400) {
                $msg .= " (HTTP {$httpCode})";
            }
            $this->error = $msg;
            return false;
        }

        $results = $data['result'] ?? [];
        $stmtResult = $hasPrefix && count($results) > 1 ? $results[count($results) - 1] : ($results[0] ?? []);

        if (isset($stmtResult['meta'])) {
            $meta = $stmtResult['meta'];
            if (isset($meta['last_row_id']) && $meta['last_row_id'] > 0) {
                $this->insert_id = (int)$meta['last_row_id'];
            }
            if (isset($meta['changes'])) {
                $this->affected_rows = (int)$meta['changes'];
            }
        }

        if ($isRead) {
            return new D1Result($stmtResult['results'] ?? []);
        }

        return true;
    }

    public function close() {
        return true;
    }
}

class DBConnection {
    public $conn;

    public function __construct() {
        if (!isset($this->conn)) {
            $accountId = defined('CF_ACCOUNT_ID') ? CF_ACCOUNT_ID : getenv('CF_ACCOUNT_ID');
            $databaseId = defined('CF_D1_DATABASE_ID') ? CF_D1_DATABASE_ID : getenv('CF_D1_DATABASE_ID');
            $apiToken = defined('CF_API_TOKEN') ? CF_API_TOKEN : getenv('CF_API_TOKEN');

            $this->conn = new D1Connection($accountId, $databaseId, $apiToken);
        }
    }

    public function __destruct() {
        if ($this->conn) {
            $this->conn->close();
        }
    }
}
?>
