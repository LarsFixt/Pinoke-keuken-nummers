{{-- Light, with every section on its own white card. The cards go in two columns when that makes the text larger. --}}
.design-cards { background: #edf1f7; color: #1b2742; font-family: noto-sans, "Noto Sans", Arial, sans-serif; }
.design-cards .header { height: 25rem; text-align: center; background: #00438b; color: #fff; border-radius: 0 0 5rem 5rem; }
.design-cards .logo { width: 21rem; height: 21rem; margin-top: 2rem; }
.design-cards .content { padding: 3.5rem 3.5rem 2rem; }
.design-cards h1 { font-size: 2.2em; line-height: 1.1; text-align: center; color: #00257b; margin: 0 0 .5em; }
.design-cards h2 { font-size: 1.3em; line-height: 1.2; color: #00438b; margin-bottom: .2em; }
.design-cards.columns .fit { -webkit-columns: 2; columns: 2; -webkit-column-gap: 2.5rem; column-gap: 2.5rem; }
.design-cards.list .section { display: inline-block; width: 100%; -webkit-column-break-inside: avoid; break-inside: avoid; margin: 0 0 2.5rem; padding: .8em 1.1em .9em 1.7em; background: #fff; border-radius: 2.4rem; box-shadow: 0 .5rem 1.8rem rgba(0, 37, 123, .1); }
.design-cards.list .item { padding: .24em 0; }
.design-cards.list .name { padding-right: .5em; font-weight: 700; line-height: 1.2; }
.design-cards .price { font-weight: 700; color: #00438b; }
.design-cards.list .price { text-align: right; }
.design-cards.columns .bun { display: block; margin: 0; padding: 0; border: 0; line-height: 1; }
.design-cards .bun, .design-cards .description, .design-cards .note { font-weight: 400; color: #56627c; }
.design-cards .footer { padding: 0 5rem 3rem; color: #1b2742; }
.design-cards.highlight .item { margin-bottom: 2.5rem; padding: .5em .8em .6em; background: #fff; border-radius: 3rem; box-shadow: 0 .5rem 1.8rem rgba(0, 37, 123, .1); }
.design-cards.highlight h1 { font-size: 1.5em; }
.design-cards .vegetarian { color: #1d8a2b; }
.design-cards .new { color: #c2410c; }
@include('menu.allergen-colours', ['scope' => '.design-cards'])
