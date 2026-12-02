<?php

declare(strict_types=1);

namespace Skkm\Demo;

use Throwable;

/**
 * Пример выполняется отдельным процессом: встроенный сервер PHP на Windows
 * не принимает второй запрос, пока первый не закончился. «Отменить» пишет флаг,
 * процесс примера видит его через SkkmConnector::$cancelProbe и обрывает HTTP.
 */
final class Job
{
    public static function start(array $body): ?string
    {
        self::sweep();
        $id = bin2hex(random_bytes(8));
        $dir = self::dir();
        if (!is_dir($dir) && !mkdir($dir, 0700, true) && !is_dir($dir)) {
            return null;
        }
        $json = json_encode($body, JSON_UNESCAPED_UNICODE);
        if ($json === false || file_put_contents(self::path($id, 'req'), $json) === false) {
            return null;
        }

        $script = dirname(__DIR__).DIRECTORY_SEPARATOR.'job.php';
        $cmd = 'cmd /c start /B "" '.escapeshellarg(PHP_BINARY).' '.escapeshellarg($script).' '.escapeshellarg($id);
        $pipe = popen($cmd, 'r');
        if ($pipe === false) {
            return null;
        }
        pclose($pipe);

        return $id;
    }

    public static function cancel(string $id): void
    {
        if (self::idOk($id)) {
            touch(self::path($id, 'cancel'));
        }
    }

    /** @return array<string,mixed>|null null — результат ещё не готов */
    public static function result(string $id): ?array
    {
        if (!self::idOk($id)) {
            return ['status' => 'error', 'statusText' => 'Error', 'response' => 'Неизвестный пример.'];
        }
        $file = self::path($id, 'res');
        if (!is_file($file)) {
            return null;
        }
        $data = json_decode((string) file_get_contents($file), true);
        @unlink($file);
        @unlink(self::path($id, 'req'));
        @unlink(self::path($id, 'cancel'));

        return is_array($data) ? $data : ['status' => 'error', 'statusText' => 'Error', 'response' => 'Пустой результат примера.'];
    }

    public static function execute(string $id): void
    {
        if (!self::idOk($id)) {
            return;
        }
        $raw = file_get_contents(self::path($id, 'req'));
        $body = is_string($raw) ? json_decode($raw, true) : null;
        if (!is_array($body)) {
            self::finish($id, ['status' => 'error', 'statusText' => 'Error', 'response' => 'Не удалось прочитать задание.']);

            return;
        }

        $registry = new Registry(dirname(__DIR__).DIRECTORY_SEPARATOR.'examples');
        $item = $registry->get((string) ($body['id'] ?? ''));
        if ($item === null) {
            self::finish($id, ['status' => 'error', 'statusText' => 'Error', 'response' => 'Пример не найден.']);

            return;
        }

        $settings = ConnectionSettings::fromRequest($body);
        $error = null;
        if (!$settings->tryRead($item, $error)) {
            self::finish($id, ['status' => 'idle', 'statusText' => 'Проверьте подключение', 'response' => $error ?? '']);

            return;
        }
        $kkm = Connector::instance();
        $flag = self::path($id, 'cancel');
        $kkm->cancelProbe = static fn (): bool => is_file($flag);

        ob_start();
        try {
            $kkm = $registry->run($item, $settings);
        } catch (Throwable $e) {
            ob_end_clean();
            self::finish($id, [
                'status' => 'error',
                'statusText' => 'Error',
                'response' => "{$e->getMessage()}\n\n{$e->getFile()}:{$e->getLine()}",
            ]);

            return;
        }
        $response = rtrim((string) ob_get_clean());
        if ($kkm->ErrorCode === -3) {
            self::finish($id, ['status' => 'idle', 'statusText' => 'Отменено', 'response' => $response]);

            return;
        }
        // ErrorCode 0 бывает и при Success=false (пустой/странный ответ) — смотрим вывод примера.
        $ok = $kkm->ErrorCode === 0 && !preg_match('/(?m)^Код ошибки:/', $response);
        self::finish($id, [
            'status' => $ok ? 'ok' : 'error',
            'statusText' => $ok ? 'OK' : 'Error',
            'response' => $response,
            'guid' => $ok ? $kkm->Guid : '',
        ]);
    }

    /** @param array<string,mixed> $data */
    private static function finish(string $id, array $data): void
    {
        $json = json_encode($data, JSON_UNESCAPED_UNICODE);
        if ($json === false) {
            return;
        }
        $path = self::path($id, 'res');
        $tmp = $path.'.tmp';
        if (file_put_contents($tmp, $json) === false) {
            return;
        }
        rename($tmp, $path);
    }

    private static function dir(): string
    {
        return sys_get_temp_dir().DIRECTORY_SEPARATOR.'skkm-demo-jobs';
    }

    private static function path(string $id, string $kind): string
    {
        return self::dir().DIRECTORY_SEPARATOR.$id.'.'.$kind;
    }

    private static function idOk(string $id): bool
    {
        return preg_match('/^[a-f0-9]{16}$/', $id) === 1;
    }

    private static function sweep(): void
    {
        $limit = time() - 3600;
        foreach (glob(self::dir().DIRECTORY_SEPARATOR.'*') ?: [] as $file) {
            if (is_file($file) && filemtime($file) < $limit) {
                @unlink($file);
            }
        }
    }
}
