
<?php
require_once("DbConfig.php");

class Mobile {

    public function getAllMobile() {

        $config = new DbConfig();

        $conn = new mysqli(
            $config->serverName,
            $config->userName,
            $config->passCode,
            $config->dbName
        );

        $sql = "SELECT * FROM mobiles";
        $result = $conn->query($sql);

        $mobiles = array();

        while($row = $result->fetch_assoc()) {
            $mobiles[$row['id']] = $row['name'];
        }

        $conn->close();

        return $mobiles;
    }

    public function getMobile($id) {

        $mobiles = $this->getAllMobile();

        if(isset($mobiles[$id])) {
            return array($id => $mobiles[$id]);
        }

        return array();
    }
}
?>
