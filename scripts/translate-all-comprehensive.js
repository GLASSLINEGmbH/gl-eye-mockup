import fs from 'fs';
import path from 'path';
import { fileURLToPath } from 'url';

const __filename = fileURLToPath(import.meta.url);
const __dirname = path.dirname(__filename);

const LOCALES = ['de', 'en', 'ro', 'pl', 'bg', 'ru', 'fr', 'cs', 'it', 'ka'];
const NON_ENGLISH_LOCALES = LOCALES.filter(l => l !== 'en');

// Comprehensive translation dictionary
// This will be populated with translations as we process
const translations = {
    // Common UI strings
    'Required': { de: 'Erforderlich', ro: 'Obligatoriu', pl: 'Wymagane', bg: 'Задължително', ru: 'Обязательно', fr: 'Requis', cs: 'Povinné', it: 'Obbligatorio', ka: 'საჭიროა' },
    'Save': { de: 'Speichern', ro: 'Salvează', pl: 'Zapisz', bg: 'Запази', ru: 'Сохранить', fr: 'Enregistrer', cs: 'Uložit', it: 'Salva', ka: 'შენახვა' },
    'Cancel': { de: 'Abbrechen', ro: 'Anulează', pl: 'Anuluj', bg: 'Отказ', ru: 'Отмена', fr: 'Annuler', cs: 'Zrušit', it: 'Annulla', ka: 'გაუქმება' },
    'Edit': { de: 'Bearbeiten', ro: 'Editează', pl: 'Edytuj', bg: 'Редактирай', ru: 'Редактировать', fr: 'Modifier', cs: 'Upravit', it: 'Modifica', ka: 'რედაქტირება' },
    'Create': { de: 'Erstellen', ro: 'Creează', pl: 'Utwórz', bg: 'Създай', ru: 'Создать', fr: 'Créer', cs: 'Vytvořit', it: 'Crea', ka: 'შექმნა' },
    'Delete': { de: 'Löschen', ro: 'Șterge', pl: 'Usuń', bg: 'Изтрий', ru: 'Удалить', fr: 'Supprimer', cs: 'Smazat', it: 'Elimina', ka: 'წაშლა' },
    'Update': { de: 'Aktualisieren', ro: 'Actualizează', pl: 'Aktualizuj', bg: 'Актуализирай', ru: 'Обновить', fr: 'Mettre à jour', cs: 'Aktualizovat', it: 'Aggiorna', ka: 'განახლება' },
    'Close': { de: 'Schließen', ro: 'Închide', pl: 'Zamknij', bg: 'Затвори', ru: 'Закрыть', fr: 'Fermer', cs: 'Zavřít', it: 'Chiudi', ka: 'დახურვა' },
    'Confirm': { de: 'Bestätigen', ro: 'Confirmă', pl: 'Potwierdź', bg: 'Потвърди', ru: 'Подтвердить', fr: 'Confirmer', cs: 'Potvrdit', it: 'Conferma', ka: 'დადასტურება' },
    'Back': { de: 'Zurück', ro: 'Înapoi', pl: 'Wstecz', bg: 'Назад', ru: 'Назад', fr: 'Retour', cs: 'Zpět', it: 'Indietro', ka: 'უკან' },
    'Next': { de: 'Weiter', ro: 'Următorul', pl: 'Dalej', bg: 'Напред', ru: 'Далее', fr: 'Suivant', cs: 'Další', it: 'Avanti', ka: 'შემდეგი' },
    'Search': { de: 'Suchen', ro: 'Caută', pl: 'Szukaj', bg: 'Търси', ru: 'Поиск', fr: 'Rechercher', cs: 'Hledat', it: 'Cerca', ka: 'ძიება' },
    'Filter': { de: 'Filtern', ro: 'Filtrează', pl: 'Filtruj', bg: 'Филтрирай', ru: 'Фильтр', fr: 'Filtrer', cs: 'Filtrovat', it: 'Filtra', ka: 'ფილტრაცია' },
    'Clear': { de: 'Löschen', ro: 'Șterge', pl: 'Wyczyść', bg: 'Изчисти', ru: 'Очистить', fr: 'Effacer', cs: 'Vymazat', it: 'Cancella', ka: 'გასუფთავება' },
    'Apply': { de: 'Anwenden', ro: 'Aplică', pl: 'Zastosuj', bg: 'Приложи', ru: 'Применить', fr: 'Appliquer', cs: 'Použít', it: 'Applica', ka: 'გამოყენება' },
    'Export': { de: 'Exportieren', ro: 'Exportă', pl: 'Eksportuj', bg: 'Експортирай', ru: 'Экспорт', fr: 'Exporter', cs: 'Exportovat', it: 'Esporta', ka: 'ექსპორტი' },
    'Add': { de: 'Hinzufügen', ro: 'Adaugă', pl: 'Dodaj', bg: 'Добави', ru: 'Добавить', fr: 'Ajouter', cs: 'Přidat', it: 'Aggiungi', ka: 'დამატება' },
    'Remove': { de: 'Entfernen', ro: 'Elimină', pl: 'Usuń', bg: 'Премахни', ru: 'Удалить', fr: 'Retirer', cs: 'Odebrat', it: 'Rimuovi', ka: 'წაშლა' },
    'Name': { de: 'Name', ro: 'Nume', pl: 'Nazwa', bg: 'Име', ru: 'Имя', fr: 'Nom', cs: 'Název', it: 'Nome', ka: 'სახელი' },
    'Status': { de: 'Status', ro: 'Status', pl: 'Status', bg: 'Статус', ru: 'Статус', fr: 'Statut', cs: 'Stav', it: 'Stato', ka: 'სტატუსი' },
    'Active': { de: 'Aktiv', ro: 'Activ', pl: 'Aktywny', bg: 'Активен', ru: 'Активный', fr: 'Actif', cs: 'Aktivní', it: 'Attivo', ka: 'აქტიური' },
    'Inactive': { de: 'Inaktiv', ro: 'Inactiv', pl: 'Nieaktywny', bg: 'Неактивен', ru: 'Неактивный', fr: 'Inactif', cs: 'Neaktivní', it: 'Inattivo', ka: 'არააქტიური' },
    'Loading': { de: 'Lädt', ro: 'Se încarcă', pl: 'Ładowanie', bg: 'Зареждане', ru: 'Загрузка', fr: 'Chargement', cs: 'Načítání', it: 'Caricamento', ka: 'იტვირთება' },
    'Showing': { de: 'Zeige', ro: 'Afișare', pl: 'Wyświetlanie', bg: 'Показване', ru: 'Показано', fr: 'Affichage', cs: 'Zobrazení', it: 'Mostra', ka: 'ჩვენება' },
    'of': { de: 'von', ro: 'din', pl: 'z', bg: 'от', ru: 'из', fr: 'de', cs: 'z', it: 'di', ka: 'დან' },
    'to': { de: 'bis', ro: 'până la', pl: 'do', bg: 'до', ru: 'до', fr: 'à', cs: 'do', it: 'a', ka: 'მდე' },
    'Page': { de: 'Seite', ro: 'Pagina', pl: 'Strona', bg: 'Страница', ru: 'Страница', fr: 'Page', cs: 'Stránka', it: 'Pagina', ka: 'გვერდი' },
    'Previous': { de: 'Zurück', ro: 'Anterior', pl: 'Poprzednia', bg: 'Предишна', ru: 'Предыдущая', fr: 'Précédent', cs: 'Předchozí', it: 'Precedente', ka: 'წინა' },
    'Actions': { de: 'Aktionen', ro: 'Acțiuni', pl: 'Akcje', bg: 'Действия', ru: 'Действия', fr: 'Actions', cs: 'Akce', it: 'Azioni', ka: 'მოქმედებები' },
    'Details': { de: 'Details', ro: 'Detalii', pl: 'Szczegóły', bg: 'Детайли', ru: 'Детали', fr: 'Détails', cs: 'Detaily', it: 'Dettagli', ka: 'დეტალები' },
    'Information': { de: 'Information', ro: 'Informații', pl: 'Informacje', bg: 'Информация', ru: 'Информация', fr: 'Information', cs: 'Informace', it: 'Informazioni', ka: 'ინფორმაცია' },
    'Customer': { de: 'Kunde', ro: 'Client', pl: 'Klient', bg: 'Клиент', ru: 'Клиент', fr: 'Client', cs: 'Zákazník', it: 'Cliente', ka: 'კლიენტი' },
    'Product': { de: 'Produkt', ro: 'Produs', pl: 'Produkt', bg: 'Продукт', ru: 'Продукт', fr: 'Produit', cs: 'Produkt', it: 'Prodotto', ka: 'პროდუქტი' },
    'Price': { de: 'Preis', ro: 'Preț', pl: 'Cena', bg: 'Цена', ru: 'Цена', fr: 'Prix', cs: 'Cena', it: 'Prezzo', ka: 'ფასი' },
    'Currency': { de: 'Währung', ro: 'Monedă', pl: 'Waluta', bg: 'Валута', ru: 'Валюта', fr: 'Devise', cs: 'Měna', it: 'Valuta', ka: 'ვალუტა' },
    'Transport': { de: 'Transport', ro: 'Transport', pl: 'Transport', bg: 'Транспорт', ru: 'Транспорт', fr: 'Transport', cs: 'Doprava', it: 'Trasporto', ka: 'ტრანსპორტი' },
    'Subtotal': { de: 'Zwischensumme', ro: 'Subtotal', pl: 'Suma częściowa', bg: 'Междинна сума', ru: 'Промежуточная сумма', fr: 'Sous-total', cs: 'Mezisoučet', it: 'Subtotale', ka: 'ქვეჯამი' },
    'Total Amount': { de: 'Gesamtbetrag', ro: 'Suma totală', pl: 'Suma całkowita', bg: 'Обща сума', ru: 'Общая сумма', fr: 'Montant total', cs: 'Celková částka', it: 'Importo totale', ka: 'საერთო თანხა' },
    'Global Discount': { de: 'Gesamt-Rabatt', ro: 'Reducere globală', pl: 'Zniżka globalna', bg: 'Глобална отстъпка', ru: 'Глобальная скидка', fr: 'Remise globale', cs: 'Globální sleva', it: 'Sconto globale', ka: 'გლობალური ფასდაკლება' },
    'Select Products': { de: 'Produkte auswählen', ro: 'Selectează produse', pl: 'Wybierz produkty', bg: 'Избери продукти', ru: 'Выберите продукты', fr: 'Sélectionner les produits', cs: 'Vybrat produkty', it: 'Seleziona prodotti', ka: 'აირჩიეთ პროდუქტები' },
    'Choose products from this category': { de: 'Produkte aus dieser Kategorie wählen', ro: 'Alege produse din această categorie', pl: 'Wybierz produkty z tej kategorii', bg: 'Избери продукти от тази категория', ru: 'Выберите продукты из этой категории', fr: 'Choisir des produits de cette catégorie', cs: 'Vybrat produkty z této kategorie', it: 'Scegli prodotti da questa categoria', ka: 'აირჩიეთ პროდუქტები ამ კატეგორიიდან' },
    'Search products or SKU...': { de: 'Produkte oder SKU suchen...', ro: 'Caută produse sau SKU...', pl: 'Szukaj produktów lub SKU...', bg: 'Търси продукти или SKU...', ru: 'Поиск продуктов или SKU...', fr: 'Rechercher des produits ou SKU...', cs: 'Hledat produkty nebo SKU...', it: 'Cerca prodotti o SKU...', ka: 'ძიება პროდუქტების ან SKU...' },
    'No products found': { de: 'Keine Produkte gefunden', ro: 'Nu s-au găsit produse', pl: 'Nie znaleziono produktów', bg: 'Не са намерени продукти', ru: 'Продукты не найдены', fr: 'Aucun produit trouvé', cs: 'Produkty nenalezeny', it: 'Nessun prodotto trovato', ka: 'პროდუქტები არ მოიძებნა' },
    'Select System': { de: 'System auswählen', ro: 'Selectează sistem', pl: 'Wybierz system', bg: 'Избери система', ru: 'Выберите систему', fr: 'Sélectionner un système', cs: 'Vybrat systém', it: 'Seleziona sistema', ka: 'აირჩიეთ სისტემა' },
    'Choose a product system': { de: 'Produktsystem wählen', ro: 'Alege un sistem de produse', pl: 'Wybierz system produktów', bg: 'Избери система за продукти', ru: 'Выберите систему продуктов', fr: 'Choisir un système de produits', cs: 'Vybrat systém produktů', it: 'Scegli un sistema di prodotti', ka: 'აირჩიეთ პროდუქტის სისტემა' },
    'Select contact partners': { de: 'Ansprechpartner auswählen', ro: 'Selectează parteneri de contact', pl: 'Wybierz partnerów kontaktowych', bg: 'Избери контактни партньори', ru: 'Выберите контактных партнеров', fr: 'Sélectionner les partenaires de contact', cs: 'Vybrat kontaktní partnery', it: 'Seleziona partner di contatto', ka: 'აირჩიეთ საკონტაქტო პარტნიორები' },
    'Click to select': { de: 'Zum Auswählen klicken', ro: 'Click pentru a selecta', pl: 'Kliknij, aby wybrać', bg: 'Кликни за избор', ru: 'Нажмите для выбора', fr: 'Cliquer pour sélectionner', cs: 'Klikněte pro výběr', it: 'Clicca per selezionare', ka: 'დააჭირეთ ასარჩევად' },
    'Select a customer to start creating the offer.': { de: 'Wählen Sie einen Kunden aus, um mit der Angebotserstellung zu beginnen.', ro: 'Selectează un client pentru a începe crearea ofertei.', pl: 'Wybierz klienta, aby rozpocząć tworzenie oferty.', bg: 'Избери клиент, за да започнеш създаването на офертата.', ru: 'Выберите клиента, чтобы начать создание предложения.', fr: 'Sélectionnez un client pour commencer à créer l\'offre.', cs: 'Vyberte zákazníka pro zahájení vytváření nabídky.', it: 'Seleziona un cliente per iniziare a creare l\'offerta.', ka: 'აირჩიეთ კლიენტი შეთავაზების შექმნის დასაწყებად.' },
    'Search customer...': { de: 'Kunde suchen...', ro: 'Caută client...', pl: 'Szukaj klienta...', bg: 'Търси клиент...', ru: 'Поиск клиента...', fr: 'Rechercher un client...', cs: 'Hledat zákazníka...', it: 'Cerca cliente...', ka: 'კლიენტის ძიება...' },
    'No customer selected': { de: 'Kein Kunde ausgewählt', ro: 'Niciun client selectat', pl: 'Nie wybrano klienta', bg: 'Не е избран клиент', ru: 'Клиент не выбран', fr: 'Aucun client sélectionné', cs: 'Není vybrán zákazník', it: 'Nessun cliente selezionato', ka: 'კლიენტი არ არის არჩეული' },
    // Add more translations as needed...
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

// Translate string using dictionary
function translateString(str, locale) {
    if (typeof str !== 'string') return str;
    
    // Skip references
    if (str.includes('.') && str.match(/^[a-z]+\.[a-z.]+$/)) return str;
    
    // Check dictionary
    if (translations[str] && translations[str][locale]) {
        return translations[str][locale];
    }
    
    // Return original if no translation found
    return str;
}

// Main function
function main() {
    const localesDir = path.join(__dirname, '../resources/js/locales');
    const needsPath = path.join(__dirname, '../translation-needs.json');
    
    if (!fs.existsSync(needsPath)) {
        console.error('❌ translation-needs.json not found. Run final-comprehensive-translate.js first.');
        process.exit(1);
    }
    
    const translationNeeds = JSON.parse(fs.readFileSync(needsPath, 'utf-8'));
    
    console.log('🌍 Applying translations from dictionary...\n');
    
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
            
            const moduleObj = parseLocaleFile(modulePath);
            let translatedCount = 0;
            
            // Translate each string
            for (const { path: keyPath, english } of strings) {
                const translated = translateString(english, locale);
                
                if (translated !== english) {
                    setNestedValue(moduleObj, keyPath, translated);
                    translatedCount++;
                }
            }
            
            if (translatedCount > 0) {
                writeLocaleFile(modulePath, moduleObj);
                console.log(`   ✅ ${module}: Translated ${translatedCount}/${strings.length} strings`);
            } else {
                console.log(`   ⚠️  ${module}: No translations found in dictionary (${strings.length} strings need translation)`);
            }
        }
    }
    
    console.log('\n✅ Translation complete!');
    console.log('\n⚠️  Note: Some strings may still be in English if they were not in the dictionary.');
    console.log('   You may need to add more translations to the dictionary or use a translation service.');
}

main();

