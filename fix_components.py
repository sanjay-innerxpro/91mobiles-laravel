import os
import re

views_dir = r"C:\xampp\htdocs\91mobiles-laravel\resources\views"

replacements = [
    (r'href="components-blog\.html"', 'href="{{ route(\'components-blog\') }}"'),
    (r'href="components-cta\.html"', 'href="{{ route(\'components-cta\') }}"'),
    (r'href="components-carousel\.html"', 'href="{{ route(\'components-carousel\') }}"'),
    (r'href="components-compare\.html"', 'href="{{ route(\'components-compare\') }}"'),
    (r'href="components-footer\.html"', 'href="{{ route(\'components-footer\') }}"'),
    (r'href="components-counter\.html"', 'href="{{ route(\'components-counter\') }}"'),
    (r'href="components-product\.html"', 'href="{{ route(\'components-product\') }}"'),
    (r'href="components-review\.html"', 'href="{{ route(\'components-review\') }}"'),
    (r'href="components-service\.html"', 'href="{{ route(\'components-service\') }}"'),
    (r'href="components-widget-1\.html"', 'href="{{ route(\'components-widget-1\') }}"'),
    (r'href="components-widget-2\.html"', 'href="{{ route(\'components-widget-2\') }}"'),
    (r'href="components-widget-3\.html"', 'href="{{ route(\'components-widget-3\') }}"'),
    (r'href="components-widget-4\.html"', 'href="{{ route(\'components-widget-4\') }}"'),
    (r'href="components-widget-5\.html"', 'href="{{ route(\'components-widget-5\') }}"'),
    (r'href="components-widget-6\.html"', 'href="{{ route(\'components-widget-6\') }}"'),
    (r'href="components-social\.html"', 'href="{{ route(\'components-social\') }}"'),
    (r'href="components-subscribe\.html"', 'href="{{ route(\'components-subscribe\') }}"'),
]

count = 0
for root, dirs, files in os.walk(views_dir):
    for file in files:
        if file.endswith('.blade.php'):
            filepath = os.path.join(root, file)
            with open(filepath, 'r', encoding='utf-8') as f:
                content = f.read()
            
            original = content
            for pattern, replacement in replacements:
                content = re.sub(pattern, replacement, content)
            
            if content != original:
                with open(filepath, 'w', encoding='utf-8') as f:
                    f.write(content)
                count += 1
                print(f"Updated: {file}")

print(f"\nTotal files updated: {count}")
