IPS_proxey.py                      import re
import requests
import logging
from flask import Flask, request, Response, render_template_string

app = Flask(__name__)

# --- CONFIGURATION ---
REAL_WEBSITE_URL = "http://localhost:8080" 

# --- XEON CYBER UI ---
BLOCK_PAGE_HTML = """
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>⚠️ SECURITY ALERT</title>
    <style>
        /* --- BACKGROUND ANIMATION (Cyber Grid) --- */
        body {
            background-color: #030305;
            font-family: 'Courier New', monospace;
            margin: 0;
            height: 100vh;
            display: flex;
            align-items: center;
            justify-content: center;
            overflow: hidden;
            perspective: 1000px;
        }
        
        /* Moving Grid Background */
        .bg-grid {
            position: absolute;
            top: 0; left: 0; width: 200%; height: 200%;
            background-image: 
                linear-gradient(rgba(0, 255, 230, 0.05) 1px, transparent 1px),
                linear-gradient(90deg, rgba(0, 255, 230, 0.05) 1px, transparent 1px);
            background-size: 50px 50px;
            transform: perspective(500px) rotateX(60deg) translateY(-100px) translateZ(-200px);
            animation: moveGrid 4s linear infinite;
            z-index: -1;
        }

        @keyframes moveGrid {
            0% { transform: perspective(500px) rotateX(60deg) translateY(0) translateZ(-200px); }
            100% { transform: perspective(500px) rotateX(60deg) translateY(50px) translateZ(-200px); }
        }

        /* --- MAIN CARD --- */
        .card {
            background: rgba(10, 15, 25, 0.9);
            border: 1px solid #00fff2;
            width: 520px;
            padding: 45px;
            border-radius: 12px;
            box-shadow: 0 0 40px rgba(0, 255, 242, 0.15), inset 0 0 20px rgba(0, 255, 242, 0.05);
            text-align: center;
            position: relative;
            backdrop-filter: blur(8px);
            animation: cardEntrance 0.8s ease-out forwards, borderPulse 3s infinite;
        }

        @keyframes cardEntrance {
            0% { opacity: 0; transform: scale(0.9) translateY(60px); }
            100% { opacity: 1; transform: scale(1) translateY(0); }
        }
        
        @keyframes borderPulse {
            0% { border-color: #00fff2; box-shadow: 0 0 30px rgba(0, 255, 242, 0.2); }
            50% { border-color: #ff00ff; box-shadow: 0 0 40px rgba(255, 0, 255, 0.3); }
            100% { border-color: #00fff2; box-shadow: 0 0 30px rgba(0, 255, 242, 0.2); }
        }

        /* --- 3D ROTATING SHIELD --- */
        .icon-container {
            margin-bottom: 25px;
            perspective: 800px;
        }
        .shield {
            font-size: 85px;
            display: inline-block;
            animation: spinShield 5s infinite linear;
            filter: drop-shadow(0 0 15px rgba(0, 255, 242, 0.8));
        }
        @keyframes spinShield {
            0% { transform: rotateY(0deg); }
            100% { transform: rotateY(360deg); }
        }

        /* --- LOGO STYLING --- */
        .neon-logo {
            font-size: 70px; /* Slightly larger for impact */
            font-weight: 900;
            letter-spacing: -2px; /* Tighter spacing for modern look */
            margin-bottom: 10px;
            line-height: 1;
        }

        /* The "X" Styling - Red/Pink */
        .letter-x {
            color: #ff0055;
            text-shadow: 0 0 10px #ff0055, 0 0 20px #ff0055, 0 0 40px #ff0055;
        }

        /* The "eon" Styling - Cyan/White */
        .letter-rest {
            color: #fff;
            text-shadow: 0 0 10px #00fff2, 0 0 20px #00fff2;
        }

        .subtitle {
            color: #ff00ff; /* Neon Pink */
            font-size: 14px;
            margin-bottom: 35px;
            text-transform: uppercase;
            letter-spacing: 3px;
            text-shadow: 0 0 8px rgba(255, 0, 255, 0.6);
        }

        /* --- TERMINAL TYPING BOX --- */
        .terminal {
            background: rgba(0, 0, 0, 0.6);
            border-left: 3px solid #00fff2;
            padding: 15px;
            text-align: left;
            font-family: 'Consolas', monospace;
            font-size: 14px;
            color: #00fff2;
            margin: 20px 0;
            box-shadow: inset 0 0 15px rgba(0,0,0,0.8);
        }
        .blink { animation: blinker 0.8s linear infinite; }
        @keyframes blinker { 50% { opacity: 0; } }

        /* --- SIGNATURE --- */
        .signature {
            margin-top: 35px;
            padding-top: 20px;
            border-top: 1px solid rgba(255,255,255,0.1);
            color: #ffffff; 
            font-weight: 600;
            font-size: 15px;
            line-height: 1.6;
            opacity: 0.9;
        }
        .highlight-gold { color: #ffd700; text-shadow: 0 0 10px rgba(255, 215, 0, 0.5); }
    </style>
</head>
<body>
    <div class="bg-grid"></div>

    <div class="card">
        <div class="icon-container">
            <div class="shield">🛡️</div>
        </div>
        
        <div class="neon-logo">
            <span class="letter-x">X</span><span class="letter-rest">eon</span>
        </div>
        
        <div class="subtitle">Advanced Perimeter Defense</div>

        <div class="terminal">
            <span style="color: #ff00ff;">[!] INTRUSION DETECTED</span><br>
            > Threat Type: <span style="color: #fff">{{ reason }}</span><br>
            > Hostile IP: <span style="color: #fff">{{ ip }}</span><br>
            > Status: <span style="color: #ffd700">NEUTRALIZED</span><span class="blink">_</span>
        </div>

        <div class="signature">
            Blocked by <span class="highlight-gold">Dr. Nada Sherif</span> & <span class="highlight-gold">Salma Yasser's</span> students<br>
            cause they are the best.
        </div>
    </div>
</body>
</html>
"""

