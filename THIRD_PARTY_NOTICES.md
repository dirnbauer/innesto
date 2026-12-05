# Third-party notices

`webconsulting/innesto` is licensed GPL-2.0-or-later (see `LICENSE`), copyright
webconsulting GmbH. Each finished graft in `ContentBlocks/ContentElements/` is a TYPO3 Content
Block rebuilt from a component that someone else published in a shadcn registry. The original
React source is kept in the element's `sources/` directory, and the Fluid template, CSS and
JavaScript are translations of it. The material keeps its original licence. Each notice
travels with the package.

| Item | Upstream | Version | Licence | Where |
|---|---|---|---|---|
| [Magic UI: marquee, orbiting circles, terminal](#magicui) | [magicuidesign/magicui](https://github.com/magicuidesign/magicui), registry `magicui.design/r/` | fetched 2026-06-10/11, no commit recorded | MIT | `ContentBlocks/ContentElements/{marquee,orbiting-circles,terminal}/` |
| [blocks.so stats family (15 elements)](#blocks-so) | [ephraimduncan/blocks](https://github.com/ephraimduncan/blocks), registry `blocks.so/r/` | fetched 2026-06-10/11, no commit recorded | MIT | `ContentBlocks/ContentElements/stats-*/` |
| [shadcnblocks: case-studies2](#shadcnblocks) | registry `shadcnblocks.com/r/` | fetched 2026-06-11 | **Shadcnblocks.com Terms & Conditions (not an open licence)** | `ContentBlocks/ContentElements/case-studies/` |

## Compatibility with GPL-2.0-or-later

- The Magic UI and blocks.so grafts are MIT-licensed and may be distributed with
  GPL-2.0-or-later code.
- **`case-studies2` is not open source.** Shadcnblocks.com offers its free blocks under its
  Terms & Conditions (<https://www.shadcnblocks.com/terms>), whose permission covers installing
  a block into an end product. The terms forbid republishing free blocks as a library, kit,
  template or catalog, and treat a reworked copy as a derivative. A component package that
  ships the block to everyone who installs it is not covered, and the terms cannot be
  reconciled with the GPL. This element is listed for the owner in the licence report; it has
  not been removed.

<a id="magicui"></a>

## Magic UI

- Source: <https://github.com/magicuidesign/magicui>, registry items `marquee`,
  `orbiting-circles` and `terminal` from `https://magicui.design/r/<name>.json`
- Licence: MIT, Copyright (c) Magic UI
- Used in: `ContentBlocks/ContentElements/marquee/`, `ContentBlocks/ContentElements/orbiting-circles/`,
  `ContentBlocks/ContentElements/terminal/` (original source in `sources/` of each)

```text
MIT License

Copyright (c) Magic UI

Permission is hereby granted, free of charge, to any person obtaining a copy
of this software and associated documentation files (the "Software"), to deal
in the Software without restriction, including without limitation the rights
to use, copy, modify, merge, publish, distribute, sublicense, and/or sell
copies of the Software, and to permit persons to whom the Software is
furnished to do so, subject to the following conditions:

The above copyright notice and this permission notice shall be included in all
copies or substantial portions of the Software.

THE SOFTWARE IS PROVIDED "AS IS", WITHOUT WARRANTY OF ANY KIND, EXPRESS OR
IMPLIED, INCLUDING BUT NOT LIMITED TO THE WARRANTIES OF MERCHANTABILITY,
FITNESS FOR A PARTICULAR PURPOSE AND NONINFRINGEMENT. IN NO EVENT SHALL THE
AUTHORS OR COPYRIGHT HOLDERS BE LIABLE FOR ANY CLAIM, DAMAGES OR OTHER
LIABILITY, WHETHER IN AN ACTION OF CONTRACT, TORT OR OTHERWISE, ARISING FROM,
OUT OF OR IN CONNECTION WITH THE SOFTWARE OR THE USE OR OTHER DEALINGS IN THE
SOFTWARE.
```

<a id="blocks-so"></a>

## blocks.so stats family

- Source: <https://github.com/ephraimduncan/blocks> (<https://blocks.so/stats>), registry items
  `stats-01` to `stats-15` from `https://blocks.so/r/<name>.json`
- Licence: MIT, Copyright (c) 2025 Ephraim Duncan

| Registry item | Element |
|---|---|
| `stats-01` | `ContentBlocks/ContentElements/stats-trending/` |
| `stats-02` | `ContentBlocks/ContentElements/stats-borders/` |
| `stats-03` | `ContentBlocks/ContentElements/stats-cards/` |
| `stats-04` | `ContentBlocks/ContentElements/stats-badges/` |
| `stats-05` | `ContentBlocks/ContentElements/stats-links/` |
| `stats-06` | `ContentBlocks/ContentElements/stats-status/` |
| `stats-07` | `ContentBlocks/ContentElements/stats-circular-progress/` |
| `stats-08` | `ContentBlocks/ContentElements/stats-circular-links/` |
| `stats-09` | `ContentBlocks/ContentElements/stats-progress/` |
| `stats-10` | `ContentBlocks/ContentElements/stats-area-chart/` |
| `stats-11` | `ContentBlocks/ContentElements/stats-dashboard/` |
| `stats-12` | `ContentBlocks/ContentElements/stats-usage-dashboard/` |
| `stats-13` | `ContentBlocks/ContentElements/stats-segmented-progress/` |
| `stats-14` | `ContentBlocks/ContentElements/stats-usage-breakdown/` |
| `stats-15` | `ContentBlocks/ContentElements/stats-value-breakdown/` |

```text
MIT License

Copyright (c) 2025 Ephraim Duncan

Permission is hereby granted, free of charge, to any person obtaining a copy
of this software and associated documentation files (the "Software"), to deal
in the Software without restriction, including without limitation the rights
to use, copy, modify, merge, publish, distribute, sublicense, and/or sell
copies of the Software, and to permit persons to whom the Software is
furnished to do so, subject to the following conditions:

The above copyright notice and this permission notice shall be included in all
copies or substantial portions of the Software.

THE SOFTWARE IS PROVIDED "AS IS", WITHOUT WARRANTY OF ANY KIND, EXPRESS OR
IMPLIED, INCLUDING BUT NOT LIMITED TO THE WARRANTIES OF MERCHANTABILITY,
FITNESS FOR A PARTICULAR PURPOSE AND NONINFRINGEMENT. IN NO EVENT SHALL THE
AUTHORS OR COPYRIGHT HOLDERS BE LIABLE FOR ANY CLAIM, DAMAGES OR OTHER
LIABILITY, WHETHER IN AN ACTION OF CONTRACT, TORT OR OTHERWISE, ARISING FROM,
OUT OF OR IN CONNECTION WITH THE SOFTWARE OR THE USE OR OTHER DEALINGS IN THE
SOFTWARE.
```

<a id="shadcnblocks"></a>

## shadcnblocks: case-studies2

- Source: registry item `case-studies2` ("Case Studies 2 - Case studies with quotes and
  metrics") from `https://shadcnblocks.com/r/case-studies2`; the registry item names
  <https://www.shadcnblocks.com/license> as its licence
- Licence: Shadcnblocks.com Terms & Conditions for free blocks; copyright Shadcnblocks.com
- Used in: `ContentBlocks/ContentElements/case-studies/` (original source in
  `sources/case-studies2.tsx`)
