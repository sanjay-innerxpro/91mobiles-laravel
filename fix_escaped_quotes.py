import os
import re
from pathlib import Path

# Fix image paths properly
def fix_image_paths(content):
    # First, fix any escaped quotes that shouldn't be escaped
    content = content.replace("asset(\\'", "asset('")
    content = content.replace("\\')\"", "')")  
    content = content.replace("\\')", "')")
    
    # Fix pattern: src="{{ asset('img/...') }} class= should be src="{{ asset('img/...') }}" class=
    content = re.sub(
        r"src=\"\{\{\s*asset\('([^']+)'\)\s*\}\}\s+class=",
        r'src="{{ asset(\'img/\1\') }}" class=',
        content
    )
    
    return content

# Get all blade files
blade_dir = Path("C:\\xampp\\htdocs\\91mobiles-laravel\\resources\\views")
blade_files = list(blade_dir.rglob("*.blade.php"))

print(f"Found {len(blade_files)} blade files")

for blade_file in blade_files:
    try:
        with open(blade_file, 'r', encoding='utf-8') as f:
            content = f.read()
        
        original = content
        content = fix_image_paths(content)
        
        if content != original:
            with open(blade_file, 'w', encoding='utf-8') as f:
                f.write(content)
            print(f"Fixed escaping: {blade_file.name}")
        
    except Exception as e:
        print(f"Error processing {blade_file}: {e}")

print("Done!")
