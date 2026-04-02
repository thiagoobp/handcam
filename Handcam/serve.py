#!/usr/bin/env python3
from http.server import HTTPServer, SimpleHTTPRequestHandler
from urllib.parse import urlparse, parse_qs
import os

class CustomHTTPRequestHandler(SimpleHTTPRequestHandler):
    def do_GET(self):
        # Preserva a query string para treino.html
        parsed = urlparse(self.path)
        if parsed.path == '/treino.html':
            # Carrega o arquivo mas mantém query string no cliente
            self.path = '/treino.html'
        
        return super().do_GET()
    
    def end_headers(self):
        # Desabilita cache
        self.send_header('Cache-Control', 'no-cache, no-store, must-revalidate')
        self.send_header('Pragma', 'no-cache')
        self.send_header('Expires', '0')
        super().end_headers()

os.chdir(os.path.dirname(os.path.abspath(__file__)))
httpd = HTTPServer(('0.0.0.0', 5000), CustomHTTPRequestHandler)
print("Serving on http://0.0.0.0:5000")
httpd.serve_forever()
