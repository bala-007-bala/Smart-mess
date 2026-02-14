<?php
session_start();  
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0"/>
  <title>Weekly Food Menu</title>
  <link rel="stylesheet" href="css/style.css" />
  <style>
    body {
      margin: 0;
      font-family: 'Segoe UI', sans-serif;
    }
    .menu-container {
      max-width: 900px;
      margin: 50px auto;
      background: rgba(255, 255, 255, 0.1);
      backdrop-filter: blur(10px);
      padding: 20px;
      border-radius: 15px;
      color: white;
      box-shadow: 0 0 20px rgba(255, 255, 255, 0.1);
    }
    table {
      width: 100%;
      border-collapse: collapse;
      text-align: center;
    }
    th, td {
      padding: 12px;
      border: 1px solid rgba(255, 255, 255, 0.3);
    }
    th {
      background-color: rgba(255, 255, 255, 0.2);
    }
    td {
      background-color: rgba(255, 255, 255, 0.05);
    }
    .language-switch {
      text-align: right;
      margin-bottom: 10px;
      color: white;
      font-size: 14px;
    }
    .language-switch select {
      padding: 5px;
      border-radius: 6px;
      font-size: 14px;
    }
    .back-btn {
      display: inline-block;
      margin-top: 15px;
      padding: 10px 15px;
      background: #007bff;
      color: white;
      text-decoration: none;
      border-radius: 6px;
      font-weight: bold;
      transition: background 0.3s;
    }
    .back-btn:hover {
      background: #0056b3;
    }
  </style>
</head>
<body>
  <div class="animated-bg"></div>

  <div class="menu-container">
    <div class="language-switch">
      <label for="language">🌐 Language:</label>
      <select id="language"></select>
    </div>

    <h2>Food Menu</h2>
    <table>
      <thead>
        <tr>
          <th id="col-day">Day</th>
          <th id="col-breakfast">Breakfast</th>
          <th id="col-lunch">Lunch</th>
          <th id="col-dinner">Dinner</th>
        </tr>
      </thead>
      <tbody id="menu-body"></tbody>
    </table>

    <!-- Back to Dashboard Button -->
    <a href="dashboard.php" class="back-btn">⬅ Back to Dashboard</a>
  </div>

  <script src="translations_new.js"></script>
  <script>
    const langSelect = document.getElementById("language");

    Object.keys(translations).forEach(code => {
      const option = document.createElement("option");
      option.value = code;
      option.textContent = langNames[code] || code;
      if (code === "en") option.selected = true;
      langSelect.appendChild(option);
    });

    function updateMenu(lang) {
      const t = translations[lang];
      document.getElementById("col-day").textContent = t.col.day;
      document.getElementById("col-breakfast").textContent = t.col.breakfast;
      document.getElementById("col-lunch").textContent = t.col.lunch;
      document.getElementById("col-dinner").textContent = t.col.dinner;

      const tbody = document.getElementById("menu-body");
      tbody.innerHTML = "";

      for (let i = 0; i < 7; i++) {
        const row = document.createElement("tr");
        row.innerHTML = `
          <td>${t.days[i]}</td>
          <td>${t.meals[i][0]}</td>
          <td>${t.meals[i][1]}</td>
          <td>${t.meals[i][2]}</td>
        `;
        tbody.appendChild(row);
      }
    }

    langSelect.addEventListener("change", function () {
      updateMenu(this.value);
    });

    updateMenu("en");
  </script>
</body>
</html>
