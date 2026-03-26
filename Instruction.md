# AI Telegram Support Bot (RAG SaaS) — Instruction.md

## 🎯 PROJECT GOAL

Build a production-ready AI-powered Telegram Support Bot using Laravel with RAG (Retrieval-Augmented Generation).

The system must:
- Answer user questions via Telegram
- Use company-specific knowledge (documents)
- Support multiple clients (multi-tenant ready)
- Be scalable and queue-based

---
Use Modular system
https://nwidart.com/laravel-modules/v6/introduction
---

# 🧠 CORE CONCEPT

This is NOT a simple chatbot.

System flow:

User → Telegram → Laravel Webhook → Queue Job → RAG → LLM → Response → Telegram

If context (RAG) is missing → system is useless.

---

# 🧱 TECH STACK

- Laravel 12 (API only)
- PostgreSQL
- pgvector (for embeddings)
- Redis (queues + cache)
- OpenAI API
- Telegram Bot API
- Docker (optional but recommended)

---

# 🧱 PROJECT STRUCTURE

app/
 ├── Http/
 │    └── Controllers/
 │         └── TelegramController.php
 │
 ├── Services/
 │    ├── TelegramService.php
 │    ├── OpenAIService.php
 │    ├── RAGService.php
 │
 ├── Jobs/
 │    ├── ProcessMessageJob.php
 │    ├── GenerateEmbeddingJob.php
 │
 ├── Models/
 │    ├── User.php
 │    ├── Chat.php
 │    ├── Message.php
 │    ├── Document.php
 │    ├── DocumentChunk.php

---

# 🧱 DATABASE DESIGN

## users
- id
- tenant_id (future)
- telegram_id (indexed)
- name
- created_at

## chats
- id
- user_id
- created_at

## messages
- id
- chat_id
- role (user/assistant)
- content (text)
- created_at

## documents
- id
- tenant_id (future)
- title
- created_at

## document_chunks
- id
- document_id
- content (text)
- embedding (vector 1536)
- created_at

---

# 🧠 IMPORTANT: VECTOR INDEX

You MUST create index:

CREATE INDEX document_chunks_embedding_idx
ON document_chunks
USING ivfflat (embedding vector_cosine_ops);

---

# 🧱 TELEGRAM INTEGRATION

## Webhook Route

POST /api/telegram/webhook

## Controller Logic

- Extract message
- Get chat_id
- Dispatch ProcessMessageJob

---

# 🧱 QUEUE SYSTEM

Use Redis queue.

Jobs:

## 1. ProcessMessageJob

Responsibilities:
- Save user message
- Call RAGService
- Call OpenAIService
- Save AI response
- Send message to Telegram

## 2. GenerateEmbeddingJob

Responsibilities:
- Chunk document
- Generate embeddings
- Save to DB

---

# 🧠 RAG IMPLEMENTATION

## STEP 1: Chunking

- Split text into ~500–1000 token chunks
- Avoid too large chunks

## STEP 2: Embedding

Use OpenAI embeddings:

model: text-embedding-3-small

## STEP 3: Similarity Search

SQL:

SELECT content
FROM document_chunks
ORDER BY embedding <=> :query_embedding
LIMIT 5;

## STEP 4: Prompt

System prompt:

"You are a support assistant. Answer ONLY using provided context. If answer is not in context, say you don't know."

Final prompt:

Context:
{top_chunks}

User:
{question}

---

# 🧱 SERVICES

## OpenAIService

Methods:
- embed(text)
- chat(messages)

---

## RAGService

Methods:
- getRelevantChunks(question)
- buildPrompt(question, chunks)

---

## TelegramService

Methods:
- sendMessage(chat_id, text)

---

# 🧱 MESSAGE FLOW (CRITICAL)

1. Telegram sends webhook
2. Controller dispatches job
3. Job:
   - saves message
   - gets embedding
   - retrieves chunks
   - builds prompt
   - calls OpenAI
   - sends response

---

# 🧱 ADMIN FUNCTION (MVP)

Minimal:

- Upload document (PDF/TXT)
- Extract text
- Dispatch GenerateEmbeddingJob

---

# 🧱 ENV VARIABLES

- OPENAI_API_KEY
- TELEGRAM_BOT_TOKEN
- DB config
- REDIS config

---

# 🧱 PERFORMANCE RULES

- NEVER call OpenAI synchronously in controller
- ALWAYS use queue
- Cache repeated queries (optional)

---

# 🧱 SECURITY

- Validate webhook input
- Rate limit messages
- Sanitize user input

---

# 🧱 MVP SCOPE

MUST HAVE:
- Telegram bot working
- Message → AI response
- Document upload
- RAG working

DO NOT BUILD:
- Fancy UI
- Billing system (yet)
- Complex dashboards

---

# 📅 DEVELOPMENT PLAN

## DAY 1
- Telegram bot setup
- Webhook working
- Laravel endpoint

## DAY 2
- OpenAI chat integration
- Basic responses

## DAY 3
- RAG implementation
- Embeddings + search

---

# ⚠️ COMMON MISTAKES

- Skipping RAG → useless bot
- No queue → slow system
- Overengineering → no product
- Large chunks → bad answers

---

# 🎯 FINAL REQUIREMENT

System must:

- Respond within 3–5 seconds
- Answer based on documents
- Be extendable to multi-tenant

---

# 🚀 FUTURE (NOT NOW)

- Multi-tenant support
- Subscription billing
- Analytics dashboard
- AI optimization

---

# 🔥 IMPORTANT

Do NOT optimize early.
Do NOT overengineer.

Build → Test → Improve.

---

END OF INSTRUCTION
