import fs from 'fs';
import path from 'path';
import { fileURLToPath } from 'url';

const __filename = fileURLToPath(import.meta.url);
const __dirname = path.dirname(__filename);

const LOCALES = ['de', 'en', 'ro', 'pl', 'bg', 'ru', 'fr', 'cs', 'it', 'ka'];
const BASE_LOCALE = 'en';

// Filter out invalid keys
function isValidKey(key) {
    if (!key || key.length < 2) return false;
    if (/^[^a-zA-Z]/.test(key)) return false;
    if (key.includes('/') || key.startsWith('_') || key === 'T' || key === ':') return false;
    if (key.includes('-click') || key.includes('-unbekannt')) return false;
    if (key === 'prev' || key === 'next' || key === 'confirm' || key === 'export' || key === 'create' || key === 'name' || key === 'status' || key === 'add' || key === 'save' || key === 'cancel' || key === 'email') {
        // These are likely meant to be in a namespace, skip standalone
        return false;
    }
    return true;
}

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
        const indexPath = path.join(localeDir, 'index.ts');
        
        if (!fs.existsSync(indexPath)) {
            console.log(`⚠️  ${locale}/index.ts not found`);
            return;
        }
        
        const indexContent = fs.readFileSync(indexPath, 'utf-8');
        const moduleMatches = indexContent.matchAll(/import\s+(\w+)\s+from\s+['"]\.\/(\w+)['"]/g);
        
        const moduleFileMap = {};
        for (const match of moduleMatches) {
            const [, importName, fileName] = match;
            moduleFileMap[importName] = fileName;
            const modulePath = path.join(localeDir, `${fileName}.ts`);
            if (fs.existsSync(modulePath)) {
                localeModules[importName] = parseLocaleFile(modulePath);
            } else {
                localeModules[importName] = {};
            }
        }
        
        // Check if offers module exists, if not create it
        if (!localeModules.offers && baseModules.offers) {
            localeModules.offers = {};
            // Add to index.ts if not there
            if (!indexContent.includes('import offers')) {
                const newImport = "import offers from './offers';\n";
                const exportMatch = indexContent.match(/export default \{/);
                if (exportMatch) {
                    let newContent = indexContent;
                    // Add import before export
                    newContent = newContent.replace(/export default \{/, `${newImport}export default {`);
                    // Add to exports
                    newContent = newContent.replace(/(\s+)(pricing,)/, `$1offers,\n$1$2`);
                    fs.writeFileSync(indexPath, newContent, 'utf-8');
                }
            }
            moduleFileMap.offers = 'offers';
        }
        
        // Add missing keys
        let addedCount = 0;
        missing.forEach(key => {
            const [module, ...keyPath] = key.split('.');
            
            if (!localeModules[module]) {
                if (baseModules[module]) {
                    localeModules[module] = {};
                    // Create the file if it doesn't exist
                    if (!moduleFileMap[module]) {
                        moduleFileMap[module] = module;
                        // Add to index.ts
                        const indexContent = fs.readFileSync(indexPath, 'utf-8');
                        const newImport = `import ${module} from './${module}';\n`;
                        let newContent = indexContent;
                        newContent = newContent.replace(/export default \{/, `${newImport}export default {`);
                        // Find last import to add after
                        const lastImportMatch = newContent.match(/(import \w+ from '\.\/\w+';)/g);
                        if (lastImportMatch) {
                            const lastImport = lastImportMatch[lastImportMatch.length - 1];
                            newContent = newContent.replace(lastImport, `${lastImport}\n${newImport.trim()}`);
                        }
                        // Add to exports - find the pattern and add before closing
                        const exportObjMatch = newContent.match(/export default \{([\s\S]*)\};/);
                        if (exportObjMatch) {
                            const exports = exportObjMatch[1];
                            const lastExport = exports.trim().split(',').pop().trim();
                            newContent = newContent.replace(
                                new RegExp(`(\\s+)${lastExport.replace(/[.*+?^${}()|[\]\\]/g, '\\$&')},`),
                                `$1${lastExport},\n$1${module},`
                            );
                        }
                        fs.writeFileSync(indexPath, newContent, 'utf-8');
                    }
                } else {
                    return; // Skip if base module doesn't exist
                }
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
            const fileName = moduleFileMap[importName];
            if (fileName) {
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

