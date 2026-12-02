<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Register - FoodShare</title>
</head>
<body>

    <h1>Create Your Account</h1>
    <p>Join FoodShare and help reduce food waste.</p>

    <form action="process_register.php" method="POST">

        <label for="name">Full Name:</label>
        <input type="text" id="name" name="name"
               placeholder="Enter your full name" required>

        <br><br>

        <label for="email">Email:</label>
        <input type="email" id="email" name="email"
               placeholder="Enter your email" required>

        <br><br>

        <label for="password">Password:</label>
        <input type="password" id="password" name="password"
               placeholder="Enter your password" required>

        <br><br>

        <label for="confirm_password">Confirm Password:</label>
        <input type="password" id="confirm_password"
               name="confirm_password"
               placeholder="Confirm your password" required>

        <br><br>

        <label for="role">Register As:</label>
        <select id="role" name="role" required>
            <option value="">Select your role</option>
            <option value="donor">Food Donor</option>
            <option value="recipient">Food Recipient</option>
        </select>

        <br><br>

        <button type="submit">Register</button>

    </form>

    <p>Already have an account?
        <a href="login.php">Login here</a>
    </p>

</body>
</html>
