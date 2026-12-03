'use strict';

const http = require('http');

const PORT = Number(process.env.PORT || 3100);
const entries = [];
const MAX = 500;

function json(res, status, body) {
  const payload = JSON.stringify(body);
  res.writeHead(status, {
    'Content-Type': 'application/json',
    'Content-Length': Buffer.byteLength(payload),
  });
  res.end(payload);
}

const server = http.createServer(async (req, res) => {
  if (req.method === 'GET' && req.url === '/health') {
    return json(res, 200, { status: 'ok', service: 'logging' });
  }

  if (req.method === 'GET' && req.url === '/logs') {
    return json(res, 200, { count: entries.length, items: entries.slice(-100) });
  }

  if (req.method === 'POST' && req.url === '/logs') {
    let raw = '';
    for await (const chunk of req) {
      raw += chunk;
      if (raw.length > 1_000_000) break;
    }
    let body = {};
    try {
      body = raw ? JSON.parse(raw) : {};
    } catch {
      return json(res, 400, { success: false, message: 'JSON inválido' });
    }
    const entry = {
      ts: new Date().toISOString(),
      level: body.level || 'info',
      source: body.source || 'unknown',
      message: body.message || '',
      meta: body.meta || null,
    };
    entries.push(entry);
    if (entries.length > MAX) entries.shift();
    // eslint-disable-next-line no-console
    console.log(`[${entry.level}] ${entry.source}: ${entry.message}`);
    return json(res, 201, { success: true, entry });
  }

  return json(res, 404, { success: false, message: 'Not found' });
});

server.listen(PORT, '0.0.0.0', () => {
  // eslint-disable-next-line no-console
  console.log(`logging mock listening on ${PORT}`);
});