# Blocklist & Signatures
BANNED_IPS = set()
SIGNATURES = {
    'SQL_INJECTION': [r"(?i)union\s+select", r"(?i)drop\s+table", r"(?i)--", r"(?i)select\s+\*"],
    'XSS': [r"(?i)<script>", r"(?i)javascript:", r"(?i)onerror=", r"(?i)alert\("],
    'PATH_TRAVERSAL': [r"\.\./", r"(?i)/etc/passwd", r"(?i)c:\\windows"]
}

# --- LOGGING SETUP ---
logging.basicConfig(
    filename='ips_events.log', 
    level=logging.WARNING, 
    format='%(asctime)s - BLOCKED - %(clientip)s - %(payload)s'
)

def check_safety(payload, ip):
    payload_str = str(payload)
    for attack_type, patterns in SIGNATURES.items():
        for pattern in patterns:
            if re.search(pattern, payload_str):
                return False, attack_type
    return True, None

@app.before_request
def gatekeeper():
    client_ip = request.remote_addr
    
    # 1. Check if IP is already banned
    if client_ip in BANNED_IPS:
        return render_template_string(BLOCK_PAGE_HTML, reason="PERMANENT BAN", ip=client_ip), 403

    # 2. Gather data to inspect
    check_list = []
    if request.args: check_list.extend(request.args.values())
    if request.form: check_list.extend(request.form.values())
    if request.is_json and request.json: check_list.extend(request.json.values())

    # 3. Inspect against signatures
    for item in check_list:
        is_safe, attack_type = check_safety(item, client_ip)
        if not is_safe:
            logging.warning('Attack', extra={'clientip': client_ip, 'payload': item})
            BANNED_IPS.add(client_ip)
            return render_template_string(BLOCK_PAGE_HTML, reason=attack_type, ip=client_ip), 403

# This captures ALL traffic to the site
@app.route('/', defaults={'path': ''}, methods=['GET', 'POST', 'PUT', 'DELETE'])
@app.route('/<path:path>', methods=['GET', 'POST', 'PUT', 'DELETE'])
def proxy(path):
    target_url = f"{REAL_WEBSITE_URL}/{path}"

    try:
        resp = requests.request(
            method=request.method,
            url=target_url,
            headers={key: value for (key, value) in request.headers if key != 'Host'},
            data=request.get_data(),
            cookies=request.cookies,
            params=request.args,
            allow_redirects=False
        )

        excluded_headers = ['content-encoding', 'content-length', 'transfer-encoding', 'connection']
        headers = [(name, value) for (name, value) in resp.raw.headers.items()
                   if name.lower() not in excluded_headers]

        return Response(resp.content, resp.status_code, headers)

    except requests.exceptions.ConnectionError:
        return "Error: Could not connect to the backend website. Ensure Apache is running on port 8080.", 502

if __name__ == '__main__':
    # Run on Port 80 (Standard Web Port)
    app.run(host='0.0.0.0', port=80)