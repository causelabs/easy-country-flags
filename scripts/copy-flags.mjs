#!/usr/bin/env node
/**
 * Copy flag-icons 4x3 and 1x1 SVGs to plugin assets and generate valid-codes.json.
 * Run from plugin root: node scripts/copy-flags.mjs
 */
import fs from 'fs';
import path from 'path';
import { fileURLToPath } from 'url';

const __dirname = path.dirname(fileURLToPath(import.meta.url));
const pluginRoot = path.resolve(__dirname, '..');
const pkgRoot = path.join(pluginRoot, 'node_modules', 'flag-icons');
const source4x3 = path.join(pkgRoot, 'flags', '4x3');
const source1x1 = path.join(pkgRoot, 'flags', '1x1');
const target4x3 = path.join(pluginRoot, 'assets', 'flags', '4x3');
const target1x1 = path.join(pluginRoot, 'assets', 'flags', '1x1');
const validCodesPath = path.join(pluginRoot, 'assets', 'valid-codes.json');
const assetsFlagsDir = path.join(pluginRoot, 'assets', 'flags');

if (!fs.existsSync(source4x3) || !fs.existsSync(source1x1)) {
  console.error('Run npm install first. flag-icons/flags/4x3 or 1x1 not found.');
  process.exit(1);
}

// Remove old flat SVGs from previous country-flag-icons layout (if any)
if (fs.existsSync(assetsFlagsDir)) {
  const topLevel = fs.readdirSync(assetsFlagsDir, { withFileTypes: true });
  for (const ent of topLevel) {
    if (ent.isFile() && ent.name.endsWith('.svg')) {
      fs.unlinkSync(path.join(assetsFlagsDir, ent.name));
    }
  }
}

const copyDir = (srcDir, destDir) => {
  fs.mkdirSync(destDir, { recursive: true });
  const files = fs.readdirSync(srcDir).filter((f) => f.endsWith('.svg'));
  for (const file of files) {
    fs.copyFileSync(path.join(srcDir, file), path.join(destDir, file));
  }
  return files;
};

copyDir(source4x3, target4x3);
copyDir(source1x1, target1x1);

// Valid codes = codes that exist in both 4x3 and 1x1 (uppercase for shortcode API)
const codes4x3 = new Set(
  fs.readdirSync(source4x3).filter((f) => f.endsWith('.svg')).map((f) => f.slice(0, -4).toUpperCase())
);
const codes1x1 = new Set(
  fs.readdirSync(source1x1).filter((f) => f.endsWith('.svg')).map((f) => f.slice(0, -4).toUpperCase())
);
const codes = [...codes4x3].filter((c) => codes1x1.has(c)).sort();

fs.writeFileSync(validCodesPath, JSON.stringify(codes, null, 0), 'utf8');
console.log(
  `Copied 4x3 and 1x1 flags to assets/flags/. valid-codes.json: ${codes.length} codes (in both aspect ratios).`
);
