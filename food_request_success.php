<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<title>Food Request Submitted</title>
<link href="https://fonts.googleapis.com/css2?family=Montserrat:wght@500;700&display=swap" rel="stylesheet">
<style>
    body {
        font-family: 'Montserrat', sans-serif;
        background: linear-gradient(120deg, #ffe29f, #ffa99f);
        display: flex;
        justify-content: center;
        align-items: center;
        height: 100vh;
        overflow: hidden;
        margin: 0;
    }
    .panel {
        background: #ffffffcc;
        padding: 50px 40px;
        border-radius: 20px;
        text-align: center;
        max-width: 450px;
        width: 90%;
        box-shadow: 0 15px 35px rgba(0,0,0,0.2);
        transform: scale(0);
        animation: popIn 0.6s forwards;
    }
    h2 {
        color: #ff6b6b;
        font-size: 30px;
        margin-bottom: 15px;
    }
    p {
        font-size: 16px;
        color: #555;
        margin-bottom: 30px;
    }
    .btn {
        display: inline-block;
        padding: 14px 28px;
        text-decoration: none;
        background: linear-gradient(90deg, #ff6b6b, #ff3b3b);
        color: white;
        font-weight: 600;
        border-radius: 50px;
        transition: 0.3s;
    }
    .btn:hover {
        background: linear-gradient(90deg, #ff3b3b, #ff6b6b);
        transform: translateY(-3px);
        box-shadow: 0 8px 20px rgba(0,0,0,0.2);
    }
    @keyframes popIn {
        to { transform: scale(1); }
    }
    /* Confetti effect */
    .confetti {
        position: absolute;
        width: 10px;
        height: 10px;
        background: #ff6b6b;
        top: -10px;
        animation: fall 3s linear infinite;
        opacity: 0.8;
    }
    @keyframes fall {
        0% { transform: translateY(0) rotate(0deg); }
        100% { transform: translateY(100vh) rotate(360deg); }
    }
</style>
</head>
<body>

<div class="panel">
    <h2>🍔 Food Request Submitted!</h2>
    <p>Your food_change request has been successfully submitted. 🍽️</p>
    <a href="dashboard.php" class="btn">🏠 Go to Home</a>
</div>

<script>
    // Add simple confetti
    for(let i=0;i<30;i++){
        let confetti = document.createElement('div');
        confetti.className = 'confetti';
        confetti.style.left = Math.random()*100 + 'vw';
        confetti.style.backgroundColor = `hsl(${Math.random()*360}, 70%, 60%)`;
        confetti.style.animationDuration = 2+Math.random()*3+'s';
        confetti.style.width = confetti.style.height = 5+Math.random()*10+'px';
        document.body.appendChild(confetti);
    }
</script>

</body>
</html>
