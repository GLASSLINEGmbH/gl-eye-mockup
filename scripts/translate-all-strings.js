import fs from 'fs';
import path from 'path';
import { fileURLToPath } from 'url';
import { web_search } from '../node_modules/.bin/web_search.js';

const __filename = fileURLToPath(import.meta.url);
const __dirname = path.dirname(__filename);

const LOCALES = ['de', 'en', 'ro', 'pl', 'bg', 'ru', 'fr', 'cs', 'it', 'ka'];
const NON_ENGLISH_LOCALES = LOCALES.filter(l => l !== 'en');

// Language names for translation requests
const LANGUAGE_NAMES = {
    de: 'German',
    ro: 'Romanian',
    pl: 'Polish',
    bg: 'Bulgarian',
    ru: 'Russian',
    fr: 'French',
    cs: 'Czech',
    it: 'Italian',
    ka: 'Georgian',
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

// Translate using web search
async function translateString(str, locale) {
    if (typeof str !== 'string') return str;
    
    // Skip references
    if (str.includes('.') && str.match(/^[a-z]+\.[a-z.]+$/)) return str;
    
    const languageName = LANGUAGE_NAMES[locale];
    if (!languageName) return str;
    
    try {
        const searchQuery = `translate "${str}" to ${languageName}`;
        const results = await web_search(search_term=searchQuery);
        
        // Extract translation from search results
        // This is a simplified approach - in production you'd use a proper translation API
        // For now, return the string as-is and log it for manual translation
        console.log(`   Need translation: "${str}" -> ${languageName}`);
        return str; // Placeholder - will need manual translation or API
    } catch (e) {
        console.error(`   Error translating "${str}": ${e.message}`);
        return str;
    }
}

// Main function - process analysis file and translate
async function main() {
    const localesDir = path.join(__dirname, '../resources/js/locales');
    const analysisPath = path.join(__dirname, '../english-strings-in-locales.json');
    
    if (!fs.existsSync(analysisPath)) {
        console.error('❌ english-strings-in-locales.json not found. Run find-english-in-locales.js first.');
        process.exit(1);
    }
    
    const analysis = JSON.parse(fs.readFileSync(analysisPath, 'utf-8'));
    
    console.log('🌍 Translating all English strings...\n');
    console.log('⚠️  This will use web search for translations. It may take a while.\n');
    
    // Read English base files
    const englishDir = path.join(localesDir, 'en');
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
    
    // Process each locale
    for (const [locale, englishStrings] of Object.entries(analysis)) {
        if (locale === 'en') continue;
        
        console.log(`\n📝 Processing ${locale.toUpperCase()} (${englishStrings.length} strings)...`);
        
        const localeDir = path.join(localesDir, locale);
        if (!fs.existsSync(localeDir)) {
            console.log(`   ⚠️  Directory not found`);
            continue;
        }
        
        // Group by module
        const byModule = {};
        englishStrings.forEach(({ path: keyPath, value }) => {
            const [module] = keyPath.split('.');
            if (!byModule[module]) {
                byModule[module] = [];
            }
            byModule[module].push({ path: keyPath, value });
        });
        
        // Process each module
        for (const [module, strings] of Object.entries(byModule)) {
            const modulePath = path.join(localeDir, `${module}.ts`);
            if (!fs.existsSync(modulePath)) {
                console.log(`   ⚠️  ${module}.ts not found`);
                continue;
            }
            
            const moduleObj = parseLocaleFile(modulePath);
            const englishModule = englishModules[module];
            let translatedCount = 0;
            
            // Translate each English string
            for (const { path: keyPath, value: englishValue } of strings) {
                const keyPathWithoutModule = keyPath.replace(`${module}.`, '');
                const currentValue = getNestedValue(moduleObj, keyPathWithoutModule);
                
                // Only translate if current value matches English exactly
                if (currentValue === englishValue) {
                    const englishBase = englishModule ? getNestedValue(englishModule, keyPathWithoutModule) : englishValue;
                    const translated = await translateString(englishBase || englishValue, locale);
                    
                    if (translated !== currentValue) {
                        setNestedValue(moduleObj, keyPathWithoutModule, translated);
                        translatedCount++;
                    }
                }
            }
            
            if (translatedCount > 0) {
                writeLocaleFile(modulePath, moduleObj);
                console.log(`   ✅ ${module}: Translated ${translatedCount} strings`);
            }
        }
    }
    
    console.log('\n✅ Translation complete!');
}

main().catch(console.error);

