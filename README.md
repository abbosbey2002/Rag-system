# SupportBot — AI Telegram Support Bot

RAG (Retrieval-Augmented Generation) asosidagi Telegram support bot. Bot faqat yuklangan hujjatlardagi ma'lumot asosida javob beradi.

---

## Texnologiyalar

- **Laravel 12** — backend framework
- **PostgreSQL + pgvector** — ma'lumotlar bazasi va vektorli qidiruv
- **Redis** — queue va cache
- **OpenAI API** — embedding (`text-embedding-3-small`) va chat (`gpt-4o-mini`)
- **Telegram Bot API** — foydalanuvchi interfeysi
- **Docker** — konteynerlashtirish

---

## Talablar

- [Docker Desktop](https://www.docker.com/products/docker-desktop/) o'rnatilgan bo'lishi kerak
- OpenAI API kaliti ([platform.openai.com](https://platform.openai.com))
- Telegram bot tokeni (quyida ko'rsatilgan)

---

## 1-qadam: Telegram Bot yaratish

1. Telegramda **[@BotFather](https://t.me/BotFather)** ni oching
2. `/newbot` buyrug'ini yuboring
3. Bot uchun **ism** kiriting (masalan: `MySupport Bot`)
4. Bot uchun **username** kiriting (masalan: `mysupport_bot`) — username `bot` bilan tugashi shart
5. BotFather sizga token beradi:
   ```
   Use this token to access the HTTP API:
   7123456789:AAFxxxxxxxxxxxxxxxxxxxxxxxxxxxxxxxxx
   ```
   Bu tokenni saqlang — keyingi qadamda kerak bo'ladi.

---

## 2-qadam: OpenAI API kaliti olish

1. [platform.openai.com/api-keys](https://platform.openai.com/api-keys) ga kiring
2. **"Create new secret key"** tugmasini bosing
3. Kalitni nusxalab oling:
   ```
   sk-proj-xxxxxxxxxxxxxxxxxxxxxxxxxxxxxxxxxxxxxxxx
   ```

> **Muhim:** OpenAI hisobingizda kredit mavjud bo'lishi kerak.

---

## 3-qadam: Loyihani sozlash

### 3.1 Repozitoriyani klonlash

```bash
git clone <repo-url> supportbot
cd supportbot
```

### 3.2 `.env` faylni yaratish

```bash
cp .env.example .env
```

### 3.3 `.env` faylga tokenlarni kiritish

`.env` faylini matn muharririda oching va quyidagi qatorlarni to'ldiring:

```env
OPENAI_API_KEY=sk-proj-xxxxxxxxxxxxxxxxxxxxxxxxxxxxxxxx
TELEGRAM_BOT_TOKEN=7123456789:AAFxxxxxxxxxxxxxxxxxxxxxxxxxxxxxxxxx
```

Qolgan sozlamalar (`DB_*`, `REDIS_*`) Docker uchun allaqachon to'g'ri sozlangan — o'zgartirmasangiz ham bo'ladi.

---

## 4-qadam: Loyihani ishga tushirish

```bash
# 1. Docker konteynerlarni yoqish
docker compose up -d

# 2. APP_KEY generatsiya qilish
docker exec supportbot-app-1 php artisan key:generate

# 3. Ma'lumotlar bazasini yaratish
docker exec supportbot-app-1 php artisan migrate

# 4. Frontend build
docker exec supportbot-app-1 npm run build
```

Loyiha ishga tushdi. Admin panelini tekshiring:

```
http://localhost:9080/admin
```

---

## 5-qadam: Telegram Webhook ulash

Telegram botni ilovangizga ulash uchun **webhook** o'rnatish kerak. Bot xabarlarni sizning serveringizga yuborishi uchun server **HTTPS** va **public IP** bo'lishi shart.

### Variant A: Production server (tavsiya etiladi)

Serveringiz domenini bilsangiz (masalan: `https://yourdomain.com`):

```bash
curl "https://api.telegram.org/bot<TELEGRAM_BOT_TOKEN>/setWebhook?url=https://yourdomain.com/api/telegram/webhook"
```

Muvaffaqiyatli bo'lsa javob:
```json
{"ok": true, "result": true, "description": "Webhook was set"}
```

### Variant B: Local development — ngrok orqali

Lokal ishlab chiqishda serveringiz internetdan ko'rinmaydi. **ngrok** tunnel yaratadi.

**1. ngrok o'rnatish:**
```bash
# macOS
brew install ngrok

# Yoki ngrok.com saytidan yuklab oling
```

**2. ngrok ni ishga tushirish:**
```bash
ngrok http 9080
```

Ekranda shunday chiqadi:
```
Forwarding  https://abc123.ngrok-free.app -> http://localhost:9080
```

**3. Webhook o'rnatish** (ngrok URL bilan):
```bash
curl "https://api.telegram.org/bot<TELEGRAM_BOT_TOKEN>/setWebhook?url=https://abc123.ngrok-free.app/api/telegram/webhook"
```

> **Eslatma:** ngrok bepul versiyasida URL har safar o'zgaradi. Qayta ishga tushirsangiz — webhookni qayta o'rnatishingiz kerak.

### Webhook holatini tekshirish

```bash
curl "https://api.telegram.org/bot<TELEGRAM_BOT_TOKEN>/getWebhookInfo"
```

Javobda `"url"` maydoni to'g'ri manzilni ko'rsatishi kerak.

### Webhookni o'chirish (kerak bo'lsa)

```bash
curl "https://api.telegram.org/bot<TELEGRAM_BOT_TOKEN>/deleteWebhook"
```

---

## 6-qadam: Hujjat yuklash

Bot javob bera olishi uchun unga bilim bazasi kerak. Admin paneldan hujjat yuklang:

1. `http://localhost:9080/admin/documents/create` ga kiring
2. **Sarlavha** kiriting (masalan: `Kompaniya FAQ`)
3. **Fayl** tanlang (PDF yoki TXT, max 40MB)
4. **Yuklash** tugmasini bosing

Fayl yuklanganidan so'ng, tizim avtomatik ravishda:
- Matnni chunklarga bo'ladi (~800 belgi)
- Har bir chunk uchun OpenAI embedding yaratadi
- Vektorlarni bazaga saqlaydi

Bu jarayon faylning hajmiga qarab **1–5 daqiqa** davom etishi mumkin.

> Chunklar soni `http://localhost:9080/admin/documents` sahifasida ko'rinadi. Agar "Jarayonda..." deb tursa — queue hali ishlayapti.

---

## Queue (navbat) ishlatish

Embedding yaratish va bot javoblari queue orqali ishlaydi. Queue worker doim yoqiq bo'lishi kerak:

```bash
# Foreground (log ko'rish uchun)
docker exec supportbot-app-1 php artisan queue:listen --tries=1

# Yoki docker compose bilan avtomatik (docker-compose.yml ga qo'shilsa)
```

> `composer dev` buyrug'i queue worker ni avtomatik ishga tushiradi (lokal ishlab chiqish uchun).

---

## Tizim arxitekturasi

```
Foydalanuvchi
     │
     ▼ Telegram xabar yuboradi
Telegram Server
     │
     ▼ POST /api/telegram/webhook
TelegramController
     │
     ▼ Dispatch (Redis queue)
ProcessMessageJob
     ├─► pgvector similarity search (eng yaqin 5 chunk)
     ├─► OpenAI gpt-4o-mini ga yuboradi
     └─► Telegram orqali javob qaytaradi

Admin Panel (/admin)
     │
     ▼ PDF/TXT yuklash
DocumentController
     │
     ▼ Dispatch (Redis queue)
GenerateEmbeddingJob
     ├─► Matnni chunklarga bo'ladi
     ├─► OpenAI text-embedding-3-small
     └─► pgvector bazasiga saqlaydi
```

---

## Foydali buyruqlar

```bash
# Konteyner holati
docker compose ps

# Loglarni ko'rish
docker compose logs -f app

# Queue loglarni ko'rish
docker compose logs -f app | grep -i queue

# Barcha konteynerlarni to'xtatish
docker compose down

# Ma'lumotlar bilan birga to'xtatish (bazani ham o'chiradi)
docker compose down -v

# Artisan buyruqlari
docker exec supportbot-app-1 php artisan route:list
docker exec supportbot-app-1 php artisan queue:work --once
docker exec supportbot-app-1 php artisan tinker
```

---

## Muammolar va yechimlar

### Bot javob bermayapti

1. Queue worker ishlayaptimi?
   ```bash
   docker exec supportbot-app-1 php artisan queue:listen --tries=1
   ```
2. Webhook to'g'ri o'rnatilganmi?
   ```bash
   curl "https://api.telegram.org/bot<TOKEN>/getWebhookInfo"
   ```
3. Hujjat yuklanganmi va chunklar yaratilganmi? → `/admin/documents`

### "Jarayonda..." — chunklar ko'rinmayapti

Queue worker to'xtatib qo'yilgan. Qayta ishga tushiring:
```bash
docker exec supportbot-app-1 php artisan queue:listen --tries=1
```

### OpenAI xatosi

`.env` faylidagi `OPENAI_API_KEY` to'g'rimi? Hisobda kredit bormi?
```bash
docker exec supportbot-app-1 php artisan tinker
# >>> app(\Modules\Rag\Services\OpenAIService::class)->embed('test')
```

### Port band

Agar `9080` port band bo'lsa, `.env` faylida o'zgartiring:
```env
APP_PORT=8090
```
Keyin `docker compose up -d` qayta ishga tushiring.
