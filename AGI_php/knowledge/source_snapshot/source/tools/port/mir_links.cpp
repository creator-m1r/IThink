// Конвертер «словарь и связи по смыслу» из таблицы вложений портированной модели (D-597m-14) — без вопросов модели:
// строки вложений (BF16) целых слов сравниваются попарно (косинус), на слово — k ближайших. Итог — SQLite кандидатов для Риты
// (временная память, источник указан; в постоянную базу — только через сверку и супервизора, П-246).
//   clang++ -O3 -march=native -std=c++17 -o mir_links Rita/tools/port/mir_links.cpp -lsqlite3 -lpthread
//   ./mir_links <папка базы модели> <итог.sqlite> [--k=10] [--min=0.35] [--threads=8]
#include <sqlite3.h>
#include <cmath>
#include <cstdio>
#include <cstdlib>
#include <cstring>
#include <map>
#include <string>
#include <thread>
#include <vector>
using std::string; using std::vector;

// Символ словаря byte-level (GPT-2) → байт: печатные байты — сами собой, остальные — 256 + номер по порядку.
static vector<int> unbyte() {
    vector<int> m(512, -1); int n = 0;
    for (int b = 0; b < 256; b++) { bool vis = (b >= 33 && b <= 126) || (b >= 161 && b <= 172) || (b >= 174); if (vis) m[b] = b; }
    for (int b = 0; b < 256; b++) { bool vis = (b >= 33 && b <= 126) || (b >= 161 && b <= 172) || (b >= 174); if (!vis) m[256 + n++] = b; }
    return m;
}
// Запись словаря → текст UTF-8 (символы byte-level → байты).
static string decode_piece(const string& tok, const vector<int>& ub) {
    string out; size_t i = 0;
    while (i < tok.size()) {
        unsigned char c = tok[i]; int cp, len;
        if (c < 0x80) { cp = c; len = 1; } else if ((c >> 5) == 6) { cp = ((c & 31) << 6) | (tok[i + 1] & 63); len = 2; }
        else if ((c >> 4) == 14) { cp = ((c & 15) << 12) | ((tok[i + 1] & 63) << 6) | (tok[i + 2] & 63); len = 3; } else { return ""; }
        if (cp >= 512 || ub[cp] < 0) return "";
        out += (char)ub[cp]; i += len;
    }
    return out;
}
// Целое слово: необязательный пробел впереди, затем только буквы (кириллица или латиница), не короче 3 знаков.
static bool word(const string& s, string& w) {
    size_t i = s[0] == ' ' ? 1 : 0; w = s.substr(i); int letters = 0; bool cyr = false, lat = false;
    for (size_t j = 0; j < w.size();) {
        unsigned char c = w[j];
        if (c < 0x80) { if (!isalpha(c)) return false; lat = true; letters++; j++; }
        else if ((c == 0xD0 || c == 0xD1) && j + 1 < w.size()) { cyr = true; letters++; j += 2; }
        else return false;
    }
    return letters >= 3 && !(cyr && lat);
}
static float bf16(uint16_t u) { uint32_t x = (uint32_t)u << 16; float f; memcpy(&f, &x, 4); return f; }

