$viewsDir = "C:\xampp\htdocs\91mobiles-laravel\resources\views"

Get-ChildItem -Path $viewsDir -Filter "*.blade.php" -File | ForEach-Object {
    $filepath = $_.FullName
    $content = Get-Content -Path $filepath -Raw -Encoding UTF8
    
    # Skip if already extends layout
    if ($content -match "@extends\(") {
        return
    }
    
    # Find the opening and closing body tags
    $bodyMatch = [regex]::Match($content, '<body[^>]*>(.*)</body>', [System.Text.RegularExpressions.RegexOptions]::Singleline)
    
    if ($bodyMatch.Success) {
        $bodyContent = $bodyMatch.Groups[1].Value
        
        # Remove everything from <body> to </body> and wrap in extends + yield
        $newContent = $content -replace '<!doctype.*?</body>', ''
        
        # Clean up the content - remove header, footer sections from body
        $bodyContent = [regex]::Replace($bodyContent, '<section id="wd-header-top">.*?</section>', '', [System.Text.RegularExpressions.RegexOptions]::Singleline)
        $bodyContent = [regex]::Replace($bodyContent, '<section id="wd-header".*?</section>', '', [System.Text.RegularExpressions.RegexOptions]::Singleline)
        $bodyContent = [regex]::Replace($bodyContent, '<section id="subscribe">.*?</section>', '', [System.Text.RegularExpressions.RegexOptions]::Singleline)
        $bodyContent = [regex]::Replace($bodyContent, '<footer.*?</footer>', '', [System.Text.RegularExpressions.RegexOptions]::Singleline)
        $bodyContent = [regex]::Replace($bodyContent, '<section class="copyright">.*?</section>', '', [System.Text.RegularExpressions.RegexOptions]::Singleline)
        $bodyContent = [regex]::Replace($bodyContent, '<script.*?</script>', '', [System.Text.RegularExpressions.RegexOptions]::Singleline)
        $bodyContent = $bodyContent.Trim()
        
        # Create new blade content
        $newBladeContent = "@extends('layouts.app')`r`n`r`n@section('content')`r`n$bodyContent`r`n@endsection"
        
        Set-Content -Path $filepath -Value $newBladeContent -Encoding UTF8
        Write-Host "Converted: $($_.Name)"
    }
}

Write-Host "All blade files converted!"
