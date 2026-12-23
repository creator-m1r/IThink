// МИР: универсальный исполнитель портированных открытых моделей на CPU (D-597m-10, Rita/docs/96-PORTING-OPEN-MODELS.md).
// Данные — база знаний SQL, созданная Ритой (ds.sqlite + db/*.sqlite: ds_config, ds_part, ds_neuron, ds_value);
// логика — та же программа, что у PHP-исполнителя qw_model.php: те же числа (double) и тот же порядок сложения,
// поэтому выход совпадает с PHP бит в бит. Параллельно — только нейроны одной части (каждый нейрон независим).
// Поддержано устройство llama / qwen2 (плотные слои, внимание GQA, сдвиги q/k/v если есть, поворот половинами).
//   clang++ -O3 -march=native -std=c++17 -o mir_run mir_run.cpp -lsqlite3 -lpthread -framework Accelerate
//   ./mir_run <папка базы> --ids=1,2,3 --steps=20 [--threads=10] [--penalty=1.1] [--stop=151645,151643]
//   --fast — быстрый режим (float32, SIMD; сборка с -O3 -march=native): детерминирован на одной машине, с PHP совпадает почти всегда
//   --gemm-min=N — быстрый режим: пачка от N мест (чтение подсказки) считается матричным умножением Accelerate (AMX) — те же
//                  веса и та же точность float32, другой только порядок сложения; 0 — выключить (по умолчанию 8)
//   ./mir_run <папка базы> --serve=8770     служба: модель в памяти, GET /gen?ids=…&steps=…&penalty=…&stop=… (или POST тем же телом)
//   --ctx=N — предел контекста gpt-oss (по умолчанию max_position_embeddings: 131 072); --kv-file=путь — ключи и значения
//             на SSD (служба по умолчанию: <модель>/kv-cache.f32, разреженный файл до ~6,4 ГБ при 128K; «mem» — в памяти)
#include <sqlite3.h>
#if defined(__APPLE__)
#define ACCELERATE_NEW_LAPACK
#include <Accelerate/Accelerate.h>
#define MIR_GEMM 1
#else
#define MIR_GEMM 0
#endif
#if defined(__ARM_NEON)
#include <arm_neon.h>
#endif
#include <cmath>
#include <cstdio>
#include <cstdlib>
#include <cstring>
#include <chrono>
#include <map>
#include <set>
#include <string>
#include <thread>
#include <atomic>
#include <condition_variable>
#include <functional>
#include <mutex>
#include <vector>
#include <algorithm>
#include <climits>
#include <stdexcept>
#include <fcntl.h>
#include <sys/mman.h>
#include <arpa/inet.h>
#include <netinet/in.h>
#include <sys/socket.h>
#include <unistd.h>

using std::string;
using std::vector;

struct Part { int rows = 0, cols = 0; vector<float> w; vector<uint16_t> w16; };   // нейроны части: rows строк по cols чисел (w16 — BF16 как есть, быстрый режим)
static std::map<string, Part> P;                            // часть → нейроны
static std::map<string, vector<double>> V;                  // значения без входов (нормы, сдвиги)
static std::map<string, string> C;                          // настройки (JSON-значения строкой)
static std::map<string, vector<uint8_t>> RAW;              // байты как есть (MXFP4: блоки и множители экспертов gpt-oss)
// Логика в памяти, эксперты — с диска по требованию (--experts-mb=N): эксперт читается из SQL, когда его выбрал маршрутизатор,
// и держится в памяти, пока не вытеснен давно не нужными (предел N МБ). Книга маршрутов — сколько раз какой эксперт выбран.
struct LazyPart { string db; };
static std::map<string, LazyPart> LZ;
static size_t EXP_BUDGET = 0, EXP_USED = 0, EXP_LOADS = 0, EXP_HITS = 0;
static std::map<std::pair<string, int>, std::pair<vector<uint8_t>, long>> ECACHE;   // (часть, эксперт) → байты, время обращения
static long ETICK = 0;
static std::map<string, sqlite3*> EDB;
static vector<vector<long>> ROUTES;
static double PROF[6] = {0};   // профиль: 0 внимание-проекции, 1 внимание-счёт, 2 эксперты, 3 голова словаря, 4 маршрутизатор и прочее
static inline double now_s() { return std::chrono::duration<double>(std::chrono::steady_clock::now().time_since_epoch()).count(); }                         // слой × эксперт → выборов
static int THREADS = 10;
static bool FAST = false;
static int GEMM_MIN = 8;     // быстрый режим: от скольких мест в пачке — матричное умножение Accelerate (0 — никогда)
// Рабочие буферы матричного пути: растут до наибольшего нужного размера и переиспользуются (без выделения и обнуления
// десятков МБ на каждого эксперта). Пользуется только главный поток (generate однопоточен, работники лишь внутри POOL.run).
static vector<float> GEMM_W, GEMM_X, GEMM_Y;
static float* gemm_buf(vector<float>& b, size_t n) { if (b.size() < n) b.resize(n); return b.data(); }
static int DRAFT = 0;        // догадок за проход (0 — без угадывания)   // быстрый режим: float32, 16 частичных сумм (SIMD: NEON / AVX), порядок сложения задан — детерминирован

static float bf16(uint16_t u) { uint32_t x = (uint32_t)u << 16; float f; memcpy(&f, &x, 4); return f; }
static double cfgd(const string& k) { auto it = C.find(k); return it == C.end() ? 0.0 : atof(it->second.c_str()); }
static int cfgi(const string& k) { return (int)cfgd(k); }

static void decode(const void* data, int bytes, const string& dtype, float* out, int n) {
    if (dtype == "BF16") { const uint16_t* p = (const uint16_t*)data; for (int i = 0; i < n; i++) out[i] = bf16(p[i]); }
    else if (dtype == "F32") { memcpy(out, data, (size_t)n * 4); }
    else { fprintf(stderr, "тип %s пока не поддержан\n", dtype.c_str()); exit(2); }
}

static void load(const string& dir) {
    sqlite3* d; if (sqlite3_open((dir + "/ds.sqlite").c_str(), &d) != SQLITE_OK) { fprintf(stderr, "нет базы %s\n", dir.c_str()); exit(1); }
    sqlite3_stmt* s;
    sqlite3_prepare_v2(d, "SELECT k, v FROM ds_config", -1, &s, nullptr);
    while (sqlite3_step(s) == SQLITE_ROW) C[(const char*)sqlite3_column_text(s, 0)] = (const char*)sqlite3_column_text(s, 1);
    sqlite3_finalize(s);
    sqlite3_prepare_v2(d, "SELECT name, dtype, neurons, inputs, db FROM ds_part", -1, &s, nullptr);
    std::map<string, sqlite3*> dbs;
    while (sqlite3_step(s) == SQLITE_ROW) {
        string name = (const char*)sqlite3_column_text(s, 0), dtype = (const char*)sqlite3_column_text(s, 1), dbf = (const char*)sqlite3_column_text(s, 4);
        int rows = sqlite3_column_int(s, 2), cols = sqlite3_column_int(s, 3);
        if (!dbs.count(dbf)) { sqlite3* b; sqlite3_open((dir + "/" + dbf).c_str(), &b); dbs[dbf] = b; }
        sqlite3* b = dbs[dbf]; sqlite3_stmt* q;
        if (rows > 0 && dtype == "U8" && EXP_BUDGET > 0 && name.find(".experts.") != string::npos) {
            LZ[name] = {dir + "/" + dbf};   // эксперты не грузятся заранее — по требованию
            continue;
        }
        if (rows > 0 && dtype == "U8") {
            // байты как есть (MXFP4 экспертов): строки по первому индексу (эксперт) подряд — тот же вид, что прежнее значение
            sqlite3_prepare_v2(b, "SELECT w FROM ds_neuron WHERE part = ? ORDER BY idx", -1, &q, nullptr);
            sqlite3_bind_text(q, 1, name.c_str(), -1, SQLITE_TRANSIENT);
            vector<uint8_t>& R = RAW[name];
            while (sqlite3_step(q) == SQLITE_ROW) { const uint8_t* b0 = (const uint8_t*)sqlite3_column_blob(q, 0); R.insert(R.end(), b0, b0 + sqlite3_column_bytes(q, 0)); }
        } else if (rows > 0) {
            Part& p = P[name]; p.rows = rows; p.cols = cols;
            bool keep16 = FAST && dtype == "BF16";      // быстрый режим: BF16 в памяти как есть — вдвое меньше памяти и чтения
            if (keep16) p.w16.resize((size_t)rows * cols); else p.w.resize((size_t)rows * cols);
            sqlite3_prepare_v2(b, "SELECT idx, w FROM ds_neuron WHERE part = ? ORDER BY idx", -1, &q, nullptr);
            sqlite3_bind_text(q, 1, name.c_str(), -1, SQLITE_TRANSIENT);
            while (sqlite3_step(q) == SQLITE_ROW) {
                size_t at = (size_t)sqlite3_column_int(q, 0) * cols;
                if (keep16) memcpy(&p.w16[at], sqlite3_column_blob(q, 1), (size_t)cols * 2);
                else decode(sqlite3_column_blob(q, 1), sqlite3_column_bytes(q, 1), dtype, &p.w[at], cols);
            }
        } else {
            sqlite3_prepare_v2(b, "SELECT data FROM ds_value WHERE name = ?", -1, &q, nullptr);
            sqlite3_bind_text(q, 1, name.c_str(), -1, SQLITE_TRANSIENT);
            if (sqlite3_step(q) == SQLITE_ROW) {
                const uint8_t* b0 = (const uint8_t*)sqlite3_column_blob(q, 0); int nb = sqlite3_column_bytes(q, 0);
                if (dtype == "U8") RAW[name].assign(b0, b0 + nb);
                else { int n = dtype == "F32" ? nb / 4 : nb / 2; vector<float> f(n); decode(b0, nb, dtype, f.data(), n); V[name].assign(f.begin(), f.end()); }
            }
        }
        sqlite3_finalize(q);
    }
    sqlite3_finalize(s);
    for (auto& kv : dbs) sqlite3_close(kv.second);
    sqlite3_close(d);
    if (!P.count("lm_head")) P["lm_head"] = P["model.embed_tokens"];   // общая голова словаря (tie_word_embeddings)
}

