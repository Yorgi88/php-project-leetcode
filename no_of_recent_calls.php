<?php

class RecentCounter {
  private $queue;
  public function __construct(){
    $this->queue = new SplQueue();
  }

  public function solution($t){
    $this->queue->enqueue($t);
    $threshold = $t - 3000;
    while(!$this->queue->isEmpty() && $this->queue->bottom() < $threshold){
        $this->queue->dequeue(); 
    }
    return $this->queue->count();
  }
  
}

$res = new RecentCounter();
echo $res->solution(1)."\n";
echo $res->solution(100)."\n";
echo $res->solution(3001)."\n";
echo $res->solution(3002)."\n";


?>