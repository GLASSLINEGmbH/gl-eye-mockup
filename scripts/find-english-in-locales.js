import fs from 'fs';
import path from 'path';
import { fileURLToPath } from 'url';

const __filename = fileURLToPath(import.meta.url);
const __dirname = path.dirname(__filename);

const LOCALES = ['de', 'en', 'ro', 'pl', 'bg', 'ru', 'fr', 'cs', 'it', 'ka'];
const NON_ENGLISH_LOCALES = LOCALES.filter(l => l !== 'en');

// Common English words/phrases that indicate untranslated content
const ENGLISH_INDICATORS = [
    /\b(Create|Create New|New|Add|Edit|Delete|Save|Cancel|Close|Confirm|Back|Next|Previous|Submit|Reset|Search|Filter|Clear|Apply|Export|Import|Upload|Download|Remove|Update|View|Show|Hide|Select|Choose|Pick|Manage|Settings|Options|Details|Information|Status|Active|Inactive|Pending|Loading|Success|Error|Warning|Info|Required|Optional|Default|Custom|All|None|Yes|No|OK|Actions|Actions|More|Less|Expand|Collapse)\b/gi,
    /\b(Showing|of|to|Page|per page|Total|Amount|Price|Quantity|Discount|Subtotal|VAT|Tax|Currency|Customer|Product|Item|Order|Offer|Invoice|Payment|Delivery|Shipping|Address|City|Country|State|Postal|Code|Phone|Email|Mobile|Fax|Website|Company|Name|First|Last|Title|Description|Notes|Message|Contact|Partner|User|Role|Permission|Department|Workspace|System|Category|Catalog|Pricing|Dashboard|Navigation|Profile|Logout|Language|Locale)\b/gi,
    /\b(No data|No results|No items|No products|No customers|No users|No categories|No systems|available|found|selected|created|updated|deleted|saved|loaded|failed|success|error|warning|info|confirmation)\b/gi,
];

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

// Check if a string contains English
function containsEnglish(str) {
    if (typeof str !== 'string') return false;
    
    // Check against common English patterns
    for (const pattern of ENGLISH_INDICATORS) {
        if (pattern.test(str)) {
            return true;
        }
    }
    
    // Check for common English sentence patterns
    const englishPatterns = [
        /^[A-Z][a-z]+ [a-z]+/, // Capitalized words followed by lowercase (English sentence start)
        /\b(is|are|was|were|has|have|had|will|would|should|could|can|may|might|do|does|did|get|got|go|went|come|came|see|saw|know|knew|think|thought|make|made|take|took|give|gave|find|found|use|used|work|worked|call|called|try|tried|ask|asked|need|needed|want|wanted|like|liked|look|looked|seem|seemed|feel|felt|become|became|leave|left|put|put|say|said|tell|told|help|helped|show|showed|play|played|run|ran|move|moved|live|lived|believe|believed|bring|brought|happen|happened|write|wrote|sit|sat|stand|stood|lose|lost|pay|paid|meet|met|include|included|continue|continued|set|set|learn|learned|change|changed|lead|led|understand|understood|watch|watched|follow|followed|stop|stopped|create|created|speak|spoke|read|read|allow|allowed|add|added|spend|spent|grow|grew|open|opened|walk|walked|win|won|offer|offered|remember|remembered|love|loved|consider|considered|appear|appeared|buy|bought|wait|waited|serve|served|die|died|send|sent|build|built|stay|stayed|fall|fell|cut|cut|reach|reached|kill|killed|raise|raised|pass|passed|sell|sold|decide|decided|return|returned|explain|explained|join|joined|provide|provided|develop|developed|carry|carried|break|broke|receive|received|agree|agreed|support|supported|hit|hit|produce|produced|eat|ate|cover|covered|catch|caught|draw|drew|choose|chose|cause|caused|pull|pulled|wish|wished|push|pushed|enter|entered|present|presented|close|closed|suppose|supposed|accept|accepted|save|saved|control|controlled|prepare|prepared|share|shared|suggest|suggested|finish|finished|examine|examined|discover|discovered|expect|expected|improve|improved|realize|realized|protect|protected|treat|treated|identify|identified|wonder|wondered|visit|visited|separate|separated|prevent|prevented|recognize|recognized|concern|concerned|claim|claimed|complete|completed|apply|applied|compare|compared|contain|contained|determine|determined|discuss|discussed|establish|established|indicate|indicated|involve|involved|maintain|maintained|obtain|obtained|occur|occurred|operate|operated|perform|performed|purchase|purchased|recognize|recognized|reduce|reduced|refer|referred|relate|related|remove|removed|replace|replaced|require|required|research|researched|respond|responded|reveal|revealed|seek|sought|select|selected|separate|separated|specify|specified|state|stated|succeed|succeeded|suffer|suffered|transform|transformed|transport|transported|treat|treated|understand|understood|vary|varied|view|viewed)\b/i,
    ];
    
    for (const pattern of englishPatterns) {
        if (pattern.test(str)) {
            return true;
        }
    }
    
    return false;
}

