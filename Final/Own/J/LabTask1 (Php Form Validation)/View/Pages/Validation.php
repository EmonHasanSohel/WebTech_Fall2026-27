<?php
include "../../Controller/ValidationController.php";
?>
<!DOCTYPE html>
<html lang="en-US">
    <head>
        <meta charset="UTF-8">
        <title>PHP Form Validation</title>
        <link rel="stylesheet" href="../Design/Design.css">
    </head>
    <body>
        <h1>PHP Form Validation</h1>
        <p class="required-note">* required field</p>

        <form method="post" action="">

            <label for="Name">Name <span class="required">*</span></label>
            <input type="text" id="Name" name="Name" value="<?php echo htmlspecialchars($Name); ?>">
            <span class="error"><?php echo $NameError; ?></span>

            <label for="Email">E-mail <span class="required">*</span></label>
            <input type="text" id="Email" name="Email" value="<?php echo htmlspecialchars($Email); ?>">
            <span class="error"><?php echo $EmailError; ?></span>

            <label for="Website">Website</label>
            <input type="text" id="Website" name="Website" value="<?php echo htmlspecialchars($Website); ?>">
            <span class="error"><?php echo $WebsiteError; ?></span>

            <label for="Comment">Comment</label>
            <textarea id="Comment" name="Comment"><?php echo htmlspecialchars($Comment); ?></textarea>

            <label>Gender <span class="required">*</span></label>
            <div class="gender-group">
                <label class="gender-option">
                    <input type="radio" name="Gender" value="Female" <?php echo $GenderFemaleChecked; ?>> Female
                </label>
                <label class="gender-option">
                    <input type="radio" name="Gender" value="Male" <?php echo $GenderMaleChecked; ?>> Male
                </label>
                <label class="gender-option">
                    <input type="radio" name="Gender" value="Other" <?php echo $GenderOtherChecked; ?>> Other
                </label>
                <span class="error"><?php echo $GenderError; ?></span>
            </div>

            <input type="submit" id="submit" value="Submit">

        </form>

        <?php if($isSubmitted): ?>
            <div class="output-box">
                <h2>Your Input:</h2>
                <p><strong>Name:</strong> <?php echo htmlspecialchars($Name); ?></p>
                <p><strong>E-mail:</strong> <?php echo htmlspecialchars($Email); ?></p>
                <p><strong>Website:</strong> <?php echo htmlspecialchars($Website); ?></p>
                <p><strong>Comment:</strong> <?php echo htmlspecialchars($Comment); ?></p>
                <p><strong>Gender:</strong> <?php echo htmlspecialchars($Gender); ?></p>
            </div>
        <?php endif; ?>

    </body>
</html>