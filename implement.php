<?php

// HASHMAPS
// note that in php, a key can either be an integer or str
$map = [];  // -> empty map

// $users = [
//     'name' => 'bob',
//     'age' => 20,
//     'language' => 'php'
// ];
// echo $users['name']."\n";

// adding values to the hashmap
// $scores = [];
// $scores['Brad'] = 67;
// $scores['Alison'] = 88;

// if(isset($scores['Alison'])){
//     echo "Alison exists";
// }

// iterating through an hashmap
// foreach($users as $key => $value){
//     echo "$key : $value\n";
// }

// $fruits = ['apples', 'oranges', 'pawpaw', 'apples', 'pawpaw', 'pawpaw', 'mango'];

// $counts = [];

// foreach($fruits as $fruit){
//     $counts[$fruit] = ($counts[$fruit] ?? 0)+1;
//     print_r($counts);
// }

// $students = [
//     ["name" => "Bredley", "grade" => "A"],
//     ["name"=> "Sophia" , "grade" => "A"],
//     ["name" => "Greg", "grade" => "B"],
// ];

// $grouped = [];

// foreach($students as $student){
//     $grade = $student['grade'];
//     if(!isset($grouped[$grade])){
//         $grouped[$grade] = [];
//     }
//     $grouped[$grade][] = $student['name'];
// }
// print_r($grouped);



 // QUEUES IN PHP
 // BEST WAY TO IMPLEMENT QUEUES IN THUS LANG IS USING SplQueue()

 $queue = new SplQueue();
 $queue->enqueue('Alice');
 $queue->enqueue('Jared');
 $queue->enqueue('Bob');
 $queue->enqueue('Lasso');

//  echo $queue->bottom();
 $first_served = $queue->dequeue();
 echo $first_served."\n";
 echo $queue->bottom()."\n";

//  $array =['red', 'blue', 'green', 'yellow'];
//  $thirds = array_slice($array, 0, 3);
//  print_r($thirds);

function maxSumFixed(array $array, int $k){
    if(count($array) < $k){
        return 'Error';
    }
    $windowSum = array_sum(array_slice($array, 0, $k));
    $maxSum = $windowSum;
    for($i=$k; $i<count($array); $i++){
        $windowSum += $array[$i] - $array[$i-$k];
        $maxSum = max($maxSum, $windowSum);
    }
    return $maxSum;
}

$arr = [1,4,2,10,23,3];
$res = maxSumFixed($arr, 3);
echo $res;
?>