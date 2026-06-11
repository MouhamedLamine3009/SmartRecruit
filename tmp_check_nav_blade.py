from pathlib import Path
text = Path('resources/views/navigation-menu.blade.php').read_text(encoding='utf-8')
tokens = ['@if','@endif','@guest','@endguest','@auth','@endauth','@else','@elseif','@foreach','@endforeach','@isset','@endisset','@empty','@endempty','@switch','@endswitch']
for t in tokens:
    print(f'{t}: {text.count(t)}')
