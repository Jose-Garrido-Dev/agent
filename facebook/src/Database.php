<?php 

namespace Omega;

require_once "../config_omega.php";

class Database
{

    private $host = DB_HOST;
    private $user = DB_USER;
    private $pass = DB_PASS;
    private $db;
    private $connect;
    private $data;

    public function __construct($db)
    {

        $this->db = $db;
        $this->connect = new \mysqli($this->host, $this->user, $this->pass, $this->db);
        if ($this->connect->connect_error) {
            die("Connection failed: " . $this->connect->connect_error);
        }
    }

    public function returnData($query)
    {

        unset($this->data);

        $result = $this->connect->query($query);

        if ($result->num_rows > 0) {

            while ($row = $result->fetch_assoc()) {
                $this->data[] = $row;
            }

            return $this->data;

            $result->free();

        } else {

            return false;
        }

    }

    public function insertData($query)
    {

        $insert = $this->connect->query($query);

        if ($insert) {
            $last_id = $this->connect->insert_id;
            return $last_id;
        } else {
            return false;
        }
    }

}



?>