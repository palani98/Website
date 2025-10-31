<?php
session_start();

// check if user is logged in
if (!isset($_SESSION['user_id'])) {
    header("Location: index.php");
    exit();
}

// grab session values
$user_id   = $_SESSION['user_id'];
$username  = $_SESSION['username'];
$email     = $_SESSION['email'];
$role      = $_SESSION['role'];
?>


<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <title>CareBridge | Counselor Dashboard</title>
  <style>
    * { margin: 0; padding: 0; box-sizing: border-box; }
    body {
      font-family: 'Poppins', sans-serif;
      color: #333;
      background: #fafafa;
      overflow-x: hidden;
      scroll-behavior: smooth;
    }

    /* HEADER */
    header {
      display: flex;
      justify-content: space-between;
      align-items: center;
      padding: 20px 70px;
      background: rgba(255, 255, 255, 0.95);
      backdrop-filter: blur(8px);
      position: fixed;
      top: 0;
      width: 100%;
      z-index: 100;
      box-shadow: 0 4px 10px rgba(0,0,0,0.1);
      transition: background 0.4s ease, transform 0.4s ease;
    }
    header:hover { background: rgba(255, 255, 255, 1); transform: translateY(-2px); }

    .logo {
      font-size: 26px;
      font-weight: 700;
      color: #4a148c;
      letter-spacing: 1px;
    }

    nav ul {
      display: flex;
      list-style: none;
      gap: 25px;
    }
    nav ul li a {
      text-decoration: none;
      color: #333;
      font-weight: 600;
      position: relative;
      transition: all 0.3s ease;
    }
    nav ul li a::after {
      content: '';
      position: absolute;
      width: 0%;
      height: 2px;
      background: #6a1b9a;
      left: 0;
      bottom: -4px;
      transition: width 0.3s ease;
    }
    nav ul li a:hover::after { width: 100%; }
    nav ul li a:hover { color: #6a1b9a; transform: translateY(-2px); }

    .logout {
      background: linear-gradient(135deg, #64b5f6, #1976d2);
      color: white !important;
      padding: 8px 18px;
      border-radius: 20px;
      text-decoration: none !important;
      font-weight: 600;
      border: none;
      cursor: pointer;
      transition: none;
      position: relative;
    }

    .logout::after {
      display: none !important; /* Remove purple underline animation */
      content: none !important;
    }

    .logout:hover {
      background: linear-gradient(135deg, #64b5f6, #1976d2); /* static color */
      color: white !important;
      text-decoration: none !important;
      transform: none !important;
    }

    /* HERO SECTION */
    .hero {
      position: relative;
      height: 100vh;
      overflow: hidden;
      display: flex;
      align-items: center;
      justify-content: center;
      flex-direction: column;
      color: white;
      text-align: center;
      padding: 0 20px;
      background: linear-gradient(135deg, #6a1b9a, #00796b);
      animation: gradientShift 15s ease infinite alternate;
    }

    @keyframes gradientShift {
      0% { background: linear-gradient(135deg, #6a1b9a, #00796b); }
      100% { background: linear-gradient(135deg, #512da8, #009688); }
    }

    .hero h1 {
      font-size: 3.6em;
      margin-bottom: 15px;
      letter-spacing: 1px;
      animation: fadeUp 1.2s ease forwards;
    }
    .hero p {
      font-size: 1.3em;
      max-width: 700px;
      opacity: 0;
      animation: fadeUp 1.8s ease forwards;
      animation-delay: 0.4s;
    }

    @keyframes fadeUp {
      from { opacity: 0; transform: translateY(40px); }
      to { opacity: 1; transform: translateY(0); }
    }

    /* SCROLL SECTION FADE EFFECT */
    section {
      opacity: 0;
      transform: translateY(80px);
      transition: all 1.2s ease;
    }
    section.visible {
      opacity: 1;
      transform: translateY(0);
    }

    /* FEATURES */
    .features {
      display: flex;
      flex-wrap: wrap;
      justify-content: center;
      gap: 50px;
      padding: 100px 50px;
      background: #fff;
      text-align: center;
    }
    .feature {
      flex: 1 1 250px;
      max-width: 300px;
      background: #f9f9f9;
      border-radius: 15px;
      padding: 40px 30px;
      box-shadow: 0 4px 15px rgba(0,0,0,0.1);
      transition: all 0.4s ease;
    }
    .feature .symbol {
      font-size: 60px;
      color: #6a1b9a;
      margin-bottom: 15px;
    }
    .feature h3 {
      color: #4a148c;
      margin-bottom: 10px;
    }
    .feature p { color: #555; font-size: 0.95em; line-height: 1.6; }
    .feature:hover {
      transform: translateY(-10px) scale(1.03);
      box-shadow: 0 6px 20px rgba(0,0,0,0.15);
    }

    /* LANDMARKS */
    .landmarks {
      display: flex;
      justify-content: center;
      align-items: center;
      flex-wrap: wrap;
      gap: 50px;
      padding: 100px 50px;
      background: linear-gradient(to right, #ede7f6, #e0f7fa);
      text-align: center;
    }
    .landmark-item {
      flex: 1 1 200px;
      background: white;
      padding: 40px 30px;
      border-radius: 15px;
      box-shadow: 0 4px 15px rgba(0,0,0,0.1);
      transition: all 0.4s ease;
    }
    .landmark-item:hover {
      transform: translateY(-10px) scale(1.05);
      box-shadow: 0 6px 20px rgba(0,0,0,0.15);
    }
    .landmark-item h3 { color: #6a1b9a; font-size: 2.2em; margin-bottom: 10px; }
    .landmark-item p { color: #555; font-size: 1.1em; }

    /* FOOTER */
    footer {
      background: #4a148c;
      color: white;
      text-align: center;
      padding: 25px 10px;
      font-size: 0.95em;
      letter-spacing: 0.5px;
    }

    @media (max-width: 768px) {
      header { padding: 15px 30px; }
      .hero h1 { font-size: 2.4em; }
      .hero p { font-size: 1.1em; }
      .features { padding: 60px 30px; }
    }
  </style>
</head>
<body>
  <header>
    <div class="logo">CareBridge</div>
    <nav>
      <ul>
        <li><a href="join_session.php">Join Session</a></li>
        <li><a href="upcoming_sessions.php">Upcoming Session</a></li>
        <li><a href="profile.php">Profile</a></li>
        <li><a href="quota.php">Quota</a></li>
        <li><a href="logout.php" class="logout">Logout</a></li>
      </ul>
    </nav>
  </header>

  <section class="hero">
    <h1>Welcome, Counselor <?php echo htmlspecialchars($username); ?>!</h1>
    <p>Lead with clarity and purpose. Manage your sessions, connect with clients, and grow your professional impact via CareBridge.</p>
  </section>

  <section class="features">
    <div class="feature">
      <div class="symbol">👥</div>
      <h3>Join a Session</h3>
      <p>Connect instantly with your clients through secure virtual sessions designed for clarity and empathy.</p>
    </div>
    <div class="feature">
      <div class="symbol">🗓️</div>
      <h3>Upcoming Sessions</h3>
      <p>View, manage, and organize your upcoming counseling sessions with smart scheduling assistance.</p>
    </div>
    <div class="feature">
      <div class="symbol">👤</div>
      <h3>Profile Management</h3>
      <p>Update your professional details, set your availability, and maintain your digital presence effortlessly.</p>
    </div>
    <div class="feature">
      <div class="symbol">📊</div>
      <h3>Quota & Objectives</h3>
      <p>Track your performance, review objectives, and visualize your growth with real-time analytics.</p>
    </div>
  </section>

  <section class="landmarks">
    <div class="landmark-item">
      <h3>500+</h3>
      <p>Active Counselors</p>
    </div>
    <div class="landmark-item">
      <h3>8,000+</h3>
      <p>Sessions Facilitated</p>
    </div>
    <div class="landmark-item">
      <h3>98%</h3>
      <p>Positive Feedback</p>
    </div>
    <div class="landmark-item">
      <h3>24/7</h3>
      <p>Support System</p>
    </div>
  </section>

  <footer>
    © 2025 CareBridge™ | Empowering Mental Wellness and Counseling Innovation
  </footer>

  <script>
    const sections = document.querySelectorAll("section");
    const revealOnScroll = () => {
      sections.forEach(sec => {
        const rect = sec.getBoundingClientRect();
        if (rect.top < window.innerHeight - 120) sec.classList.add("visible");
      });
    };
    window.addEventListener("scroll", revealOnScroll);
    revealOnScroll();
  </script>
</body>
</html>
