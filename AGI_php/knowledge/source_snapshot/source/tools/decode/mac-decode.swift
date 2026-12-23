// Поставщик коннектора декодирования Риты (D-311r, Rita/docs/66-BOOKS-SELF-LEARNING.md, п. 7): бесплатные модули macOS.
// PDF — текстовый слой страницы (PDFKit); страница без текста (скан) и картинка — распознавание текста (Vision, русский
// и английский). Вывод — контракт коннектора: {"provider","pages":[{"page","text","source":"text|ocr","conf"}]}.
// Сборка: swiftc -O mac-decode.swift -o mac-decode. Запуск: mac-decode <файл> [--from=N] [--pages=N] [--ocr=auto|always|never]
import Foundation
import PDFKit
import Vision
import AppKit

var from = 1, count = 20, ocrMode = "auto"
var file = ""
for a in CommandLine.arguments.dropFirst() {
  if a.hasPrefix("--from=") { from = Int(a.dropFirst(7)) ?? 1 }
  else if a.hasPrefix("--pages=") { count = Int(a.dropFirst(8)) ?? 20 }
  else if a.hasPrefix("--ocr=") { ocrMode = String(a.dropFirst(6)) }
  else { file = a }
}

func ocr(_ img: CGImage) -> (String, Double) {
  let req = VNRecognizeTextRequest()
  req.recognitionLevel = .accurate
  req.recognitionLanguages = ["ru-RU", "en-US"]
  req.usesLanguageCorrection = true
  try? VNImageRequestHandler(cgImage: img, options: [:]).perform([req])
  let obs = req.results ?? []
  let lines = obs.compactMap { $0.topCandidates(1).first }
  let conf = lines.isEmpty ? 0 : lines.map { Double($0.confidence) }.reduce(0, +) / Double(lines.count)
  return (lines.map { $0.string }.joined(separator: "\n"), conf)
}

func render(_ p: PDFPage, scale: CGFloat = 2.5) -> CGImage? {
  let r = p.bounds(for: .mediaBox)
  let w = Int(r.width * scale), h = Int(r.height * scale)
  guard let ctx = CGContext(data: nil, width: w, height: h, bitsPerComponent: 8, bytesPerRow: 0, space: CGColorSpaceCreateDeviceRGB(),
                            bitmapInfo: CGImageAlphaInfo.noneSkipLast.rawValue) else { return nil }
  ctx.setFillColor(CGColor(red: 1, green: 1, blue: 1, alpha: 1)); ctx.fill(CGRect(x: 0, y: 0, width: w, height: h))
  ctx.scaleBy(x: scale, y: scale); p.draw(with: .mediaBox, to: ctx)
  return ctx.makeImage()
}

var pages: [[String: Any]] = []
let url = URL(fileURLWithPath: file)
if url.pathExtension.lowercased() == "pdf", let doc = PDFDocument(url: url) {
  let last = min(doc.pageCount, from - 1 + count)
  if from <= last { for i in (from - 1)..<last {
    guard let p = doc.page(at: i) else { continue }
    let text = (p.string ?? "").trimmingCharacters(in: .whitespacesAndNewlines)
    if ocrMode != "always" && (text.count >= 40 || ocrMode == "never") { pages.append(["page": i + 1, "text": text, "source": "text", "conf": 1.0]); continue }
    if let img = render(p) { let (t, c) = ocr(img); pages.append(["page": i + 1, "text": t, "source": "ocr", "conf": c]) }
  } }
} else if let img = NSImage(contentsOf: url), let cg = img.cgImage(forProposedRect: nil, context: nil, hints: nil) {
  let (t, c) = ocr(cg); pages.append(["page": 1, "text": t, "source": "ocr", "conf": c])
}
let out: [String: Any] = ["provider": "mac", "pages": pages]
FileHandle.standardOutput.write(try! JSONSerialization.data(withJSONObject: out, options: []))
