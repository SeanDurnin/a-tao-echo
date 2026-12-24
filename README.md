![A Tao Echo: a brush-painted ensō over misty watercolour mountains](docs/banner.jpg)

# A Tao Echo

**A breath of wisdom in your WordPress dashboard.** A small pause before the work begins, following the light of the day.

A·T·E stands for *A Tao Echo*. In Italian, *a te* means *to you*.

![A short zen phrase beside Screen Options: "Water does not fight the stone. It simply keeps flowing."](docs/echo.png)

## What it does

- **An echo in the corner.** Each admin screen offers one short phrase in the spirit of the Tao, Wu Wei and Kaizen. Click it, and another one arrives.
- **It follows the light.** Dawn speaks of beginnings, the day of patience, dusk of letting go, the night of rest.
- **The rainbow.** Every echo takes the next colour, and all of them are readable (WCAG AA).
- **Today's echo.** An optional dashboard box with a passage of the Tao Te Ching or a Zen koan for the whole day, beneath a brush-painted ensō. Turn it on in *Screen Options*.
- **Quiet by nature.** No settings page, no database tables, no tracking, no external requests. The font is bundled with the plugin.
- **For everyone.** Ready for translation, right-to-left languages, keyboards, screen readers and reduced motion.

## Install

In your dashboard, go to *Plugins → Add Plugin*, search for **A Tao Echo** and activate it. You can also get it from [WordPress.org](https://wordpress.org/plugins/a-te/).

Requires WordPress 6.0 and PHP 7.4 or newer.

To install it from this repository, put the files in a folder named `a-te` inside `wp-content/plugins/`.

## For developers

| Filter | What it does |
|---|---|
| `a_te_phrases` | Add or replace the phrases. Also receives the moment of the day: `dawn`, `day`, `dusk` or `night`. |
| `a_te_period` | Change how the moment of the day is chosen. |
| `a_te_daily_passage` | Choose the passage of Today's echo. |

```php
add_filter( 'a_te_phrases', function ( $phrases, $period ) {
	if ( 'dawn' === $period ) {
		$phrases[] = 'Your own gentle phrase for the morning.';
	}
	return $phrases;
}, 10, 2 );
```

## Questions, bugs and translations

- **Need help?** Ask in the [support forum on WordPress.org](https://wordpress.org/support/plugin/a-te/).
- **Found a bug, or a phrase that could be better?** Open an issue here.
- **Speak another language?** Translations live on [translate.wordpress.org](https://translate.wordpress.org/projects/wp-plugins/a-te/).

Releases are published on WordPress.org. This repository holds the same code. The changelog is in [readme.txt](readme.txt).

## A little history

I wrote the first version in 2008. It was called *A Te*, a small variation of Hello Dolly with the words of an Italian song. After many quiet years it returned with a new soul: the song has gone, the Tao has arrived.

It also has a sister [for Drupal](https://www.drupal.org/project/a_tao_echo).

## Credits

I conceived and directed A Tao Echo. The original echoes and the code were created with Claude, and the watercolour ensō of the icon and of Today's echo with ChatGPT. Every idea grew from my own vision, and the last word was always mine.

The Tao Te Ching passages are lightly adapted from James Legge's translation (1891), in the public domain. The Zen koans are traditional, retold in plain English for this plugin.

The [Cormorant Garamond](https://github.com/CatharsisFonts/Cormorant) font is by The Cormorant Project Authors (Christian Thalmann), under the SIL Open Font License 1.1.

## License

[GPL v2 or later](LICENSE) · © 2026 Sean Durnin · [wpkaizen.life](https://wpkaizen.life/)

*Crafted with curiosity. Shared with generosity.* 🌱
