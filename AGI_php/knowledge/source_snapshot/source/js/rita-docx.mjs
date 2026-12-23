/**
 * Выгрузка книги Риты в редактируемый Word (.docx) без внешних библиотек: OOXML собирается вручную, части
 * упаковываются `zipStore` из `assets/js/cad/cad-formats.mjs`. Одинаково в браузере, приложении, на телефоне и node.
 *
 *   bookToDocx(book, { images = {}, pageBreaks = false, lang = 'ru-RU' }) → Uint8Array
 *       images: { [figureId]: { bytes: Uint8Array, type: 'png' | 'jpeg', widthPx, heightPx } }
 *   docxToText(bytes) → Promise<string> — абзацы через \n (проверка и чтение чужих .docx в библиотеку)
 *
 * Части: [Content_Types].xml, _rels/.rels, docProps/core.xml (title, creator, description = source), docProps/app.xml,
 * word/document.xml, word/styles.xml (Normal — Times New Roman 12, Title, Heading1–3, Caption, сноска, TableGrid),
 * word/_rels/document.xml.rels, word/media/imageN.png|jpeg. Заголовки — стили Heading1…3 (Word строит оглавление),
 * таблицы — w:tbl с сеткой и границами, рисунки — w:drawing/wp:inline (EMU, ≤ 16 см), подпись — Caption, формулы —
 * моноширинным абзацем. Текст экранируется (&, <, >, "), язык — w:lang.
 */
import { zipStore, unzip } from '../../assets/js/cad/cad-formats.mjs';

