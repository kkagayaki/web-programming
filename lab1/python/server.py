from http.server import BaseHTTPRequestHandler, ThreadingHTTPServer
from pathlib import Path

PORT = 3102
PUBLIC = Path(__file__).resolve().parent / "public"
HTML = "text/html; charset=utf-8"
CSS = "text/css; charset=utf-8"


def page(file, content_type, status=200):
    return status, content_type, (PUBLIC / file).read_bytes()


ROUTES = {
    "/": page("index.html", HTML),
    "/about": page("about.html", HTML),
    "/styles.css": page("styles.css", CSS),
}
MISSING = page("404.html", HTML, 404)


class Handler(BaseHTTPRequestHandler):
    def do_GET(self):
        path = self.path.partition("?")[0]
        status, content_type, body = ROUTES.get(path, MISSING)
        self.send_response(status)
        self.send_header("Content-Type", content_type)
        self.send_header("Content-Length", str(len(body)))
        self.end_headers()
        self.wfile.write(body)


if __name__ == "__main__":
    with ThreadingHTTPServer(("127.0.0.1", PORT), Handler) as server:
        print(f"http://localhost:{PORT}", flush=True)
        try:
            server.serve_forever()
        except KeyboardInterrupt:
            pass
