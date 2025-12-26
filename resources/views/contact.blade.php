  <!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8" />
  <title>Contact Us</title>
  <link rel="stylesheet" href="{{ asset('css/style1.css') }}">
</head>
<body>
  <header>
    <h1>Contact BookBazaar</h1>
    <nav>
      <a href="{{ route('index') }}">Home</a>
<a href="{{ route('about') }}">About</a>
<a href="{{ route('contact') }}">Contact</a>
<a href="{{ route('register') }}">Register</a>
<a href="{{ route('login') }}">Login</a>
    </nav>
  </header>

  <section>
    <h2>Get in Touch</h2>
    <form action="{{ route('contact.store') }}" method="POST">
  @csrf
  <label for="name">Name:</label><br />
  <input type="text" id="name" name="name" required><br />

  <label for="email">Email:</label><br />
  <input type="email" id="email" name="email" required><br />

  <label for="message">Message:</label><br />
  <textarea id="message" name="message" rows="4" required></textarea><br />

  <button type="submit">Send</button>
</form>
  </section>

  <footer>
    <p>&copy; 2025 BookBazaar</p>
  </footer>
</body>
</html>