// Работа нейронов части: y[i] = Σ_j w[i][j] · x[j] — сумма слева направо в double, как в PHP; нейроны делятся между потоками.

// Постоянные работники: создаются один раз и ждут задания (создание потоков на каждую часть было узким местом, E-242m).
// Задание — диапазон нейронов [0, n) делится на равные куски по номеру работника: порядок и раздел всегда одни и те же.
struct Pool {
    vector<std::thread> th; std::mutex m; std::condition_variable cv, done;
    std::function<void(int, int)> job; int n = 0, gen = 0, left = 0; bool stop = false;
    void start(int k) { for (int i = 0; i < k; i++) th.emplace_back([this, i, k] { int seen = 0; for (;;) {
        std::unique_lock<std::mutex> l(m); cv.wait(l, [&] { return stop || gen != seen; }); if (stop) return; seen = gen;
        auto f = job; int N = n; l.unlock();
        int step = (N + k - 1) / k, a = i * step, b = std::min(N, a + step); if (a < b) f(a, b);
        l.lock(); if (--left == 0) done.notify_one(); } }); }
    void run(int N, std::function<void(int, int)> f) {
        if ((int)th.size() <= 1 || N < 64) { f(0, N); return; }
        std::unique_lock<std::mutex> l(m); job = std::move(f); n = N; left = (int)th.size(); gen++; cv.notify_all();
        done.wait(l, [&] { return left == 0; });
    }
} POOL;
// Скалярное произведение быстрого режима: векторы по 8 чисел (clang ext_vector_type → NEON на Apple, AVX на x86),
// 2 накопителя по 8 = 16 частичных сумм; сведение в заданном порядке — детерминированно.
typedef float f8 __attribute__((ext_vector_type(8)));
static inline float dot16(const float* r, const float* x, int n, int n16) {
    f8 a0 = 0, a1 = 0;
    for (int j = 0; j < n16; j += 16) {
        f8 r0, r1, x0, x1;
        memcpy(&r0, r + j, 32); memcpy(&r1, r + j + 8, 32); memcpy(&x0, x + j, 32); memcpy(&x1, x + j + 8, 32);
        a0 += r0 * x0; a1 += r1 * x1;
    }
    float t = 0.0f; for (int j = n16; j < n; j++) t += r[j] * x[j];
    for (int k = 0; k < 8; k++) t += a0[k];
    for (int k = 0; k < 8; k++) t += a1[k];
    return t;
}
// Слитно для BF16: 8 чисел раскрываются сдвигом прямо в регистре и сразу умножаются на вход.
static inline float bf16_dot(const uint16_t* r, const float* x, int n) {
#if defined(__ARM_NEON)
    float32x4_t a0 = vdupq_n_f32(0.f), a1 = vdupq_n_f32(0.f), a2 = vdupq_n_f32(0.f), a3 = vdupq_n_f32(0.f);
    int j = 0;
    for (; j + 16 <= n; j += 16) {
        uint16x8_t u0 = vld1q_u16(r + j), u1 = vld1q_u16(r + j + 8);
        a0 = vfmaq_f32(a0, vreinterpretq_f32_u32(vshll_n_u16(vget_low_u16(u0), 16)), vld1q_f32(x + j));
        a1 = vfmaq_f32(a1, vreinterpretq_f32_u32(vshll_n_u16(vget_high_u16(u0), 16)), vld1q_f32(x + j + 4));
        a2 = vfmaq_f32(a2, vreinterpretq_f32_u32(vshll_n_u16(vget_low_u16(u1), 16)), vld1q_f32(x + j + 8));
        a3 = vfmaq_f32(a3, vreinterpretq_f32_u32(vshll_n_u16(vget_high_u16(u1), 16)), vld1q_f32(x + j + 12));
    }
    float t = vaddvq_f32(vaddq_f32(vaddq_f32(a0, a1), vaddq_f32(a2, a3)));
    for (; j < n; j++) t += bf16(r[j]) * x[j];
    return t;
#else
    float t = 0.f; for (int j = 0; j < n; j++) t += bf16(r[j]) * x[j]; return t;
#endif
}

// Работа нейронов части над пачкой векторов X (T мест): строка нейрона читается из памяти один раз на все T мест
// (узкое место — чтение памяти, E-242m). Точный режим — double, сумма слева направо; быстрый — float32, 16 частичных сумм.
// Для каждого места порядок сложения тот же, что и при одном месте, — пачка не меняет чисел.
#if MIR_GEMM
// Матричный путь (быстрый режим, пачка от GEMM_MIN мест): Y = X · Wᵀ через cblas_sgemm (AMX). Строки BF16 раскрываются во
// float32 кусками по GEMM_ROWS строк (раскрытие делят работники POOL), затем кусок умножается на всю пачку сразу.
static const int GEMM_ROWS = 1024;
static void gemm_rows(const float* XF, int T, int n, const float* W, int rows, float* Y, int ldy) {
    cblas_sgemm(CblasRowMajor, CblasNoTrans, CblasTrans, T, rows, n, 1.0f, XF, n, W, n, 0.0f, Y, ldy);
}
static vector<vector<double>> mvb_gemm(const Part& p, const vector<vector<double>>& X) {
    const int T = (int)X.size(), n = p.cols;
    float* XF = gemm_buf(GEMM_X, (size_t)T * n);
    for (int t = 0; t < T; t++) for (int j = 0; j < n; j++) XF[(size_t)t * n + j] = (float)X[t][j];
    float* YF = gemm_buf(GEMM_Y, (size_t)T * p.rows);
    for (int r0 = 0; r0 < p.rows; r0 += GEMM_ROWS) {
        const int rc = std::min(GEMM_ROWS, p.rows - r0);
        const float* W;
        if (!p.w16.empty()) {
            float* WF = gemm_buf(GEMM_W, (size_t)GEMM_ROWS * n);
            POOL.run(rc, [&](int a, int b) {
                for (int i = a; i < b; i++) { const uint16_t* q = &p.w16[(size_t)(r0 + i) * n]; float* o = WF + (size_t)i * n;
                    for (int j = 0; j < n; j++) { uint32_t u = (uint32_t)q[j] << 16; memcpy(&o[j], &u, 4); } }
            });
            W = WF;
        } else W = &p.w[(size_t)r0 * n];
        gemm_rows(XF, T, n, W, rc, YF + r0, p.rows);
    }
    vector<vector<double>> Y(T, vector<double>(p.rows));
    for (int t = 0; t < T; t++) for (int i = 0; i < p.rows; i++) Y[t][i] = YF[(size_t)t * p.rows + i];
    return Y;
}
#endif
static vector<vector<double>> mvb(const string& name, const vector<vector<double>>& X) {
    const Part& p = P.at(name);
    const int T = (int)X.size(), n = p.cols, n16 = n & ~15;
#if MIR_GEMM
    if (FAST && GEMM_MIN > 0 && T >= GEMM_MIN) return mvb_gemm(p, X);
#endif
    vector<vector<double>> Y(T, vector<double>(p.rows));
    vector<vector<float>> XF; if (FAST) for (auto& x : X) XF.emplace_back(x.begin(), x.end());
    auto work = [&](int a, int b) {
        vector<float> row(n);
        for (int i = a; i < b; i++) {
            if (FAST) {
                const float* r;
                if (!p.w16.empty() && T == 1) { Y[0][i] = bf16_dot(&p.w16[(size_t)i * n], XF[0].data(), n); continue; }
                if (!p.w16.empty()) { const uint16_t* q = &p.w16[(size_t)i * n]; for (int j = 0; j < n; j++) { uint32_t u = (uint32_t)q[j] << 16; memcpy(&row[j], &u, 4); } r = row.data(); }
                else r = &p.w[(size_t)i * n];
                for (int t = 0; t < T; t++) Y[t][i] = dot16(r, XF[t].data(), n, n16);
            } else {
                const float* r = &p.w[(size_t)i * n];
                for (int t = 0; t < T; t++) { double acc = 0.0; const double* x = X[t].data(); for (int j = 0; j < n; j++) acc += (double)r[j] * x[j]; Y[t][i] = acc; }
            }
        }
    };
    POOL.run(p.rows, work);
    return Y;
}
static vector<double> rms(const vector<double>& x, const vector<double>& g, double eps) {
    double ss = 0.0; for (double v : x) ss += v * v;
    double r = 1.0 / sqrt(ss / x.size() + eps);
    vector<double> y(x.size()); for (size_t i = 0; i < x.size(); i++) y[i] = x[i] * r * g[i];
    return y;
}
static void addb(vector<double>& x, const string& name) { auto it = V.find(name); if (it == V.end()) return; for (size_t i = 0; i < x.size(); i++) x[i] = x[i] + it->second[i]; }
static void rope(vector<double>& v, int pos, int hd, double theta) {          // поворот половинами (llama / qwen2 в формате HF)
    int half = hd / 2;
    for (size_t h = 0; h < v.size() / hd; h++) for (int i = 0; i < half; i++) {
        double ang = pos * exp(0.0 - log(theta) * 2.0 * (double)i / (double)hd);
        size_t b = h * hd; double a = v[b + i], c = v[b + i + half];
        v[b + i] = a * cos(ang) - c * sin(ang); v[b + i + half] = c * cos(ang) + a * sin(ang);
    }
}

