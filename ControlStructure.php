<?php

include('header.php');

// variables
$greeting = "";
$pastryCategory = "";
$scoreMessage = "";


$selectedMood = isset($_POST["mood"]) ? $_POST["mood"] : "";
$selectedCategory = isset($_POST["category"]) ? $_POST["category"] : "cakes";
$selectedScore = isset($_POST["score"]) ? intval($_POST["score"]) : "";


if ($_SERVER["REQUEST_METHOD"] == "POST") {

    // if-else-if
    if (isset($_POST["mood"])) {
        $mood = $_POST["mood"];
        if ($mood == "sweet") {
            $greeting = "OHO! You're in a mood for something sweet! How about a fresh cake or some cookies?";
        } elseif ($mood == "savory") {
            $greeting = "You're craving savory pastries! Our Garlic Bomb Bread is the best recommended.";
        } else {
            $greeting = "Please choose what type of pastry you prefer.";
        }
    }

    // match 
    if (isset($_POST["category"])) {
        $category = $_POST["category"];
        match($category) {
            "cakes" => $pastryCategory = "You selected Cakes. Deliciously sweet and moist!",
            "cookies" => $pastryCategory = "You selected Cookies. A taste of sweetness that will make you smile in every bite!",
            "Garlic Bomb Bread" => $pastryCategory = "You selected our Bomb Bread, that will surely melt in your mouth and brings you comfort!",
            default => $pastryCategory = "Please choose a valid pastry category.",
        };
    }

    // if else
    if (isset($_POST["score"]) && is_numeric($_POST["score"])) {
        $score = intval($_POST["score"]);
        if ($score >= 1 && $score <= 10) {
            $scoreMessage = "Thank you for rating! You gave a score of " . $score . "/10.";
        } else {
            $scoreMessage = "Please rate between 1 and 10.";
        }
    }
}
?>

<div class="container">
    <h2>Welcome to Our Mini Pastries Shop!</h2>
    <p> The smell of good bread baking is like the sound of lightly flowing water,with the innocence and delight.</p>

    <h3>Our Fresh Pastries Menu</h3>
    <p>We offer a variety of pastries. Choose your favorite from our menu:</p>
    <ul>
        <li><strong>Cakes</strong> - moist, and perfectly sweet.</li>
        <li><strong>Cookie Love</strong> - Crunchy, sweet, and that will make you love the Cookies.</li>
        <li><strong>Garlic Bomb Bread</strong> - Flaky with savory Garlic fillings.</li>
    </ul>
    <form method="post" class="pastry-form">

        <div class="form-section">
            <label for="mood">What type of pastry are you in the mood for?</label>
            <div class="radio-group">
                <input type="radio" id="sweet" name="mood" value="sweet" required <?php echo ($selectedMood == 'sweet') ? 'checked' : ''; ?>>
                <label for="sweet">Sweet</label>
                <input type="radio" id="savory" name="mood" value="savory" required <?php echo ($selectedMood == 'savory') ? 'checked' : ''; ?>>
                <label for="savory">Savory</label>
            </div>
        </div>

      
        <?php if (!empty($greeting)) { ?>
            <h3 class="result-message"><?php echo $greeting; ?></h3>
        <?php } ?>

        <div class="form-section">
            <label for="category">Choose a Pastry Category:</label>
            <select id="category" name="category" required>
                <option value="cakes" <?php echo ($selectedCategory == 'cakes') ? 'selected' : ''; ?>>Cakes</option>
                <option value="cookies" <?php echo ($selectedCategory == 'cookies') ? 'selected' : ''; ?>>Cookie love</option>
                <option value="pies" <?php echo ($selectedCategory == 'pies') ? 'selected' : ''; ?>>Garlic Bomb Bread</option>
            </select>
        </div>

      
        <div class="form-section">
            <input type="submit" value="Select Mood and Category" class="full-width-btn">
        </div>

        
        <?php if (!empty($pastryCategory)) { ?>
            <h3 class="result-message"><?php echo $pastryCategory; ?></h3>
        <?php } ?>

        <div class="form-section">
            <label for="score">Please Rate our Service (1-10):</label>
            <input type="num" id="score" name="score" min="1" max="10" value="<?php echo $selectedScore; ?>" required>
            <input type="submit" value="Rate Pastry" class="rate-btn">
        </div>

        <?php if (!empty($scoreMessage)) { ?>
            <h3 class="result-message"><?php echo $scoreMessage; ?></h3>
        <?php } ?>

    </form>
</div>

<?php

include('footer.php');
?>
