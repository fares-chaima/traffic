import os
import time
import json
import requests
from selenium import webdriver
from selenium.webdriver.common.by import By
from selenium.webdriver.common.keys import Keys
from selenium.webdriver.support.ui import WebDriverWait
from selenium.webdriver.support import expected_conditions as EC

from selenium.webdriver.chrome.service import Service
# Try to use webdriver-manager if available
try:
    from webdriver_manager.chrome import ChromeDriverManager
    HAS_WEBDRIVER_MANAGER = True
except ImportError:
    HAS_WEBDRIVER_MANAGER = False

# ================= CONFIG =================
API_URL = "http://traffic.test/api/v1/report"
OPENROUTER_API_KEY = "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"
OPENROUTER_URL = "https://openrouter.ai/api/v1/chat/completions"
WILAYAS = ["Alger", "Oran", "Sidi Bel Abbes", "Saida", "Tlemcen", "Blida", "Setif", "Constantine"]
INTERVAL = 120

# ================= DRIVER =================
# Fix "cannot create temp dir" by forcing local temp dirs for Selenium/Chrome
base_dir = os.path.dirname(os.path.abspath(__file__))
local_temp = os.path.join(base_dir, "storage", "temp")
if not os.path.exists(local_temp):
    os.makedirs(local_temp, exist_ok=True)

os.environ['TEMP'] = local_temp
os.environ['TMP'] = local_temp

options = webdriver.ChromeOptions()
# Check for common Chrome locations on Windows
chrome_paths = [
    r"C:\Program Files\Google\Chrome\Application\chrome.exe",
    r"C:\Program Files (x86)\Google\Chrome\Application\chrome.exe",
    os.path.expandvars(r"%LOCALAPPDATA%\Google\Chrome\Application\chrome.exe")
]
for path in chrome_paths:
    if os.path.exists(path):
        options.binary_location = path
        break

# Stability options
options.add_argument("--no-sandbox")
options.add_argument("--disable-dev-shm-usage")
options.add_argument("--disable-gpu")
options.add_argument("--disable-extensions")
options.add_argument("--disable-infobars")
options.add_argument("--remote-allow-origins=*")
options.add_argument("--remote-debugging-port=9222")

# Fix "cannot create temp dir" by using a local profile folder
profile_path = os.path.join(base_dir, "storage", "chrome_profile")
if not os.path.exists(profile_path):
    os.makedirs(profile_path, exist_ok=True)
options.add_argument(f"--user-data-dir={profile_path}")

# Log file for chromedriver
log_path = os.path.join(base_dir, "storage", "chromedriver.log")

try:
    if HAS_WEBDRIVER_MANAGER:
        service = Service(ChromeDriverManager().install(), log_path=log_path)
        driver = webdriver.Chrome(service=service, options=options)
    else:
        service = Service(log_path=log_path)
        driver = webdriver.Chrome(service=service, options=options)
except Exception as e:
    print(f"[ERROR] starting Chrome: {e}")
    print("HELP: Try installing webdriver-manager: pip install webdriver-manager")
    exit(1)

driver.get("https://gemini.google.com/")
print("[INFO] Selenium started.")
time.sleep(5)

# ================= FIND INPUT =================
def find_input():
    try:
        return driver.find_element(By.TAG_NAME, "textarea")
    except:
        return driver.find_element(By.XPATH, "//div[@contenteditable='true']")

# ================= ASK GEMINI =================
def ask_gemini(wilaya):
    try:
        box = find_input()

        prompt = f"""Donne moi les incidents de circulation dans {wilaya} Algerie dans les dernières 24h:
- accidents
- embouteillages
- routes bloquées
- travaux

Répond uniquement en texte simple, sans fioritures."""

        box.clear()
        box.send_keys(prompt)
        time.sleep(1)
        box.send_keys(Keys.ENTER)

        print(f"[SEARCH] {wilaya} (waiting Gemini response)...")

        WebDriverWait(driver, 25).until(
            EC.presence_of_element_located((By.CSS_SELECTOR, "div.markdown"))
        )

        # Wait until response stable
        last_len = 0
        for _ in range(15):
            responses = driver.find_elements(By.CSS_SELECTOR, "div.markdown")
            text = responses[-1].text if responses else ""
            if len(text) > 50 and len(text) == last_len:
                break
            last_len = len(text)
            time.sleep(3)

        responses = driver.find_elements(By.CSS_SELECTOR, "div.markdown")
        text = responses[-1].text if responses else ""
        
        # Capture if Gemini splits response
        if len(responses) > 1 and len(text) < 150:
            text = responses[-2].text + "\n" + text

        print(f"[RAW] {len(text)} chars received")
        return text

    except Exception as e:
        print("[ERROR] Gemini:", e)
        return ""

