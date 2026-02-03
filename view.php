<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>View Page</title>

    <style>
        table, th, tr, td{
            border: 1px solid black;
            border-collapse:collapse ;
            padding: 10px 25px;
        }
        h1{
            text-align: center;
            color: rgb(1, 1, 64);
        }
        a{
            margin: auto;
            display: block;
        }
        p{
            text-align: center;
            margin: 30px;
        }
        p a{
            font-size: large;
            border: 1px solid black;
            border-radius: 5px;
            padding: 10px 25px;
            text-decoration: none;
        }
         p a:hover{
            background-color:rgb(1, 1, 64) ;
            color: white;
            transition: 0.5s;

         }
    </style>
</head>
<body>
    <?php
    $name = $_POST["name"];
    $category = $_POST["category"];
    echo"<h1> Students with ". $name. $category." </h1>";

    if (!($name == "") ){
        $sql = "SELECT * FROM students WHERE full_name LIKE '%$name%'";
    }
      if (!($category == "") ){
        $sql = "SELECT * FROM students WHERE category = '$category'";
    }

    $conn = mysqli_connect("localhost","root","","aict_project");

  $result = mysqli_query($conn, $sql);
  if (mysqli_num_rows($result) > 0){

    // Table start
    echo "<table>";

    // Fetch first row to get headers
    $row = mysqli_fetch_assoc($result);
    
    // Table header
    echo "<tr>";
    foreach ($row as $key => $value) {
        echo "<th>" . $key. "</th>";
    }
    echo "</tr>";

    // First row values
    echo "<tr>";
    foreach ($row as $key => $value) {
        echo "<td>$value</td>";
    }
    echo "</tr>";

    // Loop through remaining rows
    while($row = mysqli_fetch_assoc($result)){
        echo "<tr>";
        foreach ($row as $key => $value) {
            echo "<td>$value</td>";
        }
        echo "</tr>";
    }

    echo "</table>";
} else {
    echo "No records found!";
}


    
    
    
    
    
    
    
    
    
    
    ?>
    <p><a href="view.html"><b>Go Back To Search</b></a></p>
    
</body>
</html>