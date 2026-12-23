<?php
declare(strict_types=1);

require_once __DIR__ . '/../brain/language/speech/RitaAsk.php';

RitaAsk::useProvider(static function (string $question, array $context): array {
    $topic = is_string($context['topic'] ?? null) ? $context['topic'] : 'без темы';
    return ['text' => 'Подставная модель отвечает на «' . $question . '»; тема: ' . $topic
        . '; фактов: ' . count($context['facts'] ?? []) . '.', 'model' => 'stub-ask/1'];
}, 'stub-ask/1');

require __DIR__ . '/../../server/dev-router.php';
