<?php
session_start();  
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0"/>
  <title>Contact</title>
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/5.15.4/css/all.min.css" />
  <style>
    body {
      margin: 0;
      padding: 0;
      min-height: 100vh;
      font-family: sans-serif;
      background: #1b1b1b;
    }

    .hero {
      min-height: 100vh;
      display: flex;
      justify-content: center;
      align-items: center;
    }

    .main-box {
      width: 320px;
      height: auto;
      background: #1b1b1b;
      position: relative;
      display: flex;
      justify-content: center;
      align-items: center;
      flex-direction: column;
    }

    .form-box {
      width: 316px;
      background: #252525;
      padding: 30px 20px;
      text-align: center;
    }

    h2 {
      color: #57AAB4;
      margin-bottom: 25px;
    }

    .social-icons {
      display: flex;
      justify-content: center;
      margin-top: 20px;
      flex-wrap: wrap;
      gap: 20px;
    }

    .icon-link {
      display: flex;
      background: transparent;
      width: 55px;
      height: 55px;
      justify-content: center;
      align-items: center;
      border-radius: 50%;
      text-decoration: none;
      box-shadow: 6px 6px 10px -1px rgba(234, 234, 235, 0.1),
                  -6px -6px 10px -1px rgba(37,37,37,0.7);
      border: 1px solid rgba(234, 234, 235,0.09);
      transition: 0.5s;
    }

    .cont-icon {
      color: #57AAB4;
      font-size: 26px;
      transition: transform 0.3s;
    }

    .icon-link:hover {
      box-shadow: inset 4px 4px 6px -1px rgba(234, 234, 235, 0.2),
                  inset 4px 4px 6px -1px rgba(37,37,37,0.7),
                  0 0 10px #57AAB4,
                  0 0 25px #57AAB4;
      transform: translateY(2px);
    }

    .icon-link:hover .cont-icon {
      transform: scale(0.9);
    }

    .contact-text {
      color: #eee;
      margin-top: 10px;
      font-size: 14px;
    }

    /* glowing border animation */
    .sp {
      position: absolute;
    }

    .sp-t {
      top: 0;
      right: 0;
      width: 200px;
      height: 2px;
      background: linear-gradient(to left, transparent, #57AAB4);
      animation: slideX 2s linear infinite;
    }

    .sp-r {
      right: 0;
      bottom: 0;
      width: 2px;
      height: 200px;
      background: linear-gradient(to top, transparent, #57AAB4);
      animation: slideY 2s linear infinite;
      animation-delay: 0.5s;
    }

    .sp-b {
      bottom: 0;
      left: 0;
      width: 200px;
      height: 2px;
      background: linear-gradient(to right, transparent, #57AAB4);
      animation: slideX 2s linear infinite;
      animation-delay: 1s;
    }

    .sp-l {
      left: 0;
      top: 0;
      width: 2px;
      height: 200px;
      background: linear-gradient(to bottom, transparent, #57AAB4);
      animation: slideY 2s linear infinite;
      animation-delay: 1.5s;
    }

    @keyframes slideX {
      0% { transform: translateX(200%); }
      100% { transform: translateX(-200%); }
    }

    @keyframes slideY {
      0% { transform: translateY(200%); }
      100% { transform: translateY(-200%); }
    }

    /* Back button */
    .back-btn {
      margin-top: 20px;
      display: inline-block;
      padding: 10px 20px;
      background-color: #57AAB4;
      color: #fff;
      text-decoration: none;
      border-radius: 5px;
      font-size: 14px;
      transition: 0.3s;
    }

    .back-btn:hover {
      background-color: #449199;
    }
  </style>
</head>
<body>
  <div class="hero">
    <div class="main-box">
      <div class="form-box">
        <h2>Contact</h2>

        <div class="social-icons">
          <a class="icon-link" href="https://www.facebook.com/rajuscollege1" target="_blank">
            <i class="fab fa-facebook-f cont-icon"></i>
          </a>
          <a class="icon-link" href="https://www.instagram.com/rajus_college/" target="_blank">
            <i class="fab fa-instagram cont-icon"></i>
          </a>
          <a class="icon-link" href="https://mail.google.com/mail/u/0/?fs=1&tf=cm&to=rrc1973@gmail.com" target="_blank">
            <i class="fas fa-envelope cont-icon"></i>
          </a>
          <a class="icon-link" href="https://x.com/rajus_college" target="_blank">
            <i class="fab fa-twitter cont-icon"></i>
          </a>
          <a class="icon-link" href="https://www.youtube.com/channel/UCBkAurzw6-Xp7KLU992WHxA" target="_blank">
            <i class="fab fa-youtube cont-icon"></i>
          </a>
        </div>

        <div class="contact-text">
          <p>Email: rrc1973@gmail.com</p>
          <p>Phone: +91 94894 84267</p>
          <p>Follow us on social media</p>
        </div>

        <!-- Back Button -->
        <a href="dashboard.php" class="back-btn">⬅ Back to Dashboard</a>
      </div>

      <!-- border animations -->
      <span class="sp sp-t"></span>
      <span class="sp sp-r"></span>
      <span class="sp sp-b"></span>
      <span class="sp sp-l"></span>
    </div>
  </div>
</body>
</html>
