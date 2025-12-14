$viewsDir = "C:\xampp\htdocs\91mobiles-laravel\resources\views"

# Get all blade files
$bladeFiles = Get-ChildItem -Path $viewsDir -Filter "*.blade.php" -File

$replacements = @{
    'href="css/' = 'href="{{ asset(''css/'
    '.css"' = '.css'') }}"'
    'src="js/' = 'src="{{ asset(''js/'
    '.js"' = '.js'') }}"'
    'src="img/' = 'src="{{ asset(''img/'
    '"' = ''') }}"'  # This is for closing quotes
    'href="img/' = 'href="{{ asset(''img/'
}

foreach ($file in $bladeFiles) {
    $content = Get-Content -Path $file.FullName -Raw -Encoding UTF8
    $originalContent = $content
    
    # Fix CSS hrefs - only if not already using asset()
    $content = [regex]::Replace($content, 'href="(?!{{)(?!/)(?!https?:)(css/[^"]*)"', 'href="{{ asset(''$1'') }}')
    
    # Fix JS src - only if not already using asset()
    $content = [regex]::Replace($content, 'src="(?!{{)(?!/)(?!https?:)(js/[^"]*)"', 'src="{{ asset(''$1'') }}')
    
    # Fix IMG src - only if not already using asset()
    $content = [regex]::Replace($content, 'src="(?!{{)(?!/)(?!https?:)(img/[^"]*)"', 'src="{{ asset(''$1'') }}')
    
    # Fix HTML links to use routes
    $htmlReplacements = @{
        'href="index.html"' = 'href="{{ route(''home'') }}"'
        'href="index-01-02.html"' = 'href="{{ route(''home-fullwidth'') }}"'
        'href="index-second-home.html"' = 'href="{{ route(''home-second'') }}"'
        'href="index-third-home.html"' = 'href="{{ route(''home-third'') }}"'
        'href="magazine.html"' = 'href="{{ route(''magazine'') }}"'
        'href="compare-products.html"' = 'href="{{ route(''compare-products'') }}"'
        'href="compare-products-single.html"' = 'href="{{ route(''compare-products-single'') }}"'
        'href="compare-products-choose-market.html"' = 'href="{{ route(''compare-products-market'') }}"'
        'href="shop-left-sidebar.html"' = 'href="{{ route(''shop'') }}"'
        'href="shop-right-sidebar.html"' = 'href="{{ route(''shop-right'') }}"'
        'href="shop-left-sidebar-full-grid.html"' = 'href="{{ route(''shop-left-full'') }}"'
        'href="shop-right-sidebar-full-grid.html"' = 'href="{{ route(''shop-right-full'') }}"'
        'href="product-details.html"' = 'href="{{ route(''product-details'') }}"'
        'href="product-details-scroll.html"' = 'href="{{ route(''product-details-v2'') }}"'
        'href="product-details-review-history.html"' = 'href="{{ route(''product-history'') }}"'
        'href="product-details-single-review.html"' = 'href="{{ route(''product-review'') }}"'
        'href="review-left-sidebar.html"' = 'href="{{ route(''review-left'') }}"'
        'href="review-right-sidebar.html"' = 'href="{{ route(''review-right'') }}"'
        'href="blog-full-grid.html"' = 'href="{{ route(''blog-full'') }}"'
        'href="blog-two-grid.html"' = 'href="{{ route(''blog-two'') }}"'
        'href="blog-three-grid.html"' = 'href="{{ route(''blog-three'') }}"'
        'href="blog-four-grid.html"' = 'href="{{ route(''blog-four'') }}"'
        'href="blog-four-grid-left-sidebar.html"' = 'href="{{ route(''blog-four-left'') }}"'
        'href="blog-four-grid-right-sidebar.html"' = 'href="{{ route(''blog-four-right'') }}"'
        'href="single-blog-with.html"' = 'href="{{ route(''blog-single'') }}"'
        'href="single-blog-with-add.html"' = 'href="{{ route(''blog-single-add'') }}"'
        'href="wishlist.html"' = 'href="{{ route(''wishlist'') }}"'
        'href="coupon.html"' = 'href="{{ route(''coupon'') }}"'
        'href="contact-us.html"' = 'href="{{ route(''contact'') }}"'
        'href="conditions.html"' = 'href="{{ route(''conditions'') }}"'
        'href="404.html"' = 'href="{{ route(''404'') }}"'
        'href="coming-soon.html"' = 'href="{{ route(''coming-soon'') }}"'
    }
    
    foreach ($pattern in $htmlReplacements.Keys) {
        $content = $content -replace [regex]::Escape($pattern), $htmlReplacements[$pattern]
    }
    
    if ($content -ne $originalContent) {
        Set-Content -Path $file.FullName -Value $content -Encoding UTF8
        Write-Host "Fixed: $($file.Name)"
    }
}

Write-Host "All blade files processed!"
