$files = Get-ChildItem -Path "resources\views" -Recurse -Filter *.blade.php
foreach ($f in $files) {
    $content = Get-Content -Raw $f.FullName
    $pattern = '(?is)(<a[^>]*btn-secondary[^>]*>.*?Cancel.*?</a>)\s*(<button[^>]*btn-primary[^>]*>.*?(?:Save|Submit).*?</button>)'
    if ($content -match $pattern) {
        $newContent = [regex]::Replace($content, $pattern, '$2
                    $1')
        [IO.File]::WriteAllText($f.FullName, $newContent)
        Write-Host "Updated $($f.Name)"
    }
}
