
const express = require("express");
const http = require("http");
const { Server } = require("socket.io");
const crypto = require("crypto");
const path = require("path");

const app = express();
const server = http.createServer(app);
const io = new Server(server);

app.use(express.static(path.join(__dirname, "public")));

const rooms = new Map();
const colors = ["red", "blue", "green", "yellow"];

function makeDeck() {
  const deck = [];
  for (const c of colors) {
    for (let n = 0; n <= 9; n++) {
      deck.push({ c, s: String(n) });
    }
    for (const s of ["+2", "skip", "reverse"]) {
      deck.push({ c, s });
      deck.push({ c, s });
    }
  }
  for (let i = 0; i < 4; i++) {
    deck.push({ c: "black", s: "wild" });
    deck.push({ c: "black", s: "+4" });
  }
  return deck.sort(() => Math.random() - 0.5);
}

function publicRoom(room) {
  return {
    id: room.id,
    started: room.started,
    players: room.players.map((p, i) => ({
      id: p.id,
      name: p.name,
      photo: p.photo,
      count: p.hand.length,
      host: i === 0
    })),
    top: room.top,
    turn: room.turn,
    direction: room.direction,
    winner: room.winner
  };
}

function sendRoom(room) {
  io.to(room.id).emit("state", publicRoom(room));
  room.players.forEach(p => {
    io.to(p.id).emit("hand", p.hand);
  });
}

function removePlayer(socket) {
  for (const room of rooms.values()) {
    const index = room.players.findIndex(p => p.id === socket.id);
    if (index < 0) continue;

    room.players.splice(index, 1);

    if (room.players.length === 0) {
      rooms.delete(room.id);
      continue;
    }

    if (room.players.length < 2 && room.started) {
      room.started = false;
      room.winner = null;
    }

    sendRoom(room);
  }
}

function findRoom(socket) {
  return [...rooms.values()].find(
    r => r.players.some(p => p.id === socket.id)
  );
}

function advance(room, steps = 1) {
  room.turn = (room.turn + steps * room.direction + room.players.length * 2)
    % room.players.length;
}

function startGame(room) {
  if (room.players.length < 2 || room.players.length > 4) return false;

  const deck = makeDeck();
  room.started = true;
  room.winner = null;
  room.turn = 0;
  room.direction = 1;

  room.players.forEach(p => {
    p.hand = deck.splice(0, 7);
  });

  room.top = deck.pop();
  while (room.top.c === "black") {
    deck.push(room.top);
    room.top = deck.pop();
  }

  room.deck = deck;
  sendRoom(room);
  return true;
}

io.on("connection", socket => {
  socket.on("create", data => {
    const id = crypto.randomBytes(3).toString("hex").toUpperCase();

    const room = {
      id,
      players: [{
        id: socket.id,
        name: String(data.name || "O‘yinchi").slice(0, 24),
        photo: data.photo || "",
        hand: []
      }],
      started: false,
      deck: [],
      top: null,
      turn: 0,
      direction: 1,
      winner: null
    };

    rooms.set(id, room);
    socket.join(id);
    socket.emit("joined", id);
    sendRoom(room);
  });

  socket.on("join", data => {
    const room = rooms.get(String(data.room || "").toUpperCase());

    if (!room) return socket.emit("errorMsg", "Xona topilmadi!");
    if (room.started) return socket.emit("errorMsg", "O‘yin boshlangan!");
    if (room.players.length >= 4) return socket.emit("errorMsg", "Xona to‘la!");

    room.players.push({
      id: socket.id,
      name: String(data.name || "O‘yinchi").slice(0, 24),
      photo: data.photo || "",
      hand: []
    });

    socket.join(room.id);
    socket.emit("joined", room.id);
    sendRoom(room);
  });

  socket.on("startGame", () => {
    const room = findRoom(socket);
    if (!room) return;

    if (room.players[0].id !== socket.id)
      return socket.emit("errorMsg", "Faqat xona egasi boshlaydi!");

    if (room.players.length < 2)
      return socket.emit("errorMsg", "Kamida 2 kishi kerak!");

    startGame(room);
  });

  socket.on("play", data => {
    const room = findRoom(socket);
    if (!room || !room.started || room.winner) return;

    const player = room.players[room.turn];
    if (player.id !== socket.id)
      return socket.emit("errorMsg", "Sizning navbatingiz emas!");

    const card = player.hand[data.index];
    if (!card) return;

    const chosen = data.color;
    const matches =
      card.c === room.top.c ||
      card.s === room.top.s ||
      card.c === "black";

    if (!matches) return socket.emit("errorMsg", "Bu kartani tashlab bo‘lmaydi!");

    if (card.c === "black" && !colors.includes(chosen))
      return socket.emit("errorMsg", "Rangni tanlang!");

    if (card.s === "+4" && player.hand.some(
      c => c.c === room.top.c && c.c !== "black"
    )) {
      return socket.emit("errorMsg", "+4 kartani bu holatda tashlab bo‘lmaydi!");
    }

    player.hand.splice(data.index, 1);
    room.top = {
      c: card.c === "black" ? chosen : card.c,
      s: card.s
    };

    if (player.hand.length === 0) {
      room.winner = player.id;
      room.started = false;
      sendRoom(room);
      return;
    }

    const n = room.players.length;
    if (card.s === "reverse") {
      room.direction *= -1;
      if (n === 2) advance(room, 2);
      else advance(room);
    } else if (card.s === "skip") {
      advance(room, 2);
    } else if (card.s === "+2") {
      advance(room);
      const next = room.players[room.turn];
      for (let i = 0; i < 2; i++) {
        if (!room.deck.length) room.deck = makeDeck();
        next.hand.push(room.deck.pop());
      }
      advance(room);
    } else if (card.s === "+4") {
      advance(room);
      const next = room.players[room.turn];
      for (let i = 0; i < 4; i++) {
        if (!room.deck.length) room.deck = makeDeck();
        next.hand.push(room.deck.pop());
      }
      advance(room);
    } else {
      advance(room);
    }

    sendRoom(room);
  });

  socket.on("draw", () => {
    const room = findRoom(socket);
    if (!room || !room.started || room.winner) return;

    const player = room.players[room.turn];
    if (player.id !== socket.id)
      return socket.emit("errorMsg", "Sizning navbatingiz emas!");

    if (!room.deck.length) room.deck = makeDeck();
    player.hand.push(room.deck.pop());
    advance(room);
    sendRoom(room);
  });

  socket.on("restart", () => {
    const room = findRoom(socket);
    if (!room) return;

    if (room.players[0].id !== socket.id)
      return socket.emit("errorMsg", "Faqat xona egasi boshlaydi!");

    if (room.players.length >= 2) startGame(room);
  });

  socket.on("disconnect", () => removePlayer(socket));
});

app.get("/health", (req, res) => {
  res.json({ status: "ok" });
});

app.get("/", (req, res) => {
  res.sendFile(path.join(__dirname, "public", "index.html"));
});

const PORT = process.env.PORT || 10000;
server.listen(PORT, "0.0.0.0", () => {
  console.log("UNO server running on port " + PORT);
});
