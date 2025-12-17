<?php 
// echo "<pre>";
// var_dump($_SERVER,$_GET,$_POST)."<br>";
// echo "</pre>";
// echo "<pre>";
// var_dump($_FILES);
// echo "</pre>";

$uploadDir = "uploads/";
$contactsFile = 'contact.json';

if($_SERVER["REQUEST_METHOD"]=="POST"){
    $name = filter_input(INPUT_POST,"name", FILTER_SANITIZE_SPECIAL_CHARS);
    
    $email = filter_input(INPUT_POST,"email",FILTER_VALIDATE_EMAIL);
    $number = filter_input(INPUT_POST,"number", FILTER_SANITIZE_NUMBER_INT);

    // var_dump($name, $email, $number);
    if($name && $email && $number && isset($_FILES['image'])){
    //echo "contact added:  $name ($email,$number)";
    if(!is_dir($uploadDir)){
        mkdir($uploadDir,0777, true);
   }
          $imageName = time()."_" . basename($_FILES["image"]["name"]);
          $imagePath = $uploadDir .$imageName;
          if(move_uploaded_file($_FILES["image"]["tmp_name"], $imagePath)){
           // $contacts = file_exists($contactsFile) ? file_get_contents($contactsFile) :[];

           //use json_decode if u r getting string
           $contacts = file_exists($contactsFile) ? json_decode(file_get_contents($contactsFile), true) : [];
             var_dump($contacts);
            $contacts[] = [
                "id"=>rand(1,200000),
                "name"=> $name,
                "email"=> $email,
                "number"=> $number,
                "image"=> $imagePath
            ];

            file_put_contents($contactsFile,json_encode($contacts, JSON_PRETTY_PRINT));
            echo "Contact added";
          }else{
            echo "Image Upload Failed";
          }
}else{
   echo "invalid input";
   }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
</head>
<body>
    <form action="" method="post" enctype="multipart/form-data">
        <label for="">Name</label>
        <input type="text" name="name"><br>
        <label for="">Email</label>
        <input type="email" name="email"><br>
        <label for="">Mobile</label>
        <input type="number" name="number"><br>
        <label for="">Upload Image</label>
        <input type="file" name="image" id=""><br>

        <button type="submit">Add Contact</button>
    </form>
</body>
</html>