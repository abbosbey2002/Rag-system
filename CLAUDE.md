# CLAUDE.md

This file provides guidance to Claude Code (claude.ai/code) when working with code in this repository.

## Commands

```bash
# All artisan/composer commands run inside Docker:
docker exec supportbot-app-1 php artisan <command>
docker exec supportbot-app-1 composer <command>

# Migrate
docker exec supportbot-app-1 php artisan migrate --force

# Queue worker
docker exec supportbot-app-1 php artisan queue:listen --tries=1

# Tests
docker exec supportbot-app-1 php artisan test
docker exec supportbot-app-1 php artisan test --filter TestName

# Autoload rebuild (after adding new module classes)
docker exec supportbot-app-1 composer dump-autoload -o
```

## Architecture

RAG-based AI Telegram Support Bot — **modular structure** using `nwidart/laravel-modules`.

### Full message flow
```
Telegram → POST /api/telegram/webhook
  → Modules\Telegram\Http\Controllers\TelegramController
  → Modules\Telegram\Jobs\ProcessMessageJob  (Redis queue)
      → Modules\Rag\Services\RagService::getRelevantChunks()   ← pgvector cosine search
      → Modules\Rag\Services\RagService::buildPrompt()
      → Modules\Rag\Services\OpenAIService::chat()             ← gpt-4o-mini
      → Modules\Telegram\Services\TelegramService::sendMessage()
```

### Document ingestion flow
```
Admin uploads PDF/TXT at /admin/documents/create (Blade form)
  → Modules\Admin\Http\Controllers\DocumentController::store()
  → Modules\Rag\Jobs\GenerateEmbeddingJob  (Redis queue)
      → split into ~800-char sentence-aware chunks
      → Modules\Rag\Services\OpenAIService::embed()  ← text-embedding-3-small
      → store vector in document_chunks.embedding (vector(1536))
```

### Modules (`Modules/`)

| Module | Namespace | Responsibility |
|--------|-----------|---------------|
| **Telegram** | `Modules\Telegram` | Webhook controller, TelegramService, ProcessMessageJob |
| **Rag** | `Modules\Rag` | OpenAIService, RagService, GenerateEmbeddingJob |
| **Admin** | `Modules\Admin` | Blade admin panel — Dashboard + Document CRUD |

Each module has: `Providers/`, `app/Http/Controllers/`, `app/Services/`, `app/Jobs/`, `resources/views/`, `routes/`.

### Admin panel (Blade + Tailwind)
- Routes: `/admin/*` (web middleware)
- Views namespace: `admin::` (e.g. `view('admin::dashboard')`)
- Layout: `Modules/Admin/resources/views/layouts/app.blade.php`
- Pages: dashboard, documents/index, documents/create, documents/show

### Models (`app/Models/` — shared across modules)
- `User` — identified by `telegram_id`
- `Chat` → belongs to User
- `Message` → belongs to Chat, role: `user|assistant`
- `Document` — stores full extracted text in `content`
- `DocumentChunk` — `embedding vector(1536)` with ivfflat cosine index

### Key database notes
- PostgreSQL image: `pgvector/pgvector:pg15` (NOT standard postgres)
- Similarity search: `ORDER BY embedding <=> $vector::vector LIMIT 5`
- Vector stored via raw `DB::statement('UPDATE ... SET embedding = ?::vector ...')`

### Adding a new module
```bash
docker exec supportbot-app-1 php artisan module:make ModuleName
# Then register its ServiceProvider in bootstrap/providers.php
```

### Environment variables required
```
OPENAI_API_KEY=
TELEGRAM_BOT_TOKEN=
```

### Rules
- **Never** call OpenAI synchronously in controllers — always dispatch a Job
- Queue: Redis (`QUEUE_CONNECTION=redis`)
- PDF extraction requires `pdftotext` (poppler-utils) in the Docker container
