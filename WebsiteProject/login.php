<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="mystyle.css?<?= time() ?>">

    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Black+Ops+One&display=swap" rel="stylesheet">   
</head>

<body>
        <?php
    include("commonCode.php");
    navigationBar("Sign Up", $lang);


    if (isset($_POST["username"],$_POST["psw"])) {

    $fileUsers = fopen("Users.csv", "r");
    $flagUserloggedIn = false;
    while(!feof($fileUsers)) {
            $newUserFromFile = fgets($fileUsers);
            $currentUserData = explode(";", $newUserFromFile);
            if (count($currentUserData) == 6) {
                if (($_POST["username"] == $currentUserData[0] && (password_verify($_POST["psw"], $currentUserData[1])))) 
                    { 
                    $flagUserloggedIn = true;
                    break;
                }
            }
    }
    
    if ($flagUserloggedIn) {
        print("You are now logged in. Welcome ");
    } else {
        print("Sorry, your username or password is incorrect. Please go back and try again.");
    }

    }   else    {
    ?>
        <h1>Login form</h1>

        <form method="Post" id="userForm">
            <div>Username: <input type="text" name="username"></div>

            <div>Password: <input type="password" name="psw"></div>
            <div>Retype Password: <input type="password" name="pswRetype"></div>

            <button type="submit">Login</button>
        </form>

    <?php
    }
    ?>
     
</body>

</html>