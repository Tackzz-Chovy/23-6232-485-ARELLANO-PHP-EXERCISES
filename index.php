<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0"/>
  <title>PHP Exercises List</title>

  <!-- ✅ Favicon -->
  <link rel="icon" type="image/png" href="FaviCon.png" />

  <style>
    :root {
      --bg-color: #e6f0ff;
      --text-color: #003366;
      --container-bg: #ffffff;
      --link-bg: #f0f6ff;
      --link-hover-bg: #007bff;
      --link-hover-text: white;
      --bg-image: url('day.jpg'); /* Light mode default */
    }

    body.dark-mode {
      --bg-color: #1e1e2f;
      --text-color: #f0f0f0;
      --container-bg: #2e2e3e;
      --link-bg: #3e3e5e;
      --link-hover-bg: #5555aa;
      --link-hover-text: #ffffff;
      --bg-image: url('dark.png'); /* Dark mode background */
    }

    body {
      font-family: Arial, sans-serif;
      background-color: var(--bg-color);
      background-image: var(--bg-image);
      background-size: cover;
      background-position: center;
      background-repeat: no-repeat;
      color: var(--text-color);
      display: flex;
      justify-content: center;
      align-items: center;
      min-height: 100vh;
      margin: 0;
      transition: background-color 0.3s, color 0.3s, background-image 0.5s;
    }

    .container {
      background-color: var(--container-bg);
      padding: 40px 60px;
      border-radius: 20px;
      box-shadow: 0 4px 10px rgba(0, 0, 100, 0.2);
      text-align: center;
      width: 400px;
      position: relative;
      transition: background-color 0.3s;
    }

    h2 {
      color: #0047b3;
      margin-bottom: 20px;
    }

    ul {
      list-style: none;
      padding: 0;
    }

    li {
      margin: 12px 0;
    }

    a {
      text-decoration: none;
      color: #0047b3;
      font-weight: bold;
      display: inline-block;
      width: 100%;
      padding: 10px 15px;
      border-radius: 8px;
      background-color: var(--link-bg);
      transition: all 0.3s ease;
    }

    a:hover {
      background-color: var(--link-hover-bg);
      color: var(--link-hover-text);
      transform: scale(1.05);
    }

    /* Toggle Switch */
    .theme-toggle {
      position: absolute;
      top: 20px;
      right: 20px;
      display: flex;
      align-items: center;
      cursor: pointer;
      user-select: none;
    }

    .toggle-switch {
      position: relative;
      width: 60px;
      height: 30px;
      background-color: #ccc;
      border-radius: 50px;
      transition: background-color 0.3s;
      margin-left: 10px;
    }

    .toggle-circle {
      position: absolute;
      top: 3px;
      left: 3px;
      width: 24px;
      height: 24px;
      background-color: white;
      border-radius: 50%;
      transition: all 0.3s;
    }

    .dark-mode .toggle-switch {
      background-color: #666;
    }

    .dark-mode .toggle-circle {
      transform: translateX(30px);
    }

    .icon {
      font-size: 18px;
    }
  </style>
</head>
<body>
  <div class="container">
    <!-- Theme Toggle -->
    <div class="theme-toggle" onclick="toggleTheme()">
      <span class="icon" id="theme-icon">🌞</span>
      <div class="toggle-switch">
        <div class="toggle-circle"></div>
      </div>
    </div>

    <h2>PHP Exercises</h2>
    <ul>
      <li><a href="intro.php">1. Introduce Yourself</a></li>
      <li><a href="simpmath.php">2. Simple Math</a></li>
      <li><a href="recalc.php">3. Area and Perimeter of a Rectangle</a></li>
      <li><a href="tempcon.php">4. Temperature Converter</a></li>
      <li><a href="swapvar.php">5. Swapping Variables</a></li>
      <li><a href="salcal.php">6. Salary Calculator</a></li>
      <li><a href="bmical.php">7. BMI Calculator</a></li>
      <li><a href="strman.php">8. String Manipulation</a></li>
      <li><a href="banksim.php">9. Bank Account Simulation</a></li>
      <li><a href="gradesys.php">10. Simple Grading System</a></li>
      <li><a href="curcon.php">11. Currency Converter</a></li>
      <li><a href="travcost.php">12. Travel Cost Estimator</a></li>
    </ul>
  </div>

  <script>
    function toggleTheme() {
      document.body.classList.toggle("dark-mode");

      const icon = document.getElementById("theme-icon");
      if (document.body.classList.contains("dark-mode")) {
        icon.textContent = "🌙";
      } else {
        icon.textContent = "🌞";
      }
    }
  </script>
</body>
</html>
