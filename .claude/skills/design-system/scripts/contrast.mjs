// WCAG contrast checker.
// Usage: node contrast.mjs "#16181d" "#ffffff" ["#5b6170" "#ffffff" ...]
// Pairs are foreground/background. Prints the ratio and AA results for each pair.

const args = process.argv.slice(2);
if (args.length < 2 || args.length % 2) {
  console.error('Usage: node contrast.mjs <fg> <bg> [<fg> <bg> ...]');
  process.exit(1);
}

function luminance(hex) {
  let h = hex.replace('#', '');
  if (h.length === 3) h = [...h].map((c) => c + c).join('');
  if (!/^[0-9a-f]{6}$/i.test(h)) throw new Error(`Bad color: ${hex}`);
  const [r, g, b] = [0, 2, 4].map((i) => {
    const c = parseInt(h.slice(i, i + 2), 16) / 255;
    return c <= 0.03928 ? c / 12.92 : ((c + 0.055) / 1.055) ** 2.4;
  });
  return 0.2126 * r + 0.7152 * g + 0.0722 * b;
}

for (let i = 0; i < args.length; i += 2) {
  const [fg, bg] = [args[i], args[i + 1]];
  const [l1, l2] = [luminance(fg), luminance(bg)].sort((a, b) => b - a);
  const ratio = (l1 + 0.05) / (l2 + 0.05);
  const pass = (min) => (ratio >= min ? 'pass' : 'FAIL');
  console.log(
    `${fg} on ${bg}: ${ratio.toFixed(2)}:1  text ${pass(4.5)}  large-text ${pass(3)}  ui ${pass(3)}`
  );
}
