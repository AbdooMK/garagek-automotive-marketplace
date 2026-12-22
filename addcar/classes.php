<?php
class addCar {
    protected $con;
    public function __construct($connection){
        $this->con=$connection;
    }

    public function getBrands(){
        $data =$this->con->prepare('select * from brands
        ');
        $data -> execute();
        $brands = $data -> fetchAll();
        return $brands;
    }
}