<?php

use App\Providers\AppServiceProvider;

return [
    AppServiceProvider::class,
    Modules\Telegram\Providers\TelegramServiceProvider::class,
    Modules\Rag\Providers\RagServiceProvider::class,
    Modules\Admin\Providers\AdminServiceProvider::class,
];
