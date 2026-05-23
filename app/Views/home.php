<!DOCTYPE html>
<html lang="id">

<head>
  <meta charset="UTF-8">
  <title>Farid Kurniawan - Fullstack Developer</title>
  <style>
    body {
      margin: 0;
      font-family: 'Segoe UI', sans-serif;
      background: #0f172a;
      color: #e2e8f0;
    }

    header {
      background: #020617;
      padding: 20px 50px;
      display: flex;
      justify-content: space-between;
      align-items: center;
    }

    header h1 {
      margin: 0;
      color: #38bdf8;
    }

    nav a {
      color: #e2e8f0;
      margin-left: 20px;
      text-decoration: none;
    }

    .hero {
      text-align: center;
      padding: 100px 20px;
    }

    .hero h2 {
      font-size: 40px;
      margin-bottom: 10px;
    }

    .hero span {
      color: #38bdf8;
    }

    .hero p {
      max-width: 600px;
      margin: auto;
      color: #94a3b8;
    }

    .btn {
      margin-top: 20px;
      display: inline-block;
      background: #38bdf8;
      color: #020617;
      padding: 12px 20px;
      border-radius: 5px;
      text-decoration: none;
    }

    .section {
      padding: 60px 20px;
      text-align: center;
    }

    .card-container {
      display: flex;
      justify-content: center;
      gap: 20px;
      flex-wrap: wrap;
    }

    .card {
      background: #020617;
      padding: 20px;
      border-radius: 10px;
      width: 250px;
    }

    footer {
      text-align: center;
      padding: 20px;
      background: #020617;
      margin-top: 50px;
    }
  </style>
</head>

<body>

  <header>
    <h1>Farid</h1>
    <nav>
      <a href="#">Home</a>
      <a href="#">About</a>
      <a href="#">Project</a>
      <a href="#">Contact</a>
    </nav>
  </header>

  <section class="hero">
    <h2>Hi, I'm <span>Farid Kurniawan</span></h2>
    <p>Fullstack Developer yang fokus membangun website modern, cepat, dan user-friendly.</p>
    <a href="#" class="btn">Lihat Project</a>
  </section>

  <section class="section">
    <h2>My Skills</h2>
    <div class="card-container">
      <div class="card">HTML & CSS</div>
      <div class="card">JavaScript</div>
      <div class="card">PHP & CodeIgniter</div>
      <div class="card">MySQL</div>
    </div>
  </section>

  <section class="section">
    <h2>Projects</h2>
    <div class="card-container">
      <div class="card">Website Company Profile</div>
      <div class="card">Aplikasi CRUD</div>
      <div class="card">Landing Page Modern</div>
    </div>
  </section>

  <footer>
    <p>© 2026 Farid Kurniawan - Fullstack Developer</p>
  </footer>

</body>

</html>