# ================= ASK OPENROUTER =================
def ask_openrouter(text, wilaya):
    if not text or len(text.strip()) < 50:
        return []
        
    try:
        print(f"[AI] Filtering for {wilaya} via OpenRouter...")
        
        prompt = f"""
EXTRACTION DE DONNÉES DE TRAFIC - {wilaya}, ALGÉRIE
Analyse le texte ci-dessous et extrais chaque incident de circulation (Accident, Travaux, Route bloquée, Embouteillage).
Pour chaque incident, crée un objet JSON avec EXACTEMENT ces champs :
- "street": le lieu précis ou la rue.
- "type": une des 4 valeurs : "Accident", "Roadwork", "Blocked", "Traffic".
- "city": "{wilaya}".

TEXTE :
---
{text}
---

Répond UNIQUEMENT avec le JSON (une liste d'objets).
Exemple : [{{"street": "Rond-point El Bahia", "type": "Traffic", "city": "{wilaya}"}}]
Si rien n'est trouvé, répond : []
"""

        headers = {
            "Authorization": f"Bearer {OPENROUTER_API_KEY}",
            "Content-Type": "application/json",
            "HTTP-Referer": "http://traffic.test",
            "X-Title": "Traffic AI Agent"
        }

        data = {
            "model": "google/gemini-2.0-flash-001",
            "messages": [{"role": "user", "content": prompt}],
            "temperature": 0.1
        }

        response = requests.post(OPENROUTER_URL, headers=headers, json=data)
        result = response.json()

        if "choices" in result:
            content = result["choices"][0]["message"]["content"].strip()
            
            # Clean JSON if AI adds ```json ... ```
            import re
            match = re.search(r'\[.*\]', content, re.DOTALL)
            if match:
                content = match.group(0)
            
            # Remove trailing commas
            content = re.sub(r',\s*\]', ']', content)
            
            events = json.loads(content)
            print(f"[OK] Extracted {len(events)} events")
            return events
        
        print(f"[WARNING] OpenRouter Error: {result.get('error', 'Unknown Error')}")
        if "error" in result:
            print(f"   Message: {result['error'].get('message')}")
        return []

    except Exception as e:
        print(f"[ERROR] OpenRouter: {e}")
        return []

# ================= GEO =================
def get_coordinates(street, wilaya):
    """Get coordinates for a street in a specific wilaya with multiple fallbacks"""
    try:
        # 1. Try Street + Wilaya + Algeria (Most precise)
        query = f"{street}, {wilaya}, Algeria"
        url = f"https://nominatim.openstreetmap.org/search?q={requests.utils.quote(query)}&format=json&limit=1"
        res = requests.get(url, headers={"User-Agent": "TrafficAgent/1.1"}, timeout=10).json()

        if res and len(res) > 0:
            return float(res[0]["lat"]), float(res[0]["lon"])

        # 2. Try just Street + Algeria (If wilaya name is confusing for OSM)
        query = f"{street}, Algeria"
        url = f"https://nominatim.openstreetmap.org/search?q={requests.utils.quote(query)}&format=json&limit=1"
        res = requests.get(url, headers={"User-Agent": "TrafficAgent/1.1"}, timeout=10).json()

        if res and len(res) > 0:
            return float(res[0]["lat"]), float(res[0]["lon"])

        # 3. Fallback to Wilaya Center + Small Random Offset (Avoid overlapping on the map)
        query = f"{wilaya}, Algeria"
        url = f"https://nominatim.openstreetmap.org/search?q={requests.utils.quote(query)}&format=json&limit=1"
        res = requests.get(url, headers={"User-Agent": "TrafficAgent/1.1"}, timeout=10).json()

        if res and len(res) > 0:
            lat = float(res[0]["lat"])
            lon = float(res[0]["lon"])
            import random
            # Add a small random offset (approx 1-2km) so markers don't overlap
            lat += random.uniform(-0.015, 0.015)
            lon += random.uniform(-0.015, 0.015)
            return lat, lon

    except Exception as e:
        print(f"[ERROR] Geocoding: {e}")

    # 4. Absolute fallback (Algiers center) with random offset
    import random
    return 36.75 + random.uniform(-0.05, 0.05), 3.05 + random.uniform(-0.05, 0.05)

# ================= SEND =================
def send(data):
    try:
        requests.post(API_URL, json=data)
        print("[SEND] Sent:", data)
    except:
        print("[ERROR] API error")

# ================= MAIN =================
while True:
    print("\n[START] AI AGENT STARTED\n")

    all_events = []

    for wilaya in WILAYAS:
        text = ask_gemini(wilaya)
        events = ask_openrouter(text, wilaya)
        all_events.extend(events)
        time.sleep(5)

    # remove duplicates
    seen = set()
    unique = []

    for e in all_events:
        key = f"{e.get('street')}-{e.get('city')}"
        if key not in seen:
            seen.add(key)
            unique.append(e)

    print(f"\n[STATS] Total unique events: {len(unique)}\n")

    for e in unique:
        lat, lon = get_coordinates(e["street"], e["city"])

        send({
            "street": e["street"],
            "type": e["type"],
            "city": e["city"],
            "latitude": lat,
            "longitude": lon
        })

        time.sleep(1)

    print(f"\n[WAIT] Waiting {INTERVAL}s...\n")
    time.sleep(INTERVAL)