<?php 
if(isset($_GET['id'])){
    $contactsFile = 'contact.json';
    $contacts = file_exists($contactsFile) ? 
                json_decode(file_get_contents($contactsFile), true) : [];

                //remove contact by name
                $contacts = array_filter($contacts,fn($c)=>$c['id']!==(int)$_GET['id']);

                file_put_contents($contactsFile
                ,json_encode($contacts,JSON_PRETTY_PRINT));

                echo "contact deleted";
}
?>