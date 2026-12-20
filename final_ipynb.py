import os, json

BASE = r"C:\Users\ADMIN\facial\facial"
OUTPUT = r"C:\Users\ADMIN\facial\facial\ParthibGhosh_SOB_ASBE_AGER_CODE_THIKE_FINAL.ipynb"

# Ager ipynb ta khujbo - ota thakbe
OLD_IPYNB = r"C:\Users\ADMIN\facial\facial\ParthibGhosh_FINAL.ipynb"

BAD_FOLDERS = {'.git', 'node_modules', 'vendor', '.venv', 'venv', '__pycache__'}

cells = []

# 1. Ager code thakbe - jodi ager ipynb thake to ota age dhukbe
if os.path.exists(OLD_IPYNB):
    try:
        with open(OLD_IPYNB, 'r', encoding='utf-8') as f:
            old = json.load(f)
            cells.extend(old.get('cells', []))
        print(f"Ager code thakbe: {OLD_IPYNB} theke {len(cells)} cell load holo")
    except:
        cells = []
else:
    cells = [{
     "cell_type": "markdown", "metadata": {},
     "source": ["# Parthib Ghosh - Ager Code + Sob Notun Folder\nAger code thakbe + app, bootstrap, config, database, public, resources, routes, storage, tests, facial.sql sob asbe"]
    }]

print("Ager code thaklo, ebar notun sob folder add hocche...")

count = 0
for root, dirs, files in os.walk(BASE):
    if any(b in root for b in BAD_FOLDERS):
        if 'node_modules' in root or 'vendor' in root or '.git' in root:
            continue
    dirs[:] = [d for d in dirs if d not in BAD_FOLDERS]
    
    for file in files:
        if file.endswith('.ipynb'): continue
        if file.startswith('KEEP_OLD'): continue
        if file.startswith('MAKE_SOB'): continue
        
        path = os.path.join(root, file)
        rel = os.path.relpath(path, BASE)
        
        # Ager code duplicate na hoy tar jonno check - same file name already ache kina skip logic bad dilam, sob add korbo
        try:
            with open(path, 'r', encoding='utf-8', errors='ignore') as f:
                code = f.read()
            if not code.strip(): continue
            if len(code) > 8000: code = code[:8000] + "\n# ... truncated"
            
            cells.append({"cell_type": "markdown", "metadata": {}, "source": [f"### File: {rel} (NEW ADDED)"]})
            cells.append({"cell_type": "code", "execution_count": None, "metadata": {}, "outputs": [], "source": [code]})
            count += 1
            print(f"Added NEW: {rel}")
        except:
            pass

# D drive er test1.py o thakbe
d_file = r"D:\facial\test1.py"
if os.path.exists(d_file):
    try:
        with open(d_file,'r',encoding='utf-8',errors='ignore') as f:
            code = f.read()
        cells.append({"cell_type": "markdown", "metadata": {}, "source": ["### File: D:/facial/test1.py (D drive)"]})
        cells.append({"cell_type": "code", "execution_count": None, "metadata": {}, "outputs": [], "source": [code[:8000]]})
        count+=1
        print("Added: D:/facial/test1.py")
    except:
        pass

with open(OUTPUT, 'w', encoding='utf-8') as f:
    json.dump({"cells": cells, "metadata": {"kernelspec": {"display_name": "Python 3", "language": "python", "name": "python3"}}, "nbformat": 4, "nbformat_minor": 5}, f, indent=2)

print(f"\nDONE! Ager code thaklo + {count} ta notun file add holo")
print(f"Final file: {OUTPUT}")