struct Gen { vector<int> out; double seconds = 0; int passes = 0; int drafted = 0; int accepted = 0; string err; };
// Ключи и значения gpt-oss — хранилище на SSD (float32, mmap файла): полный слой держит все места до предела контекста
// (CTX, у gpt-oss 131 072), слой окна — кольцо на окно + пачку (KV_CHUNK). Файл разреженный: место на диске занимается по
// мере роста разговора; память — кэш ОС. n — сколько мест записано, hi — граница самой дальней записи (кольца окна
// перезаписаны дальше неё: откат разговора глубже кольца требует пересчёта последних мест окна, см. generate).
// llama / qwen2 по-прежнему держат ключи в памяти (k, v) — точный режим совпадает с PHP бит в бит.
static long CTX = 0;            // предел контекста службы (0 — max_position_embeddings модели); --ctx=N
static string KV_FILE;          // файл хранилища (--kv-file=…; пусто — анонимная память)
static const int KV_CHUNK = 512; // подсказка считается кусками: память пачки и кольца окна ограничены
struct KVStore {
    int nl = 0, width = 0; long n = 0, hi = 0;
    vector<long> cap; vector<float*> K, V;
    void* map = nullptr; size_t bytes = 0;
    float* k(int l, long pos) { return K[l] + (size_t)(pos % cap[l]) * width; }
    float* v(int l, long pos) { return V[l] + (size_t)(pos % cap[l]) * width; }
};
struct KV { vector<vector<vector<double>>> k, v; KVStore s; };
static void kv_open(KVStore& s, int nl, int width, const vector<bool>& sliding, int win, long ctx) {
    s.nl = nl; s.width = width; s.n = 0; s.hi = 0; s.cap.assign(nl, ctx); s.K.assign(nl, nullptr); s.V.assign(nl, nullptr);
    size_t total = 0;
    for (int l = 0; l < nl; l++) { if (sliding[l]) s.cap[l] = std::min<long>(ctx, win + KV_CHUNK); total += (size_t)s.cap[l] * width * 2; }
    s.bytes = total * sizeof(float);
    if (!KV_FILE.empty()) {
        int fd = open(KV_FILE.c_str(), O_RDWR | O_CREAT, 0644);
        if (fd < 0 || ftruncate(fd, (off_t)s.bytes) != 0) { fprintf(stderr, "хранилище %s: не открыть или не задать размер\n", KV_FILE.c_str()); exit(5); }
        s.map = mmap(nullptr, s.bytes, PROT_READ | PROT_WRITE, MAP_SHARED, fd, 0); close(fd);
    } else s.map = mmap(nullptr, s.bytes, PROT_READ | PROT_WRITE, MAP_PRIVATE | MAP_ANON, -1, 0);
    if (s.map == MAP_FAILED) { fprintf(stderr, "хранилище: mmap %zu байт не удался\n", s.bytes); exit(5); }
    float* p = (float*)s.map;
    for (int l = 0; l < nl; l++) { s.K[l] = p; p += (size_t)s.cap[l] * width; s.V[l] = p; p += (size_t)s.cap[l] * width; }
    fprintf(stderr, "хранилище ключей: %ld мест, %.2f ГБ, %s\n", ctx, s.bytes / 1073741824.0, KV_FILE.empty() ? "память" : KV_FILE.c_str());
}
// Записанные номера мест хранилища (для повторного использования после перезапуска): заголовок — устройство хранилища.
static void kv_save_ids(const KVStore& s, const vector<int>& ids) {
    if (KV_FILE.empty()) return;
    FILE* f = fopen((KV_FILE + ".ids").c_str(), "wb"); if (!f) return;
    long h[5] = {0x4b56495344L, s.nl, s.width, s.cap.empty() ? 0 : *std::max_element(s.cap.begin(), s.cap.end()), s.hi};
    long n = (long)ids.size(); fwrite(h, sizeof h, 1, f); fwrite(&n, sizeof n, 1, f); fwrite(ids.data(), sizeof(int), ids.size(), f); fclose(f);
}
static vector<int> kv_load_ids(KVStore& s) {
    vector<int> ids; if (KV_FILE.empty()) return ids;
    FILE* f = fopen((KV_FILE + ".ids").c_str(), "rb"); if (!f) return ids;
    long h[5], n = 0;
    if (fread(h, sizeof h, 1, f) == 1 && h[0] == 0x4b56495344L && h[1] == s.nl && h[2] == s.width && h[3] == *std::max_element(s.cap.begin(), s.cap.end())
        && fread(&n, sizeof n, 1, f) == 1 && n >= 0 && n <= h[3]) { ids.resize(n); if ((long)fread(ids.data(), sizeof(int), n, f) != n) ids.clear(); else { s.n = n; s.hi = h[4]; } }
    fclose(f); return ids;
}

// Проход пачки слов toks, стоящих на местах p0 … p0+T-1, через все слои; память ключей и значений дописывается.
// Итог — скрытые состояния каждого места перед итоговой нормой.
static vector<vector<double>> forward(const vector<int>& toks, int p0, KV& kv) {
    int nl = cfgi("num_hidden_layers"), nh = cfgi("num_attention_heads"), nkv = cfgi("num_key_value_heads"), hd = cfgi("hidden_size") / nh;
    double eps = cfgd("rms_norm_eps"), theta = cfgd("rope_theta");
    if (nkv == 0) nkv = nh;
    if ((int)kv.k.size() != nl) { kv.k.assign(nl, {}); kv.v.assign(nl, {}); }
    const Part& E = P.at("model.embed_tokens");
    const int T = (int)toks.size();
    vector<vector<double>> X(T, vector<double>(E.cols));
    for (int t = 0; t < T; t++) for (int j = 0; j < E.cols; j++) X[t][j] = E.w16.empty() ? E.w[(size_t)toks[t] * E.cols + j] : bf16(E.w16[(size_t)toks[t] * E.cols + j]);
    for (int l = 0; l < nl; l++) {
        string p = "model.layers." + std::to_string(l) + ".";
        vector<vector<double>> H(T); for (int t = 0; t < T; t++) H[t] = rms(X[t], V.at(p + "input_layernorm.weight"), eps);
        auto Q = mvb(p + "self_attn.q_proj", H), K = mvb(p + "self_attn.k_proj", H), Vv = mvb(p + "self_attn.v_proj", H);
        for (int t = 0; t < T; t++) {
            addb(Q[t], p + "self_attn.q_proj.bias"); rope(Q[t], p0 + t, hd, theta);
            addb(K[t], p + "self_attn.k_proj.bias"); rope(K[t], p0 + t, hd, theta);
            addb(Vv[t], p + "self_attn.v_proj.bias");
            kv.k[l].push_back(K[t]); kv.v[l].push_back(Vv[t]);
        }
        int rep = nh / nkv; double sc = 1.0 / sqrt((double)hd);
        vector<vector<double>> A(T);
        for (int t = 0; t < T; t++) {
            int upto = p0 + t + 1; const vector<double>& q = Q[t]; vector<double>& att = A[t];
            for (int hh = 0; hh < nh; hh++) {
                int kb = (hh / rep) * hd; vector<double> ws; double top = -1000000000.0;
                for (int s = 0; s < upto; s++) { double d = 0.0; for (int j = 0; j < hd; j++) d += q[hh * hd + j] * kv.k[l][s][kb + j]; ws.push_back(d * sc); top = std::max(top, d * sc); }
                double z = 0.0; for (auto& w : ws) { w = exp(w - top); z += w; }
                for (int j = 0; j < hd; j++) { double acc = 0.0; for (int s = 0; s < upto; s++) acc += ws[s] * kv.v[l][s][kb + j]; att.push_back(acc / z); }
            }
        }
        auto O = mvb(p + "self_attn.o_proj", A);
        vector<vector<double>> H2(T);
        for (int t = 0; t < T; t++) { for (size_t i = 0; i < X[t].size(); i++) X[t][i] = X[t][i] + O[t][i]; H2[t] = rms(X[t], V.at(p + "post_attention_layernorm.weight"), eps); }
        auto G = mvb(p + "mlp.gate_proj", H2), U = mvb(p + "mlp.up_proj", H2);
        for (int t = 0; t < T; t++) for (size_t i = 0; i < G[t].size(); i++) G[t][i] = G[t][i] / (1.0 + exp(0.0 - G[t][i])) * U[t][i];
        auto F = mvb(p + "mlp.down_proj", G);
        for (int t = 0; t < T; t++) for (size_t i = 0; i < X[t].size(); i++) X[t][i] = X[t][i] + F[t][i];
    }
    return X;
}

