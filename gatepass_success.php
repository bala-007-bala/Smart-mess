<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<title>Gate Pass Submitted</title>
<link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;600&display=swap" rel="stylesheet">
<style>
    * {
        margin: 0;
        padding: 0;
        box-sizing: border-box;
    }
    body {
        font-family: 'Poppins', sans-serif;
        background: linear-gradient(135deg, #e0f7fa, #b2ebf2);
        display: flex;
        justify-content: center;
        align-items: center;
        height: 100vh;
        overflow: hidden;
    }
    .card {
        background-color: #ffffffcc;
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
        color: #00796b;
        font-size: 28px;
        margin-bottom: 20px;
    }
    p {
        color: #555;
        font-size: 16px;
        margin-bottom: 30px;
    }
    .btn {
        display: inline-block;
        padding: 14px 28px;
        text-decoration: none;
        background: linear-gradient(90deg, #00796b, #004d40);
        color: white;
        font-weight: 600;
        border-radius: 50px;
        transition: 0.3s;
    }
    .btn:hover {
        background: linear-gradient(90deg, #004d40, #00796b);
        transform: translateY(-3px);
        box-shadow: 0 8px 20px rgba(0,0,0,0.2);
    }
    .icon {
        font-size: 50px;
        margin-bottom: 15px;
    }
    @keyframes popIn {
        to { transform: scale(1); }
    }
    /* Confetti effect */
    .confetti {
        position: absolute;
        width: 10px;
        height: 10px;
        background: #00796b;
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

<div class="card">
    <div class="icon">🎫</div>
    <h2>Gate Pass Request Submitted!</h2>
    <p>Your gate pass request has been successfully submitted. You will receive approval shortly.</p>
    <a href="dashboard.php" class="btn">🏠 Go to Home</a>
</div>

<script>
    // Confetti effect
    for(let i=0;i<30;i++){
        let confetti = document.createElement('div');
        confetti.className = 'confetti';
        confetti.style.left = Math.random()*100 + 'vw';
        confetti.style.backgroundColor = `hsl(${Math.random()*360}, 70%, 50%)`;
        confetti.style.animationDuration = 2+Math.random()*3+'s';
        confetti.style.width = confetti.style.height = 5+Math.random()*10+'px';
        document.body.appendChild(confetti);
    }
</script>

</body>
</html>
