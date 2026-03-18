<?php
        if($_SERVER["REQUEST_METHOD"]== "POST"){

            // Fetching user credentials

            $username = $_POST["username"];
            $password = $_POST["password"];

            try{
                require_once "dbh.inc.php";

                //
                $query = "SELECT * FROM meta_users WHERE Username = :username";
                $stmt = $pdo->prepare($query);
                $stmt->bindParam(":username",$username);

                $stmt->execute();
                $user = $stmt->fetch(PDO::FETCH_ASSOC);

                

                if($user){
                    if(password_verify($password,$user["Password"])){
                        session_start();

                        $_SESSION["user_id"] = $user["Id"];
                        $_SESSION["username"] = $user["Username"];
                        $_SESSION["role"] = $user["role"];

                        if($user["role"] == "admin"){
                            header("Location: ../adminDash.php");
                        }
                            else{
                                header("Location: ../userDash.php");
                            }

                        

                    }
                    else{
                        echo "Incorrect Password.";
                    }
                    $stmt = null;
                    $pdo = null;

                     
                     exit();
                }else {
                    echo"404!, User doesn't not exist";
                    header("Location: login.php");
                }


            } catch(PDOException $e){
               echo "Error occurred :" . $e->getMessage();
                exit();
            }
        }
            

    


?>