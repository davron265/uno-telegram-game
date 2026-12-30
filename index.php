
<!DOCTYPE html>
<html lang="uz">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width,initial-scale=1">
<title>UNO GAME</title>
<script src="https://telegram.org/js/telegram-web-app.js"></script>
<style>
*{box-sizing:border-box}
body{
 margin:0;
 font-family:Arial,sans-serif;
 color:white;
 background:linear-gradient(135deg,#100b32,#24105c,#071d50);
 min-height:100vh;
 overflow-x:hidden;
}
header{
 display:flex;justify-content:space-between;
 align-items:center;padding:16px;
}
.logo{
 font-size:27px;font-weight:1000;
 background:linear-gradient(90deg,#ff4141,#ffda38,#39e8ff);
 color:transparent;background-clip:text;
}
button{
 border:0;border-radius:13px;padding:12px 17px;
 color:white;font-weight:bold;
 background:linear-gradient(120deg,#8c38ff,#247bff);
 cursor:pointer;
}
button:active{transform:scale(.96)}
.container{max-width:600px;margin:auto;padding:10px}
.panel{
 background:#ffffff12;border:1px solid #ffffff25;
 border-radius:20px;padding:14px;
 box-shadow:0 8px 30px #0005;
}
.players{
 display:grid;grid-template-columns:1fr 1fr;
 gap:12px;margin:12px 0;
}
.player{
 min-height:85px;background:#ffffff15;
 border:1px solid #ffffff35;border-radius:18px;
 display:flex;align-items:center;padding:10px;gap:10px;
}
.avatar{
 width:48px;height:48px;border-radius:50%;
 background:linear-gradient(135deg,#ffcf33,#ff654f);
 display:grid;place-items:center;
 font-size:23px;overflow:hidden;
 border:3px solid #fff;
}
.avatar img{width:100%;height:100%;object-fit:cover}
.name{font-weight:bold;font-size:13px}
.status{font-size:11px;color:#c8baff;margin-top:5px}
.table{
 margin:14px 0;padding:20px 12px;
 min-height:240px;border-radius:35px;
 background:radial-gradient(ellipse,#5634a5,#24135d 70%);
 border:3px solid #aa70ff;
 box-shadow:0 0 25px #8b40ff80,inset 0 0 30px #0008;
 display:flex;flex-direction:column;
 align-items:center;justify-content:center;
}
.center{display:flex;gap:22px;align-items:center}
.card{
 width:65px;height:100px;border-radius:12px;
 border:3px solid white;
 display:flex;align-items:center;justify-content:center;
 font-size:35px;font-weight:1000;
 color:white;text-shadow:1px 2px 3px #000;
 box-shadow:0 5px 12px #0008;
}
.red{background:#ed303e}
.blue{background:#2777ef}
.green{background:#1caf68}
.yellow{background:#f4c52d;color:#222}
.black{background:linear-gradient(135deg,#222,#6337a6)}
.deck{
 background:repeating-linear-gradient(45deg,#222,#222 5px,#a13cff 6px,#a13cff 10px);
}
.hand{
 display:flex;justify-content:center;
 gap:5px;overflow-x:auto;padding:15px 2px;
}
.hand .card{
 flex-shrink:0;width:53px;height:82px;
 font-size:26px;cursor:pointer;
 transition:.2s;
}
.hand .card:hover{transform:translateY(-10px)}
.info{text-align:center;color:#ddd;font-size:13px}
.actions{display:flex;gap:10px;justify-content:center;flex-wrap:wrap}
.actions button{flex:1;min-width:120px}
h3{text-align:center;margin:8px}
.hidden{display:none!important}
</style>
</head>
<body>
<header>
 <div class="logo">UNO GAME</div>
 <button onclick="lobby()">☰ Lobby</button>
</header>

<div class="container">

<div id="game">
 <div class="panel">
  <div class="info" id="round">O‘yin boshlanmoqda...</div>
  <div class="players" id="players"></div>

  <div class="table">
   <div class="info" id="turn">Sizning navbatingiz</div>
   <div class="center">
    <div class="card deck" onclick="draw()">🃏</div>
    <div class="card red" id="topCard">7</div>
   </div>
   <div class="info" style="margin-top:15px" id="deckInfo">
    Karta tashlash maydoni
   </div>
  </div>

  <h3>🃏 Sizning kartalaringiz</h3>
  <div class="hand" id="hand"></div>
  <div class="actions">
   <button onclick="draw()">Karta olish</button>
   <button onclick="sayUno()">UNO!</button>
  </div>
  <p class="info" id="message">O‘yinga xush kelibsiz!</p>
 </div>
</div>

<div id="result" class="panel hidden" style="text-align:center;margin-top:20px">
 <div style="font-size:65px">👑</div>
 <h2 id="winner">G‘olib!</h2>
 <p id="ranking"></p>
 <button onclick="start()">🔄 Qayta o‘ynash</button>
 <button onclick="lobby()">🏠 Lobbiga qaytish</button>
</div>

<div id="lobby" class="panel hidden" style="margin-top:20px;text-align:center">
 <h2>🎮 UNO LOBBY</h2>
 <p>O‘yinchilar sonini tanlang</p>
 <button onclick="start(2)">2 O‘yinchi</button>
 <button onclick="start(3)">3 O‘yinchi</button>
 <button onclick="start(4)">4 O‘yinchi</button>
 <p style="margin-top:20px">
  <button onclick="invite()">👥 Do‘stni taklif qilish</button>
 </p>
</div>
</div>

<script>
const tg=window.Telegram?.WebApp;
tg?.ready();
tg?.expand();

let players=[],hand=[],deck=[],top=null;
let turn=0,finished=false,started=false;
const colors=["red","blue","green","yellow"];
const symbols=["0","1","2","3","4","5","6","7","8","9","+2","↻","⊘"];

function makeDeck(){
 let d=[];
 colors.forEach(c=>{
  symbols.forEach(s=>d.push({c,s}));
 });
 for(let i=0;i<4;i++){
  d.push({c:"black",s:"🌈"});
  d.push({c:"black",s:"+4"});
 }
 return d.sort(()=>Math.random()-.5);
}
function start(count=2){
 deck=makeDeck();
 hand=deck.splice(0,7);
 let u=tg?.initDataUnsafe?.user;
 players=[
  {name:u?.first_name||"Siz",photo:u?.photo_url||"",human:true,cards:7},
  ...Array.from({length:count-1},(_,i)=>({
   name:"O‘yinchi "+(i+2),photo:"",cards:7
  }))
 ];
 turn=0;finished=false;started=true;
 top=deck.pop();
 while(top.c==="black")top=deck.pop();
 document.getElementById("game").classList.remove("hidden");
 document.getElementById("result").classList.add("hidden");
 document.getElementById("lobby").classList.add("hidden");
 render();
}
function render(){
 let p=document.getElementById("players");
 p.innerHTML=players.map((x,i)=>`
 <div class="player" style="${turn===i?'border:2px solid #ffe34a;box-shadow:0 0 15px #ffe34a66':''}">
 <div class="avatar">${x.photo?`<img src="${x.photo}">`:"👤"}</div>
 <div><div class="name">${esc(x.name)}</div>
 <div class="status">${x.cards} ta karta ${turn===i?" • NAVBAT":""}</div></div>
 </div>`).join("");
 document.getElementById("topCard").className="card "+top.c;
 document.getElementById("topCard").textContent=top.s;
 document.getElementById("round").textContent=players.length+" o‘yinchi • UNO";
 document.getElementById("turn").textContent=turn===0?"Sizning navbatingiz":"Raqib navbati";
 document.getElementById("hand").innerHTML=hand.map((x,i)=>`
 <div class="card ${x.c}" onclick="play(${i})">${x.s}</div>`).join("");
}
function esc(s){
 return String(s).replace(/[&<>"']/g,c=>({"&":"&amp;","<":"&lt;",">":"&gt;",'"':"&quot;","'":"&#39;"}[c]));
}
function valid(x){
 return x.c===top.c||x.s===top.s||x.c==="black";
}
function play(i){
 if(turn!==0||finished)return;
 let x=hand[i];
 if(!valid(x)){
  msg("Bu kartni tashlab bo‘lmaydi!");
  return;
 }
 hand.splice(i,1);
 top=x;
 players[0].cards=hand.length;
 if(x.c==="black")top.c=prompt("Rang tanlang: red, blue, green, yellow","blue");
 if(!colors.includes(top.c))top.c="blue";
 if(hand.length===0){endGame(0);return;}
 if(x.s==="+2")players[1].cards+=2;
 turn=1;
 render();
 setTimeout(bot,1000);
}
function draw(){
 if(turn!==0||finished)return;
 if(!deck.length)deck=makeDeck();
 hand.push(deck.pop());
 players[0].cards=hand.length;
 turn=1;render();
 setTimeout(bot,1000);
}
function bot(){
 if(finished)return;
 let i=players[1].cards>0?deck.length:0;
 let playable=deck.findIndex(valid);
 if(playable>=0){
  top=deck.splice(playable,1)[0];
  if(top.c==="black")top.c=colors[Math.floor(Math.random()*4)];
  players[1].cards--;
  if(players[1].cards===0){endGame(1);return;}
 }else{
  players[1].cards++;
  deck.pop();
 }
 turn=0;
 render();
 msg("Sizning navbatingiz!");
}
function sayUno(){
 if(hand.length===1)msg("🎉 UNO! Sizda bitta karta qoldi!");
 else msg("UNO faqat bitta karta qolganda aytiladi.");
}
function msg(t){document.getElementById("message").textContent=t;}
function endGame(w){
 finished=true;
 document.getElementById("game").classList.add("hidden");
 document.getElementById("result").classList.remove("hidden");
 document.getElementById("winner").textContent="👑 "+players[w].name+" g‘olib!";
 document.getElementById("ranking").textContent=
 players.map((p,i)=>(i+1)+"-o‘rin: "+p.name).join(" • ");
}
function lobby(){
 document.getElementById("game").classList.add("hidden");
 document.getElementById("result").classList.add("hidden");
 document.getElementById("lobby").classList.remove("hidden");
}
function invite(){
 let url="https://t.me/UNOCardAppBot";
 if(tg?.openTelegramLink){
  tg.openTelegramLink("https://t.me/share/url?url="+encodeURIComponent(url)+"&text="+encodeURIComponent("UNO o‘yiniga qo‘shil!"));
 }else{
  window.open("https://t.me/share/url?url="+encodeURIComponent(url));
 }
}
start(2);
</script>
</body>
</html>
