// ocr-book — текст страниц PDF для чтения книг Ритой (Rita/tools/alice-books.mjs, Rita/docs/25-READING.md).
// Сначала берётся текстовый слой страницы (быстро и точно); если его нет — скан, страница распознаётся
// Vision (ru-RU, accurate) на частоте ядра Neural Engine. DjVu заранее переводится в PDF (ddjvu -format=pdf).
//
//   ocr-book <файл.pdf> [--from=N] [--to=N] [--dpi=300] [--probe]
//
// Вывод — поток страниц: строка «@@PAGE <номер>	<знаков>	<text|ocr>», затем текст страницы.
// --probe — только сводка: сколько страниц, у скольких есть текстовый слой.
//
// Сборка: swiftc -O -o Rita/tools/.build/ocr-book Rita/tools/ocr-book.swift

import AppKit
import Foundation
import PDFKit
import Vision

struct Options {
    var path = ""
    var from = 1
    var to = Int.max
    var dpi = 300
    var probe = false
}

var opt = Options()
for a in CommandLine.arguments.dropFirst() {
    if a.hasPrefix("--from=") { opt.from = Int(a.dropFirst(7)) ?? 1 }
    else if a.hasPrefix("--to=") { opt.to = Int(a.dropFirst(5)) ?? Int.max }
    else if a.hasPrefix("--dpi=") { opt.dpi = Int(a.dropFirst(6)) ?? 300 }
    else if a == "--probe" { opt.probe = true }
    else if !a.hasPrefix("--") { opt.path = a }
}

guard !opt.path.isEmpty else {
    FileHandle.standardError.write(Data("нужен файл PDF: ocr-book <файл.pdf> [--from=N] [--to=N] [--dpi=300] [--probe]\n".utf8))
    exit(2)
}
guard let doc = PDFDocument(url: URL(fileURLWithPath: opt.path)) else {
    FileHandle.standardError.write(Data("не открывается PDF: \(opt.path)\n".utf8))
    exit(3)
}

/// Страница → изображение нужного разрешения.
func render(_ page: PDFPage, dpi: Int) -> CGImage? {
    let box = page.bounds(for: .mediaBox)
    guard box.width > 1, box.height > 1 else { return nil }
    let scale = CGFloat(dpi) / 72.0
    let size = NSSize(width: box.width * scale, height: box.height * scale)
    let image = page.thumbnail(of: size, for: .mediaBox)
    var rect = NSRect(origin: .zero, size: image.size)
    return image.cgImage(forProposedRect: &rect, context: nil, hints: nil)
}

/// Распознавание страницы: строки сверху вниз, внутри строки — слева направо.
func recognize(_ cg: CGImage) -> String {
    let request = VNRecognizeTextRequest()
    request.recognitionLevel = .accurate
    request.recognitionLanguages = ["ru-RU", "en-US"]
    request.usesLanguageCorrection = true
    let handler = VNImageRequestHandler(cgImage: cg, options: [:])
    try? handler.perform([request])
    guard let results = request.results else { return "" }
    let boxes: [(CGRect, String)] = results.compactMap { o in
        guard let c = o.topCandidates(1).first else { return nil }
        return (o.boundingBox, c.string)
    }.sorted { a, b in
        if abs(a.0.midY - b.0.midY) > 0.5 * a.0.height { return a.0.midY > b.0.midY }
        return a.0.minX < b.0.minX
    }
    var lines: [(CGFloat, [String])] = []
    for (r, s) in boxes {
        if let last = lines.last, abs(last.0 - r.midY) < 0.4 * r.height {
            lines[lines.count - 1].1.append(s)
        } else {
            lines.append((r.midY, [s]))
        }
    }
    return lines.map { $0.1.joined(separator: " ") }.joined(separator: "\n")
}

let total = doc.pageCount
let last = min(opt.to, total)
if opt.probe {
    var withText = 0, chars = 0
    for n in opt.from...last {
        let t = doc.page(at: n - 1)?.string ?? ""
        let c = t.trimmingCharacters(in: .whitespacesAndNewlines).count
        if c >= 80 { withText += 1 }
        chars += c
    }
    print("\(total)\t\(withText)\t\(chars)")
    exit(0)
}

let out = FileHandle.standardOutput
for n in opt.from...last {
    guard let page = doc.page(at: n - 1) else { continue }
    let layer = (page.string ?? "").trimmingCharacters(in: .whitespacesAndNewlines)
    var text = layer
    var how = "text"
    if layer.count < 80 {
        if let cg = render(page, dpi: opt.dpi) {
            text = recognize(cg)
            how = "ocr"
        }
    }
    out.write(Data("@@PAGE \(n)\t\(text.count)\t\(how)\n".utf8))
    out.write(Data(text.utf8))
    out.write(Data("\n".utf8))
    FileHandle.standardError.write(Data("\r\(n)/\(last)".utf8))
}
FileHandle.standardError.write(Data("\n".utf8))
