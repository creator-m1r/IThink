// МИР: универсальный исполнитель портированных открытых моделей на CPU — Swift (D-597m-10, Rita/docs/96-PORTING-OPEN-MODELS.md).
// Та же программа, что mir_run.cpp и qw_model.php: данные — база знаний SQL (ds_config, ds_part, ds_neuron, ds_value),
// числа double, сумма слева направо — выход совпадает бит в бит. Параллельно — нейроны одной части.
//   swiftc -O -o mir_run_swift mir_run.swift
//   ./mir_run_swift <папка базы> --ids=1,2,3 --steps=20 [--threads=10] [--penalty=1.1] [--stop=151645,151643]
import Foundation
import SQLite3

struct Part { var rows = 0; var cols = 0; var w: [Float] = [] }
var P: [String: Part] = [:]
var V: [String: [Double]] = [:]
var C: [String: String] = [:]
var THREADS = 10
let TRANSIENT = unsafeBitCast(-1, to: sqlite3_destructor_type.self)

func cfgd(_ k: String) -> Double { Double(C[k] ?? "0") ?? 0 }
func cfgi(_ k: String) -> Int { Int(cfgd(k)) }

func decode(_ data: UnsafeRawPointer, _ dtype: String, _ n: Int, _ out: UnsafeMutablePointer<Float>) {
    if dtype == "BF16" { let p = data.assumingMemoryBound(to: UInt16.self); for i in 0..<n { out[i] = Float(bitPattern: UInt32(p[i]) << 16) } }
    else if dtype == "F32" { memcpy(out, data, n * 4) }
    else { FileHandle.standardError.write("тип \(dtype) пока не поддержан\n".data(using: .utf8)!); exit(2) }
}

func load(_ dir: String) {
    var d: OpaquePointer?; guard sqlite3_open(dir + "/ds.sqlite", &d) == SQLITE_OK else { print("нет базы \(dir)"); exit(1) }
    var s: OpaquePointer?
    sqlite3_prepare_v2(d, "SELECT k, v FROM ds_config", -1, &s, nil)
    while sqlite3_step(s) == SQLITE_ROW { C[String(cString: sqlite3_column_text(s, 0))] = String(cString: sqlite3_column_text(s, 1)) }
    sqlite3_finalize(s)
    var dbs: [String: OpaquePointer] = [:]
    sqlite3_prepare_v2(d, "SELECT name, dtype, neurons, inputs, db FROM ds_part", -1, &s, nil)
    while sqlite3_step(s) == SQLITE_ROW {
        let name = String(cString: sqlite3_column_text(s, 0)), dtype = String(cString: sqlite3_column_text(s, 1)), dbf = String(cString: sqlite3_column_text(s, 4))
        let rows = Int(sqlite3_column_int(s, 2)), cols = Int(sqlite3_column_int(s, 3))
        if dbs[dbf] == nil { var b: OpaquePointer?; sqlite3_open(dir + "/" + dbf, &b); dbs[dbf] = b }
        let b = dbs[dbf]!; var q: OpaquePointer?
        if rows > 0 {
            var p = Part(rows: rows, cols: cols, w: [Float](repeating: 0, count: rows * cols))
            sqlite3_prepare_v2(b, "SELECT idx, w FROM ds_neuron WHERE part = ? ORDER BY idx", -1, &q, nil)
            sqlite3_bind_text(q, 1, name, -1, TRANSIENT)
            p.w.withUnsafeMutableBufferPointer { buf in
                while sqlite3_step(q) == SQLITE_ROW { decode(sqlite3_column_blob(q, 1), dtype, cols, buf.baseAddress! + Int(sqlite3_column_int(q, 0)) * cols) }
            }
            P[name] = p
        } else {
            sqlite3_prepare_v2(b, "SELECT data FROM ds_value WHERE name = ?", -1, &q, nil)
            sqlite3_bind_text(q, 1, name, -1, TRANSIENT)
            if sqlite3_step(q) == SQLITE_ROW { var f = [Float](repeating: 0, count: cols); f.withUnsafeMutableBufferPointer { decode(sqlite3_column_blob(q, 0), dtype, cols, $0.baseAddress!) }; V[name] = f.map { Double($0) } }
        }
        sqlite3_finalize(q)
    }
    sqlite3_finalize(s)
    for (_, b) in dbs { sqlite3_close(b) }
    sqlite3_close(d)
    if P["lm_head"] == nil { P["lm_head"] = P["model.embed_tokens"] }
}

