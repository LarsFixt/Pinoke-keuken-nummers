{{-- A white panel in a dark grey frame, so the TV blends in with a dark wall. Headings stand beside the dishes. --}}
.design-panel { background: #35383c; color: #20242b; font-family: noto-sans, "Noto Sans", Arial, sans-serif; }
.design-panel::before { content: ""; position: absolute; top: 15rem; right: 3.5rem; bottom: 3.5rem; left: 3.5rem; background: #fff; border-radius: 4rem; }
.design-panel .header { height: 28rem; text-align: center; color: #fff; --logo-disc: #00438b; }
.design-panel .logo { width: 24rem; height: 24rem; margin-top: 2.5rem; border: .9rem solid #fff; border-radius: 50%; background: #00438b; }
.design-panel .content { position: relative; padding: 1.5rem 9rem 1.5rem; }
.design-panel h1 { font-size: 2.3em; line-height: 1.1; text-align: center; color: #00438b; margin: 0 0 .5em; }
.design-panel.list .section { display: grid; grid-template-columns: 8.4em 1fr; margin: 0; padding: .7em 0; border-top: .08em solid #d5d9df; }
.design-panel.list .section:first-of-type { border-top: 0; }
.design-panel.list.no-headings .section { display: block; padding-left: 1.3em; }
.design-panel h2 { grid-column: 1; grid-row: 1 / span 40; font-size: .86em; line-height: 1.25; padding: .28em 1.6em 0 0; color: #00438b; overflow-wrap: break-word; word-wrap: break-word; }
.design-panel.list .item, .design-panel.list .note { grid-column: 2; }
.design-panel.list .name { font-weight: 700; padding-right: .5em; }
.design-panel .price { font-weight: 700; }
.design-panel .bun, .design-panel .description, .design-panel .note { font-weight: 400; color: #5d6470; }
.design-panel .footer { position: relative; padding: 0 9rem 6.5rem; }
.design-panel.highlight .content { margin-bottom: 3.5rem; }
.design-panel.highlight h1 { font-size: 1.6em; margin-bottom: .6em; }
.design-panel.highlight .price { color: #00438b; }
.design-panel .vegetarian { color: #1d8a2b; }
.design-panel .new { color: #c2410c; }
@include('menu.allergen-colours', ['scope' => '.design-panel'])
