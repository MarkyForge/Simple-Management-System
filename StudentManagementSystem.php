<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Student Management System</title>
</head>
<body>
    <?php 
        $student = [
            [
                "Name" =>  "Juan Dela Cruz",
                "Age" => 20 ,
                "Course" => "BSHM",
                "Year Level" => "2nd Year",
                "Average" => 99
            ],
                [
                "Name" => "Maria Santos",
                "Age" => 20,
                "Course" => "BSHM",
                "Year Level" => "2nd Year", 
                "Average" => 73
            ],
                [
                "Name" => "Joshua Reyes",
                "Age" => 20,
                "Course" => "BSHM",
                "Year Level" => "2nd Year",
                "Average" => 98
            ],
                [
                "Name" => "Angela Cruz",
                "Age" => 20,
                "Course" => "BSHM",
                "Year Level" => "2nd Year" ,
                "Average" => 100
            ],
                [
                "Name" => "Daniel Garcia",
                "Age" => 20,
                "Course" => "BSHM" ,
                "Year Level" => "2nd Year",
                "Average" => 80
            ],
                [
                "Name" => "Michael Ramos",
                "Age" => 20,
                "Course" => "BSHM",
                "Year Level" => "2nd Year",
                "Average" => 74
            ],
                [
                "Name" => "Nicole Flores",
                "Age" => 20,
                "Course" => "BSHM",
                "Year Level" => "2nd Year",
                "Average" => 85
            ],
                [
                "Name" => "Kevin Bautista",
                "Age" => 20 ,
                "Course" => "BSHM" ,
                "Year Level" => "2nd Year",
                "Average" => 77
            ],
                [
                "Name" => "Chihiroooooo",
                "Age" => 20,
                "Course" =>  "BSHM",
                "Year Level" => "2nd Year",
                "Average" => 91
            ],
                [
                "Name" => "Madieeeeeeee",
                "Age" => 20,
                "Course" => "BSHM",
                "Year Level" => "2nd Year",
                "Average" => 99
            ]
        ];

        function displayStudents($student){
            foreach($student as $students){
                echo $students["Name"] . "<br>";
                echo $students["Age"] . "<br>";
                echo $students["Course"] . "<br>";
                echo $students["Year Level"] . "<br>";
                echo $students["Average"] . "<br>";
                echo "<br>";
            }
        }

        function deanLister($student){
            foreach($student as $students){
                if($students["Average"] > 90){
                    echo "Dean Lister Student: " ;
                    echo $students["Name"];
                    echo "<hr>";
                }
            }
        }

        function displayFailedStudent($student){
            foreach($student as $students){
                if($students["Average"] < 75){
                    echo "Failed Students: ";
                    echo $students["Name"] . "<br>";
                    echo "<hr>";
                }
            }
        }

        function displayPassedStudent($student){
            foreach($student as $students){
                if($students["Average"] > 75){
                    echo "Passed Student: ";
                    echo $students["Name"];
                    echo "<hr>";

                }
            }
        }
        
        displayStudents($student);
        deanLister($student);
        displayFailedStudent($student);
        displayPassedStudent($student);
    ?>
</body>
</html>