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

    if (isset(
        $_POST["username"],
        $_POST["emailAddress"],
        $_POST["fullName"],
        $_POST["age"],
        $_POST["gender"],
        $_POST["psw"],
        $_POST["pswRetype"]
    )) {

        if ($_POST["psw"] != $_POST["pswRetype"]) {
            print("Passwords do not match. Please try again.");
        } else {
            print("We are processing your registration form");
            $userisOkToBeRegistered = true;
            $fileUsers = fopen("Users.csv", "r");

            while (!feof($fileUsers)) {
                $anotherUser = fgets($fileUsers);
                $userDataArray = explode(";", $anotherUser);

                if (count($userDataArray) == 6) {

                    if ($_POST["username"] == $userDataArray[0]) {
                        $userisOkToBeRegistered = false;
                        break;
                    }
                }
            }
            if ($userisOkToBeRegistered) {
                $fileUser = fopen("Users.csv", "a");
                $hashedPassword = password_hash($_POST["psw"], PASSWORD_BCRYPT);
                $newUserData = $_POST["username"] .";".$hashedPassword . ";" . $_POST["emailAddress"] . ";" . 
                               $_POST["fullName"] . ";" . $_POST["age"] . ";" . $_POST["gender"] . "\n";
                fputs($fileUser, $newUserData);
                print("Done! You are now registered. Please go to the login page to log in.");
            } else {
                print("Sorry, this username is already taken. Please go back and choose another one.");
            }
        }
    } else {

    ?>

        <h1>Registration form </h1>

        <form method="Post" id="registrationForm">
            <div>Username: <input type="text" name="username"></div>

            <div>Password: <input type="password" name="psw"></div>
            <div>Retype Password: <input type="password" name="pswRetype"></div>

            <div>Email address: <input type="text" name="emailAddress"></div>

            <div>Full name: <input type="text" name="fullName"></div>

            <div>Age: <input type="number" name="age"></div>

            <div>Gender: <select name="gender">
                    <option>Male</option>
                    <option>Female</option>
                </select><br></div>

            <button type="submit">Register</button>
        </form>
    <?php
    }
    ?>

</body>

</html>