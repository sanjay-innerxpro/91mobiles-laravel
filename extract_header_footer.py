import re

# Read the index.blade.php file
with open(r'C:\xampp\htdocs\91mobiles-laravel\resources\views\index.blade.php', 'r', encoding='utf-8') as f:
    content = f.read()

# Extract header (from <!doctype> to start of slider section, but exclude closing body/html tags)
header_start = content.find('<!doctype html>')
main_menu_end = content.find('    </section><!--Section End-->')
slider_start = content.find('    <!-- =========================\n        Slider Section')

if header_start != -1 and slider_start != -1:
    header_content = content[header_start:slider_start].rstrip()
    
    # Write header file
    with open(r'C:\xampp\htdocs\91mobiles-laravel\resources\views\layouts\header.blade.php', 'w', encoding='utf-8') as f:
        f.write(header_content)
    print("Header file created successfully!")

# Extract footer (from Footer Section to end, including closing tags)
footer_start = content.find('    <!-- =========================\n        Footer Section')
body_close = content.find('</body>')
html_close = content.find('</html>')

if footer_start != -1 and html_close != -1:
    footer_content = content[footer_start:html_close+7]  # Include </html>
    
    # Write footer file
    with open(r'C:\xampp\htdocs\91mobiles-laravel\resources\views\layouts\footer.blade.php', 'w', encoding='utf-8') as f:
        f.write(footer_content)
    print("Footer file created successfully!")

# Create the main content file (content between header and footer)
if header_start != -1 and footer_start != -1:
    content_part = content[slider_start:footer_start].rstrip()
    
    # Write content file
    with open(r'C:\xampp\htdocs\91mobiles-laravel\resources\views\layouts\content.blade.php', 'w', encoding='utf-8') as f:
        f.write(content_part)
    print("Content file created successfully!")

print("All files extracted!")
