import fs from 'fs';
import path from 'path';
import { fileURLToPath } from 'url';

const __filename = fileURLToPath(import.meta.url);
const __dirname = path.dirname(__filename);

const LOCALES = ['de', 'en', 'ro', 'pl', 'bg', 'ru', 'fr', 'cs', 'it', 'ka'];
const NON_ENGLISH_LOCALES = LOCALES.filter(l => l !== 'en');

// Comprehensive translation dictionary
const TRANSLATIONS = {
    // Common UI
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
    'View Details': { de: 'Details anzeigen', ro: 'Vezi detalii', pl: 'Zobacz szczegóły', bg: 'Виж детайли', ru: 'Просмотреть детали', fr: 'Voir les détails', cs: 'Zobrazit podrobnosti', it: 'Visualizza dettagli', ka: 'დეტალების ნახვა' },
    'Remember Me': { de: 'Angemeldet bleiben', ro: 'Ține-mă minte', pl: 'Zapamiętaj mnie', bg: 'Запомни ме', ru: 'Запомнить меня', fr: 'Se souvenir de moi', cs: 'Zapamatovat si mě', it: 'Ricordami', ka: 'დამახსოვრება' },
    'Forgot Password?': { de: 'Passwort vergessen?', ro: 'Ai uitat parola?', pl: 'Zapomniałeś hasła?', bg: 'Забравена парола?', ru: 'Забыли пароль?', fr: 'Mot de passe oublié?', cs: 'Zapomenuté heslo?', it: 'Password dimenticata?', ka: 'დაგავიწყდათ პაროლი?' },
    'Reset Password': { de: 'Passwort zurücksetzen', ro: 'Resetează parola', pl: 'Resetuj hasło', bg: 'Нулирай парола', ru: 'Сбросить пароль', fr: 'Réinitialiser le mot de passe', cs: 'Obnovit heslo', it: 'Reimposta password', ka: 'პაროლის გადატვირთვა' },
    'Confirm Password': { de: 'Passwort bestätigen', ro: 'Confirmă parola', pl: 'Potwierdź hasło', bg: 'Потвърди парола', ru: 'Подтвердить пароль', fr: 'Confirmer le mot de passe', cs: 'Potvrdit heslo', it: 'Conferma password', ka: 'პაროლის დადასტურება' },
    'Create User': { de: 'Benutzer erstellen', ro: 'Creează utilizator', pl: 'Utwórz użytkownika', bg: 'Създай потребител', ru: 'Создать пользователя', fr: 'Créer un utilisateur', cs: 'Vytvořit uživatele', it: 'Crea utente', ka: 'მომხმარებლის შექმნა' },
    'Edit User': { de: 'Benutzer bearbeiten', ro: 'Editează utilizator', pl: 'Edytuj użytkownika', bg: 'Редактирай потребител', ru: 'Редактировать пользователя', fr: 'Modifier l\'utilisateur', cs: 'Upravit uživatele', it: 'Modifica utente', ka: 'მომხმარებლის რედაქტირება' },
    'Manage user accounts and invitations': { de: 'Benutzerkonten und Einladungen verwalten', ro: 'Gestionează conturile utilizatorilor și invitațiile', pl: 'Zarządzaj kontami użytkowników i zaproszeniami', bg: 'Управлявай потребителски акаунти и покани', ru: 'Управление учетными записями пользователей и приглашениями', fr: 'Gérer les comptes utilisateurs et les invitations', cs: 'Spravovat uživatelské účty a pozvánky', it: 'Gestisci account utenti e inviti', ka: 'მომხმარებლის ანგარიშებისა და მოწვევების მართვა' },
    'Currently Active': { de: 'Derzeit aktiv', ro: 'Actualmente activ', pl: 'Obecnie aktywny', bg: 'В момента активен', ru: 'В настоящее время активен', fr: 'Actuellement actif', cs: 'Aktuálně aktivní', it: 'Attualmente attivo', ka: 'ამჟამად აქტიური' },
    'Awaiting Acceptance': { de: 'Wartet auf Annahme', ro: 'Așteaptă acceptare', pl: 'Oczekuje na akceptację', bg: 'Очаква приемане', ru: 'Ожидает принятия', fr: 'En attente d\'acceptation', cs: 'Čeká na přijetí', it: 'In attesa di accettazione', ka: 'მიღების მოლოდინში' },
    'Add User': { de: 'Benutzer hinzufügen', ro: 'Adaugă utilizator', pl: 'Dodaj użytkownika', bg: 'Добави потребител', ru: 'Добавить пользователя', fr: 'Ajouter un utilisateur', cs: 'Přidat uživatele', it: 'Aggiungi utente', ka: 'მომხმარებლის დამატება' },
    'Invite User': { de: 'Benutzer einladen', ro: 'Invită utilizator', pl: 'Zaproś użytkownika', bg: 'Покани потребител', ru: 'Пригласить пользователя', fr: 'Inviter un utilisateur', cs: 'Pozvat uživatele', it: 'Invita utente', ka: 'მომხმარებლის მოწვევა' },
    'Name:': { de: 'Name:', ro: 'Nume:', pl: 'Nazwa:', bg: 'Име:', ru: 'Имя:', fr: 'Nom:', cs: 'Název:', it: 'Nome:', ka: 'სახელი:' },
    'Position:': { de: 'Position:', ro: 'Poziție:', pl: 'Stanowisko:', bg: 'Позиция:', ru: 'Должность:', fr: 'Poste:', cs: 'Pozice:', it: 'Posizione:', ka: 'პოზიცია:' },
    'Position (optional)': { de: 'Position (optional)', ro: 'Poziție (opțional)', pl: 'Stanowisko (opcjonalne)', bg: 'Позиция (незадължително)', ru: 'Должность (необязательно)', fr: 'Poste (optionnel)', cs: 'Pozice (volitelné)', it: 'Posizione (opzionale)', ka: 'პოზიცია (არასავალდებულო)' },
    'Roles and workspace access': { de: 'Rollen und Arbeitsbereichszugriff', ro: 'Roluri și acces la spațiul de lucru', pl: 'Role i dostęp do obszaru roboczego', bg: 'Роли и достъп до работно пространство', ru: 'Роли и доступ к рабочему пространству', fr: 'Rôles et accès à l\'espace de travail', cs: 'Role a přístup k pracovnímu prostoru', it: 'Ruoli e accesso all\'area di lavoro', ka: 'როლები და სამუშაო სივრცის წვდომა' },
    'Select department': { de: 'Abteilung auswählen', ro: 'Selectează departament', pl: 'Wybierz dział', bg: 'Избери отдел', ru: 'Выберите отдел', fr: 'Sélectionner le département', cs: 'Vybrat oddělení', it: 'Seleziona dipartimento', ka: 'აირჩიეთ განყოფილება' },
    'Search department': { de: 'Abteilung suchen', ro: 'Caută departament', pl: 'Szukaj działu', bg: 'Търси отдел', ru: 'Поиск отдела', fr: 'Rechercher un département', cs: 'Hledat oddělení', it: 'Cerca dipartimento', ka: 'განყოფილების ძიება' },
    'Select roles': { de: 'Rollen auswählen', ro: 'Selectează roluri', pl: 'Wybierz role', bg: 'Избери роли', ru: 'Выберите роли', fr: 'Sélectionner les rôles', cs: 'Vybrat role', it: 'Seleziona ruoli', ka: 'აირჩიეთ როლები' },
    'Search roles': { de: 'Rollen suchen', ro: 'Caută roluri', pl: 'Szukaj ról', bg: 'Търси роли', ru: 'Поиск ролей', fr: 'Rechercher des rôles', cs: 'Hledat role', it: 'Cerca ruoli', ka: 'როლების ძიება' },
    'roles selected': { de: 'Rollen ausgewählt', ro: 'roluri selectate', pl: 'role wybrane', bg: 'роли избрани', ru: 'ролей выбрано', fr: 'rôles sélectionnés', cs: 'role vybráno', it: 'ruoli selezionati', ka: 'როლები არჩეულია' },
    'Inherited from Department': { de: 'Geerbt von Abteilung', ro: 'Moștenit de la departament', pl: 'Dziedziczone z działu', bg: 'Наследено от отдел', ru: 'Унаследовано от отдела', fr: 'Hérité du département', cs: 'Zděděno z oddělení', it: 'Ereditato dal dipartimento', ka: 'განყოფილებიდან მემკვიდრეობით' },
    'How long the invitation link works': { de: 'Wie lange der Einladungslink gültig ist', ro: 'Cât timp funcționează linkul de invitație', pl: 'Jak długo działa link zaproszeniowy', bg: 'Колко време работи връзката за покана', ru: 'Как долго действует ссылка-приглашение', fr: 'Durée de validité du lien d\'invitation', cs: 'Jak dlouho funguje pozvánkový odkaz', it: 'Quanto tempo funziona il link di invito', ka: 'რამდენ ხანს მუშაობს მოწვევის ბმული' },
    'Not selected': { de: 'Nicht ausgewählt', ro: 'Nu este selectat', pl: 'Nie wybrano', bg: 'Не е избрано', ru: 'Не выбрано', fr: 'Non sélectionné', cs: 'Nevybráno', it: 'Non selezionato', ka: 'არ არის არჩეული' },
    'Reset Form': { de: 'Formular zurücksetzen', ro: 'Resetează formularul', pl: 'Resetuj formularz', bg: 'Нулирай формуляр', ru: 'Сбросить форму', fr: 'Réinitialiser le formulaire', cs: 'Obnovit formulář', it: 'Reimposta modulo', ka: 'ფორმის გადატვირთვა' },
    'Send Invitation': { de: 'Einladung senden', ro: 'Trimite invitație', pl: 'Wyślij zaproszenie', bg: 'Изпрати покана', ru: 'Отправить приглашение', fr: 'Envoyer l\'invitation', cs: 'Odeslat pozvánku', it: 'Invia invito', ka: 'მოწვევის გაგზავნა' },
    'No open invitations': { de: 'Keine offenen Einladungen', ro: 'Fără invitații deschise', pl: 'Brak otwartych zaproszeń', bg: 'Няма отворени покани', ru: 'Нет открытых приглашений', fr: 'Aucune invitation ouverte', cs: 'Žádné otevřené pozvánky', it: 'Nessun invito aperto', ka: 'ღია მოწვევები არ არის' },
    'Create Invitation': { de: 'Einladung erstellen', ro: 'Creează invitație', pl: 'Utwórz zaproszenie', bg: 'Създай покана', ru: 'Создать приглашение', fr: 'Créer une invitation', cs: 'Vytvořit pozvánku', it: 'Crea invito', ka: 'მოწვევის შექმნა' },
    'Error sending invitation': { de: 'Fehler beim Senden der Einladung', ro: 'Eroare la trimiterea invitației', pl: 'Błąd podczas wysyłania zaproszenia', bg: 'Грешка при изпращане на покана', ru: 'Ошибка при отправке приглашения', fr: 'Erreur lors de l\'envoi de l\'invitation', cs: 'Chyba při odesílání pozvánky', it: 'Errore durante l\'invio dell\'invito', ka: 'მოწვევის გაგზავნის შეცდომა' },
    'Showing results': { de: 'Ergebnisse anzeigen', ro: 'Afișare rezultate', pl: 'Wyświetlanie wyników', bg: 'Показване на резултати', ru: 'Показаны результаты', fr: 'Affichage des résultats', cs: 'Zobrazení výsledků', it: 'Mostra risultati', ka: 'შედეგების ჩვენება' },
    'Team': { de: 'Team', ro: 'Echipa', pl: 'Zespół', bg: 'Екип', ru: 'Команда', fr: 'Équipe', cs: 'Tým', it: 'Squadra', ka: 'გუნდი' },
    'Switch Workspace': { de: 'Arbeitsbereich wechseln', ro: 'Schimbă spațiul de lucru', pl: 'Przełącz obszar roboczy', bg: 'Смени работно пространство', ru: 'Переключить рабочее пространство', fr: 'Changer d\'espace de travail', cs: 'Přepnout pracovní prostor', it: 'Cambia area di lavoro', ka: 'სამუშაო სივრცის შეცვლა' },
    'Select Workspace': { de: 'Arbeitsbereich auswählen', ro: 'Selectează spațiul de lucru', pl: 'Wybierz obszar roboczy', bg: 'Избери работно пространство', ru: 'Выберите рабочее пространство', fr: 'Sélectionner l\'espace de travail', cs: 'Vybrat pracovní prostor', it: 'Seleziona area di lavoro', ka: 'აირჩიეთ სამუშაო სივრცე' },
    'Select Language': { de: 'Sprache auswählen', ro: 'Selectează limba', pl: 'Wybierz język', bg: 'Избери език', ru: 'Выберите язык', fr: 'Sélectionner la langue', cs: 'Vybrat jazyk', it: 'Seleziona lingua', ka: 'აირჩიეთ ენა' },
    'Manage contact partners who can appear on offers': { de: 'Verwalten Sie Ansprechpartner, die in Angeboten erscheinen können', ro: 'Gestionează partenerii de contact care pot apărea în oferte', pl: 'Zarządzaj partnerami kontaktowymi, którzy mogą pojawić się w ofertach', bg: 'Управлявай контактни партньори, които могат да се появят в оферти', ru: 'Управление контактными партнерами, которые могут появляться в предложениях', fr: 'Gérer les partenaires de contact qui peuvent apparaître dans les offres', cs: 'Spravovat kontaktní partnery, kteří se mohou objevit v nabídkách', it: 'Gestisci i partner di contatto che possono apparire nelle offerte', ka: 'მართეთ საკონტაქტო პარტნიორები, რომლებიც შეიძლება გამოჩნდნენ შეთავაზებებში' },
    'System': { de: 'System', ro: 'Sistem', pl: 'System', bg: 'Система', ru: 'Система', fr: 'Système', cs: 'Systém', it: 'Sistema', ka: 'სისტემა' },
    'Please try different filters': { de: 'Bitte versuchen Sie andere Filter', ro: 'Vă rugăm să încercați alte filtre', pl: 'Spróbuj innych filtrów', bg: 'Моля, опитайте други филтри', ru: 'Попробуйте другие фильтры', fr: 'Veuillez essayer d\'autres filtres', cs: 'Zkuste prosím jiné filtry', it: 'Prova filtri diversi', ka: 'გთხოვთ სცადოთ სხვა ფილტრები' },
    'Search variants...': { de: 'Varianten suchen...', ro: 'Caută variante...', pl: 'Szukaj wariantów...', bg: 'Търси варианти...', ru: 'Поиск вариантов...', fr: 'Rechercher des variantes...', cs: 'Hledat varianty...', it: 'Cerca varianti...', ka: 'ვარიანტების ძიება...' },
    'View details': { de: 'Details ansehen', ro: 'Vezi detalii', pl: 'Zobacz szczegóły', bg: 'Виж детайли', ru: 'Просмотреть детали', fr: 'Voir les détails', cs: 'Zobrazit podrobnosti', it: 'Visualizza dettagli', ka: 'დეტალების ნახვა' },
    'Loading failed': { de: 'Laden fehlgeschlagen', ro: 'Încărcarea a eșuat', pl: 'Ładowanie nie powiodło się', bg: 'Зареждането не бе успешно', ru: 'Загрузка не удалась', fr: 'Le chargement a échoué', cs: 'Načítání selhalo', it: 'Caricamento fallito', ka: 'ჩატვირთვა ვერ მოხერხდა' },
    'Manage price lists for all workspaces in one central location': { de: 'Preislisten für alle Arbeitsbereiche an einem zentralen Ort verwalten', ro: 'Gestionează listele de prețuri pentru toate spațiile de lucru într-un loc central', pl: 'Zarządzaj listami cen dla wszystkich obszarów roboczych w jednej centralnej lokalizacji', bg: 'Управлявай ценови листи за всички работни пространства на едно централно място', ru: 'Управление прайс-листами для всех рабочих пространств в одном центральном месте', fr: 'Gérer les listes de prix pour tous les espaces de travail dans un emplacement central', cs: 'Spravovat ceníky pro všechny pracovní prostory na jednom centrálním místě', it: 'Gestisci i listini prezzi per tutti gli spazi di lavoro in una posizione centrale', ka: 'მართეთ ფასების სიები ყველა სამუშაო სივრცისთვის ერთ ცენტრალურ ადგილას' },
    'View Prices': { de: 'Preise anzeigen', ro: 'Vezi prețuri', pl: 'Zobacz ceny', bg: 'Виж цени', ru: 'Просмотреть цены', fr: 'Voir les prix', cs: 'Zobrazit ceny', it: 'Visualizza prezzi', ka: 'ფასების ნახვა' },
    'Edit Price': { de: 'Preis bearbeiten', ro: 'Editează preț', pl: 'Edytuj cenę', bg: 'Редактирай цена', ru: 'Редактировать цену', fr: 'Modifier le prix', cs: 'Upravit cenu', it: 'Modifica prezzo', ka: 'ფასის რედაქტირება' },
    'Update Price': { de: 'Preis aktualisieren', ro: 'Actualizează preț', pl: 'Aktualizuj cenę', bg: 'Актуализирай цена', ru: 'Обновить цену', fr: 'Mettre à jour le prix', cs: 'Aktualizovat cenu', it: 'Aggiorna prezzo', ka: 'ფასის განახლება' },
    'Price list created successfully': { de: 'Preisliste erfolgreich erstellt', ro: 'Lista de prețuri creată cu succes', pl: 'Lista cen utworzona pomyślnie', bg: 'Ценова листа създадена успешно', ru: 'Прайс-лист успешно создан', fr: 'Liste de prix créée avec succès', cs: 'Ceník úspěšně vytvořen', it: 'Listino prezzi creato con successo', ka: 'ფასების სია წარმატებით შეიქმნა' },
    'Price list updated successfully': { de: 'Preisliste erfolgreich aktualisiert', ro: 'Lista de prețuri actualizată cu succes', pl: 'Lista cen zaktualizowana pomyślnie', bg: 'Ценова листа актуализирана успешно', ru: 'Прайс-лист успешно обновлен', fr: 'Liste de prix mise à jour avec succès', cs: 'Ceník úspěšně aktualizován', it: 'Listino prezzi aggiornato con successo', ka: 'ფასების სია წარმატებით განახლდა' },
    'Price list deleted successfully': { de: 'Preisliste erfolgreich gelöscht', ro: 'Lista de prețuri ștearsă cu succes', pl: 'Lista cen usunięta pomyślnie', bg: 'Ценова листа изтрита успешно', ru: 'Прайс-лист успешно удален', fr: 'Liste de prix supprimée avec succès', cs: 'Ceník úspěšně smazán', it: 'Listino prezzi eliminato con successo', ka: 'ფასების სია წარმატებით წაიშალა' },
    'Price updated successfully': { de: 'Preis erfolgreich aktualisiert', ro: 'Preț actualizat cu succes', pl: 'Cena zaktualizowana pomyślnie', bg: 'Цена актуализирана успешно', ru: 'Цена успешно обновлена', fr: 'Prix mis à jour avec succès', cs: 'Cena úspěšně aktualizována', it: 'Prezzo aggiornato con successo', ka: 'ფასი წარმატებით განახლდა' },
    'No products in this category': { de: 'Keine Produkte in dieser Kategorie', ro: 'Nu există produse în această categorie', pl: 'Brak produktów w tej kategorii', bg: 'Няма продукти в тази категория', ru: 'Нет продуктов в этой категории', fr: 'Aucun produit dans cette catégorie', cs: 'V této kategorii nejsou žádné produkty', it: 'Nessun prodotto in questa categoria', ka: 'ამ კატეგორიაში პროდუქტები არ არის' },
    'Pos.': { de: 'Pos.', ro: 'Poz.', pl: 'Poz.', bg: 'Поз.', ru: 'Поз.', fr: 'Pos.', cs: 'Poz.', it: 'Pos.', ka: 'პოზ.' },
    'No items added yet.': { de: 'Noch keine Positionen hinzugefügt.', ro: 'Încă nu au fost adăugate articole.', pl: 'Nie dodano jeszcze pozycji.', bg: 'Все още не са добавени позиции.', ru: 'Позиции еще не добавлены.', fr: 'Aucun article ajouté pour le moment.', cs: 'Zatím nebyly přidány žádné položky.', it: 'Nessun articolo aggiunto ancora.', ka: 'პოზიციები ჯერ არ დაემატა.' },
    'Reset Filters': { de: 'Filter zurücksetzen', ro: 'Resetează filtrele', pl: 'Resetuj filtry', bg: 'Нулирай филтри', ru: 'Сбросить фильтры', fr: 'Réinitialiser les filtres', cs: 'Obnovit filtry', it: 'Reimposta filtri', ka: 'ფილტრების გადატვირთვა' },
    'mm': { de: 'mm', ro: 'mm', pl: 'mm', bg: 'mm', ru: 'мм', fr: 'mm', cs: 'mm', it: 'mm', ka: 'მმ' },
    'Send Offer': { de: 'Angebot senden', ro: 'Trimite ofertă', pl: 'Wyślij ofertę', bg: 'Изпрати оферта', ru: 'Отправить предложение', fr: 'Envoyer l\'offre', cs: 'Odeslat nabídku', it: 'Invia offerta', ka: 'შეთავაზების გაგზავნა' },
    'Confirm Offer': { de: 'Angebot bestätigen', ro: 'Confirmă ofertă', pl: 'Potwierdź ofertę', bg: 'Потвърди оферта', ru: 'Подтвердить предложение', fr: 'Confirmer l\'offre', cs: 'Potvrdit nabídku', it: 'Conferma offerta', ka: 'შეთავაზების დადასტურება' },
    'Filters': { de: 'Filter', ro: 'Filtre', pl: 'Filtry', bg: 'Филтри', ru: 'Фильтры', fr: 'Filtres', cs: 'Filtry', it: 'Filtri', ka: 'ფილტრები' },
    'List': { de: 'Liste', ro: 'Listă', pl: 'Lista', bg: 'Списък', ru: 'Список', fr: 'Liste', cs: 'Seznam', it: 'Elenco', ka: 'სია' },
    'Grid': { de: 'Raster', ro: 'Grillă', pl: 'Siatka', bg: 'Мрежа', ru: 'Сетка', fr: 'Grille', cs: 'Mřížka', it: 'Griglia', ka: 'ბადე' },
    'View': { de: 'Ansicht', ro: 'Vizualizare', pl: 'Widok', bg: 'Изглед', ru: 'Вид', fr: 'Vue', cs: 'Zobrazení', it: 'Visualizza', ka: 'ნახვა' },
    'Home': { de: 'Startseite', ro: 'Acasă', pl: 'Strona główna', bg: 'Начало', ru: 'Главная', fr: 'Accueil', cs: 'Domů', it: 'Home', ka: 'მთავარი' },
    'Success': { de: 'Erfolg', ro: 'Succes', pl: 'Sukces', bg: 'Успех', ru: 'Успех', fr: 'Succès', cs: 'Úspěch', it: 'Successo', ka: 'წარმატება' },
    'Error': { de: 'Fehler', ro: 'Eroare', pl: 'Błąd', bg: 'Грешка', ru: 'Ошибка', fr: 'Erreur', cs: 'Chyba', it: 'Errore', ka: 'შეცდომა' },
    'Warning': { de: 'Warnung', ro: 'Avertisment', pl: 'Ostrzeżenie', bg: 'Предупреждение', ru: 'Предупреждение', fr: 'Avertissement', cs: 'Varování', it: 'Avviso', ka: 'გაფრთხილება' },
    'Confirmation': { de: 'Bestätigung', ro: 'Confirmare', pl: 'Potwierdzenie', bg: 'Потвърждение', ru: 'Подтверждение', fr: 'Confirmation', cs: 'Potvrzení', it: 'Conferma', ka: 'დადასტურება' },
    'Saved': { de: 'Gespeichert', ro: 'Salvat', pl: 'Zapisano', bg: 'Запазено', ru: 'Сохранено', fr: 'Enregistré', cs: 'Uloženo', it: 'Salvato', ka: 'შენახული' },
    'Deleted': { de: 'Gelöscht', ro: 'Șters', pl: 'Usunięto', bg: 'Изтрито', ru: 'Удалено', fr: 'Supprimé', cs: 'Smazáno', it: 'Eliminato', ka: 'წაშლილი' },
    'Updated': { de: 'Aktualisiert', ro: 'Actualizat', pl: 'Zaktualizowano', bg: 'Актуализирано', ru: 'Обновлено', fr: 'Mis à jour', cs: 'Aktualizováno', it: 'Aggiornato', ka: 'განახლებული' },
    'Created': { de: 'Erstellt', ro: 'Creat', pl: 'Utworzono', bg: 'Създадено', ru: 'Создано', fr: 'Créé', cs: 'Vytvořeno', it: 'Creato', ka: 'შექმნილი' },
    'No data available': { de: 'Keine Daten verfügbar', ro: 'Nu sunt date disponibile', pl: 'Brak dostępnych danych', bg: 'Няма налични данни', ru: 'Нет доступных данных', fr: 'Aucune donnée disponible', cs: 'Žádná data k dispozici', it: 'Nessun dato disponibile', ka: 'მონაცემები არ არის ხელმისაწვდომი' },
    'Email': { de: 'E-Mail', ro: 'E-mail', pl: 'E-mail', bg: 'Имейл', ru: 'Электронная почта', fr: 'E-mail', cs: 'E-mail', it: 'E-mail', ka: 'ელფოსტა' },
    'Password': { de: 'Passwort', ro: 'Parolă', pl: 'Hasło', bg: 'Парола', ru: 'Пароль', fr: 'Mot de passe', cs: 'Heslo', it: 'Password', ka: 'პაროლი' },
    'First Name': { de: 'Vorname', ro: 'Prenume', pl: 'Imię', bg: 'Първо име', ru: 'Имя', fr: 'Prénom', cs: 'Jméno', it: 'Nome', ka: 'სახელი' },
    'Last Name': { de: 'Nachname', ro: 'Nume', pl: 'Nazwisko', bg: 'Фамилия', ru: 'Фамилия', fr: 'Nom de famille', cs: 'Příjmení', it: 'Cognome', ka: 'გვარი' },
    'Phone': { de: 'Telefon', ro: 'Telefon', pl: 'Telefon', bg: 'Телефон', ru: 'Телефон', fr: 'Téléphone', cs: 'Telefon', it: 'Telefono', ka: 'ტელეფონი' },
    'Mobile': { de: 'Mobil', ro: 'Mobil', pl: 'Komórka', bg: 'Мобилен', ru: 'Мобильный', fr: 'Mobile', cs: 'Mobilní', it: 'Cellulare', ka: 'მობილური' },
    'Address': { de: 'Adresse', ro: 'Adresă', pl: 'Adres', bg: 'Адрес', ru: 'Адрес', fr: 'Adresse', cs: 'Adresa', it: 'Indirizzo', ka: 'მისამართი' },
    'City': { de: 'Stadt', ro: 'Oraș', pl: 'Miasto', bg: 'Град', ru: 'Город', fr: 'Ville', cs: 'Město', it: 'Città', ka: 'ქალაქი' },
    'Country': { de: 'Land', ro: 'Țară', pl: 'Kraj', bg: 'Държава', ru: 'Страна', fr: 'Pays', cs: 'Země', it: 'Paese', ka: 'ქვეყანა' },
    'Language': { de: 'Sprache', ro: 'Limbă', pl: 'Język', bg: 'Език', ru: 'Язык', fr: 'Langue', cs: 'Jazyk', it: 'Lingua', ka: 'ენა' },
    'Title': { de: 'Titel', ro: 'Titlu', pl: 'Tytuł', bg: 'Заглавие', ru: 'Название', fr: 'Titre', cs: 'Název', it: 'Titolo', ka: 'სათაური' },
    'Description': { de: 'Beschreibung', ro: 'Descriere', pl: 'Opis', bg: 'Описание', ru: 'Описание', fr: 'Description', cs: 'Popis', it: 'Descrizione', ka: 'აღწერა' },
    'Systems': { de: 'Systeme', ro: 'Sisteme', pl: 'Systemy', bg: 'Системи', ru: 'Системы', fr: 'Systèmes', cs: 'Systémy', it: 'Sistemi', ka: 'სისტემები' },
    'Location': { de: 'Standort', ro: 'Locație', pl: 'Lokalizacja', bg: 'Местоположение', ru: 'Местоположение', fr: 'Emplacement', cs: 'Umístění', it: 'Posizione', ka: 'მდებარეობა' },
    'Contact': { de: 'Kontakt', ro: 'Contact', pl: 'Kontakt', bg: 'Контакт', ru: 'Контакт', fr: 'Contact', cs: 'Kontakt', it: 'Contatto', ka: 'კონტაქტი' },
    'Type': { de: 'Typ', ro: 'Tip', pl: 'Typ', bg: 'Тип', ru: 'Тип', fr: 'Type', cs: 'Typ', it: 'Tipo', ka: 'ტიპი' },
    'Industry': { de: 'Branche', ro: 'Industrie', pl: 'Branża', bg: 'Индустрия', ru: 'Отрасль', fr: 'Industrie', cs: 'Odvětví', it: 'Settore', ka: 'ინდუსტრია' },
    'Existing Offers': { de: 'Bestehende Angebote', ro: 'Oferte existente', pl: 'Istniejące oferty', bg: 'Съществуващи оферти', ru: 'Существующие предложения', fr: 'Offres existantes', cs: 'Existující nabídky', it: 'Offerte esistenti', ka: 'არსებული შეთავაზებები' },
    'Items Subtotal': { de: 'Zwischensumme Artikel', ro: 'Subtotal articole', pl: 'Suma częściowa pozycji', bg: 'Междинна сума позиции', ru: 'Промежуточная сумма позиций', fr: 'Sous-total des articles', cs: 'Mezisoučet položek', it: 'Subtotale articoli', ka: 'პოზიციების ქვეჯამი' },
    'Packaging': { de: 'Verpackung', ro: 'Ambalare', pl: 'Opakowanie', bg: 'Опаковка', ru: 'Упаковка', fr: 'Emballage', cs: 'Balení', it: 'Imballaggio', ka: 'შეფუთვა' },
    'VAT': { de: 'MwSt', ro: 'TVA', pl: 'VAT', bg: 'ДДС', ru: 'НДС', fr: 'TVA', cs: 'DPH', it: 'IVA', ka: 'დღგ' },
    'Item No.': { de: 'Art.-Nr.', ro: 'Nr. articol', pl: 'Nr pozycji', bg: '№ позиция', ru: '№ позиции', fr: 'N° article', cs: 'Č. položky', it: 'N. articolo', ka: '№ პოზიცია' },
    'Qty': { de: 'Menge', ro: 'Cant.', pl: 'Ilość', bg: 'Кол.', ru: 'Кол-во', fr: 'Qté', cs: 'Množ.', it: 'Qtà', ka: 'რაოდ.' },
    'Meter': { de: 'Meter', ro: 'Metru', pl: 'Metr', bg: 'Метър', ru: 'Метр', fr: 'Mètre', cs: 'Metr', it: 'Metro', ka: 'მეტრი' },
    'Price/Unit': { de: 'Preis/Einheit', ro: 'Preț/unitate', pl: 'Cena/jednostka', bg: 'Цена/единица', ru: 'Цена/единица', fr: 'Prix/unité', cs: 'Cena/jednotka', it: 'Prezzo/unità', ka: 'ფასი/ერთეული' },
    'Discount': { de: 'Rabatt', ro: 'Reducere', pl: 'Zniżka', bg: 'Отстъпка', ru: 'Скидка', fr: 'Remise', cs: 'Sleva', it: 'Sconto', ka: 'ფასდაკლება' },
    'Amount': { de: 'Betrag', ro: 'Sumă', pl: 'Kwota', bg: 'Сума', ru: 'Сумма', fr: 'Montant', cs: 'Částka', it: 'Importo', ka: 'თანხა' },
    'Loading product categories...': { de: 'Produktkategorien werden geladen...', ro: 'Se încarcă categoriile de produse...', pl: 'Ładowanie kategorii produktów...', bg: 'Зареждане на категории продукти...', ru: 'Загрузка категорий продуктов...', fr: 'Chargement des catégories de produits...', cs: 'Načítání kategorií produktů...', it: 'Caricamento categorie prodotti...', ka: 'პროდუქტების კატეგორიების ჩატვირთვა...' },
    'No categories found': { de: 'Keine Kategorien gefunden', ro: 'Nu s-au găsit categorii', pl: 'Nie znaleziono kategorii', bg: 'Не са намерени категории', ru: 'Категории не найдены', fr: 'Aucune catégorie trouvée', cs: 'Kategorie nenalezeny', it: 'Nessuna categoria trovata', ka: 'კატეგორიები არ მოიძებნა' },
    // Add more as needed...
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

// Translate string
function translateString(str, locale) {
    if (typeof str !== 'string') return str;
    
    // Skip references
    if (str.includes('.') && str.match(/^[a-z]+\.[a-z.]+$/)) return str;
    
    // Check dictionary
    if (TRANSLATIONS[str] && TRANSLATIONS[str][locale]) {
        return TRANSLATIONS[str][locale];
    }
    
    return str;
}

// Main function
function main() {
    const localesDir = path.join(__dirname, '../resources/js/locales');
    const needsPath = path.join(__dirname, '../translation-needs.json');
    
    if (!fs.existsSync(needsPath)) {
        console.error('❌ translation-needs.json not found.');
        process.exit(1);
    }
    
    const translationNeeds = JSON.parse(fs.readFileSync(needsPath, 'utf-8'));
    
    console.log('🌍 Applying comprehensive translations...\n');
    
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
            } else if (strings.length > 0) {
                console.log(`   ⚠️  ${module}: ${strings.length} strings still need translation`);
            }
        }
    }
    
    console.log('\n✅ Translation application complete!');
    console.log('\n⚠️  Remaining strings can be translated using:');
    console.log('   - Translation services (Google Translate API, DeepL, etc.)');
    console.log('   - Manual translation by native speakers');
    console.log('   - Expanding the TRANSLATIONS dictionary in this script');
}

main();

