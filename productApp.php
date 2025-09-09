<?php
    include_once ("sales_class.php");



if (isset($_POST['btn_Name'])) {
    $name=$_POST['name'];
    $email=$_POST['email'];
    $address=$_POST['address'];
    $mobile=$_POST['mobile'];
    $product = new Product("",$name, $email,  $address, $mobile);
    $ad_P= $product->save();

    if ($ad_P) {
        echo $ad_p;
       unset ($_POST ['name']);
       unset ($_POST ['email']);
       unset ($_POST ['address']);
       unset ($_POST ['mobile']);
    }

}

if(isset($_GET['id'])){
    $id= $_GET['id'];
    Product::delete($id);
  }

$find=null;
if (isset($_GET['HR'])) {
  $id= $_GET ['HR'];
  $find=Product::find($id);
}

if (isset($_POST['btn_search'])) {
    $id = $_POST['id'];
    $user = Product::find($id);
    
    echo "Id: {$user['id']}";
    echo "Name: {$user['name']}";
    echo "Email: {$user['email']}";
    echo "Address: {$user['address']}";
    echo "Mobile: {$user['mobile']}";
   
    
}


?>


<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
    <style>
        body{
           display: flex;
            place-content: center;
            gap: 10px;}
    </style>
</head>
<body>
  <h1>Product Table</h1> 
  <a href="productApp.php">Add new product</a>
    <?php
    echo Product::getall();
    ?> 

    <?php if (is_null($find)) { ?>
    <h1>Add Product table</h1>
     <form action="" method="POST">
        <label for=name>Product Name</label>
        <input type="text" name="name" id="name"><br><br>

        <label for="email">Email</label>
       <input type="text" name="email" id="email"><br><br>

       <label for="address">Address</label>
       <input type="text" name="address" id="address" ><br><br>


    <label for="mobile">Mobile</label>
    <input type="number" name="mobile" id="mobile">

    <input type="submit" name="btn_Name" >



    </form>

        <?php
         }else{
        ?>
  <h1>Update Product table</h1>
    <form action="" method="POST">
        <label for=name>Product Name</label>
        <input type="text" name="name" id="name" value="<?php echo $find['name']?>"><br><br>

        <label for="email">Email</label>
       <input type="text" name="email" id="email" value="<?php echo $find['email']?>"><br><br>

       <label for="address">Address</label>
       <input type="text" name="address" id="address" value="<?php echo $find['address']?>"><br><br>


    <label for="mobile">Mobile</label>
    <input type="number" name="mobile" id="mobile" value="<?php echo $find['mobile']?>">

    <input type="submit" name="btn_Name" >



    </form>

    <?php
}
    ?>


<div>
        <h2>Search User</h2>
        <form action="" method="POST">
            <label for="n">ID</label>
            <input type="text" name="id" id="id"><br><br>
            <input type="submit" value="Search" name="btn_search">
        </form>
    </div>

</body>
</html>