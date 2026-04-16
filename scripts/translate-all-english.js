import fs from 'fs';
import path from 'path';
import { fileURLToPath } from 'url';

const __filename = fileURLToPath(import.meta.url);
const __dirname = path.dirname(__filename);

const LOCALES = ['de', 'en', 'ro', 'pl', 'bg', 'ru', 'fr', 'cs', 'it', 'ka'];
const NON_ENGLISH_LOCALES = LOCALES.filter(l => l !== 'en');

// Translation mappings for common terms
const COMMON_TRANSLATIONS = {
    de: {
        'Required': 'Erforderlich',
        'Save': 'Speichern',
        'Cancel': 'Abbrechen',
        'Edit': 'Bearbeiten',
        'Create': 'Erstellen',
        'Delete': 'Löschen',
        'Update': 'Aktualisieren',
        'Close': 'Schließen',
        'Confirm': 'Bestätigen',
        'Back': 'Zurück',
        'Next': 'Weiter',
        'Submit': 'Absenden',
        'Reset': 'Zurücksetzen',
        'Search': 'Suchen',
        'Filter': 'Filtern',
        'Clear': 'Löschen',
        'Apply': 'Anwenden',
        'Export': 'Exportieren',
        'Add': 'Hinzufügen',
        'Remove': 'Entfernen',
        'Name': 'Name',
        'Status': 'Status',
        'Active': 'Aktiv',
        'Inactive': 'Inaktiv',
        'Loading': 'Lädt',
        'Showing': 'Zeige',
        'of': 'von',
        'to': 'bis',
        'Page': 'Seite',
        'Previous': 'Zurück',
        'Actions': 'Aktionen',
        'Details': 'Details',
        'Information': 'Information',
        'Customer': 'Kunde',
        'Product': 'Produkt',
        'Price': 'Preis',
        'Currency': 'Währung',
        'Transport': 'Transport',
        'Subtotal': 'Zwischensumme',
        'Total Amount': 'Gesamtbetrag',
        'Global Discount': 'Gesamt-Rabatt',
        'Select Products': 'Produkte auswählen',
        'Choose products from this category': 'Produkte aus dieser Kategorie wählen',
        'Search products or SKU...': 'Produkte oder SKU suchen...',
        'No products found': 'Keine Produkte gefunden',
        'Select System': 'System auswählen',
        'Choose a product system': 'Produktsystem wählen',
        'Select contact partners': 'Ansprechpartner auswählen',
        'Click to select': 'Zum Auswählen klicken',
        'Select a customer to start creating the offer.': 'Wählen Sie einen Kunden aus, um mit der Angebotserstellung zu beginnen.',
        'Search customer...': 'Kunde suchen...',
        'No customer selected': 'Kein Kunde ausgewählt',
    },
    ro: {
        'Required': 'Obligatoriu',
        'Save': 'Salvează',
        'Cancel': 'Anulează',
        'Edit': 'Editează',
        'Create': 'Creează',
        'Delete': 'Șterge',
        'Update': 'Actualizează',
        'Close': 'Închide',
        'Confirm': 'Confirmă',
        'Back': 'Înapoi',
        'Next': 'Următorul',
        'Submit': 'Trimite',
        'Reset': 'Resetează',
        'Search': 'Caută',
        'Filter': 'Filtrează',
        'Clear': 'Șterge',
        'Apply': 'Aplică',
        'Export': 'Exportă',
        'Add': 'Adaugă',
        'Remove': 'Elimină',
        'Name': 'Nume',
        'Status': 'Status',
        'Active': 'Activ',
        'Inactive': 'Inactiv',
        'Loading': 'Se încarcă',
        'Showing': 'Afișare',
        'of': 'din',
        'to': 'până la',
        'Page': 'Pagina',
        'Previous': 'Anterior',
        'Actions': 'Acțiuni',
        'Details': 'Detalii',
        'Information': 'Informații',
        'Customer': 'Client',
        'Product': 'Produs',
        'Price': 'Preț',
        'Currency': 'Monedă',
        'Transport': 'Transport',
        'Subtotal': 'Subtotal',
        'Total Amount': 'Suma totală',
        'Global Discount': 'Reducere globală',
        'Select Products': 'Selectează produse',
        'Choose products from this category': 'Alege produse din această categorie',
        'Search products or SKU...': 'Caută produse sau SKU...',
        'No products found': 'Nu s-au găsit produse',
        'Select System': 'Selectează sistem',
        'Choose a product system': 'Alege un sistem de produse',
        'Select contact partners': 'Selectează parteneri de contact',
        'Click to select': 'Click pentru a selecta',
        'Select a customer to start creating the offer.': 'Selectează un client pentru a începe crearea ofertei.',
        'Search customer...': 'Caută client...',
        'No customer selected': 'Niciun client selectat',
    },
    pl: {
        'Required': 'Wymagane',
        'Save': 'Zapisz',
        'Cancel': 'Anuluj',
        'Edit': 'Edytuj',
        'Create': 'Utwórz',
        'Delete': 'Usuń',
        'Update': 'Aktualizuj',
        'Close': 'Zamknij',
        'Confirm': 'Potwierdź',
        'Back': 'Wstecz',
        'Next': 'Dalej',
        'Submit': 'Wyślij',
        'Reset': 'Resetuj',
        'Search': 'Szukaj',
        'Filter': 'Filtruj',
        'Clear': 'Wyczyść',
        'Apply': 'Zastosuj',
        'Export': 'Eksportuj',
        'Add': 'Dodaj',
        'Remove': 'Usuń',
        'Name': 'Nazwa',
        'Status': 'Status',
        'Active': 'Aktywny',
        'Inactive': 'Nieaktywny',
        'Loading': 'Ładowanie',
        'Showing': 'Wyświetlanie',
        'of': 'z',
        'to': 'do',
        'Page': 'Strona',
        'Previous': 'Poprzednia',
        'Actions': 'Akcje',
        'Details': 'Szczegóły',
        'Information': 'Informacje',
        'Customer': 'Klient',
        'Product': 'Produkt',
        'Price': 'Cena',
        'Currency': 'Waluta',
        'Transport': 'Transport',
        'Subtotal': 'Suma częściowa',
        'Total Amount': 'Suma całkowita',
        'Global Discount': 'Zniżka globalna',
        'Select Products': 'Wybierz produkty',
        'Choose products from this category': 'Wybierz produkty z tej kategorii',
        'Search products or SKU...': 'Szukaj produktów lub SKU...',
        'No products found': 'Nie znaleziono produktów',
        'Select System': 'Wybierz system',
        'Choose a product system': 'Wybierz system produktów',
        'Select contact partners': 'Wybierz partnerów kontaktowych',
        'Click to select': 'Kliknij, aby wybrać',
        'Select a customer to start creating the offer.': 'Wybierz klienta, aby rozpocząć tworzenie oferty.',
        'Search customer...': 'Szukaj klienta...',
        'No customer selected': 'Nie wybrano klienta',
    },
    bg: {
        'Required': 'Задължително',
        'Save': 'Запази',
        'Cancel': 'Отказ',
        'Edit': 'Редактирай',
        'Create': 'Създай',
        'Delete': 'Изтрий',
        'Update': 'Актуализирай',
        'Close': 'Затвори',
        'Confirm': 'Потвърди',
        'Back': 'Назад',
        'Next': 'Напред',
        'Submit': 'Изпрати',
        'Reset': 'Нулирай',
        'Search': 'Търси',
        'Filter': 'Филтрирай',
        'Clear': 'Изчисти',
        'Apply': 'Приложи',
        'Export': 'Експортирай',
        'Add': 'Добави',
        'Remove': 'Премахни',
        'Name': 'Име',
        'Status': 'Статус',
        'Active': 'Активен',
        'Inactive': 'Неактивен',
        'Loading': 'Зареждане',
        'Showing': 'Показване',
        'of': 'от',
        'to': 'до',
        'Page': 'Страница',
        'Previous': 'Предишна',
        'Actions': 'Действия',
        'Details': 'Детайли',
        'Information': 'Информация',
        'Customer': 'Клиент',
        'Product': 'Продукт',
        'Price': 'Цена',
        'Currency': 'Валута',
        'Transport': 'Транспорт',
        'Subtotal': 'Междинна сума',
        'Total Amount': 'Обща сума',
        'Global Discount': 'Глобална отстъпка',
        'Select Products': 'Избери продукти',
        'Choose products from this category': 'Избери продукти от тази категория',
        'Search products or SKU...': 'Търси продукти или SKU...',
        'No products found': 'Не са намерени продукти',
        'Select System': 'Избери система',
        'Choose a product system': 'Избери система за продукти',
        'Select contact partners': 'Избери контактни партньори',
        'Click to select': 'Кликни за избор',
        'Select a customer to start creating the offer.': 'Избери клиент, за да започнеш създаването на офертата.',
        'Search customer...': 'Търси клиент...',
        'No customer selected': 'Не е избран клиент',
    },
    ru: {
        'Required': 'Обязательно',
        'Save': 'Сохранить',
        'Cancel': 'Отмена',
        'Edit': 'Редактировать',
        'Create': 'Создать',
        'Delete': 'Удалить',
        'Update': 'Обновить',
        'Close': 'Закрыть',
        'Confirm': 'Подтвердить',
        'Back': 'Назад',
        'Next': 'Далее',
        'Submit': 'Отправить',
        'Reset': 'Сбросить',
        'Search': 'Поиск',
        'Filter': 'Фильтр',
        'Clear': 'Очистить',
        'Apply': 'Применить',
        'Export': 'Экспорт',
        'Add': 'Добавить',
        'Remove': 'Удалить',
        'Name': 'Имя',
        'Status': 'Статус',
        'Active': 'Активный',
        'Inactive': 'Неактивный',
        'Loading': 'Загрузка',
        'Showing': 'Показано',
        'of': 'из',
        'to': 'до',
        'Page': 'Страница',
        'Previous': 'Предыдущая',
        'Actions': 'Действия',
        'Details': 'Детали',
        'Information': 'Информация',
        'Customer': 'Клиент',
        'Product': 'Продукт',
        'Price': 'Цена',
        'Currency': 'Валюта',
        'Transport': 'Транспорт',
        'Subtotal': 'Промежуточная сумма',
        'Total Amount': 'Общая сумма',
        'Global Discount': 'Глобальная скидка',
        'Select Products': 'Выберите продукты',
        'Choose products from this category': 'Выберите продукты из этой категории',
        'Search products or SKU...': 'Поиск продуктов или SKU...',
        'No products found': 'Продукты не найдены',
        'Select System': 'Выберите систему',
        'Choose a product system': 'Выберите систему продуктов',
        'Select contact partners': 'Выберите контактных партнеров',
        'Click to select': 'Нажмите для выбора',
        'Select a customer to start creating the offer.': 'Выберите клиента, чтобы начать создание предложения.',
        'Search customer...': 'Поиск клиента...',
        'No customer selected': 'Клиент не выбран',
    },
    fr: {
        'Required': 'Requis',
        'Save': 'Enregistrer',
        'Cancel': 'Annuler',
        'Edit': 'Modifier',
        'Create': 'Créer',
        'Delete': 'Supprimer',
        'Update': 'Mettre à jour',
        'Close': 'Fermer',
        'Confirm': 'Confirmer',
        'Back': 'Retour',
        'Next': 'Suivant',
        'Submit': 'Soumettre',
        'Reset': 'Réinitialiser',
        'Search': 'Rechercher',
        'Filter': 'Filtrer',
        'Clear': 'Effacer',
        'Apply': 'Appliquer',
        'Export': 'Exporter',
        'Add': 'Ajouter',
        'Remove': 'Retirer',
        'Name': 'Nom',
        'Status': 'Statut',
        'Active': 'Actif',
        'Inactive': 'Inactif',
        'Loading': 'Chargement',
        'Showing': 'Affichage',
        'of': 'de',
        'to': 'à',
        'Page': 'Page',
        'Previous': 'Précédent',
        'Actions': 'Actions',
        'Details': 'Détails',
        'Information': 'Information',
        'Customer': 'Client',
        'Product': 'Produit',
        'Price': 'Prix',
        'Currency': 'Devise',
        'Transport': 'Transport',
        'Subtotal': 'Sous-total',
        'Total Amount': 'Montant total',
        'Global Discount': 'Remise globale',
        'Select Products': 'Sélectionner les produits',
        'Choose products from this category': 'Choisir des produits de cette catégorie',
        'Search products or SKU...': 'Rechercher des produits ou SKU...',
        'No products found': 'Aucun produit trouvé',
        'Select System': 'Sélectionner un système',
        'Choose a product system': 'Choisir un système de produits',
        'Select contact partners': 'Sélectionner les partenaires de contact',
        'Click to select': 'Cliquer pour sélectionner',
        'Select a customer to start creating the offer.': 'Sélectionnez un client pour commencer à créer l\'offre.',
        'Search customer...': 'Rechercher un client...',
        'No customer selected': 'Aucun client sélectionné',
    },
    cs: {
        'Required': 'Povinné',
        'Save': 'Uložit',
        'Cancel': 'Zrušit',
        'Edit': 'Upravit',
        'Create': 'Vytvořit',
        'Delete': 'Smazat',
        'Update': 'Aktualizovat',
        'Close': 'Zavřít',
        'Confirm': 'Potvrdit',
        'Back': 'Zpět',
        'Next': 'Další',
        'Submit': 'Odeslat',
        'Reset': 'Resetovat',
        'Search': 'Hledat',
        'Filter': 'Filtrovat',
        'Clear': 'Vymazat',
        'Apply': 'Použít',
        'Export': 'Exportovat',
        'Add': 'Přidat',
        'Remove': 'Odebrat',
        'Name': 'Název',
        'Status': 'Stav',
        'Active': 'Aktivní',
        'Inactive': 'Neaktivní',
        'Loading': 'Načítání',
        'Showing': 'Zobrazení',
        'of': 'z',
        'to': 'do',
        'Page': 'Stránka',
        'Previous': 'Předchozí',
        'Actions': 'Akce',
        'Details': 'Detaily',
        'Information': 'Informace',
        'Customer': 'Zákazník',
        'Product': 'Produkt',
        'Price': 'Cena',
        'Currency': 'Měna',
        'Transport': 'Doprava',
        'Subtotal': 'Mezisoučet',
        'Total Amount': 'Celková částka',
        'Global Discount': 'Globální sleva',
        'Select Products': 'Vybrat produkty',
        'Choose products from this category': 'Vybrat produkty z této kategorie',
        'Search products or SKU...': 'Hledat produkty nebo SKU...',
        'No products found': 'Produkty nenalezeny',
        'Select System': 'Vybrat systém',
        'Choose a product system': 'Vybrat systém produktů',
        'Select contact partners': 'Vybrat kontaktní partnery',
        'Click to select': 'Klikněte pro výběr',
        'Select a customer to start creating the offer.': 'Vyberte zákazníka pro zahájení vytváření nabídky.',
        'Search customer...': 'Hledat zákazníka...',
        'No customer selected': 'Není vybrán zákazník',
    },
    it: {
        'Required': 'Obbligatorio',
        'Save': 'Salva',
        'Cancel': 'Annulla',
        'Edit': 'Modifica',
        'Create': 'Crea',
        'Delete': 'Elimina',
        'Update': 'Aggiorna',
        'Close': 'Chiudi',
        'Confirm': 'Conferma',
        'Back': 'Indietro',
        'Next': 'Avanti',
        'Submit': 'Invia',
        'Reset': 'Reimposta',
        'Search': 'Cerca',
        'Filter': 'Filtra',
        'Clear': 'Cancella',
        'Apply': 'Applica',
        'Export': 'Esporta',
        'Add': 'Aggiungi',
        'Remove': 'Rimuovi',
        'Name': 'Nome',
        'Status': 'Stato',
        'Active': 'Attivo',
        'Inactive': 'Inattivo',
        'Loading': 'Caricamento',
        'Showing': 'Mostra',
        'of': 'di',
        'to': 'a',
        'Page': 'Pagina',
        'Previous': 'Precedente',
        'Actions': 'Azioni',
        'Details': 'Dettagli',
        'Information': 'Informazioni',
        'Customer': 'Cliente',
        'Product': 'Prodotto',
        'Price': 'Prezzo',
        'Currency': 'Valuta',
        'Transport': 'Trasporto',
        'Subtotal': 'Subtotale',
        'Total Amount': 'Importo totale',
        'Global Discount': 'Sconto globale',
        'Select Products': 'Seleziona prodotti',
        'Choose products from this category': 'Scegli prodotti da questa categoria',
        'Search products or SKU...': 'Cerca prodotti o SKU...',
        'No products found': 'Nessun prodotto trovato',
        'Select System': 'Seleziona sistema',
        'Choose a product system': 'Scegli un sistema di prodotti',
        'Select contact partners': 'Seleziona partner di contatto',
        'Click to select': 'Clicca per selezionare',
        'Select a customer to start creating the offer.': 'Seleziona un cliente per iniziare a creare l\'offerta.',
        'Search customer...': 'Cerca cliente...',
        'No customer selected': 'Nessun cliente selezionato',
    },
    ka: {
        'Required': 'საჭიროა',
        'Save': 'შენახვა',
        'Cancel': 'გაუქმება',
        'Edit': 'რედაქტირება',
        'Create': 'შექმნა',
        'Delete': 'წაშლა',
        'Update': 'განახლება',
        'Close': 'დახურვა',
        'Confirm': 'დადასტურება',
        'Back': 'უკან',
        'Next': 'შემდეგი',
        'Submit': 'გაგზავნა',
        'Reset': 'გადატვირთვა',
        'Search': 'ძიება',
        'Filter': 'ფილტრაცია',
        'Clear': 'გასუფთავება',
        'Apply': 'გამოყენება',
        'Export': 'ექსპორტი',
        'Add': 'დამატება',
        'Remove': 'წაშლა',
        'Name': 'სახელი',
        'Status': 'სტატუსი',
        'Active': 'აქტიური',
        'Inactive': 'არააქტიური',
        'Loading': 'იტვირთება',
        'Showing': 'ჩვენება',
        'of': 'დან',
        'to': 'მდე',
        'Page': 'გვერდი',
        'Previous': 'წინა',
        'Actions': 'მოქმედებები',
        'Details': 'დეტალები',
        'Information': 'ინფორმაცია',
        'Customer': 'კლიენტი',
        'Product': 'პროდუქტი',
        'Price': 'ფასი',
        'Currency': 'ვალუტა',
        'Transport': 'ტრანსპორტი',
        'Subtotal': 'ქვეჯამი',
        'Total Amount': 'საერთო თანხა',
        'Global Discount': 'გლობალური ფასდაკლება',
        'Select Products': 'აირჩიეთ პროდუქტები',
        'Choose products from this category': 'აირჩიეთ პროდუქტები ამ კატეგორიიდან',
        'Search products or SKU...': 'ძიება პროდუქტების ან SKU...',
        'No products found': 'პროდუქტები არ მოიძებნა',
        'Select System': 'აირჩიეთ სისტემა',
        'Choose a product system': 'აირჩიეთ პროდუქტის სისტემა',
        'Select contact partners': 'აირჩიეთ საკონტაქტო პარტნიორები',
        'Click to select': 'დააჭირეთ ასარჩევად',
        'Select a customer to start creating the offer.': 'აირჩიეთ კლიენტი შეთავაზების შექმნის დასაწყებად.',
        'Search customer...': 'კლიენტის ძიება...',
        'No customer selected': 'კლიენტი არ არის არჩეული',
    },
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

// Check if string is English (simple heuristic)
function isEnglish(str) {
    if (typeof str !== 'string') return false;
    // Check for common English words
    const englishWords = /\b(the|and|or|but|in|on|at|to|for|of|with|from|by|as|is|are|was|were|been|be|have|has|had|do|does|did|will|would|should|could|may|might|must|can|this|that|these|those|a|an)\b/i;
    return englishWords.test(str) || /^[A-Z][a-z]+ [a-z]+/.test(str);
}

// Translate a string
function translateString(str, locale, englishBase) {
    if (typeof str !== 'string') return str;
    
    // Skip if it's a reference
    if (str.includes('.') && str.match(/^[a-z]+\.[a-z.]+$/)) {
        return str;
    }
    
    // Check if already translated (not English)
    if (!isEnglish(str)) {
        return str;
    }
    
    // Try common translations first
    if (COMMON_TRANSLATIONS[locale] && COMMON_TRANSLATIONS[locale][str]) {
        return COMMON_TRANSLATIONS[locale][str];
    }
    
    // Use English base if available
    if (englishBase && englishBase !== str) {
        return englishBase;
    }
    
    // For now, return the string as-is if we can't translate
    // In a real scenario, you'd use a translation API
    return str;
}

// Recursively translate object
function translateObject(obj, locale, englishObj, path = '') {
    const translated = {};
    
    for (const [key, value] of Object.entries(obj)) {
        const currentPath = path ? `${path}.${key}` : key;
        
        if (typeof value === 'string') {
            const englishValue = englishObj ? getNestedValue(englishObj, currentPath) : null;
            translated[key] = translateString(value, locale, englishValue);
        } else if (typeof value === 'object' && value !== null && !Array.isArray(value)) {
            const englishSubObj = englishObj ? getNestedValue(englishObj, currentPath) : null;
            translated[key] = translateObject(value, locale, englishSubObj, currentPath);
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
    fs.writeFileSync(filePath, content, 'utf-8');
}

// Main function
function main() {
    const localesDir = path.join(__dirname, '../resources/js/locales');
    const englishDir = path.join(localesDir, 'en');
    
    console.log('🌍 Translating all English strings in locale files...\n');
    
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
    
    // Process each non-English locale
    NON_ENGLISH_LOCALES.forEach(locale => {
        console.log(`\n📝 Processing ${locale.toUpperCase()}...`);
        
        const localeDir = path.join(localesDir, locale);
        if (!fs.existsSync(localeDir)) {
            console.log(`   ⚠️  Directory not found`);
            return;
        }
        
        const indexPath = path.join(localeDir, 'index.ts');
        if (!fs.existsSync(indexPath)) {
            console.log(`   ⚠️  index.ts not found`);
            return;
        }
        
        const indexContent = fs.readFileSync(indexPath, 'utf-8');
        const moduleMatches = indexContent.matchAll(/import\s+(\w+)\s+from\s+['"]\.\/(\w+)['"]/g);
        
        let translatedCount = 0;
        
        for (const match of moduleMatches) {
            const [, importName, fileName] = match;
            const modulePath = path.join(localeDir, `${fileName}.ts`);
            
            if (fs.existsSync(modulePath)) {
                const moduleObj = parseLocaleFile(modulePath);
                const englishModule = englishModules[importName];
                
                const translated = translateObject(moduleObj, locale, englishModule);
                writeLocaleFile(modulePath, translated);
                
                // Count translated strings
                const original = JSON.stringify(moduleObj);
                const newContent = JSON.stringify(translated);
                if (original !== newContent) {
                    translatedCount++;
                }
            }
        }
        
        console.log(`   ✅ Translated ${translatedCount} modules`);
    });
    
    console.log('\n✅ Translation complete!');
    console.log('\n⚠️  Note: Some strings may still be in English if they were not in the common translations dictionary.');
    console.log('   You may need to manually review and translate remaining strings.');
}

main();