// ── gpt-oss (OpenAI, Apache 2.0): внимание с «приёмниками» и окном 128 через слой, YaRN без округления, эксперты MXFP4
// (32, по 4 на слово, веса softmax), SwiGLU с ограничением 7 и α = 1,702, сдвиги везде. Только быстрый режим (float32).
static const float FP4[16] = {0.f, 0.5f, 1.f, 1.5f, 2.f, 3.f, 4.f, 6.f, -0.f, -0.5f, -1.f, -1.5f, -2.f, -3.f, -4.f, -6.f};
// Нейроны эксперта e в MXFP4: строка — G групп по 32 веса (16 байт, младшая тетрада — чётный вес) и множитель 2^(s−127).
static vector<double> mxfp4(const string& pre, int e, int rows, const vector<double>& x) {
    const vector<uint8_t>& B = RAW.at(pre + "_blocks"); const vector<uint8_t>& S = RAW.at(pre + "_scales");
    int G = (int)x.size() / 32;
    vector<float> xf(x.begin(), x.end()); vector<double> y(rows);
    const uint8_t* bb = &B[(size_t)e * rows * G * 16]; const uint8_t* sb = &S[(size_t)e * rows * G];
    POOL.run(rows, [&](int a, int b) {
        for (int i = a; i < b; i++) {
            float acc = 0.f;
            for (int g = 0; g < G; g++) {
                const uint8_t* q = bb + ((size_t)i * G + g) * 16; const float* xs = &xf[g * 32]; float s = 0.f;
                for (int k = 0; k < 16; k++) { uint8_t v = q[k]; s += FP4[v & 15] * xs[2 * k] + FP4[v >> 4] * xs[2 * k + 1]; }
                acc += ldexpf(s, (int)sb[(size_t)i * G + g] - 127);
            }
            y[i] = acc;
        }
    });
    return y;
}
// Пачка: нейроны эксперта e над векторами X — строка раскрывается из MXFP4 один раз (32 веса × 2^(s−127) на группу), затем
// скалярные произведения векторами по 8 со всеми векторами пачки.
// Байты эксперта e части name: из памяти (всё загружено) или по требованию из SQL с вытеснением давно не нужных.
static const uint8_t* expert_bytes(const string& name, int e, size_t bytes) {
    auto r = RAW.find(name); if (r != RAW.end()) return &r->second[(size_t)e * bytes];
    auto key = std::make_pair(name, e); auto it = ECACHE.find(key);
    if (it != ECACHE.end()) { it->second.second = ++ETICK; EXP_HITS++; return it->second.first.data(); }
    const LazyPart& lp = LZ.at(name);
    if (!EDB.count(lp.db)) { sqlite3* d; sqlite3_open_v2(lp.db.c_str(), &d, SQLITE_OPEN_READONLY, nullptr); EDB[lp.db] = d; }
    sqlite3_stmt* q; sqlite3_prepare_v2(EDB[lp.db], "SELECT w FROM ds_neuron WHERE part = ? AND idx = ?", -1, &q, nullptr);
    sqlite3_bind_text(q, 1, name.c_str(), -1, SQLITE_TRANSIENT); sqlite3_bind_int(q, 2, e);
    vector<uint8_t> v; if (sqlite3_step(q) == SQLITE_ROW) { const uint8_t* b0 = (const uint8_t*)sqlite3_column_blob(q, 0); v.assign(b0, b0 + sqlite3_column_bytes(q, 0)); }
    sqlite3_finalize(q);
    if (v.size() != bytes) { fprintf(stderr, "эксперт %s/%d: %zu байт вместо %zu\n", name.c_str(), e, v.size(), bytes); exit(4); }
    while (EXP_USED + bytes > EXP_BUDGET && !ECACHE.empty()) {   // вытеснить давно не нужный
        auto old = ECACHE.begin(); for (auto j = ECACHE.begin(); j != ECACHE.end(); ++j) if (j->second.second < old->second.second) old = j;
        EXP_USED -= old->second.first.size(); ECACHE.erase(old);
    }
    EXP_USED += bytes; EXP_LOADS++;
    auto& slot = ECACHE[key]; slot.first = std::move(v); slot.second = ++ETICK;
    return slot.first.data();
}
// Строка эксперта из MXFP4 в числа: на группу 32 веса — 16 байт (младшая тетрада — чётный вес) и множитель 2^(s−127).
// NEON: тетрады — табличной выборкой (vqtbl1q) сразу 16 штук в целые 2·FP4, затем в float × (множитель / 2).
static inline void mxfp4_row(const uint8_t* q, const uint8_t* sc, int G, float* out) {
#if defined(__ARM_NEON)
    static const int8_t T2[16] = {0, 1, 2, 3, 4, 6, 8, 12, 0, -1, -2, -3, -4, -6, -8, -12};
    const int8x16_t tbl = vld1q_s8(T2); const uint8x16_t m4 = vdupq_n_u8(15);
    for (int g = 0; g < G; g++) {
        uint8x16_t b = vld1q_u8(q + (size_t)g * 16);
        uint8x16x2_t z = vzipq_u8(vandq_u8(b, m4), vshrq_n_u8(b, 4));     // порядок: lo0 hi0 lo1 hi1 …
        int8x16_t v0 = vqtbl1q_s8(tbl, z.val[0]), v1 = vqtbl1q_s8(tbl, z.val[1]);
        float s = ldexpf(0.5f, (int)sc[g] - 127); float32x4_t sv = vdupq_n_f32(s); float* o = out + g * 32;
        int16x8_t a0 = vmovl_s8(vget_low_s8(v0)), a1 = vmovl_s8(vget_high_s8(v0)), a2 = vmovl_s8(vget_low_s8(v1)), a3 = vmovl_s8(vget_high_s8(v1));
        vst1q_f32(o + 0, vmulq_f32(vcvtq_f32_s32(vmovl_s16(vget_low_s16(a0))), sv));  vst1q_f32(o + 4, vmulq_f32(vcvtq_f32_s32(vmovl_s16(vget_high_s16(a0))), sv));
        vst1q_f32(o + 8, vmulq_f32(vcvtq_f32_s32(vmovl_s16(vget_low_s16(a1))), sv));  vst1q_f32(o + 12, vmulq_f32(vcvtq_f32_s32(vmovl_s16(vget_high_s16(a1))), sv));
        vst1q_f32(o + 16, vmulq_f32(vcvtq_f32_s32(vmovl_s16(vget_low_s16(a2))), sv)); vst1q_f32(o + 20, vmulq_f32(vcvtq_f32_s32(vmovl_s16(vget_high_s16(a2))), sv));
        vst1q_f32(o + 24, vmulq_f32(vcvtq_f32_s32(vmovl_s16(vget_low_s16(a3))), sv)); vst1q_f32(o + 28, vmulq_f32(vcvtq_f32_s32(vmovl_s16(vget_high_s16(a3))), sv));
    }
#else
    for (int g = 0; g < G; g++) { float s = ldexpf(1.0f, (int)sc[g] - 127); const uint8_t* b = q + (size_t)g * 16; float* o = out + g * 32;
        for (int k = 0; k < 16; k++) { o[2 * k] = FP4[b[k] & 15] * s; o[2 * k + 1] = FP4[b[k] >> 4] * s; } }
#endif
}
// Слитно: распаковка строки MXFP4 и скалярное произведение с одним вектором — без промежуточной строки в памяти.
static inline float mxfp4_dot(const uint8_t* q, const uint8_t* sc, int G, const float* x) {
#if defined(__ARM_NEON)
    static const int8_t T2[16] = {0, 1, 2, 3, 4, 6, 8, 12, 0, -1, -2, -3, -4, -6, -8, -12};
    const int8x16_t tbl = vld1q_s8(T2); const uint8x16_t m4 = vdupq_n_u8(15);
    float32x4_t acc = vdupq_n_f32(0.f);
    for (int g = 0; g < G; g++) {
        uint8x16_t b = vld1q_u8(q + (size_t)g * 16);
        uint8x16x2_t z = vzipq_u8(vandq_u8(b, m4), vshrq_n_u8(b, 4));
        int8x16_t v0 = vqtbl1q_s8(tbl, z.val[0]), v1 = vqtbl1q_s8(tbl, z.val[1]);
        int16x8_t a0 = vmovl_s8(vget_low_s8(v0)), a1 = vmovl_s8(vget_high_s8(v0)), a2 = vmovl_s8(vget_low_s8(v1)), a3 = vmovl_s8(vget_high_s8(v1));
        const float* xs = x + g * 32;
        float32x4_t p0 = vmulq_f32(vcvtq_f32_s32(vmovl_s16(vget_low_s16(a0))), vld1q_f32(xs));
        float32x4_t p1 = vmulq_f32(vcvtq_f32_s32(vmovl_s16(vget_high_s16(a0))), vld1q_f32(xs + 4));
        p0 = vfmaq_f32(p0, vcvtq_f32_s32(vmovl_s16(vget_low_s16(a1))), vld1q_f32(xs + 8));
        p1 = vfmaq_f32(p1, vcvtq_f32_s32(vmovl_s16(vget_high_s16(a1))), vld1q_f32(xs + 12));
        p0 = vfmaq_f32(p0, vcvtq_f32_s32(vmovl_s16(vget_low_s16(a2))), vld1q_f32(xs + 16));
        p1 = vfmaq_f32(p1, vcvtq_f32_s32(vmovl_s16(vget_high_s16(a2))), vld1q_f32(xs + 20));
        p0 = vfmaq_f32(p0, vcvtq_f32_s32(vmovl_s16(vget_low_s16(a3))), vld1q_f32(xs + 24));
        p1 = vfmaq_f32(p1, vcvtq_f32_s32(vmovl_s16(vget_high_s16(a3))), vld1q_f32(xs + 28));
        acc = vfmaq_n_f32(acc, vaddq_f32(p0, p1), ldexpf(0.5f, (int)sc[g] - 127));
    }
    return vaddvq_f32(acc);
#else
    float acc = 0.f;
    for (int g = 0; g < G; g++) { float s = 0.f; const uint8_t* b = q + (size_t)g * 16; const float* xs = x + g * 32;
        for (int k = 0; k < 16; k++) s += FP4[b[k] & 15] * xs[2 * k] + FP4[b[k] >> 4] * xs[2 * k + 1];
        acc += ldexpf(s, (int)sc[g] - 127); }
    return acc;
#endif
}
static vector<vector<double>> mxfp4b(const string& pre, int e, int rows, const vector<vector<double>>& X) {
    int n = (int)X[0].size(), G = n / 32, T = (int)X.size(), n16 = n & ~15;
    vector<vector<float>> XF; for (auto& x : X) XF.emplace_back(x.begin(), x.end());
    vector<vector<double>> Y(T, vector<double>(rows));
    const uint8_t* bb = expert_bytes(pre + "_blocks", e, (size_t)rows * G * 16); const uint8_t* sb = expert_bytes(pre + "_scales", e, (size_t)rows * G);
#if MIR_GEMM
    if (GEMM_MIN > 0 && T >= GEMM_MIN) {
        // эксперт раскрывается из MXFP4 во float32 целиком (работники POOL), затем одно матричное умножение на все места
        float* WF = gemm_buf(GEMM_W, (size_t)rows * n);
        POOL.run(rows, [&](int a, int b) { for (int i = a; i < b; i++) mxfp4_row(bb + (size_t)i * G * 16, sb + (size_t)i * G, G, WF + (size_t)i * n); });
        float* XG = gemm_buf(GEMM_X, (size_t)T * n);
        for (int t = 0; t < T; t++) memcpy(XG + (size_t)t * n, XF[t].data(), (size_t)n * 4);
        float* YF = gemm_buf(GEMM_Y, (size_t)T * rows);
        gemm_rows(XG, T, n, WF, rows, YF, rows);
        for (int t = 0; t < T; t++) for (int i = 0; i < rows; i++) Y[t][i] = YF[(size_t)t * rows + i];
        return Y;
    }
#endif
    POOL.run(rows, [&](int a, int b) {
        vector<float> row(n);
        for (int i = a; i < b; i++) {
            if (T == 1) { Y[0][i] = mxfp4_dot(bb + (size_t)i * G * 16, sb + (size_t)i * G, G, XF[0].data()); continue; }
            mxfp4_row(bb + (size_t)i * G * 16, sb + (size_t)i * G, G, row.data());
            for (int t = 0; t < T; t++) Y[t][i] = dot16(row.data(), XF[t].data(), n, n16);
        }
    });
    return Y;
}
// виды слоёв gpt-oss: окно (sliding) или полное внимание — из настроек layer_types
static vector<string> layer_kinds() {
    vector<string> kinds; const string& lt = C["layer_types"]; size_t a = 0;
    while ((a = lt.find('"', a)) != string::npos) { size_t b = lt.find('"', a + 1); kinds.push_back(lt.substr(a + 1, b - a - 1)); a = b + 1; }
    return kinds;
}
static bool is_sliding(const vector<string>& kinds, int l) { return l < (int)kinds.size() && kinds[l].rfind("sliding", 0) == 0; }
static void oss_kv_ensure(KV& kv) {
    const int nl = cfgi("num_hidden_layers");
    if (kv.s.nl == nl) return;
    auto kinds = layer_kinds(); vector<bool> sl(nl); for (int l = 0; l < nl; l++) sl[l] = is_sliding(kinds, l);
    long ctx = CTX > 0 ? CTX : cfgi("max_position_embeddings"); if (ctx <= 0) ctx = 4096;
    kv_open(kv.s, nl, cfgi("num_key_value_heads") * cfgi("head_dim"), sl, cfgi("sliding_window"), ctx);
}
// Внимание места t (головы h0 … h0+G−1 одной группы ключей): счёт по строкам хранилища float32 векторами NEON, softmax с
// «приёмником», сумма значений. Строка ключа читается один раз на все G голов группы.
static void attn_vec(KVStore& s, int l, bool sliding, int win, const vector<vector<double>>& Q, int p0, int T, int nh, int nkv, int hd,
                     const vector<double>& sink, float scf, vector<vector<double>>& A) {
    const int rep = nh / nkv, G = T >= 8 ? rep : 1, groups = nh / G, n16 = hd & ~15;
    POOL.run(T * groups, [&](int a0, int b0) {
        vector<float> qf((size_t)G * hd), acc((size_t)G * hd), sc; vector<double> z(G);
        for (int job = a0; job < b0; job++) {
            const int t = job / groups, h0 = (job % groups) * G, g = h0 / rep, pos = p0 + t, from = sliding ? std::max(0, pos - win + 1) : 0, span = pos - from + 1;
            for (int r = 0; r < G; r++) for (int j = 0; j < hd; j++) qf[(size_t)r * hd + j] = (float)Q[t][(size_t)(h0 + r) * hd + j];
            sc.resize((size_t)G * span);
            for (int i = 0; i < span; i++) { const float* kr = s.k(l, from + i) + (size_t)g * hd; for (int r = 0; r < G; r++) sc[(size_t)r * span + i] = dot16(&qf[(size_t)r * hd], kr, hd, n16) * scf; }
            for (int r = 0; r < G; r++) {
                float* sr = &sc[(size_t)r * span]; double top = sink[h0 + r];
                for (int i = 0; i < span; i++) top = std::max(top, (double)sr[i]);
                double zz = exp(sink[h0 + r] - top); for (int i = 0; i < span; i++) { float w = expf(sr[i] - (float)top); sr[i] = w; zz += w; }
                z[r] = zz;
            }
            std::fill(acc.begin(), acc.end(), 0.0f);
            for (int i = 0; i < span; i++) { const float* vr = s.v(l, from + i) + (size_t)g * hd;
                for (int r = 0; r < G; r++) { const float w = sc[(size_t)r * span + i]; float* a = &acc[(size_t)r * hd]; for (int j = 0; j < hd; j++) a[j] += w * vr[j]; } }
            for (int r = 0; r < G; r++) for (int j = 0; j < hd; j++) A[t][(size_t)(h0 + r) * hd + j] = acc[(size_t)r * hd + j] / z[r];
        }
    });
}
#if MIR_GEMM
// Внимание полного слоя над пачкой (чтение подсказки): по группе ключей g счёты S = Q·Kᵀ и сумма P·V — двумя матричными
// умножениями Accelerate (AMX) прямо по строкам хранилища (шаг строки — ширина хранилища); места — кусками по 64,
// чтобы матрица счётов (64·rep × длина) оставалась в пределах сотен МБ и при 128K мест.
static void attn_gemm(KVStore& s, int l, const vector<vector<double>>& Q, int p0, int T, int nh, int nkv, int hd,
                      const vector<double>& sink, float scf, vector<vector<double>>& A) {
    const int rep = nh / nkv, W = s.width, TQ = 64;
    for (int t0 = 0; t0 < T; t0 += TQ) {
        const int tq = std::min(TQ, T - t0), R = tq * rep; const long Lq = (long)p0 + t0 + tq;
        float* QF = gemm_buf(GEMM_X, (size_t)R * hd); float* S = gemm_buf(GEMM_Y, (size_t)R * Lq); float* O = gemm_buf(GEMM_W, (size_t)R * hd);
        vector<double> Z(R);
        for (int g = 0; g < nkv; g++) {
            for (int t = 0; t < tq; t++) for (int r = 0; r < rep; r++) for (int j = 0; j < hd; j++) QF[(size_t)(t * rep + r) * hd + j] = (float)Q[t0 + t][(size_t)(g * rep + r) * hd + j];
            cblas_sgemm(CblasRowMajor, CblasNoTrans, CblasTrans, R, (int)Lq, hd, scf, QF, hd, s.K[l] + (size_t)g * hd, W, 0.0f, S, (int)Lq);
            POOL.run(R, [&](int a, int b) {
                for (int row = a; row < b; row++) {
                    const int hh = g * rep + row % rep; const long pos = (long)p0 + t0 + row / rep; float* sr = S + (size_t)row * Lq; double top = sink[hh];
                    for (long i = 0; i <= pos; i++) top = std::max(top, (double)sr[i]);
                    double z = exp(sink[hh] - top); for (long i = 0; i <= pos; i++) { float w = expf(sr[i] - (float)top); sr[i] = w; z += w; }
                    for (long i = pos + 1; i < Lq; i++) sr[i] = 0.0f;
                    Z[row] = z;
                }
            });
            cblas_sgemm(CblasRowMajor, CblasNoTrans, CblasNoTrans, R, hd, (int)Lq, 1.0f, S, (int)Lq, s.V[l] + (size_t)g * hd, W, 0.0f, O, hd);
            for (int row = 0; row < R; row++) { const int t = row / rep, hh = g * rep + row % rep; for (int j = 0; j < hd; j++) A[t0 + t][(size_t)hh * hd + j] = O[(size_t)row * hd + j] / Z[row]; }
        }
    }
}
#endif
static vector<double> rowbf(const string& part, int r) { const Part& p = P.at(part); vector<double> v(p.cols); for (int j = 0; j < p.cols; j++) v[j] = p.w16.empty() ? p.w[(size_t)r * p.cols + j] : bf16(p.w16[(size_t)r * p.cols + j]); return v; }
static vector<vector<double>> forward_oss(const vector<int>& toks, int p0, KV& kv) {
    int nl = cfgi("num_hidden_layers"), nh = cfgi("num_attention_heads"), nkv = cfgi("num_key_value_heads"), hd = cfgi("head_dim");
    int ne = cfgi("num_local_experts"), topk = cfgi("num_experts_per_tok"), win = cfgi("sliding_window"), inter = cfgi("intermediate_size");
    double eps = cfgd("rms_norm_eps"), theta = cfgd("rope_theta"), lim = cfgd("swiglu_limit");
    // YaRN (truncate=false): частоты между растяжением в factor раз и родными, множитель 0,1·ln(factor) + 1 для cos и sin
    double fac = 32, bf = 32, bs = 1, orig = 4096;
    { auto g = [&](const char* k, double d) { auto it = C.find("rope_scaling"); if (it == C.end()) return d; size_t p = it->second.find(string("\"") + k + "\":"); return p == string::npos ? d : atof(it->second.c_str() + p + strlen(k) + 3); };
      fac = g("factor", 32); bf = g("beta_fast", 32); bs = g("beta_slow", 1); orig = g("original_max_position_embeddings", 4096); }
    int half = hd / 2; vector<double> inv(half);
    double lo = std::max(0.0, hd * log(orig / (bf * 2 * M_PI)) / (2 * log(theta))), hi = std::min((double)hd - 1, hd * log(orig / (bs * 2 * M_PI)) / (2 * log(theta)));
    if (hi == lo) hi += 0.001;
    for (int i = 0; i < half; i++) { double ex = 1.0 / pow(theta, 2.0 * i / hd), ramp = std::min(1.0, std::max(0.0, (i - lo) / (hi - lo))); inv[i] = (ex / fac) * ramp + ex * (1 - ramp); }
    double af = 0.1 * log(fac) + 1.0;
    auto rot = [&](vector<double>& v, int pos) { for (size_t h = 0; h < v.size() / hd; h++) for (int i = 0; i < half; i++) {
        double a = pos * inv[i], c = cos(a) * af, s = sin(a) * af; size_t b = h * hd; double x1 = v[b + i], x2 = v[b + i + half];
        v[b + i] = x1 * c - x2 * s; v[b + i + half] = x2 * c + x1 * s; } };
    oss_kv_ensure(kv);
    const int T = (int)toks.size();
    if ((long)p0 + T > *std::max_element(kv.s.cap.begin(), kv.s.cap.end())) throw std::runtime_error("контекст больше предела хранилища");
    vector<vector<double>> X(T); for (int t = 0; t < T; t++) X[t] = rowbf("model.embed_tokens", toks[t]);
    const vector<string> kinds = layer_kinds();
    for (int l = 0; l < nl; l++) {
        string p = "model.layers." + std::to_string(l) + ".";
        bool sliding = is_sliding(kinds, l);
        double tp0 = now_s();
        vector<vector<double>> H(T); for (int t = 0; t < T; t++) H[t] = rms(X[t], V.at(p + "input_layernorm.weight"), eps);
        auto Q = mvb(p + "self_attn.q_proj", H), K = mvb(p + "self_attn.k_proj", H), Vv = mvb(p + "self_attn.v_proj", H);
        PROF[0] += now_s() - tp0; tp0 = now_s();
        for (int t = 0; t < T; t++) {
            addb(Q[t], p + "self_attn.q_proj.bias"); rot(Q[t], p0 + t); addb(K[t], p + "self_attn.k_proj.bias"); rot(K[t], p0 + t);
            addb(Vv[t], p + "self_attn.v_proj.bias");
            float* kr = kv.s.k(l, p0 + t); float* vr = kv.s.v(l, p0 + t);
            for (int j = 0; j < kv.s.width; j++) { kr[j] = (float)K[t][j]; vr[j] = (float)Vv[t][j]; }
        }
        const vector<double>& sink = V.at(p + "self_attn.sinks");
        const float scf = 1.0f / sqrtf((float)hd);
        vector<vector<double>> A(T);
        for (int t = 0; t < T; t++) A[t].assign((size_t)nh * hd, 0.0);
#if MIR_GEMM
        if (!sliding && T >= 16) attn_gemm(kv.s, l, Q, p0, T, nh, nkv, hd, sink, scf, A); else
#endif
        attn_vec(kv.s, l, sliding, win, Q, p0, T, nh, nkv, hd, sink, scf, A);
        PROF[1] += now_s() - tp0; tp0 = now_s();
        auto O = mvb(p + "self_attn.o_proj", A);
        PROF[0] += now_s() - tp0; tp0 = now_s();
        vector<vector<double>> H2(T);
        for (int t = 0; t < T; t++) { addb(O[t], p + "self_attn.o_proj.bias"); for (size_t i = 0; i < X[t].size(); i++) X[t][i] += O[t][i]; H2[t] = rms(X[t], V.at(p + "post_attention_layernorm.weight"), eps); }
        auto R = mvb(p + "mlp.router", H2);
        string ep = p + "mlp.experts.";
        // маршрут каждого места: 4 эксперта с весами softmax; затем места собираются пачками по экспертам
        vector<vector<std::pair<int, double>>> byE(ne);
        for (int t = 0; t < T; t++) {
            addb(R[t], p + "mlp.router.bias");
            vector<int> idx(ne); for (int e = 0; e < ne; e++) idx[e] = e;
            std::stable_sort(idx.begin(), idx.end(), [&](int a, int b) { return R[t][a] > R[t][b]; });
            double mx = R[t][idx[0]], z = 0; vector<double> w(topk); for (int k = 0; k < topk; k++) { w[k] = exp(R[t][idx[k]] - mx); z += w[k]; }
            for (int k = 0; k < topk; k++) byE[idx[k]].push_back({t, w[k] / z});
            if ((int)ROUTES.size() < nl) ROUTES.assign(nl, vector<long>(ne, 0));
            for (int k = 0; k < topk; k++) ROUTES[l][idx[k]]++;
        }
        PROF[4] += now_s() - tp0; tp0 = now_s();
        vector<vector<double>> ACC(T, vector<double>(X[0].size(), 0.0));
        for (int e = 0; e < ne; e++) {
            if (byE[e].empty()) continue;
            vector<vector<double>> Xe; for (auto& tw : byE[e]) Xe.push_back(H2[tw.first]);
            auto GU = mxfp4b(ep + "gate_up_proj", e, 2 * inter, Xe); vector<double> gb = rowbf(ep + "gate_up_proj_bias", e), db = rowbf(ep + "down_proj_bias", e);
            vector<vector<double>> Hh(Xe.size(), vector<double>(inter));
            for (size_t q = 0; q < Xe.size(); q++) for (int i = 0; i < inter; i++) {
                double g = std::min(GU[q][2 * i] + gb[2 * i], lim), u = std::max(-lim, std::min(GU[q][2 * i + 1] + gb[2 * i + 1], lim));
                Hh[q][i] = (u + 1.0) * (g / (1.0 + exp(-1.702 * g)));
            }
            auto D = mxfp4b(ep + "down_proj", e, (int)X[0].size(), Hh);
            for (size_t q = 0; q < Xe.size(); q++) { int t = byE[e][q].first; double w = byE[e][q].second; for (size_t i = 0; i < ACC[t].size(); i++) ACC[t][i] += w * (D[q][i] + db[i]); }
        }
        for (int t = 0; t < T; t++) for (size_t i = 0; i < X[t].size(); i++) X[t][i] += ACC[t][i];
        PROF[2] += now_s() - tp0;
    }
    kv.s.n = (long)p0 + T; kv.s.hi = std::max(kv.s.hi, kv.s.n);
    return X;
}
static int pick(const vector<double>& lg, const std::set<int>& seen, double pen) {
    int best = -1; double bv = 0.0; const bool usePen = pen != 1.0 && !seen.empty();   // без штрафа — без поиска в множестве на каждое слово
    for (int i = 0; i < (int)lg.size(); i++) { double v = lg[i]; if (usePen && seen.count(i)) v = v > 0.0 ? v / pen : v * pen; if (best < 0 || v > bv) { best = i; bv = v; } }
    return best;
}
// Угадывание продолжения поиском по уже написанному (как поиск у Риты): последние n слов (3, 2, 1) встречались раньше —
// предлагаются K слов, шедших за ними. Модель проверяет догадку одной пачкой; ответ не меняется, меняется число проходов.
static vector<int> lookup(const vector<int>& ctx, int K) {
    for (int n = 3; n >= 1; n--) {
        if ((int)ctx.size() <= n) continue;
        for (int i = (int)ctx.size() - n - 1; i >= 0; i--) {
            bool same = true; for (int j = 0; j < n; j++) if (ctx[i + j] != ctx[ctx.size() - n + j]) { same = false; break; }
            if (!same) continue;
            vector<int> d; for (int j = i + n; j < (int)ctx.size() && (int)d.size() < K; j++) d.push_back(ctx[j]);
            if (!d.empty()) return d;
        }
    }
    return {};
}
// Ответ модели: подсказка — одной пачкой; дальше слово за словом (наибольший счёт со штрафом повтора), с догадками —
// по нескольку слов за проход. Детерминированно; с догадками и без — одни и те же слова.
// Память службы между запросами: агент присылает весь разговор заново — общее начало с прошлым запросом не пересчитывается
// (ключи и значения тех мест уже в памяти), считается только новое. Ответ тот же, что без памяти.
static KV KEEP; static vector<int> KEEP_IDS; static bool REUSE = false;
static Gen generate(const vector<int>& ids, int steps, double pen, const std::set<int>& stop, int draftK = 0) {
    Gen g; auto t1 = std::chrono::steady_clock::now();
    KV local; KV& kv = REUSE ? KEEP : local; std::set<int> seen; if (pen != 1.0) seen.insert(ids.begin(), ids.end());
    const bool oss = C["model_type"].find("gpt_oss") != string::npos;
    if (oss) {
        if (!REUSE && CTX == 0) CTX = (long)ids.size() + steps + KV_CHUNK;   // разовый запуск: хранилище по размеру задачи
        oss_kv_ensure(kv);
        const long cap = *std::max_element(kv.s.cap.begin(), kv.s.cap.end());
        if ((long)ids.size() >= cap) { g.err = "подсказка " + std::to_string(ids.size()) + " мест — больше предела контекста " + std::to_string(cap); return g; }
        steps = (int)std::min<long>(steps, cap - (long)ids.size());
    }
    size_t common = 0;
    if (REUSE) { while (common < KEEP_IDS.size() && common < ids.size() && KEEP_IDS[common] == ids[common]) common++; if (common >= ids.size()) common = ids.size() - 1;
                 if (oss) {
                     // Откат разговора: кольца окна перезаписаны записями дальше общего начала (hi). Если перезапись дошла до
                     // окна перед общим началом — последние win мест считаются заново (в полных слоях — те же места заново).
                     const long win = cfgi("sliding_window"), ring = win + KV_CHUNK;
                     if (common > 0 && kv.s.hi > (long)common + ring - win - 1) common = (size_t)std::max<long>(0, (long)common - win);
                     kv.s.n = (long)common; kv.s.hi = (long)common;
                     // на время счёта граница записи неизвестна: сбой посреди запроса — после перезапуска окно пересчитается
                     { KVStore t = kv.s; t.hi = LONG_MAX / 2; kv_save_ids(t, vector<int>(ids.begin(), ids.begin() + common)); }
                 } else { for (auto& c : kv.k) if (c.size() > common) c.resize(common); for (auto& c : kv.v) if (c.size() > common) c.resize(common); } }
    g.drafted = -(int)common;   // в отчёте: сколько мест взято из памяти
    const string& lmh = "lm_head";
    auto head = [&](const vector<vector<double>>& Hs) { double th = now_s(); vector<vector<double>> N; for (auto& h : Hs) N.push_back(rms(h, V.at("model.norm.weight"), cfgd("rms_norm_eps"))); auto r = mvb(lmh, N); PROF[3] += now_s() - th; return r; };
    auto fwd = [&](const vector<int>& tk, int p0) { return oss ? forward_oss(tk, p0, kv) : forward(tk, p0, kv); };
    vector<vector<double>> H;
    if (oss) {   // подсказка — кусками по KV_CHUNK мест: память пачки и кольца окна ограничены и при 128K
        for (size_t a = common; a < ids.size(); a += KV_CHUNK) {
            size_t b = std::min(ids.size(), a + (size_t)KV_CHUNK);
            auto Hc = fwd(vector<int>(ids.begin() + a, ids.begin() + b), (int)a); g.passes++;
            if (b == ids.size()) H.push_back(Hc.back());
        }
    } else { H = fwd(vector<int>(ids.begin() + common, ids.end()), (int)common); g.passes++; }
    int tok = pick(head({H.back()})[0], seen, pen);
    g.out.push_back(tok); seen.insert(tok);
    while ((int)g.out.size() < steps && !stop.count(tok)) {
        vector<int> ctx(ids); ctx.insert(ctx.end(), g.out.begin(), g.out.end());
        vector<int> draft = draftK > 0 ? lookup(ctx, draftK) : vector<int>{};
        vector<int> batch{tok}; batch.insert(batch.end(), draft.begin(), draft.end());
        int p0 = (int)ctx.size() - 1;
        auto Hb = fwd(batch, p0); g.passes++; g.drafted += (int)draft.size();
        auto L = head(Hb);
        int used = (int)batch.size();
        for (int j = 0; j < (int)batch.size(); j++) {
            int pk = pick(L[j], seen, pen);
            g.out.push_back(pk); seen.insert(pk); tok = pk;
            bool ok = j < (int)draft.size() && pk == draft[j];
            if (ok) g.accepted++;
            if (!ok || stop.count(pk) || (int)g.out.size() >= steps) { used = j + 1; break; }
        }
        if (oss) kv.s.n = p0 + used;
        else { for (auto& c : kv.k) c.resize(p0 + used); for (auto& c : kv.v) c.resize(p0 + used); }
    }
    if ((int)g.out.size() > steps) g.out.resize(steps);
    if (REUSE) { KEEP_IDS = ids; KEEP_IDS.insert(KEEP_IDS.end(), g.out.begin(), g.out.end());
                 KEEP_IDS.resize(oss ? (size_t)kv.s.n : (kv.k.empty() ? 0 : kv.k[0].size()));
                 if (oss) kv_save_ids(kv.s, KEEP_IDS); }
    g.seconds = std::chrono::duration<double>(std::chrono::steady_clock::now() - t1).count();
    return g;
}

