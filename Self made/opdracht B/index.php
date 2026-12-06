<?php
session_start();
require_once 'includes/db.php';

//vooraf gedefinieerde variabelen
$name = $psw1 = $psw2 = $psw = "";
$nameErr = $psw1Err = $psw2Err = $psw3Err = $loginErr = $loginPswErr = $loginNameErr = "";

//login sectie 
if ($_SERVER["REQUEST_METHOD"] == "POST" && isset($_POST["login"])) {
    //checkt of de gebruikersnaam is ingevuld
    if (empty(trim($_POST["username"]))) {
        $loginNameErr = "Gebruikersnaam is verplicht";
    } else {
        $name = trim($_POST["username"]);
    }
    // checkt of het wachtwoord is ingevuld
    if (empty(trim($_POST["psw"]))) {
        $loginPswErr = "Wachtwoord is verplicht";
    } else {
        $psw = trim($_POST["psw"]);
    }
    //checkt of er geen errors zijn bij de naam en wachtwoorden.
    if ($loginNameErr == "" && $loginPswErr == "") {
        //haalt Id en wachtwoord op uit de database
        $sql = "SELECT id, wachtwoord FROM gebruikers WHERE gebruikersnaam = ?";
        $stmt = $conn->prepare($sql);
        $stmt->bind_param("s", $name);
        $stmt->execute();
        $result = $stmt->get_result();
        $row = $result->fetch_assoc();
        //vergelijkt de wachtwoorden die gekoppeld zijn aan de gebruikersnaam die is ingevult 
        if ($row && password_verify($psw, $row["wachtwoord"])) {
            $_SESSION["gebruiker_id"] = $row["id"];
            header("Location: overzicht.php");
            exit();
        } else {
            $loginErr = "Gebruikersnaam of wachtwoord onjuist";
        }
    }
}

// sign up sectie
if ($_SERVER["REQUEST_METHOD"] == "POST" && isset($_POST["registreer"])) {
    //controleert of de naam is ingevuld
    if (empty(trim($_POST["uname"]))) {
        $nameErr = "Name is required";
    } else {
        $name = trim($_POST["uname"]);
        // check if name only contains letters and whitespace
        if (!preg_match("/^[a-zA-Z-' ]*$/", $name)) {
            $nameErr = "Only letters and white space allowed";
        } else {
            // controleert of de naam al bestaat 
            $sql = "SELECT id FROM gebruikers WHERE gebruikersnaam = ?";
            $stmt = $conn->prepare($sql);
            $stmt->bind_param("s", $name);
            $stmt->execute();
            $result = $stmt->get_result();

            if ($result->num_rows > 0) {
                $nameErr = "Deze gebruikersnaam bestaat al";
            }

            $stmt->close();
        }
    }
    //controleert of het wachtwoord is ingevuld
    if (empty(trim($_POST["psw1"]))) {
        $psw1Err = "password is required";
    } else {
        $psw1 = trim($_POST["psw1"]);
    }

    if (empty(trim($_POST["psw2"]))) {
        $psw2Err = "password is required";
    } else {
        //controleeert of de w3achtwoorden overeen komen 
        $psw2 = trim($_POST["psw2"]);
        if ($psw1 !== $psw2)
            $psw3Err = "Passworden komen niet overeen";
        else {
            //hashed het wachtwoord als beide wachtwoorden overeen komen 
            $pswHash = password_hash($psw1, PASSWORD_DEFAULT);
        }
    }
}
// user aanmaken als er geen errors zijn in de signup sectie
if ($_SERVER["REQUEST_METHOD"] == "POST" && isset($_POST["registreer"]) && $nameErr == "" && $psw1Err == "" && $psw2Err == "" && $psw3Err == "") {
    $sql = "INSERT INTO gebruikers (gebruikersnaam, wachtwoord) VALUES (?, ?)";

    // Prepare the SQL query template
    if ($stmt = $conn->prepare($sql)) {
        // Bind parameters
        $stmt->bind_param("ss", $name, $pswHash);
        $stmt->execute();
        echo "je kunt nu inloggen";
    } else {
        echo "Error: " . $sql . "<br>" . $conn->error;
    }

    $stmt->close();
    $conn->close();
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

    <div id="id01" class="modal" <?php if ($loginNameErr != "" || $loginPswErr != "" || $loginErr != "") echo 'style="display:block"'; ?>>

        <form class="modal-content animate" action="<?php echo htmlspecialchars($_SERVER["PHP_SELF"]); ?>" method="post">
            <div class="container">
                <label for="uname"><b>Username</b></label>
                <input type="text" placeholder="Enter Username" name="username" required>

                <label for="psw"><b>Password</b></label>
                <input type="password" placeholder="Enter Password" name="psw" required>

                <button type="submit" name="login">Login</button>
                <span class="error"><?php echo $loginErr; ?></span><br>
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

                <button type="submit" name="registreer">registreer</button>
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