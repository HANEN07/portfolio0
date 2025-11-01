
<?php
include 'db.php';

header('Content-Type: application/json');
header('Access-control-allow-origin: *');

try{
    $sql = "SELECT * FROM products";
    $result = $conn->query($sql);

    $prducts =[];
    if($result && $result->num_rows>0);
    while($row = $result->fetch_assoc()){

        $prducts[] =$row ;
    }
    echo json_encode($prducts);

} catch (Exception $e){
    http_response_code(500);
    echo json_encode($e->getMessage());

}

$conn -> close();