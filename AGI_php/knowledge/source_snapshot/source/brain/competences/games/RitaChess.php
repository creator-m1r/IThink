<?php
declare(strict_types=1);

require_once dirname(__DIR__, 2) . '/learning/RitaJudgeLearn.php';

/**
 * Шахматы для Риты (Rita/docs/47-GAMES.md): Рита пробует ходы, судья — движок Sjeng из приложения Chess в macOS
 * (протокол xboard) — отвечает «можно» или «нельзя». Правил ходов в этом файле нет: доска только переставляет фигуры
 * по ходу, который судья признал допустимым (рокировка двигает ладью, взятие на проходе снимает пешку, пешка на
 * последней горизонтали становится ферзём), и описывает пробу числами и названиями, как их видит глаз.
 */
final class RitaSjeng
{
    public const BIN = '/System/Applications/Chess.app/Contents/Resources/sjeng.ChessEngine';
    private $proc;
    private $in;
    private $out;
    private int $n = 0;

    public static function available(): bool { return is_executable(self::BIN); }

    public int $crashes = 0;

    public function __construct() { $this->start(); }

    private function start(): void
    {
        $this->proc = proc_open([self::BIN], [0 => ['pipe', 'r'], 1 => ['pipe', 'w'], 2 => ['file', '/dev/null', 'w']], $pipes, sys_get_temp_dir());
        if (!is_resource($this->proc)) throw new RuntimeException('Sjeng не запустился');
        [$this->in, $this->out] = [$pipes[0], $pipes[1]];
        fwrite($this->in, "xboard\nprotover 2\n");
        $this->sync();
    }

    private function sync(): array
    {
        $n = ++$this->n;
        fwrite($this->in, "ping {$n}\n");
        $lines = [];
        $buf = '';
        $until = microtime(true) + 2.0;
        while (microtime(true) < $until) {
            $r = [$this->out]; $w = $x = null;
            if (!@stream_select($r, $w, $x, 0, 200000)) continue;
            $chunk = fread($this->out, 65536);
            if ($chunk === '' || $chunk === false) break;
            $buf .= $chunk;
            while (($p = strpos($buf, "\n")) !== false) {
                $l = trim(substr($buf, 0, $p)); $buf = substr($buf, $p + 1);
                if ($l === "pong {$n}") return $lines;
                $lines[] = $l;
            }
        }
        // Движок иногда падает или молчит на редких положениях: перезапустить, а ответ считать неизвестным.
        $this->crashes++;
        @proc_terminate($this->proc, 9);
        @proc_close($this->proc);
        $this->start();
        throw new RitaJudgeLost('Sjeng упал на ' . $this->lastFen);
    }

    private string $lastFen = '';

    /** Допустим ли ход в положении (FEN). */
    public function legal(string $fen, string $move): bool
    {
        $this->lastFen = "{$fen} | {$move}";
        fwrite($this->in, "force\nsetboard {$fen}\n{$move}\n");
        foreach ($this->sync() as $l) if (str_starts_with($l, 'Illegal move')) return false;
        return true;
    }

    public function __destruct() { if (is_resource($this->proc)) { @fwrite($this->in, "quit\n"); proc_close($this->proc); } }
}

final class RitaJudgeLost extends RuntimeException {}

final class RitaChess implements RitaJudgeEnv
{
    public const START = 'rnbqkbnr/pppppppp/8/8/8/8/PPPPPPPP/RNBQKBNR w KQkq - 0 1';
    private const NAMES = ['p' => 'пешка', 'n' => 'конь', 'b' => 'слон', 'r' => 'ладья', 'q' => 'ферзь', 'k' => 'король'];

    private array $b = [];
    private string $side = 'w';
    private string $castle = 'KQkq';
    private string $ep = '-';
    private int $half = 0;
    private int $full = 1;
    private int $ply = 0;
    private array $legal = [];
    private RitaRng $rng;
    private ?array $last = null;
    public int $games = 0;

    public function __construct(private RitaSjeng $judge = new RitaSjeng(), int $seed = 1)
    {
        $this->rng = new RitaRng($seed);
        $this->load(self::START);
    }

    public function name(): string { return 'chess.moves'; }
    public function title(): string { return 'шахматы: правила ходов'; }
    public function verdicts(): array { return ['можно', 'нельзя']; }

    private function load(string $fen): void
    {
        [$rows, $this->side, $this->castle, $this->ep] = explode(' ', $fen);
        $this->b = array_fill(0, 64, '');
        foreach (explode('/', $rows) as $i => $row) {
            $x = 0;
            foreach (str_split($row) as $ch) { if (ctype_digit($ch)) $x += (int)$ch; else $this->b[(7 - $i) * 8 + $x++] = $ch; }
        }
        $this->legal = [];
    }

    public function fen(): string
    {
        $rows = [];
        for ($y = 7; $y >= 0; $y--) {
            $r = ''; $e = 0;
            for ($x = 0; $x < 8; $x++) { $p = $this->b[$y * 8 + $x]; if ($p === '') { $e++; continue; } if ($e) { $r .= $e; $e = 0; } $r .= $p; }
            $rows[] = $r . ($e ?: '');
        }
        return implode('/', $rows) . " {$this->side} " . ($this->castle ?: '-') . " {$this->ep} {$this->half} {$this->full}";
    }

    private static function sq(int $i): string { return chr(97 + $i % 8) . (intdiv($i, 8) + 1); }
    private function own(string $p): bool { return $p !== '' && (ctype_upper($p) === ($this->side === 'w')); }
    private function moveText(int $f, int $t): string
    {
        $p = strtolower($this->b[$f]);
        return self::sq($f) . self::sq($t) . ($p === 'p' && intdiv($t, 8) % 7 === 0 ? 'q' : '');
    }

