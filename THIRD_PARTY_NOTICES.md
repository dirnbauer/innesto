# Third-party notices

`webconsulting/innesto` is licensed GPL-2.0-or-later (see `LICENSE`), copyright
webconsulting GmbH. Eighteen of the elements in `ContentBlocks/ContentElements/` are TYPO3 Content
Blocks, each rebuilt from a component that someone else published in a shadcn registry. The original
React source is kept in the element's `sources/` directory, and the Fluid template, CSS and
JavaScript are translations of it. The material keeps its original licence. Each notice
travels with the package.

| Item | Upstream | Version | Licence | Where |
|---|---|---|---|---|
| [Magic UI: marquee, orbiting circles, terminal](#magicui) | [magicuidesign/magicui](https://github.com/magicuidesign/magicui), registry `magicui.design/r/` | fetched 2026-06-10/11, no commit recorded | MIT | `ContentBlocks/ContentElements/{marquee,orbiting-circles,terminal}/` |
| [blocks.so stats family (15 elements)](#blocks-so) | [ephraimduncan/blocks](https://github.com/ephraimduncan/blocks), registry `blocks.so/r/` | fetched 2026-06-10/11, no commit recorded | MIT | `ContentBlocks/ContentElements/stats-*/` |

## Compatibility with GPL-2.0-or-later

- The Magic UI and blocks.so grafts are MIT-licensed and may be distributed with
  GPL-2.0-or-later code.
- `innesto/case-studies` is not third-party material. Up to 2.3.4 it was grafted from the
  shadcnblocks.com block `case-studies2`, whose terms do not allow redistribution in a
  component package. 2.3.5 replaced its template and stylesheet with Innesto's own design
  and removed the upstream source. The content model (fields and collection tables) is
  Innesto's own and is unchanged.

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
