import fs from 'fs';
import path from 'path';
import { fileURLToPath } from 'url';

const __filename = fileURLToPath(import.meta.url);
const __dirname = path.dirname(__filename);

const LOCALES = ['de', 'en', 'ro', 'pl', 'bg', 'ru', 'fr', 'cs', 'it', 'ka'];
const NON_ENGLISH_LOCALES = LOCALES.filter(l => l !== 'en');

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

// Translate string using web search
async function translateString(str, locale) {
    const languageName = LANGUAGE_NAMES[locale];
    if (!languageName) return str;
    
    // Use web search to translate
    const searchQuery = `translate "${str}" to ${languageName} professional business software context`;
    
    try {
        // Import web_search dynamically
        const { web_search } = await import('../node_modules/.bin/web_search.js');
        const results = await web_search({ search_term: searchQuery });
        
        // Extract translation from results
        // Look for the translation in the results
        const translationMatch = results.match(new RegExp(`"([^"]+)"\\s+in\\s+${languageName}`, 'i')) ||
                                 results.match(new RegExp(`${languageName}:\\s*"([^"]+)"`, 'i'));
        
        if (translationMatch && translationMatch[1]) {
            return translationMatch[1];
        }
        
        // Fallback: return original
        return str;
    } catch (e) {
        console.error(`   Error translating "${str}": ${e.message}`);
        return str;
    }
}

// Main function
async function main() {
    const localesDir = path.join(__dirname, '../resources/js/locales');
    const needsPath = path.join(__dirname, '../translation-needs.json');
    
    if (!fs.existsSync(needsPath)) {
        console.error('❌ translation-needs.json not found. Run final-comprehensive-translate.js first.');
        process.exit(1);
    }
    
    const translationNeeds = JSON.parse(fs.readFileSync(needsPath, 'utf-8'));
    
    console.log('🌍 Applying translations...\n');
    console.log('⚠️  This will use web search for each string. It may take a while.\n');
    
    // Process each locale
    for (const [locale, modules] of Object.entries(translationNeeds)) {
        console.log(`\n📝 Processing ${locale.toUpperCase()}...`);
        
        const localeDir = path.join(localesDir, locale);
        if (!fs.existsSync(localeDir)) {
            console.log(`   ⚠️  Directory not found`);
            continue;
        }
        
        // Process each module
        for (const [module, strings] of Object.entries(modules)) {
            const modulePath = path.join(localeDir, `${module}.ts`);
            if (!fs.existsSync(modulePath)) {
                console.log(`   ⚠️  ${module}.ts not found`);
                continue;
            }
            
            console.log(`   📦 ${module}: ${strings.length} strings`);
            
            const moduleObj = parseLocaleFile(modulePath);
            let translatedCount = 0;
            
            // Translate each string
            for (const { path: keyPath, english } of strings) {
                const translated = await translateString(english, locale);
                
                if (translated !== english) {
                    setNestedValue(moduleObj, keyPath, translated);
                    translatedCount++;
                    console.log(`      ✓ ${keyPath}: "${english}" -> "${translated}"`);
                }
                
                // Small delay to avoid rate limits
                await new Promise(resolve => setTimeout(resolve, 500));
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

