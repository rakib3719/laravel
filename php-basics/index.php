<?php

$name="Labonno";
echo "Name is $name" . "\n";
echo "Her name is $name \n";
$skils = ["Javascript, react, next js, nest js"];
$projects = [
  "title" => "Crickverse",
  "stars"=>10
];

foreach($skils as $skill){
  echo $skill . "\n";
} ;

class User {
  public function __construct (public $name){}
};
$user = new User("Rakib");

echo $user->name . '\n';


if($projects["stars"] === 10){
  echo 'Outstanding' . "\n";
}elseif($projects["stars"] >= 7){
  echo "Good";
} elseif($projects["stars"] >= 5 && $projects["stars"] > 7){
  echo "Bad";
}