// Recursively find English strings in object
function findEnglishStrings(obj, path = '', results = []) {
    for (const [key, value] of Object.entries(obj)) {
        const currentPath = path ? `${path}.${key}` : key;
        
        if (typeof value === 'string') {
            // Skip if it's a placeholder reference
            if (value.includes('.') && value.match(/^[a-z]+\.[a-z.]+$/)) {
                continue;
            }
            
            if (containsEnglish(value)) {
                results.push({
                    path: currentPath,
                    value: value,
                });
            }
        } else if (typeof value === 'object' && value !== null && !Array.isArray(value)) {
            findEnglishStrings(value, currentPath, results);
        }
    }
    
    return results;
}

// Main function
function main() {
    const localesDir = path.join(__dirname, '../resources/js/locales');
    
    console.log('🔍 Scanning for English text in non-English locale files...\n');
    
    const allResults = {};
    
    NON_ENGLISH_LOCALES.forEach(locale => {
        const localeDir = path.join(localesDir, locale);
        if (!fs.existsSync(localeDir)) {
            return;
        }
        
        const results = [];
        const indexPath = path.join(localeDir, 'index.ts');
        
        if (!fs.existsSync(indexPath)) {
            return;
        }
        
        const indexContent = fs.readFileSync(indexPath, 'utf-8');
        const moduleMatches = indexContent.matchAll(/import\s+(\w+)\s+from\s+['"]\.\/(\w+)['"]/g);
        
        for (const match of moduleMatches) {
            const [, importName, fileName] = match;
            const modulePath = path.join(localeDir, `${fileName}.ts`);
            
            if (fs.existsSync(modulePath)) {
                const moduleObj = parseLocaleFile(modulePath);
                const englishStrings = findEnglishStrings(moduleObj, importName);
                results.push(...englishStrings);
            }
        }
        
        if (results.length > 0) {
            allResults[locale] = results;
        }
    });
    
    // Output results
    let totalCount = 0;
    Object.entries(allResults).forEach(([locale, results]) => {
        console.log(`\n${locale.toUpperCase()}: ${results.length} English strings found`);
        console.log('─'.repeat(60));
        
        // Group by module
        const byModule = {};
        results.forEach(r => {
            const module = r.path.split('.')[0];
            if (!byModule[module]) {
                byModule[module] = [];
            }
            byModule[module].push(r);
        });
        
        Object.entries(byModule).forEach(([module, moduleResults]) => {
            console.log(`\n  ${module}:`);
            moduleResults.slice(0, 10).forEach(r => {
                const key = r.path.replace(`${module}.`, '');
                const value = r.value.length > 50 ? r.value.substring(0, 50) + '...' : r.value;
                console.log(`    ${key}: "${value}"`);
            });
            if (moduleResults.length > 10) {
                console.log(`    ... and ${moduleResults.length - 10} more`);
            }
        });
        
        totalCount += results.length;
    });
    
    console.log(`\n\n📊 Total: ${totalCount} English strings found across ${Object.keys(allResults).length} locales`);
    
    // Save to file
    const outputPath = path.join(__dirname, '../english-strings-in-locales.json');
    fs.writeFileSync(outputPath, JSON.stringify(allResults, null, 2));
    console.log(`\n✅ Results saved to ${outputPath}`);
}

main();

