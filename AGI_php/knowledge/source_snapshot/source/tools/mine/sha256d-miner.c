/*
 * Майнер SHA-256d Риты (E-228m): свой код по FIPS 180-4 и справочнику команд Arm (SHA256H, SHA256H2, SHA256SU0/SU1).
 * Приёмы из открытых майнеров (cpuminer, cgminer — как идеи, без их кода): состояние первого блока заголовка (midstate)
 * считается один раз; на каждый nonce — сжатие второго блока и второй SHA-256; быстрый отсев по старшему слову.
 * Своё ускорение: аппаратные команды SHA-256 процессора и LANES независимых nonce в одном ядре (команды одного хэша
 * ждут друг друга — чередование нескольких хэшей заполняет простои конвейера), все ядра потоками.
 *
 * Сборка:  cc -O3 -mcpu=apple-m1 -o sha256d-miner sha256d-miner.c -lpthread
 * Проверка: ./sha256d-miner test            — хэш «abc», генезис-блок, поиск nonce генезиса
 *  Замер:   ./sha256d-miner bench [сек] [потоков] [scalar]
 * Сети и кошелька нет: это замер и офлайн-поиск, подключение к пулу — только с владельцем.
 */
#include <arm_neon.h>
#include <pthread.h>
#include <stdatomic.h>
#include <stdint.h>
#include <stdio.h>
#include <stdlib.h>
#include <string.h>
#include <time.h>
#include <unistd.h>

#define LANES 4

static const uint32_t K[64] = {
    0x428a2f98, 0x71374491, 0xb5c0fbcf, 0xe9b5dba5, 0x3956c25b, 0x59f111f1, 0x923f82a4, 0xab1c5ed5,
    0xd807aa98, 0x12835b01, 0x243185be, 0x550c7dc3, 0x72be5d74, 0x80deb1fe, 0x9bdc06a7, 0xc19bf174,
    0xe49b69c1, 0xefbe4786, 0x0fc19dc6, 0x240ca1cc, 0x2de92c6f, 0x4a7484aa, 0x5cb0a9dc, 0x76f988da,
    0x983e5152, 0xa831c66d, 0xb00327c8, 0xbf597fc7, 0xc6e00bf3, 0xd5a79147, 0x06ca6351, 0x14292967,
    0x27b70a85, 0x2e1b2138, 0x4d2c6dfc, 0x53380d13, 0x650a7354, 0x766a0abb, 0x81c2c92e, 0x92722c85,
    0xa2bfe8a1, 0xa81a664b, 0xc24b8b70, 0xc76c51a3, 0xd192e819, 0xd6990624, 0xf40e3585, 0x106aa070,
    0x19a4c116, 0x1e376c08, 0x2748774c, 0x34b0bcb5, 0x391c0cb3, 0x4ed8aa4a, 0x5b9cca4f, 0x682e6ff3,
    0x748f82ee, 0x78a5636f, 0x84c87814, 0x8cc70208, 0x90befffa, 0xa4506ceb, 0xbef9a3f7, 0xc67178f2};
static const uint32_t IV[8] = {0x6a09e667, 0xbb67ae85, 0x3c6ef372, 0xa54ff53a,
                               0x510e527f, 0x9b05688c, 0x1f83d9ab, 0x5be0cd19};

/* ---- Обычная реализация (эталон и сравнение): FIPS 180-4, 6.2.2 ---- */
#define ROR(x, n) (((x) >> (n)) | ((x) << (32 - (n))))
static void compress_scalar(uint32_t h[8], const uint32_t in[16]) {
    uint32_t w[64], a = h[0], b = h[1], c = h[2], d = h[3], e = h[4], f = h[5], g = h[6], hh = h[7];
    for (int t = 0; t < 16; t++) w[t] = in[t];
    for (int t = 16; t < 64; t++) {
        uint32_t s0 = ROR(w[t - 15], 7) ^ ROR(w[t - 15], 18) ^ (w[t - 15] >> 3);
        uint32_t s1 = ROR(w[t - 2], 17) ^ ROR(w[t - 2], 19) ^ (w[t - 2] >> 10);
        w[t] = w[t - 16] + s0 + w[t - 7] + s1;
    }
    for (int t = 0; t < 64; t++) {
        uint32_t t1 = hh + (ROR(e, 6) ^ ROR(e, 11) ^ ROR(e, 25)) + ((e & f) ^ (~e & g)) + K[t] + w[t];
        uint32_t t2 = (ROR(a, 2) ^ ROR(a, 13) ^ ROR(a, 22)) + ((a & b) ^ (a & c) ^ (b & c));
        hh = g; g = f; f = e; e = d + t1; d = c; c = b; b = a; a = t1 + t2;
    }
    h[0] += a; h[1] += b; h[2] += c; h[3] += d; h[4] += e; h[5] += f; h[6] += g; h[7] += hh;
}

