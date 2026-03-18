<?php
    if($_SERVER["REQUEST_METHOD"] == "POST"){
        //Fetching from UI
        $username = $_POST["username"];
        $email = $_POST["email"];
        $password = $_POST["password"];
        $confirm_password = $_POST["confirm_password"];

        try{

            require_once "includes/dbh.inc.php";

            if($password !== $confirm_password){
                header("Location:signup.php?error=password_mismatch");
                exit();
            }

            
                if(isset($_GET["error"]) && $_GET["error"] === "password_mismatch"){
                    echo "<p style='color:red;'>Passwords do not match!</p>";
            }


            //hashing password
            $hashedPassword = password_hash($password,PASSWORD_DEFAULT);

            //Insert data into the db

            $query = "INSERT INTO meta_users(Username,Email,Password)
            VALUES(:username, :email, :password)";
            $stmt = $pdo->prepare($query);

            $stmt->bindParam(":username",$username);
            $stmt->bindParam(":email",$email);
            $stmt->bindParam(":password",$hashedPassword);

            $stmt->execute();

            if($user["role"] == "admin"){
                header("Location:../adminDash.php");
            }
            else{
                header("Location:../userDash.php");
            }

            //close the connection
            $stmt = null;
            $pdo = null;

         }catch(Exception $e){
            echo "Failed to register user:" . $e->getMessage();
            die("Registration Failed.");
        }

    }
        


?>