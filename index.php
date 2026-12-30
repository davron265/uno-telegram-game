
<?php
?>
<!DOCTYPE html>
<html lang="uz">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1">
<title>UNO Game</title>
<style>
*{box-sizing:border-box}
body{margin:0;background:#151525;color:white;font-family:Arial;text-align:center}
h1{color:#ffcc35;font-size:45px;margin:15px}
button{border:0;border-radius:10px;padding:12px;margin:5px;font-weight:bold;cursor:pointer}
#start{background:#e83d45;color:white;font-size:20px}
#draw{background:#2878dc;color:white}
#status{font-size:18px;margin:15px}
#hand{display:flex;flex-wrap:wrap;justify-content:center;gap:7px;padding:12px}
.card{width:62px;height:92px;border:3px solid white;border-radius:9px;color:white;font-size:19px;font-weight:bold}
.red{background:#e52b36}
.blue{background:#2474db}
.green{background:#199b55}
.yellow{background:#e5b51c;color:#222}
.black{background:#222}
</style>
</head>
<body>
<h1>UNO</h1>
<p>Kompyuterga qarshi o‘yin</p>
<button id="start" onclick="startGame()">🎮 O‘yinni boshlash</button>
<div id="status">Boshlash tugmasini bosing</div>
<h2>Kompyuter</h2>
<div id="computer">🂠 🂠 🂠 🂠 🂠</div>
<h2>Stol</h2>
<div id="table">🃏</div>
<h2>Sening kartalaring</h2>
<div id="hand"></div>
<button id="draw" onclick="drawCard()">+ Karta olish</button>
<script>
const colors=["red","blue","green","yellow"];
let deck=[],hand=[],computer=[],top=null,turn="you",active=false;

function makeDeck(){
 let d=[];
 for(let c of colors){
  d.push({c,n:"0"});
  for(let n=1;n<=9;n++){
   d.push({c,n:String(n)},{c,n:String(n)});
  }
 }
 for(let i=0;i<4;i++) d.push({c:"black",n:"W"});
 return d.sort(()=>Math.random()-0.5);
}
function take(){
 if(!deck.length) deck=makeDeck();
 return deck.pop();
}
function startGame(){
 deck=makeDeck();
 hand=Array.from({length:7},take);
 computer=Array.from({length:7},take);
 top=take();turn="you";active=true;
 render();
}
function render(){
 document.getElementById("table").innerHTML=
 `<span class="card ${top.c}">${top.n}</span>`;
 document.getElementById("computer").textContent=
 "🂠 ".repeat(computer.length);
 document.getElementById("hand").innerHTML="";
 hand.forEach((card,i)=>{
  let b=document.createElement("button");
  b.className="card "+card.c;
  b.textContent=card.n;
  b.onclick=()=>play(i);
  document.getElementById("hand").appendChild(b);
 });
 document.getElementById("status").textContent=
 turn==="you"?"Sening navbating":"Kompyuter o‘ylayapti...";
}
function play(i){
 if(!active||turn!=="you")return;
 let c=hand[i];
 if(c.c!=="black"&&c.c!==top.c&&c.n!==top.n)return;
 hand.splice(i,1);top=c;
 if(hand.length===0){end("Sen yutding! 🎉");return;}
 turn="computer";render();
 setTimeout(computerTurn,800);
}
function drawCard(){
 if(!active||turn!=="you")return;
 hand.push(take());turn="computer";render();
 setTimeout(computerTurn,800);
}
function computerTurn(){
 if(!active)return;
 let i=computer.findIndex(c=>c.c===top.c||c.n===top.n||c.c==="black");
 if(i>=0)top=computer.splice(i,1)[0];
 else computer.push(take());
 if(computer.length===0){end("Kompyuter yutdi!");return;}
 turn="you";render();
}
function end(message){
 active=false;
 document.getElementById("status").textContent=message;
 document.getElementById("computer").textContent="O‘yin tugadi";
}
</script>
</body>
</html>
