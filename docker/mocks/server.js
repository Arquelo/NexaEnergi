'use strict';

const http = require('http');
const { URL } = require('url');

const PORT = Number(process.env.PORT || 3200);

const clients = [
  { id: 1, nombre: 'Cliente Demo Solar', email: 'demo@nexaenergi.local', telefono: '555-0100' },
  { id: 2, nombre: 'Residencial Norte', email: 'norte@nexaenergi.local', telefono: '555-0200' },
];

const products = [
  { id: 1, tipo: 'panel', nombre: 'Panel 550W', potencia_w: 550 },
  { id: 2, tipo: 'inversor', nombre: 'Inversor 5kW', potencia_w: 5000 },
];

function json(res, status, body) {
  const payload = JSON.stringify(body);
  res.writeHead(status, {
    'Content-Type': 'application/json',
    'Content-Length': Buffer.byteLength(payload),
  });
  res.end(payload);
}

function ok(data, message = 'OK') {
  return { success: true, message, data };
}

const server = http.createServer((req, res) => {
  const url = new URL(req.url, `http://${req.headers.host}`);
  const path = url.pathname;

  if (req.method === 'GET' && path === '/health') {
    return json(res, 200, { status: 'ok', service: 'api-mocks' });
  }

  if (req.method === 'GET' && path === '/api/v1/agent/clientes') {
    return json(res, 200, ok(clients, 'Clientes simulados'));
  }

  if (req.method === 'GET' && path === '/api/v1/agent/productos') {
    return json(res, 200, ok(products, 'Productos simulados'));
  }

  if (req.method === 'GET' && path.startsWith('/api/v1/agent/clientes/')) {
    const id = Number(path.split('/').pop());
    const item = clients.find((c) => c.id === id);
    if (!item) return json(res, 404, { success: false, message: 'No encontrado', errors: [] });
    return json(res, 200, ok(item));
  }

  if (req.method === 'POST' && path === '/api/v1/agent/cotizaciones') {
    return json(
      res,
      201,
      ok(
        {
          id: 999,
          estado: 'borrador',
          total: 0,
          nota: 'Cotización simulada (mock)',
        },
        'Cotización mock creada'
      )
    );
  }

  return json(res, 404, { success: false, message: `Mock no implementado: ${req.method} ${path}` });
});

server.listen(PORT, '0.0.0.0', () => {
  // eslint-disable-next-line no-console
  console.log(`api-mocks listening on ${PORT}`);
});