// Служба: модель в памяти, запросы по HTTP на 127.0.0.1:<порт>, по одному (очередь — у ОС).
//   GET /gen?ids=1,2,3&steps=50&penalty=1.1&stop=151645,151643  →  {"ids":[…],"seconds":…}
static void serve(int port) {
    int fd = socket(AF_INET, SOCK_STREAM, 0); int one = 1; setsockopt(fd, SOL_SOCKET, SO_REUSEADDR, &one, sizeof one);
    sockaddr_in a{}; a.sin_family = AF_INET; a.sin_port = htons(port); a.sin_addr.s_addr = htonl(INADDR_LOOPBACK);
    if (bind(fd, (sockaddr*)&a, sizeof a) != 0 || listen(fd, 64) != 0) { fprintf(stderr, "порт %d занят\n", port); exit(3); }
    fprintf(stderr, "служба: http://127.0.0.1:%d/gen\n", port);
    for (;;) {
        int c = accept(fd, nullptr, nullptr); if (c < 0) continue;
        // Запрос читается целиком: до конца заголовков, а при Content-Length — и тело (POST). Прежде — один recv(64 КБ):
        // длинная подсказка (номера токенов в адресе, ~7 байт на токен) молча обрезалась после ~9 тыс. токенов, а TCP мог
        // отдать и короткий запрос частями. Предел — 64 МБ.
        string req; char buf[65536];
        for (;;) {
            ssize_t n = recv(c, buf, sizeof buf, 0); if (n <= 0) break;
            req.append(buf, (size_t)n);
            size_t he = req.find("\r\n\r\n"); if (he == string::npos) { if (req.size() > (64u << 20)) break; continue; }
            size_t cl = 0, p = req.find("Content-Length:"); if (p == string::npos) p = req.find("content-length:");
            if (p != string::npos && p < he) cl = (size_t)atol(req.c_str() + p + 15);
            if (req.size() >= he + 4 + cl || req.size() > (64u << 20)) break;
        }
        auto param = [&](const string& k) { size_t p = req.find(k + "="); if (p == string::npos) return string(); p += k.size() + 1; size_t q = req.find_first_of("& \r\n", p);
            string v = req.substr(p, q - p), o; for (size_t i = 0; i < v.size(); i++) { if (v[i] == '%' && i + 2 < v.size()) { o += (char)strtol(v.substr(i + 1, 2).c_str(), nullptr, 16); i += 2; } else o += v[i] == '+' ? ' ' : v[i]; } return o; };
        vector<int> ids; std::set<int> stop;
        auto list = [](const string& v, auto f) { size_t p = 0; while (p < v.size()) { size_t q = v.find(',', p); if (q == string::npos) q = v.size(); if (q > p) f(atoi(v.substr(p, q - p).c_str())); p = q + 1; } };
        list(param("ids"), [&](int x) { ids.push_back(x); }); list(param("stop"), [&](int x) { stop.insert(x); });
        string steps = param("steps"), pen = param("penalty"), body;
        if (ids.empty()) body = "{\"error\":\"нет ids\"}";
        else {
            string dk = param("draft");
            Gen g;
            try { g = generate(ids, steps.empty() ? 50 : atoi(steps.c_str()), pen.empty() ? 1.0 : atof(pen.c_str()), stop, dk.empty() ? DRAFT : atoi(dk.c_str())); }
            catch (const std::exception& e) { g.err = e.what(); KEEP_IDS.clear(); KEEP.s.n = 0; }   // память службы после сбоя не используется
            if (!g.err.empty()) {
                fprintf(stderr, "ошибка запроса: %s\n", g.err.c_str());
                string e2; for (char ch : g.err) { if (ch == '"' || ch == '\\') e2 += '\\'; e2 += ch; }
                body = "{\"error\":\"" + e2 + "\"}";
                string resp = "HTTP/1.1 200 OK\r\nContent-Type: application/json; charset=utf-8\r\nContent-Length: " + std::to_string(body.size()) + "\r\nConnection: close\r\n\r\n" + body;
                send(c, resp.data(), resp.size(), 0); close(c); continue;
            }
            string tag = param("tag"), rdb = param("routes");
            if (!tag.empty() && !rdb.empty()) {   // книга маршрутов: выборы экспертов этого запроса — строками в SQL
                sqlite3* d; sqlite3_open(rdb.c_str(), &d);
                sqlite3_exec(d, "CREATE TABLE IF NOT EXISTS route (tag TEXT, layer INTEGER, expert INTEGER, picks INTEGER); BEGIN", nullptr, nullptr, nullptr);
                for (size_t L = 0; L < ROUTES.size(); L++) for (size_t E = 0; E < ROUTES[L].size(); E++) if (ROUTES[L][E] > 0) {
                    string sql = "INSERT INTO route VALUES ('" + tag + "'," + std::to_string(L) + "," + std::to_string(E) + "," + std::to_string(ROUTES[L][E]) + ")";
                    sqlite3_exec(d, sql.c_str(), nullptr, nullptr, nullptr); }
                sqlite3_exec(d, "COMMIT", nullptr, nullptr, nullptr); sqlite3_close(d);
            }
            ROUTES.clear();
            body = "{\"ids\":["; for (size_t i = 0; i < g.out.size(); i++) body += (i ? "," : "") + std::to_string(g.out[i]);
            char t[200]; snprintf(t, sizeof t, "],\"seconds\":%.3f,\"reused\":%d,\"experts_mb\":%zu,\"expert_loads\":%zu,\"expert_hits\":%zu}", g.seconds, -g.drafted, EXP_USED >> 20, EXP_LOADS, EXP_HITS); body += t;
        }
        string resp = "HTTP/1.1 200 OK\r\nContent-Type: application/json; charset=utf-8\r\nContent-Length: " + std::to_string(body.size()) + "\r\nConnection: close\r\n\r\n" + body;
        send(c, resp.data(), resp.size(), 0); close(c);
    }
}

