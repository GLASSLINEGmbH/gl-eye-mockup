import fs from 'fs';
import path from 'path';
import { fileURLToPath } from 'url';

const __filename = fileURLToPath(import.meta.url);
const __dirname = path.dirname(__filename);

// Supported locales
const LOCALES = ['de', 'en', 'ro', 'pl', 'bg', 'ru', 'fr', 'cs', 'it', 'ka'];

// Extract translation keys from Vue files
function extractTranslationKeys(vueContent) {
    const keys = new Set();

    // Match t('key') or t("key") patterns - handle both single and double quotes
    const pattern = /t\(['"`]([^'"`]+)['"`]\)/g;

    let match;
    while ((match = pattern.exec(vueContent)) !== null) {
        const key = match[1].trim();
        // Skip template literals and dynamic keys
        if (key && !key.includes('${') && !key.includes('`')) {
            keys.add(key);
        }
    }

    return Array.from(keys);
}

// Recursively find all Vue files
function findVueFiles(dir, fileList = []) {
    if (!fs.existsSync(dir)) {
        return fileList;
    }

    const files = fs.readdirSync(dir);

    files.forEach(file => {
        const filePath = path.join(dir, file);
        try {
            const stat = fs.statSync(filePath);

            if (stat.isDirectory() && !filePath.includes('node_modules') && !filePath.includes('.git')) {
                findVueFiles(filePath, fileList);
            } else if (file.endsWith('.vue')) {
                fileList.push(filePath);
            }
        } catch (e) {
            // Skip files we can't access
        }
    });

    return fileList;
}

// Parse TypeScript locale file to extract object structure
function parseLocaleFile(filePath) {
    if (!fs.existsSync(filePath)) {
        return {};
    }

    const content = fs.readFileSync(filePath, 'utf-8');

    // Extract the default export object
    const exportMatch = content.match(/export\s+default\s*(\{[\s\S]*\});?\s*$/);

    if (!exportMatch) {
        return {};
    }

    // Convert TypeScript object to JavaScript-compatible string
    let objStr = exportMatch[1];

    // Remove TypeScript-specific syntax that would break evaluation
    // Remove trailing commas before closing braces/brackets
    objStr = objStr.replace(/,(\s*[}\]])/g, '$1');

    // Try to evaluate the object
    try {
        // Use Function constructor to safely evaluate
        const obj = new Function('return ' + objStr)();
        return flattenObject(obj);
    } catch (e) {
        // If evaluation fails, try a manual parsing approach
        console.warn(`Could not parse ${filePath} with eval, trying manual parse: ${e.message}`);
        return parseObjectManually(content);
    }
}

// Manual parsing fallback - extract keys using regex
function parseObjectManually(content) {
    const result = {};

    // Match key-value pairs, handling nested objects
    // This is a simplified parser that extracts top-level and nested keys
    const keyValuePattern = /(['"]?)(\w+)\1\s*:\s*([^,}\]]+)/g;
    let match;

    while ((match = keyValuePattern.exec(content)) !== null) {
        const key = match[2];
        const value = match[3].trim();

        // Check if it's a nested object
        if (value.startsWith('{')) {
            // This is a nested object, we'll handle it recursively
            // For now, just mark it as existing
            result[key] = {};
        } else {
            // Simple value
            result[key] = value.replace(/['"]/g, '');
        }
    }

    return flattenObject(result);
}

// Flatten nested object to dot notation keys
function flattenObject(obj, prefix = '', result = {}) {
    for (const key in obj) {
        if (obj.hasOwnProperty(key)) {
            const newKey = prefix ? `${prefix}.${key}` : key;
            if (typeof obj[key] === 'object' && obj[key] !== null && !Array.isArray(obj[key])) {
                flattenObject(obj[key], newKey, result);
            } else {
                result[newKey] = obj[key];
            }
        }
    }
    return result;
}

// Get all keys from a locale directory
function getAllLocaleKeys(localeDir) {
    const keys = {};
    const indexPath = path.join(localeDir, 'index.ts');

    if (!fs.existsSync(indexPath)) {
        return keys;
    }

    const indexContent = fs.readFileSync(indexPath, 'utf-8');

    // Extract module imports
    const moduleMatches = indexContent.matchAll(/import\s+(\w+)\s+from\s+['"]\.\/(\w+)['"]/g);

    for (const match of moduleMatches) {
        const [, importName, fileName] = match;
        const modulePath = path.join(localeDir, `${fileName}.ts`);

        if (fs.existsSync(modulePath)) {
            const moduleKeys = parseLocaleFile(modulePath);
            // Add module prefix to all keys
            for (const [key, value] of Object.entries(moduleKeys)) {
                keys[`${importName}.${key}`] = value;
            }
        }
    }

    return keys;
}

// Main function
function main() {
    const vueDir = path.join(__dirname, '../resources/js');
    const localesDir = path.join(__dirname, '../resources/js/locales');

    console.log('🔍 Scanning Vue files for translation keys...');
    const vueFiles = findVueFiles(vueDir);
    console.log(`Found ${vueFiles.length} Vue files`);

    const allKeys = new Set();

    vueFiles.forEach(file => {
        try {
            const content = fs.readFileSync(file, 'utf-8');
            const keys = extractTranslationKeys(content);
            keys.forEach(key => allKeys.add(key));
        } catch (e) {
            console.warn(`Could not read ${file}: ${e.message}`);
        }
    });

    console.log(`\n📝 Found ${allKeys.size} unique translation keys`);

    // Read all locale files
    const localeData = {};
    const missingKeys = {};

    LOCALES.forEach(locale => {
        const localePath = path.join(localesDir, locale);

        if (!fs.existsSync(localePath)) {
            console.log(`⚠️  Locale ${locale} directory not found`);
            return;
        }

        const translations = getAllLocaleKeys(localePath);
        localeData[locale] = translations;

        // Check for missing keys
        const missing = [];
        allKeys.forEach(key => {
            if (!translations[key]) {
                missing.push(key);
            }
        });

        if (missing.length > 0) {
            missingKeys[locale] = missing;
        }
    });

    // Output results
    console.log('\n📊 Missing Translation Keys by Locale:');
    let totalMissing = 0;
    Object.entries(missingKeys).forEach(([locale, keys]) => {
        console.log(`\n${locale.toUpperCase()}: ${keys.length} missing keys`);
        keys.slice(0, 20).forEach(key => console.log(`  - ${key}`));
        if (keys.length > 20) {
            console.log(`  ... and ${keys.length - 20} more`);
        }
        totalMissing += keys.length;
    });

    if (totalMissing === 0) {
        console.log('\n✅ All translation keys are present in all locales!');
    }

    // Save results to JSON for further processing
    const output = {
        totalKeys: allKeys.size,
        missingKeys,
        allKeys: Array.from(allKeys).sort(),
        localeData: Object.fromEntries(
            Object.entries(localeData).map(([locale, data]) => [
                locale,
                Object.keys(data).sort()
            ])
        ),
    };

    const outputPath = path.join(__dirname, '../translation-analysis.json');
    fs.writeFileSync(outputPath, JSON.stringify(output, null, 2));

    console.log(`\n✅ Analysis complete! Results saved to ${outputPath}`);
    console.log(`\nTotal missing translations: ${totalMissing}`);
}

main();
