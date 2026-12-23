// Глаз Риты (D-490m): страница PDF или картинка → текст строками, встроенным зрением macOS (PDFKit + Vision),
// без сети и без скачанных моделей. Зачем: Рита читает книги сама — сначала видит страницу, потом понимает смысл.
//   rita-see <файл.pdf> <страница с 1> [<до страницы>]   — текст страниц (разделитель «=== страница N ===»)
//   rita-see <картинка.png|jpg>                          — текст картинки
//   rita-see <файл.pdf> --pages                          — число страниц
// Строки выводятся сверху вниз, у каждой — уверенность распознавания: «0.97\tтекст».
import Foundation
import PDFKit
import Vision
import AppKit

// Распознать текст на картинке: русский и английский, точный режим, исправление по языку.
func recognize(_ image: CGImage) -> [(Float, String)] {
    var out: [(Float, String)] = []
    let request = VNRecognizeTextRequest { req, _ in
        let obs = (req.results as? [VNRecognizedTextObservation]) ?? []
        // Сверху вниз (у Vision ось Y снизу), затем слева направо.
        let sorted = obs.sorted { abs($0.boundingBox.midY - $1.boundingBox.midY) > 0.01 ? $0.boundingBox.midY > $1.boundingBox.midY : $0.boundingBox.minX < $1.boundingBox.minX }
        for o in sorted { if let c = o.topCandidates(1).first { out.append((c.confidence, c.string)) } }
    }
    request.recognitionLevel = .accurate
    request.recognitionLanguages = ["ru-RU", "en-US"]
    request.usesLanguageCorrection = true
    try? VNImageRequestHandler(cgImage: image, options: [:]).perform([request])
    return out
}

// Отрисовать страницу PDF в картинку с запасом разрешения (мелкий шрифт старых учебников).
func render(_ page: PDFPage, scale: CGFloat = 3.0) -> CGImage? {
    let box = page.bounds(for: .mediaBox)
    let w = Int(box.width * scale), h = Int(box.height * scale)
    guard let ctx = CGContext(data: nil, width: w, height: h, bitsPerComponent: 8, bytesPerRow: 0,
                              space: CGColorSpaceCreateDeviceRGB(), bitmapInfo: CGImageAlphaInfo.noneSkipLast.rawValue) else { return nil }
    ctx.setFillColor(CGColor(red: 1, green: 1, blue: 1, alpha: 1)); ctx.fill(CGRect(x: 0, y: 0, width: w, height: h))
    ctx.scaleBy(x: scale, y: scale)
    page.draw(with: .mediaBox, to: ctx)
    return ctx.makeImage()
}

let args = CommandLine.arguments
guard args.count >= 2 else { FileHandle.standardError.write("rita-see <file> [page] [to]\n".data(using: .utf8)!); exit(2) }
let url = URL(fileURLWithPath: args[1])
if url.pathExtension.lowercased() == "pdf" {
    guard let doc = PDFDocument(url: url) else { exit(3) }
    if args.count >= 3 && args[2] == "--pages" { print(doc.pageCount); exit(0) }
    let from = max(1, Int(args.count >= 3 ? args[2] : "1") ?? 1)
    let to = min(doc.pageCount, Int(args.count >= 4 ? args[3] : String(from)) ?? from)
    if from > to { exit(4) }
    for n in from...to {
        print("=== страница \(n) ===")
        guard let page = doc.page(at: n - 1), let img = render(page) else { continue }
        for (c, s) in recognize(img) { print(String(format: "%.2f", c) + "\t" + s) }
    }
} else {
    guard let src = NSImage(contentsOf: url), let img = src.cgImage(forProposedRect: nil, context: nil, hints: nil) else { exit(3) }
    for (c, s) in recognize(img) { print(String(format: "%.2f", c) + "\t" + s) }
}
