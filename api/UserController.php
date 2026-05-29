<?php

class UserController {

    // GET ALL USERS
    public static function getUsers($conn){

        $sql = "SELECT * FROM users";

        $result = mysqli_query($conn, $sql);

        $users = [];

        while($row = mysqli_fetch_assoc($result)){
            $users[] = $row;
        }

        echo json_encode([
            "error" => false,
            "statusCode" => 200
            "message"=>"Users fetched successfully"
            "data" => $users
        ]);
    }

    // GET SINGLE USER
    public static function getUser($conn){

        $data = json_decode(file_get_contents("php://input"), true);

        $id = $data['id'];

        $sql = "SELECT * FROM users WHERE id=$id";

        $result = mysqli_query($conn, $sql);

        $user = mysqli_fetch_assoc($result);

        echo json_encode([
            "error" => false,
            "statusCode" => 200
            "message"=>"User fetched successfully"
            "data" => $user
        ]);
    }

    // ADD USER
    public static function addUser($conn){

        $data = json_decode(file_get_contents("php://input"), true);

        $name = $data['name'];
        $email = $data['email'];
        $age = $data['age'];

        $sql = "INSERT INTO users(name,email,age)
                VALUES('$name','$email','$age')";

        if(mysqli_query($conn, $sql)){

            echo json_encode([
                 "error" => false,
                 "statusCode" => 201
                 "message"=>"User inserted successfully"
            ]);

        }else{

            echo json_encode([
               "error" => true,
                 "statusCode" => 500
                "message" => mysqli_error($conn)
            ]);
        }
    }

    // UPDATE USER
    public static function updateUser($conn){

        $data = json_decode(file_get_contents("php://input"), true);

        $id = $data['id'];
        $name = $data['name'];
        $email = $data['email'];
        $age = $data['age'];

        $sql = "UPDATE users
                SET name='$name',
                    email='$email',
                    age='$age'
                WHERE id=$id";

        if(mysqli_query($conn, $sql)){

            echo json_encode([
                 "error" => false,
                 "statusCode" => 200
                 "message"=>"User updated successfully"
            ]);

        }else{

            echo json_encode([
                 "error" => false,
                 "statusCode" => 200
                "message" => mysqli_error($conn)
            ]);
        }
    }

    // DELETE USER
    public static function deleteUser($conn){

        $data = json_decode(file_get_contents("php://input"), true);

        $id = $data['id'];

        $sql = "DELETE FROM users WHERE id=$id";

        if(mysqli_query($conn, $sql)){

            echo json_encode([
                "status" => true,
                "message" => "User Deleted"
            ]);

        }else{

            echo json_encode([
                "status" => false,
                "message" => mysqli_error($conn)
            ]);
        }
    }
}

?>