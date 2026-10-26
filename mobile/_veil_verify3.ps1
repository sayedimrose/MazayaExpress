Add-Type -AssemblyName System.Drawing

# Fast, objective check of the veil change (0.5 -> 0.3) using compiled helpers.
#   veil 0.5:  old = 0.5*art + 127.5
#   veil 0.3:  new = 0.7*art +  76.5   =>   new must equal 1.4*old - 102
# A thinner white veil means DARKER background pixels (more artwork visible).

Add-Type -ReferencedAssemblies System.Drawing -TypeDefinition @'
using System;
using System.Drawing;
public class VeilCheck {
  static bool Flat(Bitmap b, int x, int y, out Color c) {
    c = b.GetPixel(x, y);
    if (c.R < 235 || c.G < 237 || c.B < 235) return false;   // background band only
    int[] dx = new int[]{-3,3,0,0}, dy = new int[]{0,0,-3,3};
    for (int i = 0; i < 4; i++) {
      int nx = x + dx[i], ny = y + dy[i];
      if (nx < 0 || ny < 0 || nx >= b.Width || ny >= b.Height) return false;
      Color o = b.GetPixel(nx, ny);
      if (Math.Abs(o.R - c.R) > 4 || Math.Abs(o.G - c.G) > 4 || Math.Abs(o.B - c.B) > 4) return false;
    }
    return true;
  }
  public static string Run(string oldPath, string newPath) {
    using (Bitmap a = new Bitmap(Image.FromFile(oldPath)))
    using (Bitmap b = new Bitmap(Image.FromFile(newPath))) {
      long n = 0, ok = 0; double sumAbs = 0, maxAbs = 0;
      double lumOld = 0, lumNew = 0;
      for (int y = 6; y < a.Height - 6; y += 3)
        for (int x = 6; x < a.Width - 6; x += 3) {
          Color o, w;
          if (!Flat(a, x, y, out o)) continue;
          if (!Flat(b, x, y, out w)) continue;
          n++;
          lumOld += 0.2126*o.R + 0.7152*o.G + 0.0722*o.B;
          lumNew += 0.2126*w.R + 0.7152*w.G + 0.0722*w.B;
          int[] pc = new int[]{ (int)Math.Round(1.4*o.R - 102), (int)Math.Round(1.4*o.G - 102), (int)Math.Round(1.4*o.B - 102) };
          int[] ac = new int[]{ w.R, w.G, w.B };
          int worst = 0;
          for (int i = 0; i < 3; i++) {
            double d = Math.Abs(ac[i] - pc[i]);
            sumAbs += d; if (d > maxAbs) maxAbs = d; if (d > worst) worst = (int)d;
          }
          if (worst <= 2) ok++;
        }
      if (n == 0) return "no samples";
      return string.Format("samples={0}  match(+/-2)={1:F2}%  meanAbsErr={2:F3}  maxAbsErr={3}  meanLumOld(0.5)={4:F1}  meanLumNew(0.3)={5:F1}",
        n, 100.0*ok/n, sumAbs/(3.0*n), maxAbs, lumOld/n, lumNew/n);
    }
  }
}
'@

$dir = 'c:\xampp\htdocs\MazayaEcommerce\mobile'
$pairs = @(
  @('_verify_bg_veil_home.png',              '_verify_bgveil30_home.png'),
  @('_verify_orders_veil.png',               '_verify_bgveil30_orders.png'),
  @('_verify_orderdetail_veil.png',          '_verify_bgveil30_orderdetail.png'),
  @('_verify_orderdetail_bottom_veil.png',   '_verify_bgveil30_orderdetail_bottom.png')
)
foreach ($p in $pairs) {
  $new = Join-Path $dir $p[1]
  if (-not (Test-Path $new)) { Write-Output "$($p[1]) : MISSING"; continue }
  Write-Output ("{0,-40} {1}" -f $p[1], [VeilCheck]::Run((Join-Path $dir $p[0]), $new))
}
