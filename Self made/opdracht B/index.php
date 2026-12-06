<?php
require_once 'includes/db.php';

$name = $psw1 = $psw2 = "";
$nameErr = $psw1Err = $psw2Err = $psw3Err = "";



// sign up sectie
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    if (empty(trim($_POST["uname"]))) {
        $nameErr = "Name is required";
    } else {
        $name = trim($_POST["uname"]);
        // check if name only contains letters and whitespace
        if (!preg_match("/^[a-zA-Z-' ]*$/", $name)) {
            $nameErr = "Only letters and white space allowed";
        }
    }

    if (empty(trim($_POST["psw1"]))) {
        $psw1Err = "password is required";
    } else {
        $psw1 = trim($_POST["psw1"]);
    }

    if (empty(trim($_POST["psw2"]))) {
        $psw2Err = "password is required";
    } else {
        $psw2 = trim($_POST["psw2"]);
        if ($psw1 !== $psw2)
            $psw3Err = "Passworden komen niet overeen";
        else {
            $pswHash = password_hash($psw1, PASSWORD_DEFAULT);
        }
    }

    $sql = "INSERT INTO gebruikers (gebruikersnaam, wachtwoord) VALUES (?, ?)";

    // Prepare the SQL query template
    if ($stmt = $conn->prepare($sql)) {
        // Bind parameters
        $stmt->bind_param("ss", $name, $pswHash);
        $stmt->execute();
        echo "New records created successfully";
    } else {
        echo "Error: " . $sql . "<br>" . $conn->error;
    }

    $stmt->close();
    $conn->close();
    session_start();
    header("location: overzicht.php");
    exit();

}

?>

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
    <link rel="stylesheet" href="style.css">
</head>

<body>

    <button onclick="document.getElementById('id02').style.display='block'" style="width:auto;">Registreer</button>
    <button onclick="document.getElementById('id01').style.display='block'" style="width:auto;">Login</button>

    <div id="id01" class="modal" <?php if ($nameErr != "" || $psw1Err != "" || $psw2Err != "" || $psw3Err != "") echo 'style="display:block"'; ?>>

        <form class="modal-content animate" action="overzicht.php" method="post">
            <div class="container">
                <label for="uname"><b>Username</b></label>
                <input type="text" placeholder="Enter Username" name="uname" required>

                <label for="psw"><b>Password</b></label>
                <input type="password" placeholder="Enter Password" name="psw" required>

                <button type="submit">Login</button>
                <label>
                    <input type="checkbox" checked="checked" name="remember"> Remember me
                </label>
            </div>

            <div class="container" style="background-color:#f1f1f1">
                <button type="button" onclick="document.getElementById('id01').style.display='none'" class="cancelbtn">Cancel</button>
                <span class="psw">Forgot <a href="#">password?</a></span>
            </div>
        </form>
    </div>

    <div id="id02" class="modal" <?php if ($nameErr != "" || $psw1Err != "" || $psw2Err != "" || $psw3Err != "") echo 'style="display:block"'; ?>>

        <form class="modal-content animate" action="<?php echo htmlspecialchars($_SERVER["PHP_SELF"]); ?>" method="post">
            <div class="container">
                <label for="uname"><b>Username *</b></label>
                <input type="text" placeholder="Enter Username" name="uname" value="<?php echo htmlspecialchars($name); ?>">
                <span class="error"><?php echo $nameErr; ?></span><br>

                <label for="psw"><b>Password *</b></label>
                <input type="password" placeholder="Enter Password" name="psw1" pattern="(?=.*\d)(?=.*[a-z])(?=.*[A-Z]).{8,}" title="Must contain at least one number and one uppercase and lowercase letter, and at least 8 or more characters">
                <span class="error"><?php echo $psw1Err; ?></span><br>

                <label for="psw"><b>Password again *</b></label>
                <input type="password" placeholder="Enter Password" name="psw2">
                <span class="error"><?php echo $psw2Err; ?></span><br>
                <span class="error"><?php echo $psw3Err; ?></span><br>

                <button type="submit">registreer</button>
                <label>
                    <input type="checkbox" checked="checked" name="remember"> Remember me
                </label>
            </div>

            <div class="container" style="background-color:#f1f1f1">
                <button type="button" onclick="document.getElementById('id02').style.display='none'" class="cancelbtn">Cancel</button>
                <span class="psw">Forgot <a href="#">password?</a></span>
            </div>
        </form>
    </div>


    <script>
        // Get the modal
        var modal = document.getElementById('id01');
        var modal = document.getElementById('id02');

        // When the user clicks anywhere outside of the modal, close it
        window.onclick = function(event) {
            if (event.target == modal) {
                modal.style.display = "none";
            }
        }
    </script>


</body>

</html>