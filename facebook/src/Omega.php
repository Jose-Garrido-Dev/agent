<?php

namespace Omega;

class Omega extends Database
{

    public $dbomega;

    public function __construct()
    {
        $this->dbomega = new Database('sisma');
    }

    public function fbDataApp()
    {

        $query = 'SELECT * FROM facebook_app WHERE state = 1';
        $data = $this->dbomega->returnData($query);
        return $data;

    }

    public function searchfbQueues()
    {
        $query = 'SELECT * FROM queue_face';
        $data = $this->dbomega->returnData($query);
        return $data;

    }

}
