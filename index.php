<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Form</title>
</head>
<body>
   <h2>Church Forms</h2> 
   <form action="process.php" method="POST">
<label for="name">Name:</label>
       <input type="text" id="name" name="name" required>
<br><br>
       <label for="number">Number:</label>
       <input type="tel" id="number" name="number">
<br><br>
       <label for="email">Email:</label>
       <input type="email" id="email" name="email" required>
<br><br>
       <label for="message">Message: </label>
       <textarea name="message" id="message"></textarea>
       <input type="submit" value="Submit">
   </form>
</body>
</html>