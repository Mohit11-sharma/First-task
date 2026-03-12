<html>
<body>
    <?php
       if($_SERVER["REQUEST_METHOD"]=="POST"){
        $schoolname=test_input($_POST["sname"]);
        $studentname=test_input($_POST["stname"]);
        $class=test_input($_POST["class"]);
        $gender=test_input($_POST["gender"]);
        $dateofbirth=test_input($_POST["dob"]);
        $israinyday=test_input($_POST["rainy"]);
        $chooseday=test_input($_POST["day"]);
        }
        

       function test_input($data){
        $data=trim($data);
        $data=stripslashes($data);
        $data=htmlspecialchars($data);
        return $data;
       }
    ?>
    <?php
       echo "<h2> your input</h2>";
       echo "School Name:-".$schoolname;
       echo"<br>";
       echo "Name:-".$studentname;
       echo"<br>";
       echo "Class:-".$class;
       echo"<br>";
       echo "Gender:-".$gender;
       echo"<br>";
       echo "Date Of Birth:-".$dateofbirth;
       echo"<br>";
       echo "Rainy Day:-".$israinyday;
       echo"<br>";
       echo "Day:-".$chooseday;
       echo"<br>";
       echo"<br>";
       echo"<br>";
       echo"<br>";
       echo"<hr>";
       echo"<h2>Output</h2>";
       if($chooseday=="Sunday"){
        echo "Holiday";
       }
       elseif($israinyday=="Yes"){
        echo"Rainy Day";
       }
       elseif($chooseday=="Saturday"){
        echo"PTA";
       }
       else{
        echo "school is opened";
       }



      // if($chooseday=="Sunday"){
      //   echo "Holiday";
      //  }
      //  elseif($israinyday=="Yes"){
      //   echo"Rainy Day";
      //  }else{
      //    if($chooseday=="Saturday"){
      //       echo"PTA";
      //    }
      //    else{
      //       echo "school is opened";
      //    }
      //  }

      

    ?>
    
</body>
</html>