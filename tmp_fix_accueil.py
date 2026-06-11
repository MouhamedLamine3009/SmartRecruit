from pathlib import Path
p = Path(r'c:\xampp\htdocs\SmartRecruit\resources\views\accueil.blade.php')
text = p.read_text(encoding='utf-8')
idx = text.find('</x-app-layout>')
if idx == -1:
    raise SystemExit('ERR: closing </x-app-layout> not found')
new_text = text[: idx + len('</x-app-layout>')]
p.write_text(new_text, encoding='utf-8')
print('Truncated accueil.blade.php after first </x-app-layout>')
