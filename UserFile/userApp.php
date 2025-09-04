<?php
include_once("user.class.php");

//This function will apply when a new user add with "New User" form
if (isset($_POST['btn_New'])) {
    $name = $_POST['name'];
    $email = $_POST['email'];
    $img = $_FILES['img'];
    $img= User::imgupload($img,$name);
    $password = $_POST['password'];
    $role_id = $_POST['role_id'];

    $user = new User("",$name,$email,$img,$password,$role_id);
    $save = $user->save();
    if ($save) {
        echo $save;
        unset($_POST['name']);
        unset($_POST['email']);
        unset($_POST['img']);
        unset($_POST['password']);
        unset($_POST['role_id']);
    }

    // print_r($_POST);
}

// This function will apply when an user info need to be edit.

if (isset($_POST['edit_user'])) {
    $id = $_POST['id'];
    $name = $_POST['name'];
    $email = $_POST['email'];
    $img = $_FILES['img'];
    $img= User::imgupload($img,$name);
    $password = $_POST['password'];
    $role_id = $_POST['role_id'];


    $user= new User($id,$name,$email,$img,$password,$role_id);
    $update= $user->update();
    if($update){
      echo $update;
      unset($_POST['id']);
      unset($_POST['name']);
      unset($_POST['email']);
      unset($_POST['password']);
      unset($_POST['role_id']);
    }
}

if (isset($_POST['btn_search'])) {
    $id = $_POST['id'];
    $user = User::find($id);
    
    echo "Id: {$user['id']}";
    echo "Name: {$user['name']}";
    echo "Email: {$user['email']}";
    echo "Image: {$user['img']}";
    echo "Password: {$user['password']}";
    echo "Role: {$user['role_id']}";
    
}

//The delet function will active when need to delet an user from database.

if (isset($_GET['id'])) {
    $id = $_GET['id'];
    User::delete($id);
}

$search_user=null;
if (isset($_GET['EditId'])) {
    $id = $_GET['EditId'];
    $search_user = User::find($id);

    //print_r($search_user);
}

?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>User Form</title>


    <style>
        body{
            display: flex;
            place-content: center;
            gap: 20px;
        }
        table,th,td{
            border-collapse: collapse;
            border: 1px solid black;
            padding: 10px;
        }

        tr:nth-child(even){
           background-color: lightgrey;
        }
     </style>
</head>
<body>

    <div>
        <h2>User Table</h2>
        <br>
        <button><a href="userApp.php">Add new user</a></button><br><br>
        <?php echo  User::getAll(); ?>
    </div>
        <?php 
          if(is_null($search_user)) {
        ?>
    <div>
        <h2>New User</h2>
        <form action="" method="POST" enctype="multipart/form-data">
            <label for="n">User's Name</label>
            <input type="text" name="name" id="name" placeholder="Write users full name."><br><br>
            <label for="n">Email</label>
            <input type="email" name="email" id="email" placeholder="User's email id"><br><br>
            <label for="n">Image</label>
            <input type="file" name="img" id="img" ><br><br>
            <label for="n">Password</label>
            <input type="text" name="password" id="password" placeholder="Create a password"><br><br>
            <label for="n">Role Id</label>
            <select name="role_id" id="role_id">
                <option value="1">Admin</option>
                <option value="2">HR</option>
                <option value="3">Accounts</option>
                <option value="4">Operations</option>
                <option value="5">Marketing</option>
            </select><br><br>
            <input type="submit" value="Submit" name="btn_New">
        </form>
    </div>
        <?php 
         }else{
        ?>
    <div>
        <h2>Update Users Info</h2>
        <form action="" method="POST" enctype="multipart/form-data">
            <label for="n">Users Id</label>
            <input type="text" name="id" id="id" value="<?php echo $search_user['id'] ?>"><br><br>
            <label for="n">Name</label>
            <input type="text" name="name" id="neme" value="<?php echo $search_user['name'] ?>"><br><br>
            <label for="n">Email</label>
            <input type="text" name="email" id="email" value="<?php echo $search_user['email'] ?>"><br><br>
            <label for="n">Image</label>
            <input type="file" name="img" id="img" value="<?php echo $search_user['img'] ?>"><br><br>
            <label for="n">Password</label>
            <input type="text" name="password" id="password" value="<?php echo $search_user['password'] ?>"><br><br>
            <label for="n">Role ID</label>
            <select name="role_id" id="role_id">
                <option value="1">Admin</option>
                <option value="2">HR</option>
                <option value="3">Accounts</option>
                <option value="4">Operations</option>
                <option value="5">Marketing</option>
            </select><br><br>
            <input type="submit" name="edit_user" value="Update">
        </form>
    </div>
        <?php }?>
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