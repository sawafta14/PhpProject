const fs = require('fs');
const path = require('path');

const src = path.resolve(__dirname, '../node_modules/bootstrap/dist/js/bootstrap.bundle.min.js');
const destDir = path.resolve(__dirname, '../public/assets/js');
const dest = path.join(destDir, 'bootstrap.bundle.min.js');

fs.mkdirSync(destDir, { recursive: true });
fs.copyFileSync(src, dest);

console.log('✓ Copied bootstrap.bundle.min.js to public/assets/js');
