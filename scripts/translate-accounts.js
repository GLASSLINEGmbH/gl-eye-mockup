import fs from 'fs';
import path from 'path';
import { fileURLToPath } from 'url';

const __filename = fileURLToPath(import.meta.url);
const __dirname = path.dirname(__filename);

// Comprehensive translations for accounts module
const translations = {
    ro: {
        users: "Utilizatori",
        userOverview: "Prezentare generală utilizatori",
        totalUsers: "Total utilizatori",
        pendingInvitations: "Invitații în așteptare",
        openInvitations: "Invitații deschise",
        inviteUserDescription: "Trimite o invitație pentru a se alătura echipei tale",
        toUserList: "La lista de utilizatori",
        personalInformation: "Informații personale",
        personalInformationDescription: "Detalii de bază despre utilizator",
        accessPermissions: "Acces și permisiuni",
        department: "Departament",
        departmentLabel: "Departament:",
        noDepartmentFound: "Nu s-a găsit departament",
        selectDepartmentDescription: "Alege departamentul principal al utilizatorului",
        roles: "Roluri",
        rolesLabel: "Roluri:",
        additionalRoles: "Roluri suplimentare",
        noRolesFound: "Nu s-au găsit roluri",
        noRoles: "Nu sunt roluri atribuite",
        additionalRolesDescription: "Adaugă permisiuni suplimentare dincolo de valorile implicite ale departamentului",
        inherited: "Moștenit",
        workspaces: "Spații de lucru",
        workspacesLabel: "Spații de lucru:",
        selectWorkspacesDescription: "Alege ce spații de lucru poate accesa utilizatorul",
        noWorkspacesSelected: "Nu sunt selectate spații de lucru",
        validity: "Valabilitate",
        validityExpirationDescription: "Invitația va expira după această perioadă",
        selectValidity: "Selectează perioada de valabilitate",
        days: "zile",
        validUntil: "Valabil până la",
        validUntilLabel: "Valabil până la:",
        remainingTime: "Timp rămas",
        summary: "Rezumat",
        formSavedDescription: "Toate modificările sunt salvate automat",
        confirmResetForm: "Ești sigur că vrei să resetezi formularul? Toate modificările nesalvate vor fi pierdute.",
        openInvitationsTitle: "Invitații deschise",
        openInvitationsDescription: "Invitații utilizator în așteptare",
        createInvitationDescription: "Trimite o nouă invitație pentru utilizator",
        contact: "Contact",
        settings: "Setări",
        fax: "Fax",
        allRegisteredUsers: "Toți utilizatorii înregistrați",
        accepted: "Acceptat",
        expired: "Expirat",
        today: "Astăzi",
        day: "Zi",
        noDepartment: "Fără departament",
        noUsersFound: "Nu s-au găsit utilizatori",
        name: "Nume",
        email: "E-mail",
        position: "Poziție",
        temporarilyDisabled: "Dezactivat temporar",
    },
    pl: {
        users: "Użytkownicy",
        userOverview: "Przegląd użytkowników",
        totalUsers: "Łącznie użytkowników",
        pendingInvitations: "Oczekujące zaproszenia",
        openInvitations: "Otwarte zaproszenia",
        inviteUserDescription: "Wyślij zaproszenie do dołączenia do zespołu",
        toUserList: "Do listy użytkowników",
        personalInformation: "Informacje osobiste",
        personalInformationDescription: "Podstawowe dane użytkownika",
        accessPermissions: "Dostęp i uprawnienia",
        department: "Dział",
        departmentLabel: "Dział:",
        noDepartmentFound: "Nie znaleziono działu",
        selectDepartmentDescription: "Wybierz główny dział użytkownika",
        roles: "Role",
        rolesLabel: "Role:",
        additionalRoles: "Dodatkowe role",
        noRolesFound: "Nie znaleziono ról",
        noRoles: "Nie przypisano ról",
        additionalRolesDescription: "Dodaj dodatkowe uprawnienia poza domyślnymi ustawieniami działu",
        inherited: "Dziedziczone",
        workspaces: "Obszary robocze",
        workspacesLabel: "Obszary robocze:",
        selectWorkspacesDescription: "Wybierz, do których obszarów roboczych użytkownik może uzyskać dostęp",
        noWorkspacesSelected: "Nie wybrano obszarów roboczych",
        validity: "Ważność",
        validityExpirationDescription: "Zaproszenie wygaśnie po tym okresie",
        selectValidity: "Wybierz okres ważności",
        days: "dni",
        validUntil: "Ważne do",
        validUntilLabel: "Ważne do:",
        remainingTime: "Pozostały czas",
        summary: "Podsumowanie",
        formSavedDescription: "Wszystkie zmiany są zapisywane automatycznie",
        confirmResetForm: "Czy na pewno chcesz zresetować formularz? Wszystkie niezapisane zmiany zostaną utracone.",
        openInvitationsTitle: "Otwarte zaproszenia",
        openInvitationsDescription: "Oczekujące zaproszenia użytkowników",
        createInvitationDescription: "Wyślij nowe zaproszenie użytkownika",
        contact: "Kontakt",
        settings: "Ustawienia",
        fax: "Faks",
        allRegisteredUsers: "Wszyscy zarejestrowani użytkownicy",
        accepted: "Zaakceptowano",
        expired: "Wygasło",
        today: "Dzisiaj",
        day: "Dzień",
        noDepartment: "Brak działu",
        noUsersFound: "Nie znaleziono użytkowników",
        name: "Nazwa",
        email: "E-mail",
        position: "Stanowisko",
        temporarilyDisabled: "Tymczasowo wyłączony",
    },
    bg: {
        users: "Потребители",
        userOverview: "Преглед на потребители",
        totalUsers: "Общо потребители",
        pendingInvitations: "Чакащи покани",
        openInvitations: "Отворени покани",
        inviteUserDescription: "Изпрати покана за присъединяване към екипа",
        toUserList: "Към списъка с потребители",
        personalInformation: "Лична информация",
        personalInformationDescription: "Основни детайли за потребителя",
        accessPermissions: "Достъп и разрешения",
        department: "Отдел",
        departmentLabel: "Отдел:",
        noDepartmentFound: "Не е намерен отдел",
        selectDepartmentDescription: "Избери основния отдел на потребителя",
        roles: "Роли",
        rolesLabel: "Роли:",
        additionalRoles: "Допълнителни роли",
        noRolesFound: "Не са намерени роли",
        noRoles: "Няма назначени роли",
        additionalRolesDescription: "Добави допълнителни разрешения извън стандартните на отдела",
        inherited: "Наследено",
        workspaces: "Работни пространства",
        workspacesLabel: "Работни пространства:",
        selectWorkspacesDescription: "Избери кои работни пространства може да достъпва потребителят",
        noWorkspacesSelected: "Не са избрани работни пространства",
        validity: "Валидност",
        validityExpirationDescription: "Поканата ще изтече след този период",
        selectValidity: "Избери период на валидност",
        days: "дни",
        validUntil: "Валидно до",
        validUntilLabel: "Валидно до:",
        remainingTime: "Оставащо време",
        summary: "Резюме",
        formSavedDescription: "Всички промени се записват автоматично",
        confirmResetForm: "Сигурен ли си, че искаш да нулираш формуляра? Всички незаписани промени ще бъдат загубени.",
        openInvitationsTitle: "Отворени покани",
        openInvitationsDescription: "Чакащи покани за потребители",
        createInvitationDescription: "Изпрати нова покана за потребител",
        contact: "Контакт",
        settings: "Настройки",
        fax: "Факс",
        allRegisteredUsers: "Всички регистрирани потребители",
        accepted: "Приет",
        expired: "Изтекъл",
        today: "Днес",
        day: "Ден",
        noDepartment: "Без отдел",
        noUsersFound: "Не са намерени потребители",
        name: "Име",
        email: "Имейл",
        position: "Позиция",
        temporarilyDisabled: "Временно деактивиран",
    },
    ru: {
        users: "Пользователи",
        userOverview: "Обзор пользователей",
        totalUsers: "Всего пользователей",
        pendingInvitations: "Ожидающие приглашения",
        openInvitations: "Открытые приглашения",
        inviteUserDescription: "Отправить приглашение присоединиться к команде",
        toUserList: "К списку пользователей",
        personalInformation: "Личная информация",
        personalInformationDescription: "Основные данные пользователя",
        accessPermissions: "Доступ и разрешения",
        department: "Отдел",
        departmentLabel: "Отдел:",
        noDepartmentFound: "Отдел не найден",
        selectDepartmentDescription: "Выберите основной отдел пользователя",
        roles: "Роли",
        rolesLabel: "Роли:",
        additionalRoles: "Дополнительные роли",
        noRolesFound: "Роли не найдены",
        noRoles: "Роли не назначены",
        additionalRolesDescription: "Добавить дополнительные разрешения сверх стандартных отдела",
        inherited: "Унаследовано",
        workspaces: "Рабочие пространства",
        workspacesLabel: "Рабочие пространства:",
        selectWorkspacesDescription: "Выберите, к каким рабочим пространствам пользователь может получить доступ",
        noWorkspacesSelected: "Рабочие пространства не выбраны",
        validity: "Срок действия",
        validityExpirationDescription: "Приглашение истечет после этого периода",
        selectValidity: "Выберите срок действия",
        days: "дней",
        validUntil: "Действительно до",
        validUntilLabel: "Действительно до:",
        remainingTime: "Оставшееся время",
        summary: "Сводка",
        formSavedDescription: "Все изменения сохраняются автоматически",
        confirmResetForm: "Вы уверены, что хотите сбросить форму? Все несохраненные изменения будут потеряны.",
        openInvitationsTitle: "Открытые приглашения",
        openInvitationsDescription: "Ожидающие приглашения пользователей",
        createInvitationDescription: "Отправить новое приглашение пользователя",
        contact: "Контакт",
        settings: "Настройки",
        fax: "Факс",
        allRegisteredUsers: "Все зарегистрированные пользователи",
        accepted: "Принято",
        expired: "Истекло",
        today: "Сегодня",
        day: "День",
        noDepartment: "Нет отдела",
        noUsersFound: "Пользователи не найдены",
        name: "Имя",
        email: "Электронная почта",
        position: "Должность",
        temporarilyDisabled: "Временно отключено",
    },
    fr: {
        users: "Utilisateurs",
        userOverview: "Aperçu des utilisateurs",
        totalUsers: "Total des utilisateurs",
        pendingInvitations: "Invitations en attente",
        openInvitations: "Invitations ouvertes",
        inviteUserDescription: "Envoyer une invitation pour rejoindre votre équipe",
        toUserList: "Vers la liste des utilisateurs",
        personalInformation: "Informations personnelles",
        personalInformationDescription: "Détails de base de l'utilisateur",
        accessPermissions: "Accès et permissions",
        department: "Département",
        departmentLabel: "Département:",
        noDepartmentFound: "Aucun département trouvé",
        selectDepartmentDescription: "Choisissez le département principal de l'utilisateur",
        roles: "Rôles",
        rolesLabel: "Rôles:",
        additionalRoles: "Rôles supplémentaires",
        noRolesFound: "Aucun rôle trouvé",
        noRoles: "Aucun rôle attribué",
        additionalRolesDescription: "Ajouter des permissions supplémentaires au-delà des valeurs par défaut du département",
        inherited: "Hérité",
        workspaces: "Espaces de travail",
        workspacesLabel: "Espaces de travail:",
        selectWorkspacesDescription: "Choisissez les espaces de travail auxquels l'utilisateur peut accéder",
        noWorkspacesSelected: "Aucun espace de travail sélectionné",
        validity: "Validité",
        validityExpirationDescription: "L'invitation expirera après cette période",
        selectValidity: "Sélectionner la période de validité",
        days: "jours",
        validUntil: "Valide jusqu'au",
        validUntilLabel: "Valide jusqu'au:",
        remainingTime: "Temps restant",
        summary: "Résumé",
        formSavedDescription: "Toutes les modifications sont enregistrées automatiquement",
        confirmResetForm: "Êtes-vous sûr de vouloir réinitialiser le formulaire ? Toutes les modifications non enregistrées seront perdues.",
        openInvitationsTitle: "Invitations ouvertes",
        openInvitationsDescription: "Invitations d'utilisateurs en attente",
        createInvitationDescription: "Envoyer une nouvelle invitation d'utilisateur",
        contact: "Contact",
        settings: "Paramètres",
        fax: "Fax",
        allRegisteredUsers: "Tous les utilisateurs enregistrés",
        accepted: "Accepté",
        expired: "Expiré",
        today: "Aujourd'hui",
        day: "Jour",
        noDepartment: "Aucun département",
        noUsersFound: "Aucun utilisateur trouvé",
        name: "Nom",
        email: "E-mail",
        position: "Poste",
        temporarilyDisabled: "Désactivé temporairement",
    },
    cs: {
        users: "Uživatelé",
        userOverview: "Přehled uživatelů",
        totalUsers: "Celkem uživatelů",
        pendingInvitations: "Čekající pozvánky",
        openInvitations: "Otevřené pozvánky",
        inviteUserDescription: "Odeslat pozvánku k připojení k týmu",
        toUserList: "Na seznam uživatelů",
        personalInformation: "Osobní údaje",
        personalInformationDescription: "Základní údaje o uživateli",
        accessPermissions: "Přístup a oprávnění",
        department: "Oddělení",
        departmentLabel: "Oddělení:",
        noDepartmentFound: "Oddělení nenalezeno",
        selectDepartmentDescription: "Vyberte hlavní oddělení uživatele",
        roles: "Role",
        rolesLabel: "Role:",
        additionalRoles: "Další role",
        noRolesFound: "Role nenalezeny",
        noRoles: "Žádné role přiřazeny",
        additionalRolesDescription: "Přidat další oprávnění nad rámec výchozích nastavení oddělení",
        inherited: "Zděděno",
        workspaces: "Pracovní prostory",
        workspacesLabel: "Pracovní prostory:",
        selectWorkspacesDescription: "Vyberte, ke kterým pracovním prostorům může uživatel přistupovat",
        noWorkspacesSelected: "Žádné pracovní prostory nejsou vybrány",
        validity: "Platnost",
        validityExpirationDescription: "Pozvánka vyprší po tomto období",
        selectValidity: "Vybrat období platnosti",
        days: "dní",
        validUntil: "Platné do",
        validUntilLabel: "Platné do:",
        remainingTime: "Zbývající čas",
        summary: "Shrnutí",
        formSavedDescription: "Všechny změny jsou ukládány automaticky",
        confirmResetForm: "Jste si jisti, že chcete obnovit formulář? Všechny neuložené změny budou ztraceny.",
        openInvitationsTitle: "Otevřené pozvánky",
        openInvitationsDescription: "Čekající pozvánky uživatelů",
        createInvitationDescription: "Odeslat novou pozvánku uživatele",
        contact: "Kontakt",
        settings: "Nastavení",
        fax: "Fax",
        allRegisteredUsers: "Všichni registrovaní uživatelé",
        accepted: "Přijato",
        expired: "Vypršelo",
        today: "Dnes",
        day: "Den",
        noDepartment: "Žádné oddělení",
        noUsersFound: "Uživatelé nenalezeny",
        name: "Název",
        email: "E-mail",
        position: "Pozice",
        temporarilyDisabled: "Dočasně deaktivováno",
    },
    it: {
        users: "Utenti",
        userOverview: "Panoramica utenti",
        totalUsers: "Totale utenti",
        pendingInvitations: "Inviti in sospeso",
        openInvitations: "Inviti aperti",
        inviteUserDescription: "Invia un invito per unirti al team",
        toUserList: "Alla lista utenti",
        personalInformation: "Informazioni personali",
        personalInformationDescription: "Dettagli di base dell'utente",
        accessPermissions: "Accesso e permessi",
        department: "Dipartimento",
        departmentLabel: "Dipartimento:",
        noDepartmentFound: "Nessun dipartimento trovato",
        selectDepartmentDescription: "Scegli il dipartimento principale dell'utente",
        roles: "Ruoli",
        rolesLabel: "Ruoli:",
        additionalRoles: "Ruoli aggiuntivi",
        noRolesFound: "Nessun ruolo trovato",
        noRoles: "Nessun ruolo assegnato",
        additionalRolesDescription: "Aggiungi permessi extra oltre alle impostazioni predefinite del dipartimento",
        inherited: "Ereditato",
        workspaces: "Aree di lavoro",
        workspacesLabel: "Aree di lavoro:",
        selectWorkspacesDescription: "Scegli a quali aree di lavoro l'utente può accedere",
        noWorkspacesSelected: "Nessuna area di lavoro selezionata",
        validity: "Validità",
        validityExpirationDescription: "L'invito scadrà dopo questo periodo",
        selectValidity: "Seleziona il periodo di validità",
        days: "giorni",
        validUntil: "Valido fino al",
        validUntilLabel: "Valido fino al:",
        remainingTime: "Tempo rimanente",
        summary: "Riepilogo",
        formSavedDescription: "Tutte le modifiche vengono salvate automaticamente",
        confirmResetForm: "Sei sicuro di voler reimpostare il modulo? Tutte le modifiche non salvate andranno perse.",
        openInvitationsTitle: "Inviti aperti",
        openInvitationsDescription: "Inviti utente in sospeso",
        createInvitationDescription: "Invia un nuovo invito utente",
        contact: "Contatto",
        settings: "Impostazioni",
        fax: "Fax",
        allRegisteredUsers: "Tutti gli utenti registrati",
        accepted: "Accettato",
        expired: "Scaduto",
        today: "Oggi",
        day: "Giorno",
        noDepartment: "Nessun dipartimento",
        noUsersFound: "Nessun utente trovato",
        name: "Nome",
        email: "E-mail",
        position: "Posizione",
        temporarilyDisabled: "Disattivato temporaneamente",
    },
    ka: {
        users: "მომხმარებლები",
        userOverview: "მომხმარებლების მიმოხილვა",
        totalUsers: "საერთო მომხმარებლები",
        pendingInvitations: "მოლოდინში მოწვევები",
        openInvitations: "ღია მოწვევები",
        inviteUserDescription: "გაგზავნე მოწვევა გუნდში შესაერთებლად",
        toUserList: "მომხმარებლების სიაში",
        personalInformation: "პირადი ინფორმაცია",
        personalInformationDescription: "მომხმარებლის ძირითადი დეტალები",
        accessPermissions: "წვდომა და ნებართვები",
        department: "განყოფილება",
        departmentLabel: "განყოფილება:",
        noDepartmentFound: "განყოფილება არ მოიძებნა",
        selectDepartmentDescription: "აირჩიე მომხმარებლის ძირითადი განყოფილება",
        roles: "როლები",
        rolesLabel: "როლები:",
        additionalRoles: "დამატებითი როლები",
        noRolesFound: "როლები არ მოიძებნა",
        noRoles: "როლები არ არის მინიჭებული",
        additionalRolesDescription: "დაამატე დამატებითი ნებართვები განყოფილების ნაგულისხმევების მიღმა",
        inherited: "მემკვიდრეობით",
        workspaces: "სამუშაო სივრცეები",
        workspacesLabel: "სამუშაო სივრცეები:",
        selectWorkspacesDescription: "აირჩიე რომელ სამუშაო სივრცეებზე შეიძლება მომხმარებლის წვდომა",
        noWorkspacesSelected: "სამუშაო სივრცეები არ არის არჩეული",
        validity: "ვალიდობა",
        validityExpirationDescription: "მოწვევა ვადა გაუვა ამ პერიოდის შემდეგ",
        selectValidity: "აირჩიე ვალიდობის პერიოდი",
        days: "დღე",
        validUntil: "ვალიდურია მდე",
        validUntilLabel: "ვალიდურია მდე:",
        remainingTime: "დარჩენილი დრო",
        summary: "შეჯამება",
        formSavedDescription: "ყველა ცვლილება ინახება ავტომატურად",
        confirmResetForm: "დარწმუნებული ხარ, რომ გსურს ფორმის გადატვირთვა? ყველა დაუზოგავი ცვლილება დაიკარგება.",
        openInvitationsTitle: "ღია მოწვევები",
        openInvitationsDescription: "მოლოდინში მომხმარებლის მოწვევები",
        createInvitationDescription: "გაგზავნე ახალი მომხმარებლის მოწვევა",
        contact: "კონტაქტი",
        settings: "პარამეტრები",
        fax: "ფაქსი",
        allRegisteredUsers: "ყველა რეგისტრირებული მომხმარებელი",
        accepted: "მიღებული",
        expired: "ვადა გაუვიდა",
        today: "დღეს",
        day: "დღე",
        noDepartment: "განყოფილება არ არის",
        noUsersFound: "მომხმარებლები არ მოიძებნა",
        name: "სახელი",
        email: "ელფოსტა",
        position: "პოზიცია",
        temporarilyDisabled: "დროებით გამორთული",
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
    const englishFile = path.join(localesDir, 'en/accounts.ts');
    const englishObj = parseLocaleFile(englishFile);
    
    console.log('🌍 Translating accounts module...\n');
    
    for (const [locale, localeTranslations] of Object.entries(translations)) {
        console.log(`📝 Processing ${locale.toUpperCase()}...`);
        
        const localeFile = path.join(localesDir, `${locale}/accounts.ts`);
        const localeObj = parseLocaleFile(localeFile);
        
        // Apply translations
        let translatedCount = 0;
        for (const [key, value] of Object.entries(localeTranslations)) {
            if (localeObj[key] !== value) {
                localeObj[key] = value;
                translatedCount++;
            }
        }
        
        // Also fix placeholder values
        for (const [key, value] of Object.entries(localeObj)) {
            if (typeof value === 'string' && value.startsWith('accounts.')) {
                const actualKey = value.replace('accounts.', '');
                if (localeTranslations[actualKey]) {
                    localeObj[key] = localeTranslations[actualKey];
                    translatedCount++;
                } else if (englishObj[actualKey]) {
                    localeObj[key] = englishObj[actualKey]; // Fallback to English
                }
            }
        }
        
        writeLocaleFile(localeFile, localeObj);
        console.log(`   ✅ Translated ${translatedCount} strings`);
    }
    
    console.log('\n✅ Translation complete!');
}

main();






