/*
 * App-wide fix for the incomplete boxicons -> phosphor icon conversion.
 * Phosphor v2 CSS needs the base class `ph` on every icon element
 * (font-family comes from `.ph`; glyphs are defined as `.ph.ph-<name>:before`).
 * This script finds class attributes that contain `ph-<name>` icon tokens
 * without any recognized Phosphor base/weight class and inserts `ph`.
 *
 * Usage:  node tools/fix_phosphor_base_class.js [--apply]
 */
const fs = require('fs');
const path = require('path');

const APPLY = process.argv.includes('--apply');
const ROOTS = ['application/views', 'js'].filter(r => fs.existsSync(r));

const WEIGHTS = ['ph', 'ph-bold', 'ph-fill', 'ph-duotone', 'ph-thin', 'ph-light'];
const FILE_RE = /\.(php|js)$/;

function walk(dir, out) {
    for (const entry of fs.readdirSync(dir, { withFileTypes: true })) {
        const p = path.join(dir, entry.name);
        if (entry.isDirectory()) walk(p, out);
        else if (FILE_RE.test(entry.name)) out.push(p);
    }
    return out;
}

// Match class=<q>value<q> where q is ", ', or an escaped \" inside JS strings.
const PATTERNS = [
    /class=\\"([^"\\]*)\\"/g,           // class=\"...\"  (inside double-quoted JS strings)
    /class="([^"]*)"/g,                 // class="..."
    /class='([^']*)'/g                  // class='...'
];

let filesFixed = 0, totalFixes = 0;
const report = [];

const files = [];
ROOTS.forEach(r => walk(r, files));

for (const file of files) {
    const src = fs.readFileSync(file, 'utf8');
    let count = 0;

    const patched = src.replace(
        /(class=(\\?["']))([^'"]*?)(\2)/g,
        (whole, open, q, value, close) => {
            const toks = value.split(/\s+/).filter(Boolean);
            const hasIcon = toks.some(t => /^ph-[a-z]/.test(t));
            if (!hasIcon) return whole;
            const hasBase = toks.some(t => WEIGHTS.includes(t));
            if (hasBase) return whole;
            count++;
            // Keep leading spacing style, put the base class first.
            const lead = /^[ \t]+/.exec(value) ? ' ' : '';
            return open + lead + 'ph ' + value + close;
        }
    );

    if (count) {
        filesFixed++;
        totalFixes += count;
        report.push(String(count).padStart(4) + '  ' + file.replace(/\\/g, '/'));
        if (APPLY) fs.writeFileSync(file, patched, 'utf8');
    }
}

report.sort((a, b) => parseInt(b) - parseInt(a));
console.log((APPLY ? 'APPLIED: ' : 'DRY RUN: ') + filesFixed + ' files, ' + totalFixes + ' icon elements need the `ph` base class');
report.slice(0, 60).forEach(line => console.log(line));
if (report.length > 60) console.log('... and ' + (report.length - 60) + ' more files');
