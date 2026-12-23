<?php

require_once __DIR__ . "/User.php";

class BusinessOwner extends User {

    public function __construct() {
        parent::__construct();
        $this->role = "business_owner";
    }

}

?>