    /** Все допустимые ходы положения — спросить судью о каждой паре «своя фигура → клетка». */
    private function legalMoves(): array
    {
        if ($this->legal) return $this->legal;
        $fen = $this->fen();
        $out = [];
        for ($f = 0; $f < 64; $f++) {
            if (!$this->own($this->b[$f])) continue;
            for ($t = 0; $t < 64; $t++) if ($t !== $f && $this->judge->legal($fen, $this->moveText($f, $t))) $out[] = [$f, $t];
        }
        return $this->legal = $out;
    }

    /** Переставить фигуры по допустимому ходу. */
    private function apply(int $f, int $t): void
    {
        $p = $this->b[$f]; $lp = strtolower($p);
        $capture = $this->b[$t] !== '';
        if ($lp === 'p' && $f % 8 !== $t % 8 && !$capture) $this->b[intdiv($f, 8) * 8 + $t % 8] = '';            // взятие на проходе
        if ($lp === 'k' && abs($t - $f) === 2) { $rf = $t > $f ? $f + 3 : $f - 4; $rt = $t > $f ? $f + 1 : $f - 1; $this->b[$rt] = $this->b[$rf]; $this->b[$rf] = ''; }
        $this->b[$t] = $lp === 'p' && intdiv($t, 8) % 7 === 0 ? ($this->side === 'w' ? 'Q' : 'q') : $p;
        $this->b[$f] = '';
        foreach ([0 => 'Q', 7 => 'K', 56 => 'q', 63 => 'k', 4 => 'KQ', 60 => 'kq'] as $sq => $lost) if ($f === $sq || $t === $sq) $this->castle = str_replace(str_split($lost), '', $this->castle);
        $this->ep = $lp === 'p' && abs($t - $f) === 16 ? self::sq(($f + $t) / 2) : '-';
        $this->half = $lp === 'p' || $capture ? 0 : $this->half + 1;
        if ($this->side === 'b') $this->full++;
        $this->side = $this->side === 'w' ? 'b' : 'w';
        $this->ply++;
        $this->legal = [];
    }

    /** Сделать случайный допустимый ход; партия кончилась — новая. */
    private function advance(): void
    {
        $moves = $this->legalMoves();
        if ($moves === [] || $this->ply >= 160 || $this->half >= 50) { $this->load(self::START); $this->ply = 0; $this->half = 0; $this->full = 1; $this->games++; return; }
        [$f, $t] = $moves[$this->rng->int(count($moves))];
        $this->apply($f, $t);
    }

    /**
     * Проба: ход в текущем положении — поровну допустимых и недопустимых (учитель показывает и то и другое), судья
     * говорит правду. Каждая третья проба — партия делает ход.
     */
    public function trial(): array
    {
        try { return $this->tryMove(); }
        catch (RitaJudgeLost) { $this->load(self::START); $this->ply = 0; $this->half = 0; $this->full = 1; $this->games++; return $this->tryMove(); }
    }

    private function tryMove(): array
    {
        if ($this->rng->next() < 0.34 || $this->legalMoves() === []) $this->advance();
        $moves = $this->legalMoves();
        if ($moves !== [] && $this->rng->next() < 0.5) [$f, $t] = $moves[$this->rng->int(count($moves))];
        else {
            $mine = array_keys(array_filter($this->b, fn($p) => $this->own($p)));
            do { $f = $mine[$this->rng->int(count($mine))]; $t = $this->rng->int(64); } while ($t === $f);
        }
        $ok = $this->judge->legal($this->fen(), $this->moveText($f, $t));
        $this->last = ['f' => $f, 't' => $t, 'ok' => $ok];
        return ['sensors' => $this->sensors($f, $t), 'truth' => $ok ? 'можно' : 'нельзя', 'move' => $this->moveText($f, $t)];
    }

    /** Как видит глаз: какая фигура, на сколько клеток вбок и вперёд, что на клетке, сколько фигур на прямой между. */
    private function sensors(int $f, int $t): array
    {
        $dir = $this->side === 'w' ? 1 : -1;
        $dx = $t % 8 - $f % 8; $dy = (intdiv($t, 8) - intdiv($f, 8)) * $dir;
        $g = self::gcd(abs($dx), abs(intdiv($t, 8) - intdiv($f, 8)));
        $between = 0;
        $sx = $g ? ($t % 8 - $f % 8) / $g : 0; $sy = $g ? (intdiv($t, 8) - intdiv($f, 8)) / $g : 0;
        for ($k = 1; $k < $g; $k++) if ($this->b[$f + (int)($k * ($sy * 8 + $sx))] !== '') $between++;
        $target = $this->b[$t] === '' ? 'пусто' : ($this->own($this->b[$t]) ? 'своя' : 'чужая');
        $rank = $this->side === 'w' ? intdiv($f, 8) : 7 - intdiv($f, 8);
        return ['фигура' => [self::NAMES[strtolower($this->b[$f])], 'name'], 'цель' => [$target, 'name'],
            'ход.вбок' => [$dx, 'клетки'], 'ход.вперёд' => [$dy, 'клетки'], 'между' => [$between, 'клетки'], 'откуда.ряд' => [$rank, 'клетки']];
    }

    private static function gcd(int $a, int $b): int { while ($b) [$a, $b] = [$b, $a % $b]; return $a; }

    public function frame(): array
    {
        return ['kind' => 'chess', 'board' => $this->fen(), 'try' => $this->last ? [$this->last['f'], $this->last['t'], $this->last['ok']] : null, 'games' => $this->games];
    }
}
