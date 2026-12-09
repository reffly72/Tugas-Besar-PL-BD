<?php
declare(strict_types=1);

class Database
{
    private string $host = 'localhost';
    private string $user = 'root';
    private string $pass = '';
    private string $dbname = 'db_toko_kain'; // Diperbaiki agar sama dengan schema.sql
    private ?mysqli $conn = null;

    public function getConnection(): mysqli
    {
        if ($this->conn === null) {
            mysqli_report(MYSQLI_REPORT_STRICT | MYSQLI_REPORT_ERROR);
            try {
                $this->conn = new mysqli($this->host, $this->user, $this->pass, $this->dbname);
                $this->conn->set_charset('utf8mb4');
            } catch (mysqli_sql_exception $e) {
                error_log('Database Connection Error: ' . $e->getMessage());
                throw new RuntimeException('Koneksi database gagal. Silakan coba lagi nanti.');
            }
        }

        return $this->conn;
    }

    public function closeConnection(): void
    {
        if ($this->conn !== null) {
            $this->conn->close();
            $this->conn = null;
        }
    }
}