int main(int argc, char** argv) {
    if (argc < 3) { fprintf(stderr, "mir_links <папка базы модели> <итог.sqlite> [--k=10] [--min=0.35] [--threads=8]\n"); return 1; }
    string dir = argv[1], outp = argv[2]; int K = 10, TH = 8; double MIN = 0.35;
    for (int i = 3; i < argc; i++) { string a = argv[i];
        if (a.rfind("--k=", 0) == 0) K = atoi(a.c_str() + 4); else if (a.rfind("--min=", 0) == 0) MIN = atof(a.c_str() + 6); else if (a.rfind("--threads=", 0) == 0) TH = atoi(a.c_str() + 10); }
    sqlite3* d; sqlite3_open((dir + "/ds.sqlite").c_str(), &d); sqlite3_stmt* q;
    // словарь: номер → запись
    std::map<int, string> vocab;
    sqlite3_prepare_v2(d, "SELECT id, token FROM ds_vocab", -1, &q, nullptr);
    while (sqlite3_step(q) == SQLITE_ROW) vocab[sqlite3_column_int(q, 0)] = (const char*)sqlite3_column_text(q, 1);
    sqlite3_finalize(q);
    string db; int cols = 0;
    sqlite3_prepare_v2(d, "SELECT db, inputs FROM ds_part WHERE name = 'model.embed_tokens'", -1, &q, nullptr);
    if (sqlite3_step(q) == SQLITE_ROW) { db = (const char*)sqlite3_column_text(q, 0); cols = sqlite3_column_int(q, 1); }
    sqlite3_finalize(q); sqlite3_close(d);
    vector<int> ub = unbyte();
    vector<int> ids; vector<string> words; std::map<string, int> seen;
    for (auto& [id, tok] : vocab) { string w; string t = decode_piece(tok, ub); if (t.empty() || !word(t, w)) continue; if (seen.count(w)) continue; seen[w] = id; ids.push_back(id); words.push_back(w); }
    fprintf(stderr, "словарь %zu, целых слов %zu\n", vocab.size(), ids.size());
    // строки вложений отобранных слов → нормированные float
    sqlite3* b; sqlite3_open((dir + "/" + db).c_str(), &b);
    sqlite3_prepare_v2(b, "SELECT w FROM ds_neuron WHERE part = 'model.embed_tokens' AND idx = ?", -1, &q, nullptr);
    size_t N = ids.size(); vector<float> E(N * cols);
    for (size_t i = 0; i < N; i++) {
        sqlite3_bind_int(q, 1, ids[i]);
        if (sqlite3_step(q) == SQLITE_ROW) { const uint16_t* r = (const uint16_t*)sqlite3_column_blob(q, 0); double ss = 0; for (int j = 0; j < cols; j++) { float v = bf16(r[j]); E[i * cols + j] = v; ss += v * v; }
            float inv = ss > 0 ? 1.0f / sqrt(ss) : 0; for (int j = 0; j < cols; j++) E[i * cols + j] *= inv; }
        sqlite3_reset(q);
    }
    sqlite3_finalize(q); sqlite3_close(b);
    // попарно: на слово — K ближайших (косинус)
    vector<vector<std::pair<float, int>>> top(N);
    auto work = [&](size_t a, size_t z) {
        for (size_t i = a; i < z; i++) {
            vector<std::pair<float, int>>& t = top[i]; const float* x = &E[i * cols];
            for (size_t j = 0; j < N; j++) { if (j == i) continue; const float* y = &E[j * cols]; float s = 0; for (int c = 0; c < cols; c++) s += x[c] * y[c];
                if ((int)t.size() < K) { t.push_back({s, (int)j}); if ((int)t.size() == K) std::sort(t.begin(), t.end(), std::greater<>()); }
                else if (s > t.back().first) { t.back() = {s, (int)j}; for (int k = K - 1; k > 0 && t[k].first > t[k - 1].first; k--) std::swap(t[k], t[k - 1]); } }
        }
    };
    vector<std::thread> th; size_t step = (N + TH - 1) / TH;
    for (int k = 0; k < TH; k++) th.emplace_back(work, k * step, std::min(N, (k + 1) * step));
    for (auto& h : th) h.join();
    // итог: слова и связи кандидатами
    sqlite3* o; sqlite3_open(outp.c_str(), &o);
    sqlite3_exec(o, "CREATE TABLE IF NOT EXISTS lx_word (id INTEGER PRIMARY KEY, word TEXT UNIQUE, token INTEGER, source TEXT);"
                    "CREATE TABLE IF NOT EXISTS lx_near (a INTEGER, b INTEGER, score REAL, source TEXT, status TEXT DEFAULT 'candidate', PRIMARY KEY (a, b));"
                    "DELETE FROM lx_word; DELETE FROM lx_near; BEGIN;", nullptr, nullptr, nullptr);
    sqlite3_stmt *w1, *w2;
    sqlite3_prepare_v2(o, "INSERT INTO lx_word (id, word, token, source) VALUES (?, ?, ?, ?)", -1, &w1, nullptr);
    sqlite3_prepare_v2(o, "INSERT OR REPLACE INTO lx_near (a, b, score, source) VALUES (?, ?, ?, ?)", -1, &w2, nullptr);
    string src = "embed:" + dir.substr(dir.rfind('/', dir.size() - 5) + 1);
    for (size_t i = 0; i < N; i++) { sqlite3_bind_int(w1, 1, (int)i); sqlite3_bind_text(w1, 2, words[i].c_str(), -1, SQLITE_TRANSIENT); sqlite3_bind_int(w1, 3, ids[i]); sqlite3_bind_text(w1, 4, src.c_str(), -1, SQLITE_TRANSIENT); sqlite3_step(w1); sqlite3_reset(w1); }
    long links = 0;
    for (size_t i = 0; i < N; i++) for (auto& [s, j] : top[i]) if (s >= MIN) {
        sqlite3_bind_int(w2, 1, (int)i); sqlite3_bind_int(w2, 2, j); sqlite3_bind_double(w2, 3, s); sqlite3_bind_text(w2, 4, src.c_str(), -1, SQLITE_TRANSIENT); sqlite3_step(w2); sqlite3_reset(w2); links++; }
    sqlite3_finalize(w1); sqlite3_finalize(w2); sqlite3_exec(o, "COMMIT", nullptr, nullptr, nullptr); sqlite3_close(o);
    fprintf(stderr, "связей «близко по смыслу» (косинус ≥ %.2f): %ld → %s\n", MIN, links, outp.c_str());
    return 0;
}
