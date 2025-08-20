<?php
// You are building a simple PHP application for a teacher
//to input marks for 4 students. Each of the students has marks in 3 subjects.
//You need to :
//1. Display each student's name, marks of each subjects, and total marks.


// $students = ["James", "John", "Jack"];

// $Subjects = ["Science", "Maths", "English", "Social"];
// $count = 0;


function James(){
$Science  = 80;
$Maths    = 90;
$English  = 75;
$Social   = 70;
    echo "Name: James" . "<br>";
    echo "Science: " . ($Science += 5) . "<br>";
    echo "Maths: " . ($Maths += 5) . "<br>";
    echo "English: " . ($English += 5) . "<br>";
    echo "Social: " . ($Social += 5) . "<br>";
    echo "<br>";

}
function Jack(){
$Science  = 80;
$Maths    = 90;
$English  = 75;
$Social   = 70;
    echo "Name: Jack" . "<br>";
    echo "Science: " . ($Science -= 5) . "<br>";
    echo "Maths: " . ($Maths -= 5) . "<br>";
    echo "English: " . ($English -= 5) . "<br>";
    echo "Social: " . ($Social -= 5) . "<br>";
    echo "<br>";

}

function John(){
$Science  = 80;
$Maths    = 90;
$English  = 75;
$Social   = 70;
    echo "Name: John" . "<br>";
    echo "Science: " . ($Science += 3) . "<br>";
    echo "Maths: " . ($Maths -= 3) . "<br>";
    echo "English: " . ($English += 3) . "<br>";
    echo "Social: " . ($Social -= 3) . "<br>";
    echo "<br>";

}
echo James();
echo Jack();
echo John();



// for($i = 0; $i<=2; $i++) {

//     echo ("Name: " .$students[$i] ."<br>");
//     for ($a = 0; $a < 4; $a++) {
//         echo ($Subjects[$a] . ": ");
//         echo (Subby($a)[$i] . "<br>" );

//     }
//     echo "<br>";

// }


?>