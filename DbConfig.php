
<?php
class DbConfig {

    public $serverName;
    public $userName;
    public $passCode;
    public $dbName;
    public $port;

    public function __construct() {
        $db = parse_url(getenv("DATABASE_URL"));

        $this->serverName = $db["host"];
        $this->userName = $db["user"];
        $this->passCode = $db["pass"];
        $this->dbName = ltrim($db["path"], "/");
        $this->port = $db["port"];
    }
}
?>
