import re

# Read the original HTML file
with open(r'C:\xampp\htdocs\91mobiles-laravel\www.themeim.com\demo\blurb\demo\index.html', 'r', encoding='utf-8') as f:
    html_content = f.read()

# Replace CSS paths: href="css/style.css" -> href="{{ asset('css/style.css') }}"
html_content = re.sub(r'href="(css/[^"]+)"', lambda m: 'href="{{ asset(\'' + m.group(1) + '\') }}"', html_content)

# Replace JS paths: src="js/script.js" -> src="{{ asset('js/script.js') }}"
html_content = re.sub(r'src="(js/[^"]+)"', lambda m: 'src="{{ asset(\'' + m.group(1) + '\') }}"', html_content)

# Replace image paths in src: src="img/..." -> src="{{ asset('img/...') }}"
html_content = re.sub(r'src="(img/[^"]+)"', lambda m: 'src="{{ asset(\'' + m.group(1) + '\') }}"', html_content)

# Replace image paths in href for backgrounds: href="img/..." -> href="{{ asset('img/...') }}"  
html_content = re.sub(r'href="(img/[^"]+)"', lambda m: 'href="{{ asset(\'' + m.group(1) + '\') }}"', html_content)

# Fix favicon and apple-touch-icon
html_content = re.sub(r'href="(apple-touch-icon\.png)"', lambda m: 'href="{{ asset(\'' + m.group(1) + '\') }}"', html_content)
html_content = re.sub(r'href="(favicon\.ico)"', lambda m: 'href="{{ asset(\'' + m.group(1) + '\') }}"', html_content)

# Write to blade file
with open(r'C:\xampp\htdocs\91mobiles-laravel\resources\views\index.blade.php', 'w', encoding='utf-8') as f:
    f.write(html_content)

print("index.blade.php created successfully!")
print(f"File size: {len(html_content)} characters")
