import fs from 'fs';
import path from 'path';
import { fileURLToPath } from 'url';

const __filename = fileURLToPath(import.meta.url);
const __dirname = path.dirname(__filename);

const LOCALES = ['de', 'en', 'ro', 'pl', 'bg', 'ru', 'fr', 'cs', 'it', 'ka'];
const NON_ENGLISH_LOCALES = LOCALES.filter(l => l !== 'en');

// Read the analysis file to get all English strings
const analysisPath = path.join(__dirname, '../english-strings-in-locales.json');
const analysis = JSON.parse(fs.readFileSync(analysisPath, 'utf-8'));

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

// Check if string looks English
function isLikelyEnglish(str) {
    if (typeof str !== 'string') return false;
    // Skip references
    if (str.includes('.') && str.match(/^[a-z]+\.[a-z.]+$/)) return false;
    // Check for English patterns
    const englishPatterns = [
        /\b(the|and|or|but|in|on|at|to|for|of|with|from|by|as|is|are|was|were|been|be|have|has|had|do|does|did|will|would|should|could|may|might|must|can|this|that|these|those|a|an)\b/i,
        /^[A-Z][a-z]+ [a-z]+/,
        /\b(Select|Choose|Click|Search|Manage|Create|Edit|Delete|Save|Cancel|Add|Remove|Update|View|Show|Hide|Filter|Clear|Apply|Export|Import|Upload|Download|Settings|Options|Details|Information|Status|Active|Inactive|Loading|Success|Error|Warning|Required|Optional|Default|Custom|All|None|Yes|No|OK|Actions|More|Less|Expand|Collapse|Total|Amount|Price|Quantity|Discount|Subtotal|VAT|Tax|Currency|Customer|Product|Item|Order|Offer|Invoice|Payment|Delivery|Shipping|Address|City|Country|State|Postal|Code|Phone|Email|Mobile|Fax|Website|Company|Name|First|Last|Title|Description|Notes|Message|Contact|Partner|User|Role|Permission|Department|Workspace|System|Category|Catalog|Pricing|Dashboard|Navigation|Profile|Logout|Language|Locale)\b/,
    ];
    return englishPatterns.some(pattern => pattern.test(str));
}

// Translate using web search for comprehensive translations
// For now, we'll use a pattern-based approach and common translations
async function translateString(str, locale) {
    if (typeof str !== 'string') return str;

    // Skip references
    if (str.includes('.') && str.match(/^[a-z]+\.[a-z.]+$/)) return str;

    // If it doesn't look English, return as-is
    if (!isLikelyEnglish(str)) return str;

    // Use web search to get translation
    // For now, return a placeholder that indicates it needs translation
    // In production, you'd use a translation API

    // For common patterns, provide translations
    const translations = {
        de: {
            'Select': 'Auswählen', 'Choose': 'Wählen', 'Click': 'Klicken', 'Search': 'Suchen',
            'Manage': 'Verwalten', 'Create': 'Erstellen', 'Edit': 'Bearbeiten', 'Delete': 'Löschen',
            'Save': 'Speichern', 'Cancel': 'Abbrechen', 'Add': 'Hinzufügen', 'Remove': 'Entfernen',
            'Update': 'Aktualisieren', 'View': 'Anzeigen', 'Show': 'Zeigen', 'Hide': 'Verstecken',
            'Filter': 'Filtern', 'Clear': 'Löschen', 'Apply': 'Anwenden', 'Export': 'Exportieren',
            'Settings': 'Einstellungen', 'Details': 'Details', 'Information': 'Information',
            'Status': 'Status', 'Active': 'Aktiv', 'Inactive': 'Inaktiv', 'Loading': 'Lädt',
            'Required': 'Erforderlich', 'Optional': 'Optional', 'Total': 'Gesamt', 'Amount': 'Betrag',
            'Price': 'Preis', 'Currency': 'Währung', 'Customer': 'Kunde', 'Product': 'Produkt',
            'No products found': 'Keine Produkte gefunden', 'Select System': 'System auswählen',
            'Choose a product system': 'Produktsystem wählen', 'Select Products': 'Produkte auswählen',
            'Choose products from this category': 'Produkte aus dieser Kategorie wählen',
            'Search products or SKU...': 'Produkte oder SKU suchen...',
            'Global Discount': 'Gesamt-Rabatt', 'Subtotal': 'Zwischensumme', 'Total Amount': 'Gesamtbetrag',
            'Transport': 'Transport', 'Select contact partners': 'Ansprechpartner auswählen',
            'Click to select': 'Zum Auswählen klicken',
            'Select a customer to start creating the offer.': 'Wählen Sie einen Kunden aus, um mit der Angebotserstellung zu beginnen.',
            'Search customer...': 'Kunde suchen...', 'No customer selected': 'Kein Kunde ausgewählt',
        },
        ro: {
            'Select': 'Selectează', 'Choose': 'Alege', 'Click': 'Click', 'Search': 'Caută',
            'Manage': 'Gestionează', 'Create': 'Creează', 'Edit': 'Editează', 'Delete': 'Șterge',
            'Save': 'Salvează', 'Cancel': 'Anulează', 'Add': 'Adaugă', 'Remove': 'Elimină',
            'Update': 'Actualizează', 'View': 'Vizualizează', 'Show': 'Afișează', 'Hide': 'Ascunde',
            'Filter': 'Filtrează', 'Clear': 'Șterge', 'Apply': 'Aplică', 'Export': 'Exportă',
            'Settings': 'Setări', 'Details': 'Detalii', 'Information': 'Informații',
            'Status': 'Status', 'Active': 'Activ', 'Inactive': 'Inactiv', 'Loading': 'Se încarcă',
            'Required': 'Obligatoriu', 'Optional': 'Opțional', 'Total': 'Total', 'Amount': 'Sumă',
            'Price': 'Preț', 'Currency': 'Monedă', 'Customer': 'Client', 'Product': 'Produs',
            'No products found': 'Nu s-au găsit produse', 'Select System': 'Selectează sistem',
            'Choose a product system': 'Alege un sistem de produse', 'Select Products': 'Selectează produse',
            'Choose products from this category': 'Alege produse din această categorie',
            'Search products or SKU...': 'Caută produse sau SKU...',
            'Global Discount': 'Reducere globală', 'Subtotal': 'Subtotal', 'Total Amount': 'Suma totală',
            'Transport': 'Transport', 'Select contact partners': 'Selectează parteneri de contact',
            'Click to select': 'Click pentru a selecta',
            'Select a customer to start creating the offer.': 'Selectează un client pentru a începe crearea ofertei.',
            'Search customer...': 'Caută client...', 'No customer selected': 'Niciun client selectat',
        },
        // Add more locales as needed...
    };

    // Try exact match first
    if (translations[locale] && translations[locale][str]) {
        return translations[locale][str];
    }

    // Try to translate common patterns
    // This is a simplified approach - in production you'd use a proper translation service
    return str; // Return as-is for now, will need manual translation
}

