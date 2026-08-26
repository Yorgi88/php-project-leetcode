<?php

class Operation {
    private $list;
    private $indexMap;

    public function __construct(){
        $this->list = [];
        $this->indexMap = [];
    }

    public function insert($val){
        //check if already exists
        if(isset($this->indexMap[$val])){
            return false;
        }
        $this->list[] = $val;
        $this->indexMap[$val] = count($this->list) -1;
    }

    public function delete($val){
        if(!isset($this->indexMap[$val])){
            return false;
        }
        $index = $this->indexMap[$val];
        $lastValue = $this->list[count($this->list) -1];
        $this->list[$index] = $lastValue;
        $this->indexMap[$lastValue] = $index;
        array_pop($this->list);
        unset($this->indexMap[$val]);
        return true;
    }

    public function getRandom(){
        $random_index = rand(0, count($this->list) -1);
        $getRand = $this->list[$random_index];
        return $getRand;
    }
}

$res = new Operation();
$res->insert(20);
$res->insert(30);
$res->insert(40);
$res->insert(50);
$res->delete(30);
print_r($res->getRandom());



?>