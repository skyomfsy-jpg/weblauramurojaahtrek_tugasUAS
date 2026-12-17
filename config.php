<?php
// Koneksi database menggunakan class OOP dan PDO.
class Database
{
    private string $host = "sql302.infinityfree.com";
    private string $dbname = "mif0_43719605_XXXck";
    private string $username = "rif0_43719605oot";
    private string $password = "3UoR5i6YPMiLh";
    private ?PDO $connection = null;

    public function connect(): PDO
    {
        if ($this->connection === null) {
            try {
                $this->connection = new PDO(
                    "mysql:host={$this->host};dbname={$this->dbname};charset=utf8mb4",
                    $this->username,
                    $this->password,
                    [
                        PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
                        PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
                        PDO::ATTR_EMULATE_PREPARES => false
                    ]
                );
            } catch (PDOException $e) {
                exit("Koneksi database gagal. Periksa pengaturan di config.php.");
            }
        }
        return $this->connection;
    }
}

$db = (new Database())->connect();
