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

Until that confirmation, treat the `knowledge/mir_web/source/` tree and derivative code under `src/Integration/MirWeb/` as rights-restricted source imports, even though they are committed to IThink.

## 3. OpenCorpora

The 167k-lemma Rita lexicon was not copied. `Rita/lex/README.md` identifies OpenCorpora revision 417150, assembled via `pymorphy3-dicts-ru`, with CC BY-SA 3.0 data licensing. Any later transfer must preserve attribution, version information and applicable ShareAlike obligations.

## 4. Data protection boundary

No machine-specific memory, conversations, user personal records, runtime databases, `.env` files, API keys, passwords, private certificates or server credentials were copied.

## 5. Required decision

A rightsholder-approved licensing statement must be added before the imported source tree or derivative modules are offered to third parties under the IThink MIT license. No license conversion is performed by this transfer.
