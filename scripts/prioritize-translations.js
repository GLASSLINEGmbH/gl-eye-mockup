import fs from 'fs';
import path from 'path';
import { fileURLToPath } from 'url';

const __filename = fileURLToPath(import.meta.url);
const __dirname = path.dirname(__filename);

// Read the analysis
const analysisPath = path.join(__dirname, '../english-strings-in-locales.json');
const analysis = JSON.parse(fs.readFileSync(analysisPath, 'utf-8'));

// Count occurrences across locales
const keyCounts = {};
const keyExamples = {};

Object.entries(analysis).forEach(([locale, results]) => {
    results.forEach(({ path, value }) => {
        if (!keyCounts[path]) {
            keyCounts[path] = 0;
            keyExamples[path] = value;
        }
        keyCounts[path]++;
    });
});

// Sort by frequency (most common = highest priority)
const sorted = Object.entries(keyCounts)
    .sort((a, b) => b[1] - a[1])
    .slice(0, 100); // Top 100 most common

console.log('📊 Top 100 Most Common English Strings (across all locales):\n');
console.log('These appear in the most locales and should be prioritized:\n');

sorted.forEach(([key, count], index) => {
    const example = keyExamples[key];
    const shortExample = example.length > 60 ? example.substring(0, 60) + '...' : example;
    console.log(`${(index + 1).toString().padStart(3)}. ${key.padEnd(50)} (${count} locales) - "${shortExample}"`);
});

// Group by module
const byModule = {};
Object.keys(keyCounts).forEach(key => {
    const module = key.split('.')[0];
    if (!byModule[module]) {
        byModule[module] = [];
    }
    byModule[module].push({ key, count: keyCounts[key] });
});

console.log('\n\n📦 By Module (count of English strings):\n');
Object.entries(byModule)
    .sort((a, b) => b[1].length - a[1].length)
    .forEach(([module, keys]) => {
        console.log(`  ${module}: ${keys.length} strings`);
    });

