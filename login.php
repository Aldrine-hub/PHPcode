<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <title>Multi-Feature Demo App</title>
  <style>
    body {
      font-family: 'Segoe UI', sans-serif;
      background: #f4f6f8;
      margin: 0;
      padding: 20px;
    }
    h2 {
      color: #333;
      border-bottom: 2px solid #ddd;
      padding-bottom: 5px;
    }
    .container {
      max-width: 800px;
      margin: auto;
      background: #fff;
      padding: 20px;
      box-shadow: 0 0 10px rgba(0,0,0,0.1);
      border-radius: 8px;
    }
    form {
      margin-bottom: 30px;
    }
    label {
      display: block;
      margin: 10px 0 5px;
      font-weight: bold;
    }
    input, textarea, select {
      width: 100%;
      padding: 10px;
      margin-bottom: 15px;
      border: 1px solid #ccc;
      border-radius: 4px;
    }
    button {
      background: #0078D4;
      color: white;
      padding: 10px 20px;
      border: none;
      border-radius: 4px;
      cursor: pointer;
    }
    button:hover {
      background: #005fa3;
    }
    .nav {
      margin-bottom: 20px;
    }
    .nav a {
      margin-right: 15px;
      text-decoration: none;
      color: #0078D4;
    }
    .nav a:hover {
      text-decoration: underline;
    }
    .message {
      background: #e8f0fe;
      padding: 10px;
      border-left: 4px solid #0078D4;
      margin-bottom: 10px;
    }
  </style>
</head>
<body>
  <div class="container">
    <h2>Multi-Feature Demo App</h2>
    <div class="nav">
      <a href="?action=profile&user=1">Profile</a>
      <a href="?action=guestbook">Guestbook</a>
      <a href="?action=cart">Cart</a>
      <a href="?action=event">Event</a>
      <a href="?action=mini_profile">Mini Profile</a>
    </div>

    <!-- Login Form -->
    <form method="POST">
      <h3>Login</h3>
      <label>Email</label>
      <input type="email" name="email" required>
      <label>Password</label>
      <input type="password" name="password" required>
      <button type="submit" name="login">Login</button>
    </form>

    <!-- Guestbook Form -->
    <form method="POST">
      <h3>Guestbook</h3>
      <label>Name</label>
      <input type="text" name="name" required>
      <label>Message</label>
      <textarea name="message" required></textarea>
      <button type="submit" name="guestbook">Post Message</button>
    </form>

    <!-- Product Add to Cart -->
    <form method="POST">
      <h3>Add Product to Cart</h3>
      <label>Product ID</label>
      <input type="number" name="product_id" required>
      <button type="submit" name="add_to_cart">Add to Cart</button>
    </form>

    <!-- Event Registration -->
    <form method="POST">
      <h3>Event Registration</h3>
      <label>Name</label>
      <input type="text" name="name" required>
      <label>Email</label>
      <input type="email" name="email" required>
      <button type="submit" name="register_event">Register</button>
    </form>

    <!-- Mini Registration -->
    <form method="POST">
      <h3>Mini Registration</h3>
      <label>Name</label>
      <input type="text" name="name" required>
      <label>Age</label>
      <input type="number" name="age" required>
      <label>Email</label>
      <input type="email" name="email" required>
      <button type="submit" name="mini_register">Submit</button>
    </form>
  </div>/
</body>
</html>
