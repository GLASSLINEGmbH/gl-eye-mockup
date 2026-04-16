import fs from 'fs';
import path from 'path';
import { fileURLToPath } from 'url';

const __filename = fileURLToPath(import.meta.url);
const __dirname = path.dirname(__filename);

// Comprehensive translations for common module
const translations = {
    ro: {
        buttons: {
            save: "Salvează",
            cancel: "Anulează",
            delete: "Șterge",
            edit: "Editează",
            create: "Creează",
            update: "Actualizează",
            close: "Închide",
            confirm: "Confirmă",
            back: "Înapoi",
            next: "Următorul",
            submit: "Trimite",
            reset: "Resetează",
            search: "Caută",
            filter: "Filtrează",
            clear: "Șterge",
            apply: "Aplică",
            export: "Exportă",
            uploadImage: "Încarcă imagine",
            deleting: "Ștergere...",
        },
        messages: {
            success: "Succes",
            error: "Eroare",
            warning: "Avertisment",
            info: "Informație",
            confirmation: "Confirmare",
            saved: "Salvat",
            deleted: "Șters",
            updated: "Actualizat",
            created: "Creat",
            loading: "Se încarcă...",
            noData: "Nu sunt date disponibile",
        },
        labels: {
            email: "E-mail",
            password: "Parolă",
            name: "Nume",
            firstName: "Prenume",
            lastName: "Nume",
            phone: "Telefon",
            mobile: "Mobil",
            address: "Adresă",
            city: "Oraș",
            country: "Țară",
            language: "Limbă",
            locale: "Limbă",
            title: "Titlu",
            fax: "Fax",
            description: "Descriere",
            systems: "Sisteme",
            location: "Locație",
        },
        pagination: {
            showing: "Afișare",
            of: "din",
            previous: "Anterior",
            next: "Următorul",
            page: "Pagina",
            perPage: "pe pagină",
            to: "până la",
        },
        table: {
            actions: "Acțiuni",
            status: "Status",
            loading: "Se încarcă",
            contact: "Contact",
            type: "Tip",
            industry: "Industrie",
            customer: "Client",
        },
        showing: "Afișare",
        to: "până la",
        of: "din",
        previous: "Anterior",
        page: "Pagina",
        next: "Următorul",
        name: "Nume",
        actions: "Acțiuni",
        close: "Închide",
        updated: "Actualizat",
        quantity: "Cantitate",
        added: "Adăugat",
        addedToOffer: "Adăugat la ofertă",
        clear: "Șterge",
        saving: "Se salvează...",
        details: "Detalii",
        edit: "Editează",
        status: "Status",
        save: "Salvează",
        cancel: "Anulează",
        pending: "În așteptare",
        loading: "Se încarcă...",
    },
    pl: {
        buttons: {
            save: "Zapisz",
            cancel: "Anuluj",
            delete: "Usuń",
            edit: "Edytuj",
            create: "Utwórz",
            update: "Aktualizuj",
            close: "Zamknij",
            confirm: "Potwierdź",
            back: "Wstecz",
            next: "Dalej",
            submit: "Wyślij",
            reset: "Resetuj",
            search: "Szukaj",
            filter: "Filtruj",
            clear: "Wyczyść",
            apply: "Zastosuj",
            export: "Eksportuj",
            uploadImage: "Prześlij obraz",
            deleting: "Usuwanie...",
        },
        messages: {
            success: "Sukces",
            error: "Błąd",
            warning: "Ostrzeżenie",
            info: "Informacja",
            confirmation: "Potwierdzenie",
            saved: "Zapisano",
            deleted: "Usunięto",
            updated: "Zaktualizowano",
            created: "Utworzono",
            loading: "Ładowanie...",
            noData: "Brak dostępnych danych",
        },
        labels: {
            email: "E-mail",
            password: "Hasło",
            name: "Nazwa",
            firstName: "Imię",
            lastName: "Nazwisko",
            phone: "Telefon",
            mobile: "Komórka",
            address: "Adres",
            city: "Miasto",
            country: "Kraj",
            language: "Język",
            locale: "Język",
            title: "Tytuł",
            fax: "Faks",
            description: "Opis",
            systems: "Systemy",
            location: "Lokalizacja",
        },
        pagination: {
            showing: "Wyświetlanie",
            of: "z",
            previous: "Poprzednia",
            next: "Następna",
            page: "Strona",
            perPage: "na stronę",
            to: "do",
        },
        table: {
            actions: "Akcje",
            status: "Status",
            loading: "Ładowanie",
            contact: "Kontakt",
            type: "Typ",
            industry: "Branża",
            customer: "Klient",
        },
        showing: "Wyświetlanie",
        to: "do",
        of: "z",
        previous: "Poprzednia",
        page: "Strona",
        next: "Następna",
        name: "Nazwa",
        actions: "Akcje",
        close: "Zamknij",
        updated: "Zaktualizowano",
        quantity: "Ilość",
        added: "Dodano",
        addedToOffer: "Dodano do oferty",
        clear: "Wyczyść",
        saving: "Zapisywanie...",
        details: "Szczegóły",
        edit: "Edytuj",
        status: "Status",
        save: "Zapisz",
        cancel: "Anuluj",
        pending: "Oczekujące",
        loading: "Ładowanie...",
    },
    bg: {
        buttons: {
            save: "Запази",
            cancel: "Отказ",
            delete: "Изтрий",
            edit: "Редактирай",
            create: "Създай",
            update: "Актуализирай",
            close: "Затвори",
            confirm: "Потвърди",
            back: "Назад",
            next: "Напред",
            submit: "Изпрати",
            reset: "Нулирай",
            search: "Търси",
            filter: "Филтрирай",
            clear: "Изчисти",
            apply: "Приложи",
            export: "Експортирай",
            uploadImage: "Качи изображение",
            deleting: "Изтриване...",
        },
        messages: {
            success: "Успех",
            error: "Грешка",
            warning: "Предупреждение",
            info: "Информация",
            confirmation: "Потвърждение",
            saved: "Запазено",
            deleted: "Изтрито",
            updated: "Актуализирано",
            created: "Създадено",
            loading: "Зареждане...",
            noData: "Няма налични данни",
        },
        labels: {
            email: "Имейл",
            password: "Парола",
            name: "Име",
            firstName: "Първо име",
            lastName: "Фамилия",
            phone: "Телефон",
            mobile: "Мобилен",
            address: "Адрес",
            city: "Град",
            country: "Държава",
            language: "Език",
            locale: "Език",
            title: "Заглавие",
            fax: "Факс",
            description: "Описание",
            systems: "Системи",
            location: "Местоположение",
        },
        pagination: {
            showing: "Показване",
            of: "от",
            previous: "Предишна",
            next: "Следваща",
            page: "Страница",
            perPage: "на страница",
            to: "до",
        },
        table: {
            actions: "Действия",
            status: "Статус",
            loading: "Зареждане",
            contact: "Контакт",
            type: "Тип",
            industry: "Индустрия",
            customer: "Клиент",
        },
        showing: "Показване",
        to: "до",
        of: "от",
        previous: "Предишна",
        page: "Страница",
        next: "Следваща",
        name: "Име",
        actions: "Действия",
        close: "Затвори",
        updated: "Актуализирано",
        quantity: "Количество",
        added: "Добавено",
        addedToOffer: "Добавено към оферта",
        clear: "Изчисти",
        saving: "Запазване...",
        details: "Детайли",
        edit: "Редактирай",
        status: "Статус",
        save: "Запази",
        cancel: "Отказ",
        pending: "В очакване",
        loading: "Зареждане...",
    },
    ru: {
        buttons: {
            save: "Сохранить",
            cancel: "Отмена",
            delete: "Удалить",
            edit: "Редактировать",
            create: "Создать",
            update: "Обновить",
            close: "Закрыть",
            confirm: "Подтвердить",
            back: "Назад",
            next: "Далее",
            submit: "Отправить",
            reset: "Сбросить",
            search: "Поиск",
            filter: "Фильтр",
            clear: "Очистить",
            apply: "Применить",
            export: "Экспорт",
            uploadImage: "Загрузить изображение",
            deleting: "Удаление...",
        },
        messages: {
            success: "Успех",
            error: "Ошибка",
            warning: "Предупреждение",
            info: "Информация",
            confirmation: "Подтверждение",
            saved: "Сохранено",
            deleted: "Удалено",
            updated: "Обновлено",
            created: "Создано",
            loading: "Загрузка...",
            noData: "Нет доступных данных",
        },
        labels: {
            email: "Электронная почта",
            password: "Пароль",
            name: "Имя",
            firstName: "Имя",
            lastName: "Фамилия",
            phone: "Телефон",
            mobile: "Мобильный",
            address: "Адрес",
            city: "Город",
            country: "Страна",
            language: "Язык",
            locale: "Язык",
            title: "Название",
            fax: "Факс",
            description: "Описание",
            systems: "Системы",
            location: "Местоположение",
        },
        pagination: {
            showing: "Показано",
            of: "из",
            previous: "Предыдущая",
            next: "Следующая",
            page: "Страница",
            perPage: "на страницу",
            to: "до",
        },
        table: {
            actions: "Действия",
            status: "Статус",
            loading: "Загрузка",
            contact: "Контакт",
            type: "Тип",
            industry: "Отрасль",
            customer: "Клиент",
        },
        showing: "Показано",
        to: "до",
        of: "из",
        previous: "Предыдущая",
        page: "Страница",
        next: "Следующая",
        name: "Имя",
        actions: "Действия",
        close: "Закрыть",
        updated: "Обновлено",
        quantity: "Количество",
        added: "Добавлено",
        addedToOffer: "Добавлено в предложение",
        clear: "Очистить",
        saving: "Сохранение...",
        details: "Детали",
        edit: "Редактировать",
        status: "Статус",
        save: "Сохранить",
        cancel: "Отмена",
        pending: "В ожидании",
        loading: "Загрузка...",
    },
    fr: {
        buttons: {
            save: "Enregistrer",
            cancel: "Annuler",
            delete: "Supprimer",
            edit: "Modifier",
            create: "Créer",
            update: "Mettre à jour",
            close: "Fermer",
            confirm: "Confirmer",
            back: "Retour",
            next: "Suivant",
            submit: "Soumettre",
            reset: "Réinitialiser",
            search: "Rechercher",
            filter: "Filtrer",
            clear: "Effacer",
            apply: "Appliquer",
            export: "Exporter",
            uploadImage: "Télécharger une image",
            deleting: "Suppression...",
        },
        messages: {
            success: "Succès",
            error: "Erreur",
            warning: "Avertissement",
            info: "Information",
            confirmation: "Confirmation",
            saved: "Enregistré",
            deleted: "Supprimé",
            updated: "Mis à jour",
            created: "Créé",
            loading: "Chargement...",
            noData: "Aucune donnée disponible",
        },
        labels: {
            email: "E-mail",
            password: "Mot de passe",
            name: "Nom",
            firstName: "Prénom",
            lastName: "Nom de famille",
            phone: "Téléphone",
            mobile: "Mobile",
            address: "Adresse",
            city: "Ville",
            country: "Pays",
            language: "Langue",
            locale: "Langue",
            title: "Titre",
            fax: "Fax",
            description: "Description",
            systems: "Systèmes",
            location: "Emplacement",
        },
        pagination: {
            showing: "Affichage",
            of: "de",
            previous: "Précédent",
            next: "Suivant",
            page: "Page",
            perPage: "par page",
            to: "à",
        },
        table: {
            actions: "Actions",
            status: "Statut",
            loading: "Chargement",
            contact: "Contact",
            type: "Type",
            industry: "Industrie",
            customer: "Client",
        },
        showing: "Affichage",
        to: "à",
        of: "de",
        previous: "Précédent",
        page: "Page",
        next: "Suivant",
        name: "Nom",
        actions: "Actions",
        close: "Fermer",
        updated: "Mis à jour",
        quantity: "Quantité",
        added: "Ajouté",
        addedToOffer: "Ajouté à l'offre",
        clear: "Effacer",
        saving: "Enregistrement...",
        details: "Détails",
        edit: "Modifier",
        status: "Statut",
        save: "Enregistrer",
        cancel: "Annuler",
        pending: "En attente",
        loading: "Chargement...",
    },
    cs: {
        buttons: {
            save: "Uložit",
            cancel: "Zrušit",
            delete: "Smazat",
            edit: "Upravit",
            create: "Vytvořit",
            update: "Aktualizovat",
            close: "Zavřít",
            confirm: "Potvrdit",
            back: "Zpět",
            next: "Další",
            submit: "Odeslat",
            reset: "Resetovat",
            search: "Hledat",
            filter: "Filtrovat",
            clear: "Vymazat",
            apply: "Použít",
            export: "Exportovat",
            uploadImage: "Nahrát obrázek",
            deleting: "Mazání...",
        },
        messages: {
            success: "Úspěch",
            error: "Chyba",
            warning: "Varování",
            info: "Informace",
            confirmation: "Potvrzení",
            saved: "Uloženo",
            deleted: "Smazáno",
            updated: "Aktualizováno",
            created: "Vytvořeno",
            loading: "Načítání...",
            noData: "Žádná data k dispozici",
        },
        labels: {
            email: "E-mail",
            password: "Heslo",
            name: "Název",
            firstName: "Jméno",
            lastName: "Příjmení",
            phone: "Telefon",
            mobile: "Mobilní",
            address: "Adresa",
            city: "Město",
            country: "Země",
            language: "Jazyk",
            locale: "Jazyk",
            title: "Název",
            fax: "Fax",
            description: "Popis",
            systems: "Systémy",
            location: "Umístění",
        },
        pagination: {
            showing: "Zobrazení",
            of: "z",
            previous: "Předchozí",
            next: "Další",
            page: "Stránka",
            perPage: "na stránku",
            to: "do",
        },
        table: {
            actions: "Akce",
            status: "Stav",
            loading: "Načítání",
            contact: "Kontakt",
            type: "Typ",
            industry: "Odvětví",
            customer: "Zákazník",
        },
        showing: "Zobrazení",
        to: "do",
        of: "z",
        previous: "Předchozí",
        page: "Stránka",
        next: "Další",
        name: "Název",
        actions: "Akce",
        close: "Zavřít",
        updated: "Aktualizováno",
        quantity: "Množství",
        added: "Přidáno",
        addedToOffer: "Přidáno k nabídce",
        clear: "Vymazat",
        saving: "Ukládání...",
        details: "Detaily",
        edit: "Upravit",
        status: "Stav",
        save: "Uložit",
        cancel: "Zrušit",
        pending: "Čekající",
        loading: "Načítání...",
    },
    it: {
        buttons: {
            save: "Salva",
            cancel: "Annulla",
            delete: "Elimina",
            edit: "Modifica",
            create: "Crea",
            update: "Aggiorna",
            close: "Chiudi",
            confirm: "Conferma",
            back: "Indietro",
            next: "Avanti",
            submit: "Invia",
            reset: "Reimposta",
            search: "Cerca",
            filter: "Filtra",
            clear: "Cancella",
            apply: "Applica",
            export: "Esporta",
            uploadImage: "Carica immagine",
            deleting: "Eliminazione...",
        },
        messages: {
            success: "Successo",
            error: "Errore",
            warning: "Avviso",
            info: "Informazione",
            confirmation: "Conferma",
            saved: "Salvato",
            deleted: "Eliminato",
            updated: "Aggiornato",
            created: "Creato",
            loading: "Caricamento...",
            noData: "Nessun dato disponibile",
        },
        labels: {
            email: "E-mail",
            password: "Password",
            name: "Nome",
            firstName: "Nome",
            lastName: "Cognome",
            phone: "Telefono",
            mobile: "Cellulare",
            address: "Indirizzo",
            city: "Città",
            country: "Paese",
            language: "Lingua",
            locale: "Lingua",
            title: "Titolo",
            fax: "Fax",
            description: "Descrizione",
            systems: "Sistemi",
            location: "Posizione",
        },
        pagination: {
            showing: "Mostra",
            of: "di",
            previous: "Precedente",
            next: "Successivo",
            page: "Pagina",
            perPage: "per pagina",
            to: "a",
        },
        table: {
            actions: "Azioni",
            status: "Stato",
            loading: "Caricamento",
            contact: "Contatto",
            type: "Tipo",
            industry: "Settore",
            customer: "Cliente",
        },
        showing: "Mostra",
        to: "a",
        of: "di",
        previous: "Precedente",
        page: "Pagina",
        next: "Successivo",
        name: "Nome",
        actions: "Azioni",
        close: "Chiudi",
        updated: "Aggiornato",
        quantity: "Quantità",
        added: "Aggiunto",
        addedToOffer: "Aggiunto all'offerta",
        clear: "Cancella",
        saving: "Salvataggio...",
        details: "Dettagli",
        edit: "Modifica",
        status: "Stato",
        save: "Salva",
        cancel: "Annulla",
        pending: "In attesa",
        loading: "Caricamento...",
    },
    ka: {
        buttons: {
            save: "შენახვა",
            cancel: "გაუქმება",
            delete: "წაშლა",
            edit: "რედაქტირება",
            create: "შექმნა",
            update: "განახლება",
            close: "დახურვა",
            confirm: "დადასტურება",
            back: "უკან",
            next: "შემდეგი",
            submit: "გაგზავნა",
            reset: "გადატვირთვა",
            search: "ძიება",
            filter: "ფილტრაცია",
            clear: "გასუფთავება",
            apply: "გამოყენება",
            export: "ექსპორტი",
            uploadImage: "სურათის ატვირთვა",
            deleting: "წაშლა...",
        },
        messages: {
            success: "წარმატება",
            error: "შეცდომა",
            warning: "გაფრთხილება",
            info: "ინფორმაცია",
            confirmation: "დადასტურება",
            saved: "შენახული",
            deleted: "წაშლილი",
            updated: "განახლებული",
            created: "შექმნილი",
            loading: "იტვირთება...",
            noData: "მონაცემები არ არის ხელმისაწვდომი",
        },
        labels: {
            email: "ელფოსტა",
            password: "პაროლი",
            name: "სახელი",
            firstName: "სახელი",
            lastName: "გვარი",
            phone: "ტელეფონი",
            mobile: "მობილური",
            address: "მისამართი",
            city: "ქალაქი",
            country: "ქვეყანა",
            language: "ენა",
            locale: "ენა",
            title: "სათაური",
            fax: "ფაქსი",
            description: "აღწერა",
            systems: "სისტემები",
            location: "მდებარეობა",
        },
        pagination: {
            showing: "ჩვენება",
            of: "დან",
            previous: "წინა",
            next: "შემდეგი",
            page: "გვერდი",
            perPage: "გვერდზე",
            to: "მდე",
        },
        table: {
            actions: "მოქმედებები",
            status: "სტატუსი",
            loading: "იტვირთება",
            contact: "კონტაქტი",
            type: "ტიპი",
            industry: "ინდუსტრია",
            customer: "კლიენტი",
        },
        showing: "ჩვენება",
        to: "მდე",
        of: "დან",
        previous: "წინა",
        page: "გვერდი",
        next: "შემდეგი",
        name: "სახელი",
        actions: "მოქმედებები",
        close: "დახურვა",
        updated: "განახლებული",
        quantity: "რაოდენობა",
        added: "დამატებული",
        addedToOffer: "დამატებული შეთავაზებაში",
        clear: "გასუფთავება",
        saving: "შენახვა...",
        details: "დეტალები",
        edit: "რედაქტირება",
        status: "სტატუსი",
        save: "შენახვა",
        cancel: "გაუქმება",
        pending: "მოლოდინში",
        loading: "იტვირთება...",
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

// Deep merge translations
function deepMerge(target, source) {
    for (const key in source) {
        if (source[key] && typeof source[key] === 'object' && !Array.isArray(source[key])) {
            if (!target[key] || typeof target[key] !== 'object') {
                target[key] = {};
            }
            deepMerge(target[key], source[key]);
        } else {
            target[key] = source[key];
        }
    }
    return target;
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

// Fix placeholder values
function fixPlaceholders(obj, translations) {
    for (const [key, value] of Object.entries(obj)) {
        if (typeof value === 'string' && value.startsWith('common.')) {
            const actualKey = value.replace('common.', '');
            if (translations[actualKey]) {
                obj[key] = translations[actualKey];
            }
        } else if (typeof value === 'object' && value !== null && !Array.isArray(value)) {
            fixPlaceholders(value, translations);
        }
    }
}

// Main function
function main() {
    const localesDir = path.join(__dirname, '../resources/js/locales');
    const englishFile = path.join(localesDir, 'en/common.ts');
    const englishObj = parseLocaleFile(englishFile);
    
    console.log('🌍 Translating common module...\n');
    
    for (const [locale, localeTranslations] of Object.entries(translations)) {
        console.log(`📝 Processing ${locale.toUpperCase()}...`);
        
        const localeFile = path.join(localesDir, `${locale}/common.ts`);
        const localeObj = parseLocaleFile(localeFile);
        
        // Deep merge translations
        const merged = deepMerge({ ...localeObj }, localeTranslations);
        
        // Fix placeholder values
        fixPlaceholders(merged, localeTranslations);
        
        // Count changes
        let translatedCount = 0;
        function countChanges(obj1, obj2, path = '') {
            for (const key in obj2) {
                const currentPath = path ? `${path}.${key}` : key;
                if (typeof obj2[key] === 'object' && obj2[key] !== null && !Array.isArray(obj2[key])) {
                    countChanges(obj1[key] || {}, obj2[key], currentPath);
                } else if (obj1[key] !== obj2[key]) {
                    translatedCount++;
                }
            }
        }
        countChanges(localeObj, merged);
        
        writeLocaleFile(localeFile, merged);
        console.log(`   ✅ Translated ${translatedCount} strings`);
    }
    
    console.log('\n✅ Translation complete!');
}

main();