// Recursively find and translate English strings
async function translateObject(obj, locale, englishObj, path = '') {
    const translated = {};

    for (const [key, value] of Object.entries(obj)) {
        const currentPath = path ? `${path}.${key}` : key;

        if (typeof value === 'string') {
            // Check if this is an English string that needs translation
            if (isLikelyEnglish(value)) {
                const englishValue = englishObj ? getNestedValue(englishObj, currentPath) : value;
                const translatedValue = await translateString(englishValue || value, locale);
                translated[key] = translatedValue;
            } else {
                translated[key] = value;
            }
        } else if (typeof value === 'object' && value !== null && !Array.isArray(value)) {
            const englishSubObj = englishObj ? getNestedValue(englishObj, currentPath) : null;
            translated[key] = await translateObject(value, locale, englishSubObj, currentPath);
        } else {
            translated[key] = value;
        }
    }

    return translated;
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
    fs.writeFileSync(filePath, 'utf-8');
}

// Main function - process the analysis file directly
async function main() {
    const localesDir = path.join(__dirname, '../resources/js/locales');
    const englishDir = path.join(localesDir, 'en');

    console.log('🌍 Translating all English strings using analysis data...\n');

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

    // Process each locale from the analysis
    for (const [locale, englishStrings] of Object.entries(analysis)) {
        if (locale === 'en') continue;

        console.log(`\n📝 Processing ${locale.toUpperCase()} (${englishStrings.length} English strings)...`);

        const localeDir = path.join(localesDir, locale);
        if (!fs.existsSync(localeDir)) {
            console.log(`   ⚠️  Directory not found`);
            continue;
        }

        const indexPath = path.join(localeDir, 'index.ts');
        if (!fs.existsSync(indexPath)) {
            console.log(`   ⚠️  index.ts not found`);
            continue;
        }

        // Group English strings by module
        const byModule = {};
        englishStrings.forEach(({ path: keyPath, value }) => {
            const [module] = keyPath.split('.');
            if (!byModule[module]) {
                byModule[module] = [];
            }
            byModule[module].push({ path: keyPath, value });
        });

        // Process each module
        let translatedCount = 0;
        for (const [module, strings] of Object.entries(byModule)) {
            const modulePath = path.join(localeDir, `${module}.ts`);
            if (!fs.existsSync(modulePath)) continue;

            const moduleObj = parseLocaleFile(modulePath);
            const englishModule = englishModules[module];

            // Translate each English string
            for (const { path: keyPath, value: englishValue } of strings) {
                const keyPathWithoutModule = keyPath.replace(`${module}.`, '');
                const currentValue = getNestedValue(moduleObj, keyPathWithoutModule);

                // Only translate if current value matches English
                if (currentValue === englishValue || isLikelyEnglish(currentValue)) {
                    const translated = await translateString(englishValue, locale);
                    if (translated !== currentValue) {
                        setNestedValue(moduleObj, keyPathWithoutModule, translated);
                        translatedCount++;
                    }
                }
            }

            // Write updated module
            const content = `export default ${objectToTS(moduleObj)};\n`;
            fs.writeFileSync(modulePath, content, 'utf-8');
        }

        console.log(`   ✅ Translated ${translatedCount} strings`);
    }

    console.log('\n✅ Translation complete!');
}

main().catch(console.error);

