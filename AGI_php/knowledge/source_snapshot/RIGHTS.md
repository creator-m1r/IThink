# Rights and licensing boundary — MIR Web transfer

**Source:** private repository `creator-m1r/mir_web`  
**Target:** `creator-m1r/IThink`  
**Review date:** 2026-12-20

## 1. Source repository license status

During this transfer review, no `LICENSE`, `LICENSE.md` or `Rita/LICENSE` file was found at the checked MIR Web paths. Absence of a license file does not place source code or data in the public domain and does not grant an open-source license.

## 2. Target repository license boundary

IThink's PHP package declares MIT in `AGI_php/composer.json`. That declaration must not be interpreted as automatically relicensing copied MIR Web source snapshots or derivative ports. The original source materials retain their applicable rights unless the rightsholder explicitly authorizes another license.

Before distributing the MIR Web transfer package publicly, confirm that the rightsholder authorizes:
- publication of the selected SQL knowledge datasets;
- publication of the full Rita brain schema and cognitive routing tables;
- publication and licensing of adapted PHP algorithms;
- inclusion of any third-party material embedded in the source data.

Until that confirmation, treat the `knowledge/source_snapshot/source/` tree and derivative code under `src/Brain/` as rights-restricted source imports, even though they are committed to IThink.

## 3. OpenCorpora

The 167k-lemma Rita lexicon was not copied. `Rita/lex/README.md` identifies OpenCorpora revision 417150, assembled via `pymorphy3-dicts-ru`, with CC BY-SA 3.0 data licensing. Any later transfer must preserve attribution, version information and applicable ShareAlike obligations.

## 4. Data protection boundary

No machine-specific memory, conversations, user personal records, runtime databases, `.env` files, API keys, passwords, private certificates or server credentials were copied.

## 5. Required decision

A rightsholder-approved licensing statement must be added before the imported source tree or derivative modules are offered to third parties under the IThink MIT license. No license conversion is performed by this transfer.

## 6. Full snapshot transfer (2026-12-20)

With explicit owner authorization the full local Rita source snapshot was copied unchanged into `knowledge/source_snapshot/source/` and recorded in `FULL_TRANSFER_MANIFEST.json`. All manifest entries retain `rights_classification=RIGHTS_REVIEW_REQUIRED`; this transfer does not declare redistribution rights or relicense any source under MIT.

Section 3 above described the initial curated subset. The later full snapshot includes `knowledge/source_snapshot/source/lex/` together with its original `README.md`. That README states the lexicon derives from OpenCorpora revision 417150 assembled via `pymorphy3-dicts-ru` under CC BY-SA 3.0, requiring attribution and ShareAlike for distribution of the dictionary or derivatives. The original notice is preserved byte-for-byte.

Excluded private/runtime material: `Rita/memory/`, `Rita/var/`, credentials, runtime databases, `Rita/tools/telegram/`, `Rita/tests/tmp-blind/`. The copied `source/brain/` PHP code is reference-only and is not loaded by IThink's autoloader. The copies in `source/` and derivative integration code remain rights-restricted until the rightsholder confirms publication/licensing terms.
