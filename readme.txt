=== A Tao Echo ===
Contributors: gidibao
Tags: zen, tao, quotes, admin, mindfulness
Requires at least: 6.0
Tested up to: 7.2
Requires PHP: 7.4
Stable tag: 2.1.0
License: GPLv2 or later
License URI: https://www.gnu.org/licenses/gpl-2.0.html

A breath of wisdom in your dashboard. A small pause before the work begins, following the light of the day.

== Description ==

A·T·E stands for A Tao Echo — and in Italian, 'a te' means 'to you'.

Each time you open an admin screen, A Tao Echo offers you one short phrase in the spirit of the Tao, Wu Wei and Kaizen: a small pause before the work begins.

* **The echo follows the light.** Dawn speaks of beginnings, the day of patience, dusk of letting go, the night of rest. The site's own clock decides.
* **It breathes.** The phrase surfaces slowly, as if from far away, and the yin-yang breathes once. If you prefer reduced motion, everything stays still.
* **Another echo.** Click the phrase, and a new one arrives, without reloading the page.
* **The rainbow.** Every echo takes the next colour of the rainbow: red, orange, yellow, green, blue, indigo, violet. All colours are readable (WCAG AA).
* **Today's echo.** An optional dashboard box with one passage of the Tao Te Ching or a classic Zen koan for the whole day, beneath a brush-painted ensō that draws itself at every visit and then breathes slowly, in the ink of the day of the week (Monday red, Sunday violet), on a delicate watercolour wash that changes every day. It is off by default: turn it on in Screen Options on the dashboard.
* Written in Cormorant Garamond Italic, bundled with the plugin: no font is loaded from outside.
* Original phrases in the corner, written for this plugin; classic passages of the Tao Te Ching and Zen koans in Today's echo, each with its source.
* No settings, no database tables, no tracking, no external requests.
* Ready for translation, right-to-left languages, keyboards and screen readers.

Developers can add or replace phrases with the `a_te_phrases` filter, which also receives the moment of the day (`dawn`, `day`, `dusk` or `night`):

`add_filter( 'a_te_phrases', function ( $phrases, $period ) {
	if ( 'dawn' === $period ) {
		$phrases[] = 'Your own gentle phrase for the morning.';
	}
	return $phrases;
}, 10, 2 );`

The `a_te_period` filter lets you change how the moment of the day is chosen, and `a_te_daily_passage` lets you choose Today's echo.

A Tao Echo was born in 2008 as "A Te", a small variation of Hello Dolly, with the words of an Italian song. After many quiet years it returns with a new soul: the song has gone, the Tao has arrived.

== Installation ==

1. Install the plugin from Plugins → Add New, or upload the `a-te` folder to `/wp-content/plugins/`.
2. Activate it.
3. Open your dashboard and look at the top-right corner.

== Frequently Asked Questions ==

= Does it collect any data? =

No. A Tao Echo does not track anyone and does not connect to any external service.

= Does it store anything? =

Only the last rainbow colour, in your own browser (localStorage), so the next echo can continue the rainbow. Nothing is sent anywhere.

= How do I show Today's echo? =

On the dashboard, open Screen Options (top right) and tick "Today's echo". Untick it to hide it again.

= Which clock does it follow? =

The time zone set in Settings → General. Dawn is 5–9, day 9–17, dusk 17–21, night 21–5.

= Can I use my own phrases? =

Yes, with the `a_te_phrases` filter (see the Description).

= Where are the old song lyrics? =

They are gone. Version 2.0.0 is a complete rewrite with original zen phrases.

== Screenshots ==

1. A quiet echo appears beside Screen Options, in the colours of the rainbow.
2. Click the phrase for another echo: every echo takes the next colour.
3. Today's echo: a brush-painted ensō and a passage from the Tao Te Ching or a Zen koan, on a watercolour wash for each day of the week.
4. Turn on Today's echo from Screen Options.

== Credits ==

A Tao Echo, (C) 2026 Sean Durnin. Distributed under the terms of the GNU GPL v2 or later.

I conceived and directed A Tao Echo. The original echoes and the code were created with Claude, and the watercolour ensō of the icon and of Today's echo with ChatGPT. Every idea grew from my own vision, and the last word was always mine.

Tao Te Ching passages in Today's echo: after the translation by James Legge (1891), in the public domain, lightly adapted.
Zen koans in Today's echo: traditional koans from The Gateless Gate, The Blue Cliff Record and the Zen masters, retold in plain English for this plugin.

Cormorant Garamond font (assets/fonts): Copyright 2015 The Cormorant Project Authors (Christian Thalmann). Licensed under the SIL Open Font License, Version 1.1. Source: https://github.com/CatharsisFonts/Cormorant

== Changelog ==

= 2.1.0 =
* Today's echo has a new ensō, painted with a real brush: at every visit the brush draws it, from the loaded ink to the dry end, and then it breathes, very slowly.
* The ensō takes the ink of the day, like the passage: red on Monday, violet on Sunday.
* With reduced motion, the ensō simply appears and stays still.

= 2.0.0 =
* New name: A Tao Echo (A·T·E).
* Complete rewrite for modern WordPress.
* The song lyrics are replaced by original Tao and zen phrases.
* Translation ready (text domain `a-te`), RTL and screen reader friendly.
* The echo follows the light: different phrases at dawn, by day, at dusk and at night.
* The phrase surfaces slowly and the yin-yang breathes once (respects reduced motion).
* Click the phrase for another echo.
* Every echo takes the next colour of the rainbow.
* New optional Today's echo dashboard box: a passage of the Tao Te Ching (James Legge, 1891) or a classic Zen koan beneath a hand-drawn ensō, on a pastel watercolour wash for each day of the week (off by default, Screen Options).
* Elegant Cormorant Garamond Italic, bundled locally, and a larger yin-yang.
* New `a_te_phrases` and `a_te_period` filters.

= 1.0 =
* First release (2008).

== Upgrade Notice ==

= 2.1.0 =
A brush-painted ensō for Today's echo, drawn at every visit and breathing slowly in the ink of the day.

= 2.0.0 =
A new soul: original zen phrases instead of song lyrics, rewritten for modern WordPress. The main file has a new name: after updating, please activate the plugin once more.
