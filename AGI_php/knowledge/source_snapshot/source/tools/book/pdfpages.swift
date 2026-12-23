// Страницы PDF для чтения книг Ритой (D-663m): текстовый слой или картинка страницы для распознавания.
//   pdfpages text <файл.pdf> [с] [по]            — текстовый слой постранично (разделитель — строка «--- page N»)
//   pdfpages count <файл.pdf>                    — число страниц
//   pdfpages render <файл.pdf> <стр> <файл.png> [dpi]  — страница картинкой (по умолчанию 300 dpi)
import PDFKit
import AppKit
let a = CommandLine.arguments
guard a.count >= 3, let d = PDFDocument(url: URL(fileURLWithPath: a[2])) else { FileHandle.standardError.write("usage or open error\n".data(using: .utf8)!); exit(1) }
switch a[1] {
case "count":
    print(d.pageCount)
case "text":
    let from = a.count > 3 ? max(Int(a[3])! - 1, 0) : 0, to = a.count > 4 ? min(Int(a[4])!, d.pageCount) : d.pageCount
    for i in from..<to { print("--- page \(i + 1)"); print(d.page(at: i)?.string ?? "") }
case "render":
    let n = Int(a[3])! - 1, out = a[4], dpi = a.count > 5 ? Double(a[5])! : 300
    guard let p = d.page(at: n) else { exit(2) }
    let box = p.bounds(for: .mediaBox), sc = dpi / 72
    let w = Int(box.width * sc), h = Int(box.height * sc)
    guard let ctx = CGContext(data: nil, width: w, height: h, bitsPerComponent: 8, bytesPerRow: 0, space: CGColorSpaceCreateDeviceGray(), bitmapInfo: CGImageAlphaInfo.none.rawValue) else { exit(3) }
    ctx.setFillColor(gray: 1, alpha: 1); ctx.fill(CGRect(x: 0, y: 0, width: w, height: h))
    ctx.scaleBy(x: sc, y: sc); p.draw(with: .mediaBox, to: ctx)
    guard let img = ctx.makeImage() else { exit(4) }
    let rep = NSBitmapImageRep(cgImage: img)
    try! rep.representation(using: .png, properties: [:])!.write(to: URL(fileURLWithPath: out))
default:
    exit(1)
}
