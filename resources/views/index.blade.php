<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8" />
  <title>BookBazaar - Home</title>
 <link rel="stylesheet" href="{{ asset('css/style1.css') }}">
</head>
<body>
  <header>
    <h1>📚 BookBazaar</h1>
    <nav>
   <a href="{{ route('index') }}">Home</a>
<a href="{{ route('about') }}">About</a>
<a href="{{ route('contact') }}">Contact</a>
<a href="{{ route('register') }}">Register</a>
<a href="{{ route('login') }}">Login</a>
    </nav>
  </header>

  <section class="hero">
    <h2>Welcome to BookBazaar</h2>
    <p>Explore fiction, non-fiction, academic, and children's books — all in one place!</p>
  </section>

  <section class="catalog">
    <h2>Featured Books</h2>
    <div class="book-grid">
      <div class="book-card">
        <img src="https://ia800703.us.archive.org/BookReader/BookReaderImages.php?zip=/11/items/APJAbdulKalamIgnitedMindsPenguin/APJ%20Abdul%20Kalam-Ignited%20Minds-Penguin_jp2.zip&file=APJ%20Abdul%20Kalam-Ignited%20Minds-Penguin_jp2/APJ%20Abdul%20Kalam-Ignited%20Minds-Penguin_0000.jp2&id=APJAbdulKalamIgnitedMindsPenguin&scale=8&rotate=0" alt="Book 1" />
        <h3>Ignited Minds</h3>
        <p>by APJ Abdul Kalam</p>
        <p>₹299</p>
      </div>
      <div class="book-card">
        <img src="https://images-na.ssl-images-amazon.com/images/S/compressed.photo.goodreads.com/books/1588286863i/634583.jpg" alt="Book 2" />
        <h3>Wings of Fire</h3>
        <p>by APJ Abdul kalam</p>
        <p>₹499</p>
      </div>
      <div class="book-card">
        <img src="https://i0.wp.com/rrsheth.com/wp-content/uploads/2021/02/NARSINH-MAHETA-NA-PADO-FRONT.jpg?fit=489%2C795&ssl=1" alt="Book 3" />
        <h3>Narsinh Maheta Na Pado</h3>
        <p>by Anantray Raval</p>
        <p>₹350</p>
      </div>
    </div>
  </section>

  <footer>
    <p>&copy; 2025 BookBazaar. All rights reserved.</p>
  </footer>
</body>
</html>