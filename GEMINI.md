# Catalog Remake - Clean Architecture Project

This is a clean implementation of the catalog project following **Clean Architecture**, **Domain-Driven Design (DDD)**, and **CQRS** principles.

## Current Status

✅ **Basic scaffolding created** - Four-layer architecture structure is in place  
⏳ **Modules** - Will be implemented as we progress  
⏳ **Migration** - No code migrated yet, this is a fresh start

## Project Structure

```
catalog-remake/
├── src/                           # Clean Architecture layers
│   ├── Domain/                    # Pure business logic (framework-independent)
│   │   └── Shared/                # Cross-module shared elements
│   │       ├── Contracts/
│   │       ├── Enums/
│   │       ├── Traits/
│   │       └── ValueObjects/
│   │
│   ├── Application/               # Use cases and orchestration
│   │   ├── Bus/Contracts/
│   │   └── Providers/
│   │
│   ├── Infrastructure/            # External concerns (DB, Jobs, APIs)
│   │   └── Providers/
│   │
│   └── Presentation/              # HTTP/CLI entry points
│
├── resources/js/                  # Frontend structure
│   ├── shared/                    # Shared components and utilities
│   │   ├── components/ui/         # shadcn-vue components
│   │   ├── composables/
│   │   ├── layouts/
│   │   ├── lib/
│   │   ├── types/
│   │   └── constants/
│   └── actions/                   # Wayfinder-generated actions
│
├── app/                           # Laravel standard (minimal)
│   └── Providers/
│
├── database/
│   ├── migrations/
│   ├── seeders/
│   └── factories/
│
└── tests/
    ├── Unit/
    └── Feature/
```

## Architecture Guidelines

**CRITICAL**: Before implementing any module, read the architecture guidelines:

📖 **[Architecture Guidelines](../../../.gemini/antigravity/brain/346870ce-00b4-400a-8c9c-6a2f63570a98/architecture_guidelines.md)**

This document contains:
- Four-layer architecture rules
- Dependency rules (dependencies point inward)
- CQRS patterns
- Naming conventions
- Module structure templates
- Critical do's and don'ts

## Adding a New Module

When you're ready to implement a module (e.g., Users, Catalog, Orders), create this structure:

### Backend Module Structure

```
src/
├── Domain/{ModuleName}/
│   ├── Entities/
│   ├── ValueObjects/
│   ├── Enums/
│   ├── Events/
│   ├── Exceptions/
│   ├── Policies/
│   ├── Observers/
│   ├── Repositories/
│   └── Services/
│
├── Application/{ModuleName}/
│   ├── Commands/
│   ├── CommandHandlers/
│   ├── Queries/
│   ├── QueryHandlers/
│   ├── Services/
│   ├── Data/
│   └── Contracts/
│
├── Infrastructure/{ModuleName}/
│   ├── Persistence/
│   │   ├── Models/
│   │   └── Repositories/
│   ├── Jobs/
│   ├── Notifications/
│   ├── Services/
│   └── Listeners/
│
└── Presentation/{ModuleName}Management/
    ├── Controllers/
    ├── Requests/
    ├── Resources/
    ├── Middlewares/
    └── routes/
```

### Frontend Module Structure

```
resources/js/{ModuleName}/
├── Pages/
│   ├── Index.vue
│   ├── Show.vue
│   ├── Create.vue
│   └── Edit.vue
├── Components/
├── Composables/
└── Types/
```

## Technology Stack

- **Laravel**: 12.40.2
- **PHP**: 8.2.29
- **Inertia.js**: v2 (server: 2.0.11, client: 2.1.2)
- **Vue**: 3.5.18 (Composition API)
- **TypeScript**: Latest
- **TailwindCSS**: 4.1.12
- **shadcn-vue**: Latest
- **Wayfinder**: For type-safe routing

## Composer Autoloading

Add this to `composer.json`:

```json
"autoload": {
    "psr-4": {
        "Src\\": "src/",
        "App\\": "app/"
    }
}
```

Then run: `composer dump-autoload`

## Next Steps

1. ✅ Review architecture guidelines
2. ⏳ Choose first module to implement
3. ⏳ Create module structure following guidelines
4. ⏳ Implement Domain layer (entities, value objects)
5. ⏳ Implement Application layer (commands, queries, services)
6. ⏳ Implement Infrastructure layer (repositories, jobs)
7. ⏳ Implement Presentation layer (controllers, requests)
8. ⏳ Create frontend module (pages, components)
9. ⏳ Write tests
10. ⏳ Push to GitHub

## Important Notes

> **No Migration Yet**: This is a fresh implementation. No code has been migrated from the old catalog project.

> **Guidelines First**: Always consult the architecture guidelines before creating new code.

> **Module by Module**: Implement one module at a time, validate it works, then move to the next.

---

**Ready to start implementing modules when you are!** 🚀
