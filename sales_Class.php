<?php
include_once "db_config.php";


class Product{

public $id;
public $name;
public $email;
public $address;
public $mobile;

public function __construct($id, $name, $email, $address, $mobile)
{
   $this->id=$id;
   $this->name=$name;
   $this->email=$email;
   $this->address=$address;
   $this->mobile=$mobile;
}


public function save (){

    global $db;
    $save=$db->query("insert into sales (name, email, address, mobile)VALUES('$this->name', '$this->email','$this->address','$this->mobile')");
    if ($save) {
     echo "Data save successfully";
    }
}



public static function delete ($id){
global $db;
$delete=$db->query("delete from sales where id=$id");
if ($delete) {
    return "Data Delete successfully";
}
}


public static function find($id){
    global $db;
     $data= $db->query("select * from sales where id=$id");
   
     $product = $data->fetch_assoc();
        if(count($product)){
          return $product;
     
        }
    }


public function update(){
    global $db;
    $update=$db->query("update sales set name='$this->name', email='$this->email', address='$this->address', mobile='$this->mobile' where id=$this->id " );
    if($update){
         return ("Update successfully");
     }
}


public static function getAll(){
    global $db;
    $data = $db->query("SELECT * FROM sales");

    $html = '<table border="1" cellpadding="3" cellspacing="0">';
    $html .= "<tr>
                <th>ID</th>
                <th>Name</th>
                <th>Email</th>
                <th>Address</th>
                <th>Mobile</th>
                <th>Action</th>
              </tr>";

    if($data->num_rows > 0){
        while($row = $data->fetch_object()){
            $html .= "<tr>
                        <td>{$row->id}</td>
                        <td>{$row->name}</td>
                        <td>{$row->email}</td>
                        <td>{$row->address}</td>
                        <td>{$row->mobile}</td>
                        <td>
                            <a href='productApp.php?HR={$row->id}'><button>Update</button></a>
                            <a href='productApp.php?id={$row->id}'><button>Delete</button></a>
                        </td>
                      </tr>";
        }
    } 
        
    

    $html .= "</table>";
    return $html;
}





}



// $user = new Product('','Shofiqul', 'shofiqul@gmail.com','Masters Hall', '01570000007') ;
// echo $user->save();


// echo Product :: delete(1);


//  $user = new Product('3','Eunus Ali', 'Eunus ali@gmail.com','Villae Hall', '01570000008') ;
// echo $user->update(3);


// echo Product::getall();





?>