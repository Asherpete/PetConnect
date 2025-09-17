<header>
  <div class="logo">❤️ PetConnect</div>
  <nav class="nav-links">
    <a href="index.php">Home</a>
    <a href="PeteTalk.php">Pet Talk</a>
    <a href="About.php">About Us</a>
  </nav>
  <div class="search-bar">
    <input type="text" placeholder="Search...">
  </div>
  <div class="header-buttons">
    <button class="btn btn-post">+ Post</button>
    <button class="btn btn-login" id="openLogin">Log In</button>
    <button class="btn btn-signup">Sign Up</button>
  </div>
 </header>

<div class="modal" id="loginModal">
  <div class="modal-content">
    <div class="modal-header">
      <h3>❤️ Welcome Back</h3>
      <span class="close" id="closeModal">&times;</span>
    </div>
    <form>
      <input type="text" placeholder="Enter your username" required>
      <input type="password" placeholder="Enter your password" required>
      <button type="submit">Sign In</button>
    </form>
    <div class="signup-link">
      <p>Need an account? <a href="#">Sign up</a></p>
    </div>
  </div>
  <script src="script.js"></script>
</div>