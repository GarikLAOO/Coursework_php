<?php

namespace app\models;

use RuntimeException;
use Yii;
use yii\helpers\FileHelper;

class ReviewJsonStorage
{
    private string $filePath;
    private bool $lastReadCorrupted = false;

    public function __construct(?string $filePath = null)
    {
        $defaultPath = Yii::$app->params['commentsJsonPath'] ?? Yii::getAlias('@app/data/comments.json');
        $this->filePath = $filePath ?? $defaultPath;
    }

    public function getFilePath(): string
    {
        return $this->filePath;
    }

    public function wasLastReadCorrupted(): bool
    {
        return $this->lastReadCorrupted;
    }

    /**
     * Безпечно читає всі відгуки з JSON-файлу.
     * Якщо файл відсутній або пошкоджений — не падає, а повертає порожній масив.
     *
     * @return array<int, array<string, mixed>>
     */
    public function readAll(): array
    {
        $this->lastReadCorrupted = false;

        if (!is_file($this->filePath)) {
            return [];
        }

        $fp = @fopen($this->filePath, 'rb');
        if ($fp === false) {
            return [];
        }

        try {
            flock($fp, LOCK_SH);
            $raw = stream_get_contents($fp);
            flock($fp, LOCK_UN);
        } finally {
            fclose($fp);
        }

        if ($raw === false || trim($raw) === '') {
            return [];
        }

        // Прибираємо UTF-8 BOM, якщо файл створювався через PowerShell Set-Content
        $raw = preg_replace('/^\xEF\xBB\xBF/', '', $raw);

        $decoded = json_decode($raw, true);
        if (json_last_error() !== JSON_ERROR_NONE || !is_array($decoded)) {
            $this->lastReadCorrupted = true;
            Yii::warning("Пошкоджений JSON у файлі {$this->filePath}: " . json_last_error_msg(), __METHOD__);
            return [];
        }

        return array_values(array_filter($decoded, static fn($item) => is_array($item)));
    }

    /**
     * Повертає відгуки для конкретної публікації (або всі, якщо $postId === null).
     *
     * @return array<int, array<string, mixed>>
     */
    public function readByPost(?int $postId = null): array
    {
        $all = $this->readAll();
        if ($postId === null) {
            return $all;
        }

        return array_values(array_filter(
            $all,
            static fn(array $item) => isset($item['post_id']) && (int) $item['post_id'] === $postId
        ));
    }

    /**
     * Додає новий відгук у JSON-файл із ексклюзивним блокуванням (LOCK_EX)
     * та збереженням української кирилиці без екранування (JSON_UNESCAPED_UNICODE).
     *
     * @param array<string, mixed> $record
     * @return array<int, array<string, mixed>> Усі збережені відгуки після додавання
     */
    public function append(array $record): array
    {
        $dir = dirname($this->filePath);
        FileHelper::createDirectory($dir);

        $fp = @fopen($this->filePath, 'c+b');
        if ($fp === false) {
            throw new RuntimeException('Не вдалося відкрити файл відгуків для запису.');
        }

        try {
            if (!flock($fp, LOCK_EX)) {
                throw new RuntimeException('Не вдалося заблокувати файл відгуків для запису.');
            }

            rewind($fp);
            $raw = stream_get_contents($fp);
            $records = [];

            if ($raw !== false && trim($raw) !== '') {
                $raw = preg_replace('/^\xEF\xBB\xBF/', '', $raw);
                $decoded = json_decode($raw, true);
                if (json_last_error() === JSON_ERROR_NONE && is_array($decoded)) {
                    $records = array_values(array_filter($decoded, static fn($item) => is_array($item)));
                } else {
                    $this->lastReadCorrupted = true;
                    Yii::warning("Пошкоджений JSON у {$this->filePath} буде перезаписано коректною структурою.", __METHOD__);
                }
            }

            $records[] = $record;

            $json = json_encode($records, JSON_UNESCAPED_UNICODE | JSON_PRETTY_PRINT);
            if ($json === false) {
                throw new RuntimeException('Помилка кодування даних у формат JSON.');
            }

            rewind($fp);
            ftruncate($fp, 0);
            fwrite($fp, $json . PHP_EOL);
            fflush($fp);
            flock($fp, LOCK_UN);

            return $records;
        } finally {
            fclose($fp);
        }
    }

    /**
     * Обчислює середню оцінку для масиву відгуків.
     *
     * @param array<int, array<string, mixed>> $reviews
     */
    public static function calculateAverageRating(array $reviews): float
    {
        $sum = 0;
        $count = 0;

        foreach ($reviews as $review) {
            if (isset($review['rating']) && is_numeric($review['rating'])) {
                $rating = (int) $review['rating'];
                if ($rating >= 1 && $rating <= 5) {
                    $sum += $rating;
                    $count++;
                }
            }
        }

        return $count > 0 ? round($sum / $count, 2) : 0.0;
    }
}