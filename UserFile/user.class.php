<?php
include_once("db_config.php");

class User
{
    public $id;
    public $name;
    public $email;
    public $img;
    public $password;
    public $role_id;



    public function __construct($id, $name, $email, $img, $password, $role_id)
    {
        $this->id = $id;
        $this->name = $name;
        $this->email = $email;
        $this->img = $img;
        $this->password = $password;
        $this->role_id = $role_id;
    }

    public function save()
    {
        global $db;
        $save = $db->query("insert into users(name,email,img,password,role_id)values('$this->name','$this->email','$this->img','$this->password','$this->role_id')");
        //print_r($save);
        if ($save) {
            return "Data saved successfully.";
        }
    }

    public static function getAll()
    {

        global $db;
        $data = $db->query("select * from users");
        $html = "<table>";

        $html .= "<tr>
        <th>Id</th>
        <th>Name</th>
        <th>Email</th>
        <th>Image</th>
        <th>Password</th>
        <th>Role_Id</th>
        <th>Action</th>
    </tr>";

        while ($row = $data->fetch_object()) {
            $html .= "<tr>
        <td>{$row->id}</td>
        <td>{$row->name}</td>
        <td>{$row->email}</td>
        <td> <img src='uploads/{$row->img}' width='200'/> </td>
        <td>{$row->password}</td>
        <td>{$row->role_id}</td>
        <td><button> <a href='userApp.php?EditId={$row->id}'>Edit</a></button>  <button> <a href='userApp.php?id={$row->id}'>Delete</a></button></td>
    </tr>";
        }

        $html .= "</table>";
        return $html;
    }
    public static function find($id)
    {
        global $db;
        $data = $db->query("select * from users where id=$id");
        $user = $data->fetch_assoc();
        if (count($user)) {
            return $user;
        }
        return "Data not found.";
    }
    public function update()
    {
        global $db;
        $update = $db->query("update users set name='$this->name', email='$this->email', img='$this->img', password='$this->password', role_id='$this->role_id' where id= $this->id");
        if ($update) {
            return "Data updated successfully.";
        }
    }

    public static function delete($id)
    {
        global $db;
        $delete = $db->query("delete from users where id = $id");
        if ($delete) {
            return "Your data delete sucessfully.";
        }
    }



    public function __toString()
    {
        return "$this->id | $this->name | $this->email | $this->img | $this->password | $this->role_id";
    }




    public static function imgupload($file, $imgname = "")
    {

        $name = $file['name']; //File name.
        $fileTmp = $file['tmp_name'];  //Temporary location.
        $fileSize = $file["size"]; //File Size
         $fileType = $file["type"]; //File type
        $folder = "uploads/"; //Upload folder

        $allowsize = 2 * 1024 * 1024;

        $allowedMimeType = [
            'image/jpeg',
            'image/png',
            'image/gif',
            'application/pdf',
            "application/vnd.openxmlformats-officedocument.wordprocessingml.document"
        ];
        
       

        //Make sure folder exists

        if (!is_dir($folder)) {
            mkdir($folder, 0777, true);
        }

        //Move file fo folder
        if ( $fileSize> $allowsize) {
            die("File is too large");
        }

         if($imgname == ""){
         if (move_uploaded_file($fileTmp, $folder . $name)) {
            echo "File uploaded successfully.";
            return $name;
        } else {
            echo "Failed to upload file.";
        }
         }else{
            $ext = pathinfo($name, PATHINFO_EXTENSION);
             $newName = $imgname. "." . $ext;
              if (move_uploaded_file($fileTmp, $folder . $newName)) {
            echo "File uploaded successfully.";
            return $newName;
        } else {
            echo "Failed to upload file.";
        }
         }

       echo $imgname;



      
    }
}


//$user = new User(1, "Lemon", "lemon@gmail.com", "lemon.jpg", 12345, "Manager");
// print_r($user);




// create table IF NOT EXISTS users(
//     id int PRIMARY KEY auto_increment,
//     name varchar(50),
//     email varchar(100),
//     img varchar(100),
//     password varchar(20),
//     role_id varchar(30)


// );

// insert into users (name,email,img,password,role_id) VALUES ("Lemon", "lemon@gmail.com", "lemon.jpg", "12345", "Manager");
// $user1= new User("2","Tamim,","tamiml@Gmail.com", "A.jpg", "123123", "fjdf");
//  echo$user1->save();
//$users= new User("1","Asraful","shamim@Gmail.com","BiplobBro.jpg", "123456", "Member");
//$users->update();



//print_r(user::find(1));
