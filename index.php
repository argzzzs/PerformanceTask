<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Task Performance</title>
    <!-- This style disable user to resize the textarea -->
    <style>
        textarea{
        resize: none;
    }
    </style>
</head>
<body>
    <!-- A form where you input data and retrieve it in post -->
    <form action="post.php" method="post">
        <!-- Form for users name -->
        <div id="form">
            <div id="name">
                <label for="Fname"> First name</label><br>
                <input type="text" name="Fname" required></br></br>
            </div>
        <!-- Form for user's age-->
            <div id="age">
                <label for="Age"> Age</label><br>
                <input type="number" name="Age" required></br></br>
            </div>
        <!-- Form for user's gender, user can choose using the select tag -->
            <div id="name">
                <label for="Gender"> Gender</label><br>
                <select id="Gender" name="Gender" required>
                     <option selected value=""> Select a Gender</option>
                    <option value="Male">Male</option>
                    <option value="Female">Female</option>
                </select></br></br>
            </div>
        <!-- Text area for User's Quote -->
            <div id="Quote">
            <label for="Quote"> Quote in life</label><br>
            <textarea name="Quote" rows="10" cols="20" required></textarea></br></br>
            </div>
        <!-- Submit button -->
            <button type="submit">Submit</button>
        </div>
    </form>
</body>
</html>
