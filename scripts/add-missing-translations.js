import fs from 'fs';
import path from 'path';
import { fileURLToPath } from 'url';

const __filename = fileURLToPath(import.meta.url);
const __dirname = path.dirname(__filename);

const LOCALES = ['de', 'en', 'ro', 'pl', 'bg', 'ru', 'fr', 'cs', 'it', 'ka'];
const BASE_LOCALE = 'en';

// Filter out invalid keys (single characters, special chars, etc.)
function isValidKey(key) {
    if (!key || key.length < 2) return false;
    if (/^[^a-zA-Z]/.test(key)) return false; // Doesn't start with letter
    if (key.includes('/') || key.startsWith('_') || key === 'T' || key === ':') return false;
    if (key.includes('-click') || key.includes('-unbekannt')) return false; // Likely dynamic
    return true;
}

// Parse TypeScript file to get object
function parseLocaleFile(filePath) {
    if (!fs.existsSync(filePath)) {
        return {};
    }

    const content = fs.readFileSync(filePath, 'utf-8');
    const exportMatch = content.match(/export\s+default\s*(\{[\s\S]*\});?\s*$/);

    if (!exportMatch) {
        return {};
    }

    let objStr = exportMatch[1];
    // Remove trailing commas
    objStr = objStr.replace(/,(\s*[}\]])/g, '$1');

    try {
        const obj = new Function('return ' + objStr)();
        return obj;
    } catch (e) {
        console.warn(`Could not parse ${filePath}: ${e.message}`);
        return {};
    }
}

// Set nested value in object
function setNestedValue(obj, path, value) {
    const keys = path.split('.');
    const lastKey = keys.pop();
    const target = keys.reduce((current, key) => {
        if (!current[key] || typeof current[key] !== 'object') {
            current[key] = {};
        }
        return current[key];
    }, obj);
    target[lastKey] = value;
}

// Get nested value from object
function getNestedValue(obj, path) {
    return path.split('.').reduce((current, key) => current?.[key], obj);
}

// Convert object to formatted TypeScript string
function objectToTS(obj, indent = 0) {
    const indentStr = '    '.repeat(indent);
    const nextIndent = '    '.repeat(indent + 1);

    if (typeof obj !== 'object' || obj === null || Array.isArray(obj)) {
        return JSON.stringify(obj);
    }

    const entries = Object.entries(obj);
    if (entries.length === 0) {
        return '{}';
    }

    const lines = entries.map(([key, value]) => {
        const formattedKey = /^[a-zA-Z_$][a-zA-Z0-9_$]*$/.test(key) ? key : JSON.stringify(key);
        const formattedValue = typeof value === 'object' && value !== null && !Array.isArray(value)
            ? objectToTS(value, indent + 1)
            : JSON.stringify(value);
        return `${nextIndent}${formattedKey}: ${formattedValue},`;
    });

    return `{\n${lines.join('\n')}\n${indentStr}}`;
}

// Write locale file
function writeLocaleFile(filePath, obj) {
    const content = `export default ${objectToTS(obj)};\n`;
    fs.writeFileSync(filePath, content, 'utf-8');
}

// Main function
function main() {
    const analysisPath = path.join(__dirname, '../translation-analysis.json');
    const localesDir = path.join(__dirname, '../resources/js/locales');

    if (!fs.existsSync(analysisPath)) {
        console.error('❌ translation-analysis.json not found. Run extract-translations.js first.');
        process.exit(1);
    }

    const analysis = JSON.parse(fs.readFileSync(analysisPath, 'utf-8'));

    // Filter valid keys
    const validMissingKeys = {};
    Object.entries(analysis.missingKeys).forEach(([locale, keys]) => {
        validMissingKeys[locale] = keys.filter(isValidKey);
    });

    console.log('📝 Processing missing translations...\n');

    // Read base locale files
    const baseLocaleDir = path.join(localesDir, BASE_LOCALE);
    const baseModules = {};

    const indexContent = fs.readFileSync(path.join(baseLocaleDir, 'index.ts'), 'utf-8');
    const moduleMatches = indexContent.matchAll(/import\s+(\w+)\s+from\s+['"]\.\/(\w+)['"]/g);

    for (const match of moduleMatches) {
        const [, importName, fileName] = match;
        const modulePath = path.join(baseLocaleDir, `${fileName}.ts`);
        if (fs.existsSync(modulePath)) {
            baseModules[importName] = parseLocaleFile(modulePath);
        }
    }

    // Process each locale
    LOCALES.forEach(locale => {
        if (locale === BASE_LOCALE) return; // Skip base locale

        const localeDir = path.join(localesDir, locale);
        if (!fs.existsSync(localeDir)) {
            console.log(`⚠️  Skipping ${locale} - directory not found`);
            return;
        }

        const missing = validMissingKeys[locale] || [];
        if (missing.length === 0) {
            console.log(`✅ ${locale.toUpperCase()}: No missing translations`);
            return;
        }

        console.log(`📝 ${locale.toUpperCase()}: Adding ${missing.length} missing translations...`);

        // Read existing locale modules
        const localeModules = {};
        const indexContent = fs.readFileSync(path.join(localeDir, 'index.ts'), 'utf-8');
        const moduleMatches = indexContent.matchAll(/import\s+(\w+)\s+from\s+['"]\.\/(\w+)['"]/g);

        for (const match of moduleMatches) {
            const [, importName, fileName] = match;
            const modulePath = path.join(localeDir, `${fileName}.ts`);
            if (fs.existsSync(modulePath)) {
                localeModules[importName] = parseLocaleFile(modulePath);
            } else {
                localeModules[importName] = {};
            }
        }

        // Add missing keys (use English as fallback for now)
        let addedCount = 0;
        missing.forEach(key => {
            const [module, ...keyPath] = key.split('.');

            if (!localeModules[module]) {
                localeModules[module] = {};
            }

            // Check if key already exists
            if (getNestedValue(localeModules[module], keyPath.join('.')) === undefined) {
                // Get value from base locale or use key as placeholder
                const baseValue = getNestedValue(baseModules[module], keyPath.join('.')) || key;
                setNestedValue(localeModules[module], keyPath.join('.'), baseValue);
                addedCount++;
            }
        });

        // Write updated modules
        Object.entries(localeModules).forEach(([importName, moduleObj]) => {
            // Find the filename
            const indexContent = fs.readFileSync(path.join(localeDir, 'index.ts'), 'utf-8');
            const match = indexContent.match(new RegExp(`import\\s+${importName}\\s+from\\s+['"]\\./(\\w+)['"]`));
            if (match) {
                const fileName = match[1];
                const modulePath = path.join(localeDir, `${fileName}.ts`);
                writeLocaleFile(modulePath, moduleObj);
            }
        });

        console.log(`   ✅ Added ${addedCount} translations to ${locale.toUpperCase()}\n`);
    });

    console.log('✅ All missing translations have been added!');
    console.log('\n⚠️  Note: Translations use English as placeholder. Please review and translate manually.');
}

main();

