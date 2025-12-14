import re

# Read the index.blade.php file
with open(r'C:\xampp\htdocs\91mobiles-laravel\resources\views\index.blade.php', 'r', encoding='utf-8') as f:
    content = f.read()

# Define route mappings from file names to route names
route_map = {
    r'href="index\.html"': 'href="{{ route(\'home\') }}"',
    r'href="index-01-02\.html"': 'href="{{ route(\'home-fullwidth\') }}"',
    r'href="index-second-home\.html"': 'href="{{ route(\'home-second\') }}"',
    r'href="index-third-home\.html"': 'href="{{ route(\'home-third\') }}"',
    r'href="magazine\.html"': 'href="{{ route(\'magazine\') }}"',
    
    r'href="compare-products\.html"': 'href="{{ route(\'compare-products\') }}"',
    r'href="compare-products-single\.html"': 'href="{{ route(\'compare-products-single\') }}"',
    r'href="compare-products-choose-market\.html"': 'href="{{ route(\'compare-products-market\') }}"',
    
    r'href="shop-left-sidebar\.html"': 'href="{{ route(\'shop\') }}"',
    r'href="shop-right-sidebar\.html"': 'href="{{ route(\'shop-right\') }}"',
    r'href="shop-left-sidebar-full-grid\.html"': 'href="{{ route(\'shop-left-full\') }}"',
    r'href="shop-right-sidebar-full-grid\.html"': 'href="{{ route(\'shop-right-full\') }}"',
    
    r'href="product-details\.html"': 'href="{{ route(\'product-details\') }}"',
    r'href="product-details-scroll\.html"': 'href="{{ route(\'product-details-v2\') }}"',
    r'href="product-details-review-history\.html"': 'href="{{ route(\'product-history\') }}"',
    r'href="product-details-single-review\.html"': 'href="{{ route(\'product-review\') }}"',
    
    r'href="review-left-sidebar\.html"': 'href="{{ route(\'review-left\') }}"',
    r'href="review-right-sidebar\.html"': 'href="{{ route(\'review-right\') }}"',
    
    r'href="blog-full-grid\.html"': 'href="{{ route(\'blog-full\') }}"',
    r'href="blog-two-grid\.html"': 'href="{{ route(\'blog-two\') }}"',
    r'href="blog-three-grid\.html"': 'href="{{ route(\'blog-three\') }}"',
    r'href="blog-four-grid\.html"': 'href="{{ route(\'blog-four\') }}"',
    r'href="blog-four-grid-left-sidebar\.html"': 'href="{{ route(\'blog-four-left\') }}"',
    r'href="blog-four-grid-right-sidebar\.html"': 'href="{{ route(\'blog-four-right\') }}"',
    r'href="single-blog-with\.html"': 'href="{{ route(\'blog-single\') }}"',
    r'href="single-blog-with-add\.html"': 'href="{{ route(\'blog-single-add\') }}"',
    
    r'href="wishlist\.html"': 'href="{{ route(\'wishlist\') }}"',
    r'href="coupon\.html"': 'href="{{ route(\'coupon\') }}"',
    r'href="contact-us\.html"': 'href="{{ route(\'contact\') }}"',
    r'href="contact\.html"': 'href="{{ route(\'contact\') }}"',
    r'href="conditions\.html"': 'href="{{ route(\'conditions\') }}"',
}

# Apply all replacements
for html_pattern, route_call in route_map.items():
    content = re.sub(html_pattern, route_call, content)

# Write back the updated content
with open(r'C:\xampp\htdocs\91mobiles-laravel\resources\views\index.blade.php', 'w', encoding='utf-8') as f:
    f.write(content)

print("Routes updated successfully in index.blade.php!")
