Add-Type -AssemblyName System.Drawing

# Report the darkest *pattern stroke* pixel inside the UI-free side strips
# (x <= 40 and x >= 1042, below the app bar) for the veil 0.5 and veil 0.3
# screenshots. A thinner veil must make these strokes DARKER (more visible).

Add-Type -ReferencedAssemblies System.Drawing -TypeDefinition @'
using System;
using System.Drawing;
public class StrokeProbe {
  public static string Probe(string path) {
    using (Bitmap b = new Bitmap(Image.FromFile(path))) {
      double best = 1e9; string where = "-";
      for (int y = 280; y < b.Height - 4; y++) {
        for (int i = 0; i < 2; i++) {
          int x = (i == 0) ? 2 + (y % 24) : 4 + (y % 30);
          Color c = b.GetPixel(x, y);
          if (c.R < 150 || c.G < 150 || c.B < 150) continue;   // skip UI chrome/text
          double lum = 0.2126*c.R + 0.7152*c.G + 0.0722*c.B;
          if (lum < best) { best = lum; where = string.Format("({0},{1}) rgb({2},{3},{4}) lum={5:F1}", x, y, c.R, c.G, c.B, lum); }
        }
      }
      return "darkest bg pixel " + where;
    }
  }
}
'@

$dir = 'c:\xampp\htdocs\MazayaEcommerce\mobile'
foreach ($n in @('_verify_bg_veil_home.png', '_verify_bgveil30_home.png', '_verify_orders_veil.png', '_verify_bgveil30_orders.png')) {
  Write-Output ("{0,-38} {1}" -f $n, [StrokeProbe]::Probe((Join-Path $dir $n)))
}
