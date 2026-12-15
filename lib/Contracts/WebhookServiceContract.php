<?php

declare(strict_types=1);

namespace Beeralex\Apiship\Contracts;

use Beeralex\Apiship\Dto\WebhookEventDto;

interface WebhookServiceContract
{
    public const AUTH_HEADER_NAME = 'X-Apiship-Secret';
    
    /**
     * Подписаться на событие (регистрация вебхука в ApiShip). Секретный заголовок для текущего сайта добавляется автоматически.
     */
    public function subscribe(string $url, string $type): array;

    /** Удалить подписку текущего сайта. */
    public function unsubscribe(string $uuid): bool;

    /** Подписаться на все типы событий с секретным заголовком для текущего сайта. */
    public function subscribeAll(string $url): void;

    /** Удалить все подписки текущего сайта. */
    public function unsubscribeAll(): void;

    /**
     * Обработать входящее событие вебхука: дедупликация + лог + смена статуса заказа.
     * Возвращает false, если событие уже было обработано (дубликат).
     */
    public function handle(WebhookEventDto $event, string $rawBody): bool;

    /**
     * Список подписок только на URL обработчика текущего сайта.
     * @return array<int,array<string,mixed>>
     */
    public function list(): array;

    /** URL обработчика текущего сайта. */
    public function getUrl(): string;

    /** Секретный ключ вебхука текущего сайта. */
    public function getWebhookSecret(): string;

    /** Проверка секретного заголовка входящего вебхука. */
    public function isAuthorized(?string $headerValue): bool;
}
