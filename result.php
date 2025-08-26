<?php

function calculateGrade($percentage){
    switch(true){
        case($percentage>=80):
            return "A+";

    
    case($percentage>=70):
        return "A";
    
    case ($percentage>=60):
        return "A-";

    case ($percentage>=50):
        return "B";

    
    case ($percentage>=40):
        return "C";
        case ($percentage>=33):
        return "D";
        default: 
        return "F";

    }
}

//function to calculate result

function calculateResult($marks){
    $totalSubjects=count($marks);
    $totalMarks=array_sum($marks);
    $percentage=$totalMarks/$totalSubjects;

    //check if any subject has failed

    $failed=false;
    foreach($marks as $mark){
        if($mark<33){
            $failed=true;
            break;
        }
    }

    $grade=calculateGrade($percentage);
    $result=$failed ? "Fail": "pass";

    echo "Total marks: $totalMarks <br>";
    echo "Average: " . number_format($percentage,2) . "<br>";
    echo "Grade: $grade <br>";
    echo "Result: $result <br>";

}
  $studentMarks=[

            "Math" => 85,
    "English" => 74,
    "Science" => 67,
    "History" => 90,
    "Computer" => 30
    ];
    echo "<h3>Student Result:</h3>";
    calculateResult($studentMarks);