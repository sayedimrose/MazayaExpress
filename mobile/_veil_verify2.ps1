Add-Type -AssemblyName System.Drawing

# Objectively verify the veil change against the previous (veil 0.5) build.
#   veil 0.5 blend:  old = 0.5*art + 127.5   ->   art = 2*old - 255
#   veil 0.3 blend:  new = 0.7*art +  76.5
# so every *background* pixel must satisfy:   new = 1.4*old - 102
# Only flat, light pixels are used, so UI text/icons/shadows never pollute the test.

$dir = 'c:\xampp\htdocs\MazayaEcommerce\mobile'
$pairs = @(
    @('_verify_bg_veil_home.png',     '_verify_bgveil30_home.png'),
    @('_verify_orders_veil.png',      '_verify_bgveil30_orders.png'),
    @('_verify_orderdetail_veil.png', '_verify_bgveil30_orderdetail.png'),
    @('_verify_orderdetail_bottom_veil.png', '_verify_bgveil30_orderdetail_bottom.png')
)

function Flat-Light($bmp, $x, $y) {
    $c = $bmp.GetPixel($x, $y)
    if ($c.R -lt 238 -or $c.G -lt 240 -or $c.B -lt 238) { return $null }
    foreach ($dx in -3, 0, 3) {
        foreach ($dy in -3, 0, 3) {
            $nx = $x + $dx; $ny = $y + $dy
            if ($nx -lt 0 -or $ny -lt 0 -or $nx -ge $bmp.Width -or $ny -ge $bmp.Height) { return $null }
            $o = $bmp.GetPixel($nx, $ny)
            if ([math]::Abs($o.R - $c.R) -gt 4 -or [math]::Abs($o.G - $c.G) -gt 4 -or [math]::Abs($o.B - $c.B) -gt 4) { return $null }
        }
    }
    return $c
}

foreach ($pair in $pairs) {
    $oldPath = Join-Path $dir $pair[0]
    $newPath = Join-Path $dir $pair[1]
    if (-not (Test-Path $newPath)) { Write-Output "$($pair[1]) : MISSING"; continue }

    $old = New-Object System.Drawing.Bitmap([System.Drawing.Image]::FromFile($oldPath))
    $new = New-Object System.Drawing.Bitmap([System.Drawing.Image]::FromFile($newPath))

    $n = 0; $ok = 0; $sumAbs = 0.0; $maxAbs = 0; $worst = ''
    for ($y = 6; $y -lt $old.Height - 6; $y += 3) {
        for ($x = 6; $x -lt $old.Width - 6; $x += 3) {
            $o = Flat-Light $old $x $y
            if ($null -eq $o) { continue }
            $w = Flat-Light $new $x $y
            if ($null -eq $w) { continue }
            $n++
            $p = @(1.4 * $o.R - 102, 1.4 * $o.G - 102, 1.4 * $o.B - 102)
            $a = @($w.R, $w.G, $w.B)
            $worstHere = 0
            for ($i = 0; $i -lt 3; $i++) {
                $d = [math]::Abs($a[$i] - $p[$i])
                $sumAbs += $d
                if ($d -gt $worstHere) { $worstHere = $d }
                if ($d -gt $maxAbs) { $maxAbs = $d }
            }
            if ($worstHere -le 2) { $ok++ } elseif ($worstHere -gt 6 -and $worst -eq '') { $worst = "first outlier @$x,$y  old=$($o.R),$($o.G),$($o.B) new=$($w.R),$($w.G),$($w.B) pred=$([int]$p[0]),$([int]$p[1]),$([int]$p[2])" }
        }
    }
    $old.Dispose(); $new.Dispose()
    $pctOk = if ($n -gt 0) { [math]::Round(100.0 * $ok / $n, 2) } else { 0 }
    $meanAbs = if ($n -gt 0) { [math]::Round($sumAbs / (3 * $n), 3) } else { 0 }
    Write-Output "$($pair[1]) : flat bg samples=$n  match(+/-2)=$pctOk%  meanAbsErr=$meanAbs  maxAbsErr=$maxAbs  $worst"
}

# Crisp anchor: the darkest pattern stroke inside the UI-free left margin strip
# (x 0..40, below the app bar) of the orders / order-detail screenshots.
$anchors = @(
    @('_verify_orders_veil.png',      '_verify_bgveil30_orders.png'),
    @('_verify_orderdetail_veil.png', '_verify_bgveil30_orderdetail.png')
)
foreach ($pair in $anchors) {
    $res = ''
    foreach ($f in $pair) {
        $b = New-Object System.Drawing.Bitmap([System.Drawing.Image]::FromFile((Join-Path $dir $f)))
        $min = 999.0; $c0 = $null
        for ($y = 270; $y -lt $b.Height - 5; $y++) {
            for ($x = 2; $x -lt 40; $x++) {
                $c = $b.GetPixel($x, $y)
                $lum = 0.2126 * $c.R + 0.7152 * $c.G + 0.0722 * $c.B
                if ($lum -lt $min) { $min = $lum; $c0 = "$($c.R),$($c.G),$($c.B)@$x,$y" }
            }
        }
        $b.Dispose()
        $res += "  $f darkest=$c0"
    }
    Write-Output "left-margin anchor:$res"
}


