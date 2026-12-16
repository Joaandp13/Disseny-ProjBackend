<?php
//Joan Díaz Pérez - DAW2
// Classe que crea i retorna la connexió PDO a la BDD
class Database
{
    // Connexió compartida (només es crea una vegada)
    private static ?PDO $connexio = null;

    public static function getConnexio(): PDO
    {
        // Singleton: reutilitza la mateixa connexió PDO durant tota la petició.
        if (self::$connexio === null) {
            // Llegeix les credencials del .env; si falten, usa valors per defecte de XAMPP.
            $host = (string) ($_ENV['DB_HOST'] ?? getenv('DB_HOST') ?: 'localhost');
            $port = (string) ($_ENV['DB_PORT'] ?? getenv('DB_PORT') ?: '3306');
            $name = (string) ($_ENV['DB_NAME'] ?? getenv('DB_NAME') ?: 'backend_joan_diaz');
            $user = (string) ($_ENV['DB_USER'] ?? getenv('DB_USER') ?: 'root');
            $pass = (string) ($_ENV['DB_PASS'] ?? getenv('DB_PASS') ?: '');
            $charset = (string) ($_ENV['DB_CHARSET'] ?? getenv('DB_CHARSET') ?: 'utf8mb4');

            $dsn = "mysql:host={$host};port={$port};dbname={$name};charset={$charset}";
            self::$connexio = new PDO($dsn, $user, $pass);

            // Mostrar errors com a excepcions i retornar arrays associatius
            self::$connexio->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
            self::$connexio->setAttribute(PDO::ATTR_DEFAULT_FETCH_MODE, PDO::FETCH_ASSOC);
            self::$connexio->setAttribute(PDO::ATTR_EMULATE_PREPARES, false);
        }
        return self::$connexio;
    }
}
