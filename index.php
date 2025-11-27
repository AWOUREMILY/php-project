<?php
// Display Hello World
echo "<h1>Hello World from PHP!</h1>";

// Simple form processing
if (isset($_POST['name'])) {
    $name = htmlspecialchars($_POST['name']);
    echo "<p>Welcome, $name!</p>";
}
?>

<!-- Simple HTML Form -->
<form method="POST">
    <label>your  name ></label>
    <input type="text" name="name" required>
    <button type="submit">Submit</button>
</form>
