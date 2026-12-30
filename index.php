
<!DOCTYPE html>
<html lang="uz">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1">
<script src="https://telegram.org/js/telegram-web-app.js"></script>
<title>UNO Game</title>
<style>
*{box-sizing:border-box}
body{
 margin:0;
 background:#101522;
 color:white;
 font-family:Arial,sans-serif;
 text-align:center;
 padding:25px 18px;
}
h1{font-size:42px;margin:25px 0 5px}
.logo{color:#ffcc35}
p{color:#aab2c5}
.cards{
 display:flex;
 justify-content:center;
 gap:9px;
 margin:35px 0;
 transform:rotate(-5deg);
}
.card{
 width:65px;height:100px;
 border:3px solid white;
 border-radius:12px;
 display:flex;
 align-items:center;
 justify-content:center;
 font-size:38px;
 font-weight:bold;
 box-shadow:0 5px 12px #0008;
}
.red{background:#ef3434}
.blue{background:#2879ec}
.green{background:#20a65a}
.yellow{background:#eebd25;color:#171717}
button{
 width:100%;
 padding:17px;
 margin:8px 0;
 border:0;
 border-radius:13px;
 font-size:17px;
 font-weight:bold;
 cursor:pointer;
}
.primary{background:#ffcc35;color:#171717}
.secondary{background:#252f43;color:white}
#room{display:none;margin-top:20px}
input{
 width:100%;padding:16px;
 border-radius:12px;border:0;
 margin:12px 0;font-size:17px;
 text-align:center;
}
</style>
</head>
<body>
<h1 class="logo">🃏 UNO GAME</h1>
<p>Do‘stlaring bilan o‘yna!</p>

<div class="cards">
 <div class="card red">7</div>
 <div class="card blue">2</div>
 <div class="card green">5</div>
 <div class="card yellow">+2</div>
</div>

<div id="menu">
 <button class="primary" onclick="createRoom()">🎮 O‘yin yaratish</button>
 <button class="secondary" onclick="joinRoom()">👥 Xonaga qo‘shilish</button>
 <button class="secondary" onclick="alert('Tez orada!')">🤖 Kompyuter bilan o‘ynash</button>
</div>

<div id="room">
 <h2>Yangi o‘yin</h2>
 <p>Do‘stlaringni taklif qil!</p>
 <input id="code" placeholder="Xona kodini kiriting">
 <button class="primary" onclick="alert('Server keyingi bosqichda ulanadi!')">Davom etish</button>
 <button class="secondary" onclick="back()">Orqaga</button>
</div>

<script>
const tg=window.Telegram?.WebApp;
tg?.ready();
tg?.expand();

function createRoom(){
 document.getElementById('menu').style.display='none';
 document.getElementById('room').style.display='block';
 document.querySelector('#room h2').innerText='Xona yaratish';
 document.getElementById('code').style.display='none';
}
function joinRoom(){
 document.getElementById('menu').style.display='none';
 document.getElementById('room').style.display='block';
 document.querySelector('#room h2').innerText='Xonaga qo‘shilish';
 document.getElementById('code').style.display='block';
}
function back(){
 document.getElementById('room').style.display='none';
 document.getElementById('menu').style.display='block';
}
</script>
</body>
</html>
