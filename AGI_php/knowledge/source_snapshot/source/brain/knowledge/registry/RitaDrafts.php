<?php
declare(strict_types=1);

require_once __DIR__ . '/RitaAlgorithmCatalog.php';
require_once __DIR__ . '/RitaCandidateValidator.php';

final class RitaDrafts
{
    public function __construct(private PDO $pdo) {}

    public function validate(string $id, string $version, array $in): array
    {
        if (array_keys($in) !== ['hash'] || !is_string($in['hash']) || !preg_match('/^[a-f0-9]{64}$/D', $in['hash'])) throw new MirProblem(422, 'VALIDATION_ERROR', 'Укажите хеш черновика.');
        $query = $this->pdo->prepare('SELECT content, content_hash FROM rita_algorithm_draft WHERE algorithm_id = :id AND version = :version');
        $query->execute(['id' => $id, 'version' => $version]);
        $row = $query->fetch(PDO::FETCH_ASSOC);
        if (!$row) throw new MirProblem(404, 'NOT_FOUND', 'Черновик не найден.');
        if (!hash_equals($row['content_hash'], hash('sha256', $row['content'])) || !hash_equals($row['content_hash'], $in['hash'])) throw new MirProblem(409, 'CONFLICT', 'Хеш черновика изменился или повреждён.');
        $draft = json_decode($row['content'], true, 512, JSON_THROW_ON_ERROR);
        if (($draft['algorithmId'] ?? null) !== $id || ($draft['version'] ?? null) !== $version) throw new MirProblem(409, 'CONFLICT', 'Содержимое черновика не соответствует версии.');
        $errors = RitaCandidateValidator::validate($draft);
        return ['algorithmId' => $id, 'version' => $version, 'hash' => $row['content_hash'], 'valid' => !$errors, 'errors' => $errors];
    }

    public function create(string $id, array $in, string $author): array
    {
        $encoded = json_encode($in, JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES);
        if ($encoded === false || strlen($encoded) > 60000) throw new MirProblem(413, 'PAYLOAD_TOO_LARGE', 'Черновик превышает 60000 байт.');
        try { $algorithm = RitaAlgorithmCatalog::get($id); }
        catch (InvalidArgumentException $e) { throw new MirProblem(422, 'VALIDATION_ERROR', 'Неизвестный алгоритм.'); }
        $keys = ['type', 'version', 'sourceVersion', 'description', 'inputs', 'config', 'dependencies'];
        if (array_diff(array_keys($in), $keys) || count($in) !== count($keys)
            || $algorithm['environment'] !== 'php' || ($in['type'] ?? null) !== $algorithm['type']
            || ($in['sourceVersion'] ?? null) !== $algorithm['version']
            || !is_string($in['version'] ?? null) || !preg_match('/^[A-Za-z0-9][A-Za-z0-9._-]{0,39}$/D', $in['version'])
            || !is_string($in['description'] ?? null) || trim($in['description']) === '' || strlen($in['description']) > 4096
            || !is_array($in['inputs'] ?? null) || !is_array($in['config'] ?? null)
            || !is_array($in['dependencies'] ?? null) || !array_is_list($in['dependencies'])) {
            throw new MirProblem(422, 'VALIDATION_ERROR', 'Некорректные поля черновика или тип алгоритма.');
        }
        $deps = [];
        foreach ($in['dependencies'] as $dep) {
            if (!is_array($dep) || count($dep) !== 2 || !is_string($dep['id'] ?? null) || !is_string($dep['version'] ?? null)) throw new MirProblem(422, 'VALIDATION_ERROR', 'Некорректная зависимость.');
            try { $entry = RitaAlgorithmCatalog::get($dep['id']); }
            catch (InvalidArgumentException $e) { throw new MirProblem(422, 'VALIDATION_ERROR', 'Неизвестная зависимость.'); }
            if ($entry['environment'] !== 'php' || $entry['version'] !== $dep['version'] || isset($deps[$dep['id']])) throw new MirProblem(422, 'VALIDATION_ERROR', 'Недопустимая версия зависимости.');
            $deps[$dep['id']] = true;
        }
        foreach ($algorithm['dependencies'] as $required) {
            if (!isset($deps[$required['id']])) throw new MirProblem(422, 'VALIDATION_ERROR', 'Отсутствует обязательная зависимость.');
        }
        $existing = $this->pdo->prepare('SELECT version FROM rita_algorithm_version WHERE algorithm_id = :id AND version = :version');
        $existing->execute(['id' => $id, 'version' => $in['version']]);
        if ($existing->fetchColumn() !== false) throw new MirProblem(409, 'CONFLICT', 'Версия алгоритма уже существует.');
        $draft = ['algorithmId' => $id, 'type' => $algorithm['type'], 'version' => $in['version'],
            'sourceVersion' => $algorithm['version'], 'sourceHash' => $algorithm['sourceHash'], 'description' => $in['description'],
            'inputs' => $in['inputs'], 'config' => $in['config'], 'dependencies' => $in['dependencies'],
            'author' => $author, 'origin' => 'admin', 'status' => 'draft', 'createdAt' => gmdate('c')];
        $content = json_encode($draft, JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES | JSON_THROW_ON_ERROR);
        $hash = hash('sha256', $content);
        try {
            $this->pdo->prepare('INSERT INTO rita_algorithm_draft (algorithm_id, version, content, content_hash, author, created_at) VALUES (:id, :version, :content, :hash, :author, :created)')
                ->execute(['id' => $id, 'version' => $in['version'], 'content' => $content, 'hash' => $hash, 'author' => $author, 'created' => $draft['createdAt']]);
        } catch (PDOException $e) {
            if (!in_array((string)$e->getCode(), ['23000', '23505', '19'], true)) throw $e;
            throw new MirProblem(409, 'CONFLICT', 'Версия черновика уже существует.');
        }
        return $draft + ['hash' => $hash];
    }
}
