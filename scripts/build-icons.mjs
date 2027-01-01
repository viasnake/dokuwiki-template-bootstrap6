import { mkdirSync, readFileSync, writeFileSync } from 'node:fs';
import { dirname, resolve } from 'node:path';
import { fileURLToPath } from 'node:url';

const __dirname = dirname(fileURLToPath(import.meta.url));
const rootDir = resolve(__dirname, '..');
const iconsDir = resolve(rootDir, 'node_modules/bootstrap-icons/icons');
const outPhpFile = resolve(rootDir, 'assets/icons/icons.php');
const outJsFile = resolve(rootDir, 'src/js/toolbar-icons.js');

// Curated MIT-licensed Bootstrap Icons used by the PHP template UI
const ICON_NAMES = [
  'arrow-left',
  'arrow-left-right',
  'arrow-right',
  'arrow-up',
  'bell',
  'book',
  'bookmark',
  'box-arrow-in-right',
  'box-arrow-right',
  'calendar3',
  'check-circle',
  'check2',
  'chevron-down',
  'chevron-left',
  'chevron-right',
  'chevron-up',
  'circle-half',
  'clipboard',
  'clipboard-check',
  'clock-history',
  'code-slash',
  'compass',
  'copy',
  'envelope',
  'exclamation-octagon',
  'exclamation-triangle',
  'file-earmark-plus',
  'file-earmark-text',
  'folder2-open',
  'gear',
  'globe',
  'house',
  'image',
  'images',
  'info-circle',
  'journal-text',
  'layers',
  'layout-sidebar',
  'layout-sidebar-inset',
  'layout-sidebar-reverse',
  'link-45deg',
  'list',
  'list-nested',
  'list-ul',
  'lock',
  'moon-stars',
  'palette',
  'pencil',
  'pencil-square',
  'person',
  'person-circle',
  'person-plus',
  'printer',
  'rss',
  'search',
  'share',
  'shield-check',
  'sliders',
  'star',
  'sun',
  'table',
  'tag',
  'terminal',
  'three-dots',
  'three-dots-vertical',
  'tools',
  'translate',
  'trash',
  'x-lg',
];

// Mapping from DokuWiki's legacy toolbar & size-control filenames -> Bootstrap Icons
const TOOLBAR_ICON_MAP = {
  'bold.png': 'type-bold',
  'italic.png': 'type-italic',
  'underline.png': 'type-underline',
  'mono.png': 'code',
  'strike.png': 'type-strikethrough',
  'h.png': 'type-h1',
  'h1.png': 'type-h1',
  'h2.png': 'type-h2',
  'h3.png': 'type-h3',
  'h4.png': 'type-h4',
  'h5.png': 'type-h5',
  'hequal.png': 'type',
  'hplus.png': 'plus-lg',
  'hminus.png': 'dash-lg',
  'link.png': 'link-45deg',
  'linkextern.png': 'box-arrow-up-right',
  'ol.png': 'list-ol',
  'ul.png': 'list-ul',
  'hr.png': 'hr',
  'image.png': 'image',
  'smiley.png': 'emoji-smile',
  'chars.png': 'asterisk',
  'sig.png': 'pen',
  'smaller.svg': 'arrows-collapse',
  'larger.svg': 'arrows-expand',
  'wrap.svg': 'text-wrap',
};

function readInnerSvg(name) {
  const svgPath = resolve(iconsDir, `${name}.svg`);
  const raw = readFileSync(svgPath, 'utf8');
  const innerMatch = raw.match(/<svg[^>]*>([\s\S]*?)<\/svg>/i);
  if (!innerMatch) {
    throw new Error(`Could not extract inner SVG for icon "${name}"`);
  }
  return innerMatch[1].replace(/\s+/g, ' ').trim();
}

const phpEntries = ICON_NAMES.map((name) => {
  const inner = readInnerSvg(name).replace(/\\/g, '\\\\').replace(/'/g, "\\'");
  return `    '${name}' => '${inner}',`;
});

const php = `<?php
/**
 * Auto-generated Bootstrap Icons SVG path map (MIT License).
 * Run \`npm run build:icons\` to regenerate.
 *
 * @license Apache-2.0
 */

return [
${phpEntries.join('\n')}
];
`;

mkdirSync(dirname(outPhpFile), { recursive: true });
writeFileSync(outPhpFile, php, 'utf8');

const jsMap = {};
for (const [legacyFile, biName] of Object.entries(TOOLBAR_ICON_MAP)) {
  jsMap[legacyFile] = readInnerSvg(biName);
}

const js = `// Auto-generated MIT Bootstrap Icons replacements for DokuWiki's legacy toolbar icons.
// Run \`npm run build:icons\` to regenerate.
export const TOOLBAR_ICONS = ${JSON.stringify(jsMap, null, 2)};
`;

writeFileSync(outJsFile, js, 'utf8');
console.log(`Generated ${ICON_NAMES.length} UI icons + ${Object.keys(jsMap).length} toolbar icons.`);
