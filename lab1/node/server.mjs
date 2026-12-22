import { readFileSync } from 'node:fs';
import { createServer } from 'node:http';

const port = 3101;
const html = 'text/html; charset=utf-8';
const css = 'text/css; charset=utf-8';

function page(file, type, status = 200) {
  const body = readFileSync(new URL('./public/' + file, import.meta.url));
  return { status, type, body };
}

const routes = new Map([
  ['/', page('index.html', html)],
  ['/about', page('about.html', html)],
  ['/styles.css', page('styles.css', css)],
]);
const missing = page('404.html', html, 404);

createServer((request, response) => {
  if (request.method !== 'GET') {
    response.writeHead(405, { Allow: 'GET' }).end();
    return;
  }

  const path = request.url.split('?')[0];
  const { status, type, body } = routes.get(path) ?? missing;
  response.writeHead(status, {
    'Content-Type': type,
    'Content-Length': body.length,
  }).end(body);
}).listen(port, '127.0.0.1', () => {
  console.log('http://localhost:' + port);
});
