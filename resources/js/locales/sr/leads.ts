export default {
    title: "Lidovi",
    subtitle: "Pregled",
    description: "Upravljajte svim lidovima, njihovim statusom i napretkom na jednom mestu.",

    // Status Labels
    status: {
        label: "Status",
        new: "Novo",
        in_progress: "U obradi",
        qualified: "Kvalifikovan",
        unqualified: "Nekvalifikovan",
        converted: "Konvertovan",
        interested: "Zainteresovan",
        no_interest: "Nema interesa",
        blocked: "Blokiran"
    },

    // Priority Labels
    priority: {
        label: "Prioritet",
        title: "Prioritet",
        low: "Nizak",
        medium: "Srednji",
        high: "Visok",
        very_high: "Veoma visok"
    },

    // Activity Log Messages
    activity: {
        status_change: "Status promenjen sa \"{old}\" na \"{new}\"",
        priority_change: "Prioritet promenjen sa \"{old}\" na \"{new}\"",
        assigned: "Dodeljeno",
        assignment: "Lid dodeljen",
        imported: "Uvezeno",
        blocked: "Lid blokiran",
        unblocked: "Lid odblokiran"
    },

    // Dashboard Statistics
    stats: {
        total: "Ukupno",
        new: "Novo",
        in_progress: "U obradi",
        converted: "Konvertovan",
        interested: "Zainteresovan",
        no_interest: "Nema interesa",
        conversion: "{value} konverzija",
        very_high_priority: "Veoma visok prioritet",
        high_priority: "Visok prioritet",
        medium_priority: "Srednji prioritet",
        low_priority: "Nizak prioritet",
        existing_customers: "Postojeći kupci",
        percent_of_leads: "{percent} lidova",
        overview_title: "Pregled lidova",
        blocked_leads: "Blokirani lidovi",
        conversion_rate: "Stopa konverzije"
    },

    // Tabs
    tabs: {
        list: "Lista",
        dashboard: "Instrument tabla",
        overview: "Pregled",
        sessions: "Sesije",
        visits: "Istorija navigacije",
        activities: "Aktivnosti"
    },

    // Filters (LeadFilters.vue)
    filters: {
        title: "Filter i pretraga",
        description: "Precizirajte rezultate lidova",
        active: "Aktivan",
        reset: "Resetuj",
        // Field Labels & Placeholders
        search_label: "Pretraga",
        search_placeholder: "Firma, Ime, E-pošta, Telefon...",
        status_label: "Status",
        status_placeholder: "Svi statusi",
        priority_label: "Prioritet",
        priority_placeholder: "Svi prioriteti",
        owner_label: "Odgovorna osoba",
        owner_placeholder: "Sve odgovorne osobe",
        country_label: "Država",
        country_placeholder: "npr. DE, AT, CH",
        region_label: "Region",
        region_placeholder: "npr. Južna Nemačka",
        state_label: "Pokrajina",
        state_placeholder: "npr. Bavarska",
        date_from_label: "Uvezeno od",
        date_to_label: "Uvezeno do",
        // Sections
        engagement_title: "Metrike angažovanja",
        flags_title: "Oznake",
        // Engagement Fields
        min_clicks: "Min. klikova",
        max_clicks: "Maks. klikova",
        min_duration: "Min. trajanje (sek)",
        max_duration: "Maks. trajanje (sek)",
        // Flags
        has_reminders: "Ima podsetnike",
        is_blocked: "Blokiran",
        // Actions
        apply: "Primeni filter",
        extended: "Prošireni filteri",
        hide: "Sakrij filtere",

        // Direct field names (for MultiSelect labels/placeholders)
        status: "Status",
        priority: "Prioritet",
        country: "Država",
        region: "Region",
        state: "Pokrajina",
        assigned_to: "Odgovorna osoba"
    },

    // Table Headers (LeadList.vue)
    table: {
        company: "Firma",
        contact: "Kontakt",
        location: "Lokacija",
        team: "Tim",
        status: "Status",
        priority: "Prioritet",
        created: "Kreirano",
        selected: "{count} lidova izabrano",
        clear_selection: "Poništi izbor",
        customer: "Kupac"
    },

    // List View Elements (LeadList.vue)
    list: {
        empty_title: "Nisu pronađeni lidovi",
        empty_description: "Nisu pronađeni lidovi koji odgovaraju kriterijumima filtera.",
        load_more: "Učitaj više",
        showing_of: "Prikazano {from} do {to} od {total} unosa",
        assign_button: "Dodeli",
        select_user: "Izaberi korisnika...",
        unassigned: "Nedodeljeno",
        no_name: "Nema imena",
        website_tooltip: "Otvori veb sajt"
    },

    // Detailed View (Show.vue / Expanded Row)
    details: {
        contact: "Kontakt",
        engagement: "Angažovanje",
        location: "Lokacija",
        reminders: "Podsetnici",
        last_activity: "Poslednja aktivnost",
        assigned_to: "Dodeljeno",
        matched_customer: "Dodeljeni kupac",
        is_customer: "Postojeći kupac",
        show_customer: "Prikaži kupca",
        activities: "Aktivnosti",
        page_views: "Pregledi stranica",
        duration: "Ukupno trajanje"
    },

    // Assignment Component
    assignment: {
        label: "Odgovoran",
        search_placeholder: "Traži zaposlenog...",
        no_employee_found: "Zaposleni nije pronađen",
        not_assigned: "Nedodeljeno",
    },

    // General Actions
    actions: {
        view: "Prikaži",
        edit: "Uredi",
        delete: "Obriši",
        block: "Blokiraj",
        unblock: "Odblokiraj",
        confirm_delete: "Da li ste sigurni?",
        cancel: "Otkaži",
        assign: "Dodeli",
        my_leads: "Moji lidovi",
        my_leads_tooltip: "Ova funkcija je dostupna tek nakon što su svi kontakt partneri uneti i uparivanje kupaca završeno.",
        compare_customers: 'Uporedi sa kupcima',
        confirm_compare: 'Da li želite da uporedite sve lidove sa postojećim kupcima? Ovo može potrajati.',
        compare_loading: 'Poređenje...',
        check_leads: 'Proveri lidove',
        check_loading: 'Analiza...',
        import: 'Uvoz',
        import_running: 'Uvoz u toku...',
        import_tooltip: 'Posetite Aktivnosti da biste videli napredak',
    },

    // Notifications & Messages
    messages: {
        status_updated: "Status uspešno ažuriran",
        priority_updated: "Prioritet uspešno ažuriran",
        assigned: "Lidovi uspešno dodeljeni",
        assign_error: "Greška pri dodeli",
        blocked: "Lid blokiran",
        unblocked: "Lid odblokiran"
    },

    // Time Formatting
    time: {
        just_now: "upravo sada",
        minutes_ago: "pre {min} min.",
        hours_ago: "pre {hours} sati",
        days_ago: "pre {days} dan|pre {days} dana"
    },

    // Breadcrumbs / Navigation
    breadcrumbs: {
        dashboard: "Instrument tabla",
        leads: "Lidovi",
        details: "Detalji lida"
    },
    show: {
        unknown_lead: "Nepoznat lid",
        fallback_title: "Lid"
    },

    // General Buttons
    back: "Nazad na pregled",

    // Dashboard Specifics
    dashboard: {
        title: 'Instrument tabla lidova',
        overview: 'Pregled',
        analysis: 'Analize',
        contact_partners: 'Kontakt partneri',
        activities: 'Aktivnosti',
        import_history: 'Aktivnosti i istorija uvoza',
        import_history_subtitle: 'Pregled svih kretanja i uvoza',
        activity_feed: {
            title: "Vremenska linija aktivnosti",
            empty: "Nisu pronađene aktivnosti",
            by: "od"
        },
        import_history_section: {
            title: "Istorija uvoza",
            empty: "Nisu pronađeni uvozi",
            started: "Započeto",
            ended: "Završeno",
            duration: "Trajanje",
            status: {
                completed: "Završeno",
                running: "U toku",
                failed: "Neuspešno"
            }
        },
        import_stats: {
            today: "Uvezeno danas",
            this_week: "Ove nedelje",
            this_month: "Ovog meseca",
            total: "Ukupno uvezeno"
        },
        charts: {
            title: "Analize i grafikoni",
            subtitle: "Detaljne vizualizacije vaših podataka o lidovima",
            days_7: "7 dana",
            days_30: "30 dana",
            days_90: "90 dana",
            status_trend: "Trend statusa",
            growth: "Rast (kumulativno)",
            status_distribution: "Distribucija statusa",
            priority_distribution: "Distribucija prioriteta",
            top_regions: "Top regioni",
            top_sources: "Top izvori",
            channel_mix: "Miks kanala",
            leads_over_time: "Lidovi kroz vreme (dnevno)",
            no_data: "Nema dostupnih podataka",
            new_leads: "Novi lidovi",
            total_leads: "Ukupno lidova"
        }
    },

    // Contact Partners
    contact_partners: {
        title: 'Top Kontakt partneri',
        subtitle: 'Učinak i dodele detaljno',
        leads: 'Lidovi',
        won: 'Konvertovano',
        rate: 'Stopa',
        assigned_leads: 'Dodeljeni lidovi',
        no_data: 'Nema dostupnih podataka o kontakt partnerima',
        search_placeholder: 'Pretraga...',
        all: 'Sve',
        table: {
            company: 'Firma',
            status: 'Status',
            priority: 'Prioritet',
            date: 'Datum'
        },
        actions: {
            load_more: 'Učitaj više'
        },
        empty: 'Nisu pronađeni lidovi'
    }
};