// Работа нейронов части: y[i] = Σ_j w[i][j] · x[j], double, слева направо; нейроны делятся между ядрами.
func mv(_ name: String, _ x: [Double]) -> [Double] {
    let p = P[name]!
    var y = [Double](repeating: 0, count: p.rows)
    let t = min(THREADS, max(1, p.rows / 64)), step = (p.rows + t - 1) / t
    p.w.withUnsafeBufferPointer { w in x.withUnsafeBufferPointer { xs in y.withUnsafeMutableBufferPointer { ys in
        let yb = ys.baseAddress!
        DispatchQueue.concurrentPerform(iterations: t) { k in
            let a = k * step, b = min(p.rows, (k + 1) * step)
            if a < b { for i in a..<b { var acc = 0.0; let r = i * p.cols; for j in 0..<p.cols { acc += Double(w[r + j]) * xs[j] }; yb[i] = acc } }
        }
    } } }
    return y
}
func rms(_ x: [Double], _ g: [Double], _ eps: Double) -> [Double] {
    var ss = 0.0; for v in x { ss += v * v }
    let r = 1.0 / (ss / Double(x.count) + eps).squareRoot()
    return (0..<x.count).map { x[$0] * r * g[$0] }
}
func addb(_ x: inout [Double], _ name: String) { if let b = V[name] { for i in 0..<x.count { x[i] = x[i] + b[i] } } }
func rope(_ v: inout [Double], _ pos: Int, _ hd: Int, _ theta: Double) {
    let half = hd / 2
    for h in 0..<(v.count / hd) { for i in 0..<half {
        let ang = Double(pos) * exp(0.0 - log(theta) * 2.0 * Double(i) / Double(hd))
        let b = h * hd, a = v[b + i], c = v[b + i + half]
        v[b + i] = a * cos(ang) - c * sin(ang); v[b + i + half] = c * cos(ang) + a * sin(ang)
    } }
}

var args = CommandLine.arguments
guard args.count >= 3 else { print("mir_run_swift <папка базы> --ids=… --steps=N [--threads=T] [--penalty=P] [--stop=…]"); exit(1) }
let dir = args[1]; var ids: [Int] = []; var steps = 20; var pen = 1.0; var stop = Set<Int>()
for a in args.dropFirst(2) {
    let kv = a.split(separator: "=", maxSplits: 1).map(String.init); guard kv.count == 2 else { continue }
    let list = kv[1].split(separator: ",").compactMap { Int($0) }
    switch kv[0] { case "--ids": ids = list; case "--steps": steps = Int(kv[1]) ?? 20; case "--threads": THREADS = Int(kv[1]) ?? 10
    case "--penalty": pen = Double(kv[1]) ?? 1.0; case "--stop": stop = Set(list); default: break }
}
let t0 = Date(); load(dir); let tl = Date().timeIntervalSince(t0)
let nl = cfgi("num_hidden_layers"), nh = cfgi("num_attention_heads"); var nkv = cfgi("num_key_value_heads"); if nkv == 0 { nkv = nh }
let hd = cfgi("hidden_size") / nh, eps = cfgd("rms_norm_eps"), theta = cfgd("rope_theta")
var kc = [[[Double]]](repeating: [], count: nl), vc = [[[Double]]](repeating: [], count: nl)
var seen = Set(ids); var out: [Int] = []; var tok = ids[0]
let E = P["model.embed_tokens"]!
let t1 = Date()
for pos in 0..<(ids.count + steps) {
    var x = (0..<E.cols).map { Double(E.w[tok * E.cols + $0]) }
    for l in 0..<nl {
        let p = "model.layers.\(l)."
        let h = rms(x, V[p + "input_layernorm.weight"]!, eps)
        var q = mv(p + "self_attn.q_proj", h); addb(&q, p + "self_attn.q_proj.bias"); rope(&q, pos, hd, theta)
        var k = mv(p + "self_attn.k_proj", h); addb(&k, p + "self_attn.k_proj.bias"); rope(&k, pos, hd, theta)
        var v = mv(p + "self_attn.v_proj", h); addb(&v, p + "self_attn.v_proj.bias")
        kc[l].append(k); vc[l].append(v)
        let rep = nh / nkv, sc = 1.0 / Double(hd).squareRoot(); var att: [Double] = []
        for hh in 0..<nh {
            let kb = (hh / rep) * hd; var ws: [Double] = []; var top = -1000000000.0
            for t in 0..<kc[l].count { var d = 0.0; for j in 0..<hd { d += q[hh * hd + j] * kc[l][t][kb + j] }; ws.append(d * sc); top = max(top, d * sc) }
            var z = 0.0; for i in 0..<ws.count { ws[i] = exp(ws[i] - top); z += ws[i] }
            for j in 0..<hd { var acc = 0.0; for t in 0..<ws.count { acc += ws[t] * vc[l][t][kb + j] }; att.append(acc / z) }
        }
        let ao = mv(p + "self_attn.o_proj", att); for i in 0..<x.count { x[i] = x[i] + ao[i] }
        let h2 = rms(x, V[p + "post_attention_layernorm.weight"]!, eps)
        var g = mv(p + "mlp.gate_proj", h2); let u = mv(p + "mlp.up_proj", h2)
        for i in 0..<g.count { g[i] = g[i] / (1.0 + exp(0.0 - g[i])) * u[i] }
        let fo = mv(p + "mlp.down_proj", g); for i in 0..<x.count { x[i] = x[i] + fo[i] }
    }
    if pos >= ids.count - 1 {
        let lg = mv("lm_head", rms(x, V["model.norm.weight"]!, eps))
        var best = -1; var bv = 0.0
        for i in 0..<lg.count { var v = lg[i]; if seen.contains(i) { v = v > 0.0 ? v / pen : v * pen }; if best < 0 || v > bv { best = i; bv = v } }
        tok = best; out.append(tok); seen.insert(tok)
        if stop.contains(tok) { break }
    } else { tok = ids[pos + 1] }
}
let tg = Date().timeIntervalSince(t1)
print(out.map(String.init).joined(separator: ","))
let n = ids.count + out.count - 1
FileHandle.standardError.write(String(format: "загрузка %.1f с; мест %d, %.1f с, %.2f ток/с (всех мест), потоков %d\n", tl, n, tg, Double(n) / tg, THREADS).data(using: .utf8)!)
