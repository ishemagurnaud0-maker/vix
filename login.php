

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset = UTF-8>
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Registration Form</title>
    
    <style>
        #registration{
            background-color: aliceblue;
            width: 300px; 
            color: black;
            margin-left: auto;
            margin-right: auto;
            
        margin-top:20px ;
        height: 6%0vh;
        padding: 20px;
        border: black 1.5px solid;
          border-radius: 18px;
          box-shadow: 1px 1px 2px;  
        }
        input{
            margin:5px;
            padding: 15px;
            border-radius: 12px;
            width: 250px;
            height: 8px;

        }
        h1{
            text-align: center;
            font-size:35px ;
            font-family:'Arial Black', Gadget, sans-serif;

        }
        h1:hover{
             
            cursor: pointer;
                transition: 0.1s;
                transform: translateX(20px),translateY(10px); 
        }
        h2{
            text-align: center;
            font-size:25px ;
            font-family: 'Arial Black', Gadget, sans-serif;
        }
        #gender{
            margin-top: 2px;
            margin-bottom: 15px;

        }
        .login{
            width: 250px;
            height: 40px;
         border-radius: 18px;
            margin-left: 22px;
            background-color: darkblue;
            color: white;   
            border:none;
            font-size: 15px;
            margin-top: 35px;

        }
        .login:hover{
            background-color: blue;
            cursor: pointer;
                transition: 0.1s;
                transform:translateZ(20px);
                width: 260px;
                animation:bounce 1s
        }
        #header{
            margin-top: 0px;
            text-align: center;
            font-size: 14px;
            margin-top: 50px;
            font-family:'Segoe UI', Tahoma, Geneva, Verdana, sans-serif ;
        } 
        #pass{
            margin-top: 0px;
        }
        #accent{ 
            color : blue;
            font-family: 'Arial Black', Gadget, sans-serif;
        }
    
        body{
        background-color: white;
        }

        
        

        
    </style>




<body>
    <div id="registration">
        <h1>Welcome back, to <span id="accent"> VIX</span></h1>
        <h2>LOGIN</h2>
        <form action="includes/login.inc.php" method="POST" autocomplete="off">
            
            <div>
            <label for="username">Username:</label><br>
            <input type="text" id="username" name="username" required><br><br>
            </div>
            <div>

            <label for="password">Password:</label><br>
            <input type="password" id="password" name="password" required>
            </div>
            <a href="password.html"style="text-decoration:none; margin-left:px; font size: 6px; color:blue; margin-top: 0%; font-family:'Franklin Gothic Medium', 'Arial Narrow', Arial, sans-serif ;">Forgot Password? </a><br><br>
                                    
            <button type="submit" name="submit" class="login" id="lg
            ">Login</button><br><br><br>




<div>

            <p id="header">Don't have an account?  
            <a href="signup.php">Sign Up! </a> </p>
    
</div>
            
        














        </form>



    </div>
    </body>



</html>