/* ---- Аппаратная реализация: LANES независимых блоков за раз ---- */
static inline void compress_hw(uint32_t st[LANES][8], const uint32_t in[LANES][16]) {
    uint32x4_t s0[LANES], s1[LANES], a0[LANES], a1[LANES], m[LANES][4];
    for (int l = 0; l < LANES; l++) {
        a0[l] = s0[l] = vld1q_u32(&st[l][0]);
        a1[l] = s1[l] = vld1q_u32(&st[l][4]);
        for (int i = 0; i < 4; i++) m[l][i] = vld1q_u32(&in[l][4 * i]);
    }
    for (int g = 0; g < 16; g++) {
        uint32x4_t k = vld1q_u32(&K[4 * g]);
        for (int l = 0; l < LANES; l++) {
            uint32x4_t wk = vaddq_u32(m[l][g & 3], k), t = s0[l];
            s0[l] = vsha256hq_u32(s0[l], s1[l], wk);
            s1[l] = vsha256h2q_u32(s1[l], t, wk);
            if (g < 12)
                m[l][g & 3] = vsha256su1q_u32(vsha256su0q_u32(m[l][g & 3], m[l][(g + 1) & 3]), m[l][(g + 2) & 3],
                                              m[l][(g + 3) & 3]);
        }
    }
    for (int l = 0; l < LANES; l++) {
        vst1q_u32(&st[l][0], vaddq_u32(s0[l], a0[l]));
        vst1q_u32(&st[l][4], vaddq_u32(s1[l], a1[l]));
    }
}

/* ---- Заголовок блока ---- */
static int hexbytes(const char *hex, uint8_t *out, int n) {
    for (int i = 0; i < n; i++) {
        unsigned v;
        if (sscanf(hex + 2 * i, "%2x", &v) != 1) return 0;
        out[i] = (uint8_t)v;
    }
    return 1;
}
static uint32_t be32(const uint8_t *p) { return (uint32_t)p[0] << 24 | (uint32_t)p[1] << 16 | (uint32_t)p[2] << 8 | p[3]; }

typedef struct {
    uint32_t mid[8];   /* состояние после первых 64 байт заголовка */
    uint32_t tail[3];  /* байты 64..75: конец корня Меркла, время, сложность */
    uint32_t target[8];/* цель: хэш (как число, слово 7 — старшее) должен быть ≤ цели */
} job_t;

static void job_from_header(job_t *j, const uint8_t hdr[80]) {
    uint32_t w[16];
    for (int i = 0; i < 16; i++) w[i] = be32(hdr + 4 * i);
    memcpy(j->mid, IV, sizeof IV);
    compress_scalar(j->mid, w);
    for (int i = 0; i < 3; i++) j->tail[i] = be32(hdr + 64 + 4 * i);
    /* цель из поля bits (байты 72..75, little-endian): мантисса · 256^(экспонента−3) */
    uint32_t bits = hdr[72] | hdr[73] << 8 | hdr[74] << 16 | (uint32_t)hdr[75] << 24;
    uint8_t t[32] = {0}; /* big-endian число цели */
    int e = bits >> 24; uint32_t mant = bits & 0xffffff;
    for (int i = 0; i < 3; i++) { int pos = 32 - e + i; if (pos >= 0 && pos < 32) t[pos] = (mant >> (16 - 8 * i)) & 0xff; }
    /* хэш как число — байты дайджеста в обратном порядке; слово 7 цели — старшие 4 байта числа */
    for (int i = 0; i < 8; i++) j->target[7 - i] = be32(t + 4 * i);
}

