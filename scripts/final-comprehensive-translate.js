import fs from 'fs';
import path from 'path';
import { fileURLToPath } from 'url';

const __filename = fileURLToPath(import.meta.url);
const __dirname = path.dirname(__filename);

const LOCALES = ['de', 'en', 'ro', 'pl', 'bg', 'ru', 'fr', 'cs', 'it', 'ka'];
const NON_ENGLISH_LOCALES = LOCALES.filter(l => l !== 'en');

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

// Recursively walk object and translate English strings
function translateObjectRecursive(obj, englishObj, locale, path = '', translations = {}) {
    for (const [key, value] of Object.entries(obj)) {
        const currentPath = path ? `${path}.${key}` : key;
        const englishValue = englishObj ? getNestedValue(englishObj, currentPath) : null;
        
        if (typeof value === 'string') {
            // Skip references
            if (value.includes('.') && value.match(/^[a-z]+\.[a-z.]+$/)) {
                continue;
            }
            
            // If current value matches English exactly, it needs translation
            if (englishValue && value === englishValue) {
                const translationKey = `${locale}:${englishValue}`;
                if (translations[translationKey]) {
                    setNestedValue(obj, currentPath, translations[translationKey]);
                }
            }
        } else if (typeof value === 'object' && value !== null && !Array.isArray(value)) {
            const englishSubObj = englishObj ? getNestedValue(englishObj, currentPath) : null;
            translateObjectRecursive(value, englishSubObj, locale, currentPath, translations);
        }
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

// Main function
async function main() {
    const localesDir = path.join(__dirname, '../resources/js/locales');
    const englishDir = path.join(localesDir, 'en');
    
    console.log('🌍 Comprehensive Translation Script');
    console.log('📝 This script will translate all English strings in non-English locale files\n');
    console.log('⚠️  Note: This requires a translation dictionary or API.');
    console.log('   For now, this script will identify all strings that need translation.\n');
    
    // Read English base files
    const englishModules = {};
    const englishIndexPath = path.join(englishDir, 'index.ts');
    const englishIndexContent = fs.readFileSync(englishIndexPath, 'utf-8');
    const englishModuleMatches = englishIndexContent.matchAll(/import\s+(\w+)\s+from\s+['"]\.\/(\w+)['"]/g);
    
    for (const match of englishModuleMatches) {
        const [, importName, fileName] = match;
        const modulePath = path.join(englishDir, `${fileName}.ts`);
        if (fs.existsSync(modulePath)) {
            englishModules[importName] = parseLocaleFile(modulePath);
        }
    }
    
    // Collect all English strings that need translation
    const translationNeeds = {};
    
    NON_ENGLISH_LOCALES.forEach(locale => {
        const localeDir = path.join(localesDir, locale);
        if (!fs.existsSync(localeDir)) return;
        
        const indexPath = path.join(localeDir, 'index.ts');
        if (!fs.existsSync(indexPath)) return;
        
        const indexContent = fs.readFileSync(indexPath, 'utf-8');
        const moduleMatches = indexContent.matchAll(/import\s+(\w+)\s+from\s+['"]\.\/(\w+)['"]/g);
        
        translationNeeds[locale] = {};
        
        for (const match of moduleMatches) {
            const [, importName, fileName] = match;
            const modulePath = path.join(localeDir, `${fileName}.ts`);
            if (!fs.existsSync(modulePath)) continue;
            
            const moduleObj = parseLocaleFile(modulePath);
            const englishModule = englishModules[importName];
            if (!englishModule) continue;
            
            // Find all strings that match English
            const needsTranslation = [];
            function findMatches(obj, engObj, path = '') {
                for (const [key, value] of Object.entries(obj)) {
                    const currentPath = path ? `${path}.${key}` : key;
                    const engValue = getNestedValue(engObj, currentPath);
                    
                    if (typeof value === 'string' && engValue === value) {
                        if (!value.includes('.') || !value.match(/^[a-z]+\.[a-z.]+$/)) {
                            needsTranslation.push({
                                path: currentPath,
                                english: engValue,
                            });
                        }
                    } else if (typeof value === 'object' && value !== null && !Array.isArray(value)) {
                        const engSubObj = getNestedValue(engObj, currentPath);
                        if (engSubObj) {
                            findMatches(value, engSubObj, currentPath);
                        }
                    }
                }
            }
            
            findMatches(moduleObj, englishModule);
            if (needsTranslation.length > 0) {
                translationNeeds[locale][importName] = needsTranslation;
            }
        }
    });
    
    // Save translation needs to file
    const needsPath = path.join(__dirname, '../translation-needs.json');
    fs.writeFileSync(needsPath, JSON.stringify(translationNeeds, null, 2));
    
    console.log('📊 Translation Needs Summary:');
    let total = 0;
    Object.entries(translationNeeds).forEach(([locale, modules]) => {
        const count = Object.values(modules).reduce((sum, arr) => sum + arr.length, 0);
        total += count;
        console.log(`   ${locale.toUpperCase()}: ${count} strings`);
    });
    console.log(`\n   Total: ${total} strings need translation`);
    console.log(`\n✅ Translation needs saved to: ${needsPath}`);
    console.log('\n💡 Next steps:');
    console.log('   1. Review translation-needs.json');
    console.log('   2. Use a translation service (Google Translate API, DeepL, etc.)');
    console.log('   3. Or use the translation tools mentioned in the web search results');
    console.log('   4. Apply translations using the apply-translations.js script');
}

main().catch(console.error);

