/**
 * extract-locales.js
 *
 * This script is called by the Laravel Artisan command `app:i18n-sync`.
 * It reads a TypeScript locale file (ES module syntax) and outputs its default export as JSON.
 *
 * Usage: node resources/js/scripts/extract-locales.js <path-to-ts-file>
 */

import fs from 'fs';
import path from 'path';
import { pathToFileURL } from 'url';

// 1. Get file path from args
const filePath = process.argv[2];

if (!filePath) {
    console.error('Error: No file path provided.');
    process.exit(1);
}

const absolutePath = path.resolve(filePath);

if (!fs.existsSync(absolutePath)) {
    console.error(`Error: File not found at ${absolutePath}`);
    process.exit(1);
}

// 2. Import the file dynamically
// We use dynamic import() which works with ES modules (vite/ts projects usually are type=module)
try {
    // If the project allows running TS files directly via node (unlikely without loaders), we might need compilation.
    // However, since we are in a Vite environment, these distinct files might need 'jiti' to run directly if they are raw TS.
    // Let's assume we need `jiti` to run TS files on the fly.

    // Attempting to use jiti for robust TS support
    const jiti = (await import('jiti')).createJiti(import.meta.url);
    const module = await jiti.import(absolutePath);

    const content = module.default;

    if (!content) {
        console.error(`Error: No default export found in ${filePath}`);
        process.exit(1);
    }

    // 3. Output as JSON string for PHP to capture
    console.log(JSON.stringify(content));

} catch (error) {
    console.error(`Error processing file ${filePath}:`, error);
    process.exit(1);
}
