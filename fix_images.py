import os
import re
from pathlib import Path

# Fix image paths with missing closing quotes
def fix_image_paths(content):
    # Fix pattern: src="{{ asset('img/...') }} class= should be src="{{ asset('img/...') }}" class=
    content = re.sub(
        r"src=\"\{\{\s*asset\('([^']+)'\)\s*\}\}\s+class=",
        r'src="{{ asset(\'\1\') }}" class=',
        content
    )
    
    # Also check for patterns without asset helper that need fixing
    # Pattern: img src='img/...' should be src="{{ asset('img/...') }}"
    content = re.sub(
        r"src=['\"]img/([^'\"]+)['\"]",
        r'src="{{ asset(\'img/\1\') }}"',
        content
    )
    
    # Pattern: href='img/...' should be href="{{ asset('img/...') }}"
    content = re.sub(
        r"href=['\"]img/([^'\"]+)['\"]",
        r'href="{{ asset(\'img/\1\') }}"',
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
            print(f"Fixed: {blade_file.name}")
        
    except Exception as e:
        print(f"Error processing {blade_file}: {e}")

print("Done!")
