{{-- White, with a line like Pinoké's nose growing out of every heading. --}}
.design-nose { background: #fff; color: #00257b; font-family: noto-serif, "Noto Serif", Georgia, serif; }
.design-nose .header { height: 33rem; padding: 2.5rem 0 0 6rem; color: #00438b; }
.design-nose .logo { width: 30rem; height: 30rem; }
.design-nose .content { padding: 1.5rem 9rem 2rem; }
.design-nose h1 { font-size: 2.6em; line-height: 1.1; margin: 0 0 .4em; }
.design-nose h2 { display: flex; align-items: center; font-size: 1.6em; line-height: 1.2; margin: 0 -9rem .2em 0; }
.design-nose h2::after { content: ""; flex: 1; height: .13em; margin: .15em 0 0 .4em; border-radius: 1em 0 0 1em; background: #00438b; }
.design-nose .price { font-weight: 700; }
.design-nose .description, .design-nose .note { color: #44578a; }
.design-nose .bun { font-weight: 400; }
.design-nose .vegetarian { color: #1d8a2b; }
.design-nose .new { color: #c2410c; }
.design-nose .footer { padding-top: 2.5rem; background: #00257b; color: #fff; }
.design-nose.highlight .fit { text-align: left; }
.design-nose.highlight h1 { font-size: 1.7em; margin-bottom: .5em; }
@include('menu.allergen-colours', ['scope' => '.design-nose .content'])
.design-nose .footer .allergen { --glyph: #00257b; color: #fff; }
