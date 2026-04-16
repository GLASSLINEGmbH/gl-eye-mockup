import fs from 'fs';
import path from 'path';
import { fileURLToPath } from 'url';

const __filename = fileURLToPath(import.meta.url);
const __dirname = path.dirname(__filename);

const LOCALES = ['de', 'en', 'ro', 'pl', 'bg', 'ru', 'fr', 'cs', 'it', 'ka'];

// Translation mappings - keys that should reference nested values
const KEY_MAPPINGS = {
    'common.showing': 'common.pagination.showing',
    'common.to': null, // Need to add this
    'common.of': 'common.pagination.of',
    'common.previous': 'common.pagination.previous',
    'common.next': 'common.pagination.next',
    'common.page': 'common.pagination.page',
    'common.name': 'common.labels.name',
    'common.actions': 'common.table.actions',
    'common.close': 'common.buttons.close',
    'common.save': 'common.buttons.save',
    'common.cancel': 'common.buttons.cancel',
    'common.edit': 'common.buttons.edit',
    'common.status': 'common.table.status',
    'common.loading': 'common.messages.loading',
    'common.updated': 'common.messages.updated',
    'common.clear': 'common.buttons.clear',
};

// Parse TypeScript file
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
    objStr = objStr.replace(/,(\s*[}\]])/g, '$1');

    try {
        return new Function('return ' + objStr)();
    } catch (e) {
        console.warn(`Could not parse ${filePath}: ${e.message}`);
        return {};
    }
}

// Get nested value
function getNestedValue(obj, path) {
    return path.split('.').reduce((current, key) => current?.[key], obj);
}

// Set nested value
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

// Delete nested value
function deleteNestedValue(obj, path) {
    const keys = path.split('.');
    const lastKey = keys.pop();
    const target = keys.reduce((current, key) => current?.[key], obj);
    if (target && target[lastKey] !== undefined) {
        delete target[lastKey];
    }
}

// Convert object to formatted TypeScript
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

// Fix translations for a locale
function fixLocale(locale) {
    const localesDir = path.join(__dirname, '../resources/js/locales');
    const localeDir = path.join(localesDir, locale);

    if (!fs.existsSync(localeDir)) {
        return;
    }

    const commonPath = path.join(localeDir, 'common.ts');
    if (!fs.existsSync(commonPath)) {
        return;
    }

    const common = parseLocaleFile(commonPath);
    let changed = false;

    // Fix placeholder values and duplicates
    Object.entries(KEY_MAPPINGS).forEach(([topKey, nestedPath]) => {
        const topValue = getNestedValue(common, topKey);

        if (topValue && typeof topValue === 'string' && topValue.startsWith('common.')) {
            // This is a placeholder, fix it
            if (nestedPath) {
                const nestedValue = getNestedValue(common, nestedPath);
                if (nestedValue) {
                    setNestedValue(common, topKey, nestedValue);
                    changed = true;
                }
            }
        } else if (topValue && nestedPath) {
            // Check if it's a duplicate - if nested value exists and matches, remove top-level
            const nestedValue = getNestedValue(common, nestedPath);
            if (nestedValue === topValue) {
                deleteNestedValue(common, topKey);
                changed = true;
            }
        }
    });

    // Add missing 'to' key for pagination if needed
    if (!common.pagination?.to && locale === 'en') {
        if (!common.pagination) common.pagination = {};
        common.pagination.to = 'to';
        changed = true;
    }

    // Fix other placeholder values
    if (common.labels?.systems === 'common.labels.systems') {
        common.labels.systems = 'Systems';
        changed = true;
    }

    if (common.labels?.location === 'common.labels.location') {
        common.labels.location = 'Location';
        changed = true;
    }

    if (common.labels?.description === 'common.labels.description') {
        common.labels.description = 'Description';
        changed = true;
    }

    if (changed) {
        writeLocaleFile(commonPath, common);
        console.log(`✅ Fixed ${locale}/common.ts`);
    }
}

// Main
function main() {
    console.log('🔧 Fixing translation values...\n');

    LOCALES.forEach(locale => {
        fixLocale(locale);
    });

    console.log('\n✅ Done!');
}

main();

