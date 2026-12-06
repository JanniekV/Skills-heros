<?php
require_once "includes/db.php";
// define variables and set to empty values
$voornaamErr = $achternaamErr = $emailErr = $leeftijdErr = $workshopErr = "";
$voornaam = $achternaam = $email = $leeftijd = $workshop = $opmerking = "";

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    if (empty(trim($_POST["voornaam"]))) {
        $voornaamErr = "Voornaam is verplicht";
    } else {
        $voornaam = trim($_POST["voornaam"]);
        // check if name only contains letters and whitespace
        if (!preg_match("/^[a-zA-Z-' ]*$/", $voornaam)) {
            $voornaamErr = "Alleen letters toegestaan";
        }
    }

    if (empty(trim($_POST["achternaam"]))) {
        $achternaamErr = "Achternaam is verplicht";
    } else {
        $achternaam = trim($_POST["achternaam"]);
        // check if name only contains letters and whitespace
        if (!preg_match("/^[a-zA-Z-' ]*$/", $achternaam)) {
            $achternaamErr = "Alleen letters toegestaan";
        }
    }

    if (empty(trim($_POST["email"]))) {
        $emailErr = "Email is verplicht";
    } else {
        $email = trim($_POST["email"]);
        // check if e-mail address is well-formed
        if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
            $emailErr = "Invalid email format";
        }
    }

    if (empty($_POST["leeftijd"])) {
        $leeftijdErr = "Leeftijd is verplicht";
    } else {
        $leeftijd = trim($_POST["leeftijd"]);

        if ($leeftijd < 12 || $leeftijd > 99) {
            $leeftijdErr = "Leeftijd moet tussen de 12 en 99 zijn";
        }
    }

    if (empty($_POST["workshop"])) {
        $workshopErr = "Workshop is verplicht";
    } else {
        $workshop = trim($_POST["workshop"]);
    }

    $opmerking = trim($_POST["opmerking"]);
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
    <?php
    require_once 'includes/header.php';
    ?>
    <main>

        <section class="formulier">
            <h1>Aanmelden workshop</h1>
            <p><span class="error">* Verplicht veld</span></p>
            <form action="<?php echo htmlspecialchars($_SERVER["PHP_SELF"]); ?>" method="POST">

                <input type="text" name="voornaam" placeholder="Voornaam" value="<?php echo htmlspecialchars($voornaam); ?>">
                <span class="error">*</span>
                <span class="error "><?php echo $voornaamErr; ?></span><br>

                <input type="text" name="achternaam" placeholder="Achternaam" value="<?php echo htmlspecialchars($achternaam); ?>">
                <span class="error">*</span>
                <span class="error "><?php echo $achternaamErr; ?></span><br>

                <input type="email" name="email" placeholder="E-mail" value="<?php echo htmlspecialchars($email); ?> ">
                <span class="error">*</span>
                <span class="error "><?php echo $emailErr; ?></span><br>

                <label for="leeftijd">Leeftijd:</label>
                <input type="number" name="leeftijd" value="<?php echo htmlspecialchars($leeftijd);?>">
                <span class="error">*</span>
                <span class="error "><?php echo $leeftijdErr; ?></span><br>

                <label for="workshop">Workshop:</label><br>
                <input type="radio" id="haken" name="workshop" <?php if ($workshop == "haken") echo "checked"; ?> value="Haken">
                <label for="haken">haken</label><br>
                <input type="radio" id="koken" name="workshop" <?php if ($workshop == "koken") echo "checked"; ?> value="Koken">
                <label for="koken">Koken</label><br>
                <input type="radio" id="fotografie" name="workshop" <?php if ($workshop == "fotografie") echo "checked"; ?> value="Fotografie">
                <label for="fotografie">Fotografie</label>
                <span class="error">*</span>
                <span class="error "><?php echo $workshopErr; ?></span><br>


                <textarea name="opmerking" rows="5" cols="40" placeholder="Opmerking"> <?php echo htmlspecialchars($opmerking); ?></textarea><br>
                <input type="submit" value="verstuur aanmelding">
            </form>

            <?php
            if ($_SERVER["REQUEST_METHOD"] == "POST" && $voornaamErr == "" && $achternaamErr == "" && $emailErr == "" && $leeftijdErr == "" && $workshopErr == "") {

                $sql = "INSERT INTO inschrijvingen (voornaam, achternaam, email, leeftijd, workshop, opmerking) VALUES (?, ?, ?, ?, ?, ?)";

                // Prepare the SQL query template
                if ($stmt = $conn->prepare($sql)) {
                    // Bind parameters
                    $stmt->bind_param("sssiss", $voornaam, $achternaam, $email, $leeftijd, $workshop, $opmerking);
                    $stmt->execute();

                    echo "<p class='succes'>Je gegevens zijn opgeslagen, kijk eventueel bij het overzicht</p>";
                } else {
                    echo "Error: " . $sql . "<br>" . $conn->error;
                }

                $stmt->close();
                $conn->close();
            }
            ?>
        </section>

    </main>
    <footer>

    </footer>

</body>

</html>