int main(int argc, char** argv) {
    if (argc < 3) { fprintf(stderr, "mir_run <папка базы> --ids=… --steps=N [--threads=T] [--penalty=P] [--stop=…] | --serve=8770\n"); return 1; }
    string dir = argv[1]; vector<int> ids; int steps = 20; double pen = 1.0; std::set<int> stop; int port = 0;
    for (int i = 2; i < argc; i++) {
        string a = argv[i]; auto list = [&](const string& v, auto f) { size_t p = 0; while (p < v.size()) { size_t q = v.find(',', p); if (q == string::npos) q = v.size(); f(atoi(v.substr(p, q - p).c_str())); p = q + 1; } };
        if (a.rfind("--ids=", 0) == 0) list(a.substr(6), [&](int x) { ids.push_back(x); });
        else if (a.rfind("--steps=", 0) == 0) steps = atoi(a.c_str() + 8);
        else if (a.rfind("--threads=", 0) == 0) THREADS = atoi(a.c_str() + 10);
        else if (a.rfind("--penalty=", 0) == 0) pen = atof(a.c_str() + 10);
        else if (a.rfind("--stop=", 0) == 0) list(a.substr(7), [&](int x) { stop.insert(x); });
        else if (a.rfind("--serve=", 0) == 0) port = atoi(a.c_str() + 8);
        else if (a == "--fast") FAST = true;
        else if (a.rfind("--experts-mb=", 0) == 0) EXP_BUDGET = (size_t)atol(a.c_str() + 13) * 1048576;
        else if (a.rfind("--draft=", 0) == 0) DRAFT = atoi(a.c_str() + 8);
        else if (a.rfind("--gemm-min=", 0) == 0) GEMM_MIN = atoi(a.c_str() + 11);
        else if (a.rfind("--ctx=", 0) == 0) CTX = atol(a.c_str() + 6);
        else if (a.rfind("--kv-file=", 0) == 0) KV_FILE = a.substr(10);
    }
    // служба держит ключи и значения в файле на SSD рядом с моделью (по умолчанию), разовый запуск — в памяти; «mem» — память
    bool kvSet = false; for (int i = 2; i < argc; i++) if (string(argv[i]).rfind("--kv-file=", 0) == 0) kvSet = true;
    if (!kvSet && port > 0) KV_FILE = dir + "/../kv-cache.f32";
    if (KV_FILE == "mem") KV_FILE.clear();
    auto t0 = std::chrono::steady_clock::now();
    load(dir);
    POOL.start(THREADS);
    double tl = std::chrono::duration<double>(std::chrono::steady_clock::now() - t0).count();
    fprintf(stderr, "загрузка %.1f с\n", tl);
    if (port > 0) {
        REUSE = true;
        if (C["model_type"].find("gpt_oss") != string::npos) {   // ключи прошлого разговора — из файла: перезапуск их не теряет
            oss_kv_ensure(KEEP); KEEP_IDS = kv_load_ids(KEEP.s);
            fprintf(stderr, "хранилище: из прошлого разговора %zu мест\n", KEEP_IDS.size());
        }
        serve(port); return 0;
    }
    // (работники остаются ждать — процесс завершается целиком)
    Gen g;
    try { g = generate(ids, steps, pen, stop, DRAFT); } catch (const std::exception& e) { g.err = e.what(); }
    if (!g.err.empty()) { fprintf(stderr, "ошибка: %s\n", g.err.c_str()); fflush(stderr); _exit(6); }
    for (size_t i = 0; i < g.out.size(); i++) printf(i ? ",%d" : "%d", g.out[i]);
    printf("\n");
    size_t n = ids.size() + g.out.size() - 1;
    fprintf(stderr, "профиль, с: проекции внимания %.2f, счёт внимания %.2f, эксперты %.2f, голова словаря %.2f, маршрутизатор и прочее %.2f\n", PROF[0], PROF[1], PROF[2], PROF[3], PROF[4]);
    if (EXP_BUDGET > 0) fprintf(stderr, "эксперты с диска: в памяти %zu МБ из %zu, загрузок %zu, попаданий %zu\n", EXP_USED >> 20, EXP_BUDGET >> 20, EXP_LOADS, EXP_HITS);
    fprintf(stderr, "мест %zu, %.2f с, %.1f ток/с всех мест, %.1f ток/с ответа; проходов %d, догадок %d, принято %d; потоков %d\n", n, g.seconds, n / g.seconds, g.out.size() / g.seconds, g.passes, g.drafted, g.accepted, THREADS);
    fflush(stdout); fflush(stderr); _exit(0);
}
