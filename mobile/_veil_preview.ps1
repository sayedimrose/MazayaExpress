Add-Type -AssemblyName System.Drawing

$src = 'c:\xampp\htdocs\MazayaEcommerce\mobile\assets\images\screen_bg.jpg'
$out = 'c:\xampp\htdocs\MazayaEcommerce\mobile\_veil_preview.png'

$veils = @(0.0, 0.2, 0.3, 0.4, 0.5, 0.65)
$pw = 300          # panel image width
$img = [System.Drawing.Image]::FromFile($src)
$ph = [int]($img.Height * $pw / $img.Width)   # keep aspect
$label = 26
$panelH = $ph + $label

$canvas = New-Object System.Drawing.Bitmap(($pw * $veils.Count), $panelH)
$g = [System.Drawing.Graphics]::FromImage($canvas)
$g.Clear([System.Drawing.Color]::White)
$g.InterpolationMode = [System.Drawing.Drawing2D.InterpolationMode]::HighQualityBicubic
$font = New-Object System.Drawing.Font('Segoe UI', 11)
$txtBrush = New-Object System.Drawing.SolidBrush([System.Drawing.Color]::FromArgb(255, 20, 20, 20))

for ($i = 0; $i -lt $veils.Count; $i++) {
    $v = $veils[$i]
    $x = $i * $pw

    # scaled artwork
    $g.DrawImage($img, $x, $label, $pw, $ph)

    # white veil over it, exactly like the ColoredBox layer in Dart
    if ($v -gt 0) {
        $a = [int][math]::Round($v * 255)
        $b = New-Object System.Drawing.SolidBrush([System.Drawing.Color]::FromArgb($a, 255, 255, 255))
        $g.FillRectangle($b, $x, $label, $pw, $ph)
        $b.Dispose()
    }

    # label: veil value + how much of the artwork survives
    $pct = [int][math]::Round((1 - $v) * 100)
    $g.DrawString("veil $v  (art $pct%)", $font, $txtBrush, ($x + 6), 4)
}

$g.Dispose()
$canvas.Save($out, [System.Drawing.Imaging.ImageFormat]::Png)
$canvas.Dispose()
$img.Dispose()
Write-Output "wrote $out"