static int num_le_target(const uint32_t num[8], const uint32_t tg[8]) {
    for (int i = 7; i >= 0; i--) { if (num[i] < tg[i]) return 1; if (num[i] > tg[i]) return 0; }
    return 1;
}

/* SHA-256d одного заголовка с данным nonce (эталон, обычная реализация) */
static void hash_scalar(const job_t *j, uint32_t nonce, uint32_t out[8]) {
    uint32_t w[16] = {j->tail[0], j->tail[1], j->tail[2], __builtin_bswap32(nonce), 0x80000000u};
    w[15] = 640;
    uint32_t h[8]; memcpy(h, j->mid, 32); compress_scalar(h, w);
    uint32_t w2[16] = {0}; memcpy(w2, h, 32); w2[8] = 0x80000000u; w2[15] = 256;
    memcpy(out, IV, 32); compress_scalar(out, w2);
}

/* ---- Перебор ---- */
typedef struct {
    const job_t *job; uint64_t start, end; int scalar;
    atomic_uint_fast64_t *done; atomic_int *stop; atomic_llong *found;
} work_t;

static void *worker(void *p) {
    work_t *wk = p; const job_t *j = wk->job;
    uint32_t in[LANES][16], st[LANES][8], in2[LANES][16];
    for (int l = 0; l < LANES; l++) {
        memset(in[l], 0, 64); in[l][0] = j->tail[0]; in[l][1] = j->tail[1]; in[l][2] = j->tail[2];
        in[l][4] = 0x80000000u; in[l][15] = 640;
        memset(in2[l], 0, 64); in2[l][8] = 0x80000000u; in2[l][15] = 256;
    }
    uint64_t n = wk->start, local = 0;
    while (n + LANES <= wk->end && !atomic_load_explicit(wk->stop, memory_order_relaxed)) {
        if (wk->scalar) {
            for (int l = 0; l < LANES; l++) hash_scalar(j, (uint32_t)(n + l), st[l]);
        } else {
            for (int l = 0; l < LANES; l++) { in[l][3] = __builtin_bswap32((uint32_t)(n + l)); memcpy(st[l], j->mid, 32); }
            compress_hw(st, (const uint32_t(*)[16])in);
            for (int l = 0; l < LANES; l++) { memcpy(in2[l], st[l], 32); memcpy(st[l], IV, 32); }
            compress_hw(st, (const uint32_t(*)[16])in2);
        }
        for (int l = 0; l < LANES; l++) {
            if (__builtin_bswap32(st[l][7]) <= j->target[7]) { /* быстрый отсев по старшему слову числа */
                uint32_t num[8]; for (int i = 0; i < 8; i++) num[i] = __builtin_bswap32(st[l][i]);
                if (num_le_target(num, j->target)) {
                    long long exp = -1;
                    atomic_compare_exchange_strong(wk->found, &exp, (long long)(n + l));
                    atomic_store(wk->stop, 1);
                }
            }
        }
        n += LANES; local += LANES;
        if ((local & 0xffff) == 0) { atomic_fetch_add(wk->done, local); local = 0; }
    }
    atomic_fetch_add(wk->done, local);
    return NULL;
}

static double now(void) { struct timespec t; clock_gettime(CLOCK_MONOTONIC, &t); return t.tv_sec + t.tv_nsec * 1e-9; }

/* поиск по диапазону [start, start+count) потоками; возвращает найденный nonce или -1 */
static long long search(const job_t *j, uint64_t start, uint64_t count, int threads, int scalar, double limit,
                        uint64_t *hashes, double *secs) {
    pthread_t th[64]; work_t w[64];
    atomic_uint_fast64_t done = 0; atomic_int stop = 0; atomic_llong found = -1;
    uint64_t per = (count / threads / LANES + 1) * LANES;
    double t0 = now();
    for (int i = 0; i < threads; i++) {
        uint64_t s = start + per * i, e = s + per; if (e > start + count) e = start + count;
        w[i] = (work_t){j, s, e, scalar, &done, &stop, &found};
        pthread_create(&th[i], NULL, worker, &w[i]);
    }
    if (limit > 0) { while (now() - t0 < limit && !atomic_load(&stop)) usleep(20000); atomic_store(&stop, 1); }
    for (int i = 0; i < threads; i++) pthread_join(th[i], NULL);
    *secs = now() - t0; *hashes = atomic_load(&done);
    return atomic_load(&found);
}

