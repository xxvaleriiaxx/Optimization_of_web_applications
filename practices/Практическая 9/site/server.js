const { WebSocketServer, WebSocket } = require('ws');

const PORT = 8080;
const wss = new WebSocketServer({ port: PORT });

function broadcast(data) {
  const text = JSON.stringify(data);
  for (const client of wss.clients) {
    if (client.readyState === WebSocket.OPEN) {
      client.send(text);
    }
  }
}

function log(entry) {
  console.log(new Date().toISOString().slice(11, 19) + ' ' + entry);
}

wss.on('connection', (socket) => {
  const online = wss.clients.size;
  log('connection opened, clients=' + online);
  broadcast({ type: 'system', text: 'Пользователь подключился', online: online });
  socket.send(JSON.stringify({ type: 'welcome', text: 'Соединение установлено', online: online }));

  socket.on('message', (raw) => {
    let incoming;
    try {
      incoming = JSON.parse(raw.toString());
    } catch (e) {
      incoming = { type: 'message', user: 'Гость', text: raw.toString() };
    }
    if (incoming.type === 'message' && String(incoming.text || '').trim() !== '') {
      const payload = {
        type: 'message',
        user: String(incoming.user || 'Гость').slice(0, 30),
        text: String(incoming.text).slice(0, 500),
        time: new Date().toISOString().slice(11, 19),
        online: wss.clients.size
      };
      log('message from ' + payload.user + ': ' + payload.text);
      broadcast(payload);
    }
  });

  socket.on('close', () => {
    const left = wss.clients.size;
    log('connection closed, clients=' + left);
    broadcast({ type: 'system', text: 'Пользователь отключился', online: left });
  });
});

console.log('ws://127.0.0.1:' + PORT);
