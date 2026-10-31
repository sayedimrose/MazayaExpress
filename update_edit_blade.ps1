$f = 'C:\xampp\htdocs\MazayaEcommerce\resources\views\management\offers\edit.blade.php'
$s = [IO.File]::ReadAllText($f, [Text.Encoding]::UTF8)

$old = @'
                      <div>
                        <label class="block text-[10px] font-semibold uppercase text-gray-400">Qty</label>
                        <input type="number" name="lines[${idx}][qty]" value="${qty || 1}" min="1" required
                               class="w-16 rounded-lg border border-gray-200 bg-white px-2 py-1.5 text-xs text-gray-800 outline-none focus:border-brand-500">
                    </div>
                    <div>
                        <label class="block text-[10px] font-semibold uppercase text-gray-400">Price</label>
                        <input type="number" name="lines[${idx}][offer_price]" value="${offerPrice || salesPrice || ''}" min="0" step="0.01" required
                               class="w-20 rounded-lg border border-gray-200 bg-white px-2 py-1.5 text-xs text-gray-800 outline-none focus:border-brand-500">
'@
$new = @'
                      <div>
                        <label class="block text-[10px] font-semibold uppercase text-gray-400">Min Qty</label>
                        <input type="number" name="lines[${idx}][min_order_qty]" value="1" min="1" required
                               class="w-14 rounded-lg border border-gray-200 bg-white px-2 py-1.5 text-xs text-gray-800 outline-none focus:border-brand-500">
                    </div>
                    <div>
                        <label class="block text-[10px] font-semibold uppercase text-gray-400">Max Qty</label>
                        <input type="number" name="lines[${idx}][max_order_qty]" value="" min="1" step="1"
                               class="w-14 rounded-lg border border-gray-200 bg-white px-2 py-1.5 text-xs text-gray-800 outline-none focus:border-brand-500">
                    </div>
                    <div>
                        <label class="block text-[10px] font-semibold uppercase text-gray-400">Qty</label>
                        <input type="number" name="lines[${idx}][qty]" value="${qty || 1}" min="1" required
                               class="w-16 rounded-lg border border-gray-200 bg-white px-2 py-1.5 text-xs text-gray-800 outline-none focus:border-brand-500">
                    </div>
                    <div>
                        <label class="block text-[10px] font-semibold uppercase text-gray-400">Price</label>
                        <input type="number" name="lines[${idx}][offer_price]" value="${offerPrice || salesPrice || ''}" min="0" step="0.01" required
                               class="w-20 rounded-lg border border-gray-200 bg-white px-2 py-1.5 text-xs text-gray-800 outline-none focus:border-brand-500">
'@

$s2 = $s.Replace($old, $new)
[IO.File]::WriteAllText($f, $s2, [Text.Encoding]::UTF8)
Write-Host 'done'