static const char *GENESIS =
    "0100000000000000000000000000000000000000000000000000000000000000000000003ba3edfd7a7b12b27ac72c3e67768f617fc81bc3"
    "888a51323a9fb8aa4b1e5e4a29ab5f49ffff001d1dac2b7c";

static void print_hash(const uint32_t h[8]) { /* как у обозревателей блоков: байты дайджеста наоборот */
    uint8_t b[32]; for (int i = 0; i < 8; i++) { b[4*i] = h[i] >> 24; b[4*i+1] = h[i] >> 16; b[4*i+2] = h[i] >> 8; b[4*i+3] = h[i]; }
    for (int i = 31; i >= 0; i--) printf("%02x", b[i]);
    printf("\n");
}

int main(int argc, char **argv) {
    const char *mode = argc > 1 ? argv[1] : "test";
    uint8_t hdr[80]; hexbytes(GENESIS, hdr, 80);
    job_t j; job_from_header(&j, hdr);
    int ncpu = (int)sysconf(_SC_NPROCESSORS_ONLN);
    if (!strcmp(mode, "test")) {
        int ok = 1;
        /* 1. SHA-256("abc") по FIPS 180-4, приложение B.1 — аппаратно и обычно */
        uint32_t w[LANES][16] = {{0x61626380u, 0, 0, 0, 0, 0, 0, 0, 0, 0, 0, 0, 0, 0, 0, 24}};
        for (int l = 1; l < LANES; l++) memcpy(w[l], w[0], 64);
        uint32_t s[LANES][8]; for (int l = 0; l < LANES; l++) memcpy(s[l], IV, 32);
        compress_hw(s, (const uint32_t(*)[16])w);
        uint32_t s2[8]; memcpy(s2, IV, 32); compress_scalar(s2, w[0]);
        ok &= s[0][0] == 0xba7816bf && s[0][7] == 0xf20015ad && s2[0] == 0xba7816bf && s[LANES - 1][7] == s2[7];
        printf("SHA-256(abc): %s\n", ok ? "верно (аппаратно и обычно)" : "ОШИБКА");
        /* 2. Хэш генезис-блока */
        uint32_t h[8]; hash_scalar(&j, 2083236893u, h);
        printf("генезис: "); print_hash(h);
        /* 3. Поиск nonce генезиса потоками в окне вокруг него */
        uint64_t hs; double sec;
        long long f = search(&j, 2083236893ull - 30000000ull, 60000000ull, ncpu, 0, 0, &hs, &sec);
        printf("поиск: найден nonce %lld (ждали 2083236893), %.1f млн хэшей за %.2f с\n", f, hs / 1e6, sec);
        ok &= f == 2083236893ll;
        printf("%s\n", ok ? "ВСЁ ВЕРНО" : "ЕСТЬ ОШИБКИ");
        return ok ? 0 : 1;
    }
    if (!strcmp(mode, "bench")) {
        double lim = argc > 2 ? atof(argv[2]) : 5; int th = argc > 3 ? atoi(argv[3]) : ncpu; int sc = argc > 4 && !strcmp(argv[4], "scalar");
        memset(j.target, 0, sizeof j.target); /* недостижимая цель — чистый замер */
        uint64_t hs; double sec;
        search(&j, 0, 0xffffffffull, th, sc, lim, &hs, &sec);
        printf("%s, потоков %d: %.2f млн хэш/с (%.1f млн за %.2f с)\n", sc ? "обычный код" : "аппаратные команды", th,
               hs / sec / 1e6, hs / 1e6, sec);
        return 0;
    }
    fprintf(stderr, "режимы: test | bench [сек] [потоков] [scalar]\n");
    return 2;
}