const XML_ESC = { '&': '&amp;', '<': '&lt;', '>': '&gt;', '"': '&quot;' };
const esc = (s) => String(s ?? '').replace(/[&<>"]/g, (c) => XML_ESC[c]);
const dec = (s) => String(s ?? '').replace(/&(amp|lt|gt|quot|apos|#\d+|#x[0-9a-f]+);/gi, (m, e) => {
  const k = e.toLowerCase();
  if (k === 'amp') return '&';
  if (k === 'lt') return '<';
  if (k === 'gt') return '>';
  if (k === 'quot') return '"';
  if (k === 'apos') return "'";
  if (k[0] === '#') return String.fromCodePoint(k[1] === 'x' ? parseInt(k.slice(2), 16) : parseInt(k.slice(1), 10));
  return m;
});
const utf8 = (s) => new TextEncoder().encode(s);
const EMU_PER_PX = 9525;
const MAX_W_EMU = 16 * 360000;

function runXml(text, { bold = false, italic = false, mono = false, lang = 'ru-RU' } = {}) {
  const props = [
    mono ? '<w:rFonts w:ascii="Courier New" w:hAnsi="Courier New" w:cs="Courier New"/>' : '',
    bold ? '<w:b/>' : '',
    italic ? '<w:i/>' : '',
    `<w:lang w:val="${esc(lang)}"/>`,
  ].join('');
  return `<w:r><w:rPr>${props}</w:rPr><w:t xml:space="preserve">${esc(text)}</w:t></w:r>`;
}

function paragraphXml(text, { style = '', bold = false, italic = false, mono = false, lang = 'ru-RU' } = {}) {
  const ppr = style ? `<w:pPr><w:pStyle w:val="${esc(style)}"/></w:pPr>` : '';
  return `<w:p>${ppr}${runXml(text, { bold, italic, mono, lang })}</w:p>`;
}

function pageBreakXml() {
  return '<w:p><w:r><w:br w:type="page"/></w:r></w:p>';
}

function tableXml(rows) {
  const clean = (Array.isArray(rows) ? rows : []).map((r) => (Array.isArray(r) ? r.map((c) => String(c ?? '')) : [String(r ?? '')]));
  if (!clean.length) return '';
  const cols = Math.max(1, ...clean.map((r) => r.length));
  const width = Math.floor(9000 / cols);
  const border = (side) => `<w:${side} w:val="single" w:sz="4" w:space="0" w:color="000000"/>`;
  const grid = `<w:tblGrid>${`<w:gridCol w:w="${width}"/>`.repeat(cols)}</w:tblGrid>`;
  const body = clean.map((row) => `<w:tr>${Array.from({ length: cols }, (_, i) => `
    <w:tc><w:tcPr><w:tcW w:w="${width}" w:type="dxa"/></w:tcPr><w:p><w:r><w:t xml:space="preserve">${esc(row[i] ?? '')}</w:t></w:r></w:p></w:tc>`).join('')}</w:tr>`).join('');
  return `<w:tbl><w:tblPr><w:tblStyle w:val="TableGrid"/><w:tblW w:w="9000" w:type="dxa"/><w:tblBorders>${border('top')}${border('left')}${border('bottom')}${border('right')}${border('insideH')}${border('insideV')}</w:tblBorders></w:tblPr>${grid}${body}</w:tbl>`;
}

function drawingXml(relId, mediaName, widthPx, heightPx, id, lang) {
  let cx = Math.round((Number(widthPx) || 0) * EMU_PER_PX);
  let cy = Math.round((Number(heightPx) || 0) * EMU_PER_PX);
  if (cx <= 0) cx = Math.round(10 * 360000);
  if (cy <= 0) cy = Math.round(cx * 0.6);
  if (cx > MAX_W_EMU) { const k = MAX_W_EMU / cx; cx = MAX_W_EMU; cy = Math.round(cy * k); }
  return `<w:p><w:r><w:drawing><wp:inline distT="0" distB="0" distL="0" distR="0">`
    + `<wp:extent cx="${cx}" cy="${cy}"/><wp:docPr id="${id}" name="Рисунок ${id}"/>`
    + '<a:graphic><a:graphicData uri="http://schemas.openxmlformats.org/drawingml/2006/picture"><pic:pic>'
    + `<pic:nvPicPr><pic:cNvPr id="${id}" name="${esc(mediaName)}"/><pic:cNvPicPr/></pic:nvPicPr>`
    + `<pic:blipFill><a:blip r:embed="${relId}"/><a:stretch><a:fillRect/></a:stretch></pic:blipFill>`
    + `<pic:spPr><a:xfrm><a:off x="0" y="0"/><a:ext cx="${cx}" cy="${cy}"/></a:xfrm><a:prstGeom prst="rect"><a:avLst/></a:prstGeom></pic:spPr>`
    + '</pic:pic></a:graphicData></a:graphic></wp:inline></w:drawing></w:r></w:p>';
}

function stylesXml(lang) {
  return `<?xml version="1.0" encoding="UTF-8" standalone="yes"?>
<w:styles xmlns:w="http://schemas.openxmlformats.org/wordprocessingml/2006/main">
<w:docDefaults><w:rPrDefault><w:rPr><w:rFonts w:ascii="Times New Roman" w:hAnsi="Times New Roman" w:cs="Times New Roman"/><w:sz w:val="24"/><w:szCs w:val="24"/><w:lang w:val="${esc(lang)}" w:eastAsia="${esc(lang)}" w:bidi="ar-SA"/></w:rPr></w:rPrDefault><w:pPrDefault><w:pPr><w:spacing w:after="120" w:line="276" w:lineRule="auto"/></w:pPr></w:pPrDefault></w:docDefaults>
<w:style w:type="paragraph" w:default="1" w:styleId="Normal"><w:name w:val="Normal"/><w:qFormat/></w:style>
<w:style w:type="paragraph" w:styleId="Title"><w:name w:val="Title"/><w:basedOn w:val="Normal"/><w:next w:val="Normal"/><w:qFormat/><w:pPr><w:jc w:val="center"/><w:spacing w:after="240"/></w:pPr><w:rPr><w:b/><w:sz w:val="36"/><w:szCs w:val="36"/></w:rPr></w:style>
<w:style w:type="paragraph" w:styleId="Heading1"><w:name w:val="heading 1"/><w:basedOn w:val="Normal"/><w:next w:val="Normal"/><w:qFormat/><w:pPr><w:keepNext/><w:outlineLvl w:val="0"/><w:spacing w:before="360" w:after="120"/></w:pPr><w:rPr><w:b/><w:sz w:val="32"/><w:szCs w:val="32"/></w:rPr></w:style>
<w:style w:type="paragraph" w:styleId="Heading2"><w:name w:val="heading 2"/><w:basedOn w:val="Normal"/><w:next w:val="Normal"/><w:qFormat/><w:pPr><w:keepNext/><w:outlineLvl w:val="1"/><w:spacing w:before="240" w:after="120"/></w:pPr><w:rPr><w:b/><w:sz w:val="28"/><w:szCs w:val="28"/></w:rPr></w:style>
<w:style w:type="paragraph" w:styleId="Heading3"><w:name w:val="heading 3"/><w:basedOn w:val="Normal"/><w:next w:val="Normal"/><w:qFormat/><w:pPr><w:keepNext/><w:outlineLvl w:val="2"/><w:spacing w:before="200" w:after="100"/></w:pPr><w:rPr><w:b/><w:sz w:val="26"/><w:szCs w:val="26"/></w:rPr></w:style>
<w:style w:type="paragraph" w:styleId="Caption"><w:name w:val="caption"/><w:basedOn w:val="Normal"/><w:next w:val="Normal"/><w:qFormat/><w:pPr><w:spacing w:before="60" w:after="120"/><w:jc w:val="center"/></w:pPr><w:rPr><w:i/><w:sz w:val="20"/><w:szCs w:val="20"/></w:rPr></w:style>
<w:style w:type="paragraph" w:styleId="FootnoteText"><w:name w:val="Сноска"/><w:basedOn w:val="Normal"/><w:next w:val="Normal"/><w:qFormat/><w:pPr><w:spacing w:after="60"/></w:pPr><w:rPr><w:sz w:val="20"/><w:szCs w:val="20"/></w:rPr></w:style>
<w:style w:type="table" w:styleId="TableGrid"><w:name w:val="Table Grid"/><w:tblPr><w:tblBorders><w:top w:val="single" w:sz="4" w:space="0" w:color="000000"/><w:left w:val="single" w:sz="4" w:space="0" w:color="000000"/><w:bottom w:val="single" w:sz="4" w:space="0" w:color="000000"/><w:right w:val="single" w:sz="4" w:space="0" w:color="000000"/><w:insideH w:val="single" w:sz="4" w:space="0" w:color="000000"/><w:insideV w:val="single" w:sz="4" w:space="0" w:color="000000"/></w:tblBorders></w:tblPr></w:style>
</w:styles>`;
}

function contentTypesXml(media) {
  const exts = new Set(['png', 'jpeg', 'jpg']);
  for (const m of media) exts.add(m.name.split('.').pop().toLowerCase());
  const defaults = [...exts].map((e) => `<Default Extension="${esc(e)}" ContentType="image/${e === 'jpg' ? 'jpeg' : e}"/>`).join('');
  return `<?xml version="1.0" encoding="UTF-8" standalone="yes"?>
<Types xmlns="http://schemas.openxmlformats.org/package/2006/content-types">
<Default Extension="rels" ContentType="application/vnd.openxmlformats-package.relationships+xml"/>
<Default Extension="xml" ContentType="application/xml"/>
${defaults}
<Override PartName="/word/document.xml" ContentType="application/vnd.openxmlformats-officedocument.wordprocessingml.document.main+xml"/>
<Override PartName="/word/styles.xml" ContentType="application/vnd.openxmlformats-officedocument.wordprocessingml.styles+xml"/>
<Override PartName="/docProps/core.xml" ContentType="application/vnd.openxmlformats-package.core-properties+xml"/>
<Override PartName="/docProps/app.xml" ContentType="application/vnd.openxmlformats-officedocument.extended-properties+xml"/>
</Types>`;
}

function coreXml(book) {
  return `<?xml version="1.0" encoding="UTF-8" standalone="yes"?>
<cp:coreProperties xmlns:cp="http://schemas.openxmlformats.org/package/2006/metadata/core-properties" xmlns:dc="http://purl.org/dc/elements/1.1/" xmlns:dcterms="http://purl.org/dc/terms/" xmlns:dcmitype="http://purl.org/dc/dcmitype/" xmlns:xsi="http://www.w3.org/2001/XMLSchema-instance">
<dc:title>${esc(book.title ?? '')}</dc:title>
<dc:creator>${esc(book.author ?? '')}</dc:creator>
<cp:lastModifiedBy>${esc(book.author ?? '')}</cp:lastModifiedBy>
<dc:description>${esc(book.source ?? '')}</dc:description>
<dcterms:created xsi:type="dcterms:W3CDTF">2026-01-01T00:00:00Z</dcterms:created>
<dcterms:modified xsi:type="dcterms:W3CDTF">2026-01-01T00:00:00Z</dcterms:modified>
</cp:coreProperties>`;
}

function appXml(book) {
  return `<?xml version="1.0" encoding="UTF-8" standalone="yes"?>
<Properties xmlns="http://schemas.openxmlformats.org/officeDocument/2006/extended-properties" xmlns:vt="http://schemas.openxmlformats.org/officeDocument/2006/docPropsVTypes">
<Application>МИР 4D Lite</Application><DocSecurity>0</DocSecurity><Pages>${Number(book.pageCount) || 1}</Pages><Words>0</Words><Characters>0</Characters><Company>МИР</Company><AppVersion>1.0</AppVersion>
</Properties>`;
}

function documentXml(book, { images, pageBreaks, lang }) {
  const media = [];
  const byFigure = new Map();
  const rels = [{ id: 'rId1', type: 'styles', target: 'styles.xml' }];
  let docPr = 0;
  let lastPage = null;

  const imageFor = (figureId) => {
    if (!figureId) return null;
    if (byFigure.has(figureId)) return byFigure.get(figureId);
    const img = images?.[figureId];
    if (!img || !img.bytes) return null;
    const type = String(img.type || 'png').toLowerCase() === 'jpeg' ? 'jpeg' : 'png';
    const name = `image${media.length + 1}.${type}`;
    const id = `rId${media.length + 2}`;
    const entry = { id, name, bytes: img.bytes, type };
    media.push(entry);
    byFigure.set(figureId, entry);
    rels.push({ id, type: 'image', target: `media/${name}` });
    return entry;
  };

  const body = [];
  if (book.title) body.push(paragraphXml(book.title, { style: 'Title', bold: true, lang }));
  for (const block of Array.isArray(book.blocks) ? book.blocks : []) {
    if (!block) continue;
    if (pageBreaks && lastPage !== null && block.page !== lastPage) body.push(pageBreakXml());
    lastPage = block.page ?? lastPage;
    switch (block.kind) {
      case 'heading': {
        const level = Math.max(1, Math.min(3, Number(block.level) || 1));
        body.push(paragraphXml(block.text, { style: `Heading${level}`, bold: true, lang }));
        break;
      }
      case 'table':
        body.push(tableXml(block.rows));
        break;
      case 'figure': {
        const img = imageFor(block.figureId);
        if (img) {
          docPr += 1;
          const src = images?.[block.figureId] ?? {};
          body.push(drawingXml(img.id, img.name, src.widthPx, src.heightPx, docPr, lang));
        } else body.push(paragraphXml(block.text || '[Рисунок]', { style: 'Caption', italic: true, lang }));
        break;
      }
      case 'caption':
        body.push(paragraphXml(block.text, { style: 'Caption', italic: true, lang }));
        break;
      case 'formula':
        body.push(paragraphXml(block.text, { mono: true, lang }));
        break;
      case 'footnote':
        body.push(paragraphXml(block.text, { style: 'FootnoteText', lang }));
        break;
      case 'list': {
        const lines = String(block.text ?? '').split(/\n+/).filter(Boolean);
        if (!lines.length) body.push(paragraphXml('', { lang }));
        for (const line of lines) body.push(paragraphXml(/^[-*•]\s/.test(line) ? line : `• ${line}`, { lang }));
        break;
      }
      default: {
        const lines = String(block.text ?? '').split(/\n+/);
        for (const line of lines) body.push(paragraphXml(line, { lang }));
      }
    }
  }
  body.push('<w:sectPr><w:pgSz w:w="11906" w:h="16838"/><w:pgMar w:top="1134" w:right="1134" w:bottom="1134" w:left="1134" w:header="709" w:footer="709" w:gutter="0"/><w:cols w:space="708"/><w:docGrid w:linePitch="360"/></w:sectPr>');

  const xml = `<?xml version="1.0" encoding="UTF-8" standalone="yes"?>
<w:document xmlns:w="http://schemas.openxmlformats.org/wordprocessingml/2006/main" xmlns:r="http://schemas.openxmlformats.org/officeDocument/2006/relationships" xmlns:wp="http://schemas.openxmlformats.org/drawingml/2006/wordprocessingDrawing" xmlns:a="http://schemas.openxmlformats.org/drawingml/2006/main" xmlns:pic="http://schemas.openxmlformats.org/drawingml/2006/picture">
<w:body>${body.join('')}</w:body>
</w:document>`;
  return { xml, media, rels };
}

export function bookToDocx(book = {}, { images = {}, pageBreaks = false, lang = 'ru-RU' } = {}) {
  const { xml, media, rels } = documentXml(book, { images, pageBreaks, lang });
  const relXml = `<?xml version="1.0" encoding="UTF-8" standalone="yes"?>
<Relationships xmlns="http://schemas.openxmlformats.org/package/2006/relationships">
${rels.map((r) => `<Relationship Id="${r.id}" Type="http://schemas.openxmlformats.org/officeDocument/2006/relationships/${r.type}" Target="${esc(r.target)}"/>`).join('')}
</Relationships>`;
  const rootRels = `<?xml version="1.0" encoding="UTF-8" standalone="yes"?>
<Relationships xmlns="http://schemas.openxmlformats.org/package/2006/relationships">
<Relationship Id="rId1" Type="http://schemas.openxmlformats.org/officeDocument/2006/relationships/officeDocument" Target="word/document.xml"/>
<Relationship Id="rId2" Type="http://schemas.openxmlformats.org/package/2006/relationships/metadata/core-properties" Target="docProps/core.xml"/>
<Relationship Id="rId3" Type="http://schemas.openxmlformats.org/officeDocument/2006/relationships/extended-properties" Target="docProps/app.xml"/>
</Relationships>`;
  const files = [
    { name: '[Content_Types].xml', data: utf8(contentTypesXml(media)) },
    { name: '_rels/.rels', data: utf8(rootRels) },
    { name: 'docProps/core.xml', data: utf8(coreXml(book)) },
    { name: 'docProps/app.xml', data: utf8(appXml(book)) },
    { name: 'word/document.xml', data: utf8(xml) },
    { name: 'word/styles.xml', data: utf8(stylesXml(lang)) },
    { name: 'word/_rels/document.xml.rels', data: utf8(relXml) },
    ...media.map((m) => ({ name: `word/media/${m.name}`, data: m.bytes })),
  ];
  return zipStore(files);
}

export async function docxToText(bytes) {
  const files = await unzip(bytes);
  const doc = files.get('word/document.xml');
  if (!doc) return '';
  const xml = new TextDecoder().decode(doc);
  const out = [];
  for (const p of xml.matchAll(/<w:p\b[^>]*>([\s\S]*?)<\/w:p>/g)) {
    let text = '';
    const re = /<w:t\b[^>]*>([\s\S]*?)<\/w:t>|<w:tab\b[^>]*\/>|<w:br\b[^>]*\/>/g;
    for (const m of p[1].matchAll(re)) {
      if (m[0].startsWith('<w:t')) text += dec(m[1]);
      else if (m[0].startsWith('<w:tab')) text += '\t';
      else text += '\n';
    }
    if (text.trim() !== '' || /\t/.test(text)) out.push(text);
  }
  return out.join('\n');
}
