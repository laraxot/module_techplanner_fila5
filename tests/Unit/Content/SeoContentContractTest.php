<?php

declare(strict_types=1);

use Modules\Seo\Datas\SeoConfigData;
use PHPUnit\Framework\Assert;
use Symfony\Component\Finder\Finder;

use function Safe\file_get_contents;
use function Safe\filesize;
use function Safe\json_decode;
use function Safe\preg_match_all;
use function Safe\preg_split;

/*
 * Regole SEO del contenuto di sottana.com (#63, story Themes/Two seo-parole-chiave-sottana).
 * Il <title> e' «titolo pagina — Sottana Service» (18 caratteri di brand): oltre ~62 caratteri Google lo taglia.
 * La meta description e' il primo `subtitle` della pagina: oltre ~155 caratteri viene troncata.
 * Gli articoli del blog sono le pagine che rispondono alle ricerche informative: ognuno deve portare a un servizio.
 * Test puro sui file, senza applicazione.
 */
function techplannerContentDir(): string
{
    return dirname(__DIR__, 5).'/config/local/techplanner/database/content';
}

/** @return array<string, array{title: string, subtitle: string, blocks: string}> slug => titolo, descrizione e blocchi serializzati */
function techplannerBlogArticles(): array
{
    $articles = [];
    foreach (Finder::create()->files()->in(techplannerContentDir().'/pages/blog')->name('*.json') as $file) {
        /** @var array{title: array{it: string}, content_blocks: array{it: list<array{data: array<string, mixed>}>}} $page */
        $page = json_decode(file_get_contents($file->getPathname()), true);
        $blocks = $page['content_blocks']['it'];
        $subtitle = $blocks[0]['data']['subtitle'] ?? '';
        Assert::assertIsString($subtitle);
        $articles[$file->getBasename('.json')] = [
            'title' => $page['title']['it'],
            'subtitle' => $subtitle,
            'blocks' => json_encode($blocks, JSON_THROW_ON_ERROR | JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES),
        ];
    }
    ksort($articles);

    return $articles;
}

/** @return list<string> alias di pagina del modulo Seo (default di `SeoConfigData::$path_aliases`), senza la home */
function techplannerPageAliases(): array
{
    /** @var list<array{alias: string, target: string}> $rows */
    $rows = (new ReflectionProperty(SeoConfigData::class, 'path_aliases'))->getDefaultValue();

    return array_values(array_diff(array_map(static fn (array $row): string => $row['alias'], $rows), ['home']));
}

test('every blog article has a title Google shows whole, a short description and a link to a service', function (): void {
    foreach (techplannerBlogArticles() as $slug => $article) {
        expect(mb_strlen($article['title'].' — Sottana Service'))->toBeLessThanOrEqual(62, $slug)
            ->and(mb_strlen($article['subtitle']))->toBeGreaterThan(50, $slug)
            ->and(mb_strlen($article['subtitle']))->toBeLessThanOrEqual(155, $slug)
            ->and($article['blocks'])->toContain("'container0'=>'services'");
    }
});

test('the blog lists every article', function (): void {
    $blog = file_get_contents(techplannerContentDir().'/pages/blog.json');

    foreach (array_keys(techplannerBlogArticles()) as $slug) {
        expect($blog)->toContain("'slug'=>'".$slug."'");
    }
});

test('every blog card tells the truth about its article: same title, publication date, image and a reading time measured on the text', function (): void {
    $months = ['gennaio', 'febbraio', 'marzo', 'aprile', 'maggio', 'giugno', 'luglio', 'agosto', 'settembre', 'ottobre', 'novembre', 'dicembre'];
    $monthsEn = ['January', 'February', 'March', 'April', 'May', 'June', 'July', 'August', 'September', 'October', 'November', 'December'];
    /** @var array{content_blocks: array<string, list<array{slug: string, data: array{articles?: list<array<string, string>>}}>>} $blog */
    $blog = json_decode(file_get_contents(techplannerContentDir().'/pages/blog.json'), true);
    $cards = [];
    foreach ($blog['content_blocks'] as $locale => $blocks) {
        foreach ($blocks as $block) {
            foreach ($block['data']['articles'] ?? [] as $card) {
                $matches = [];
                preg_match_all("#'slug'=>'([a-z0-9-]+)'#", $card['url'], $matches);
                $cards[$locale][] = [$matches[1][0] ?? '', $card];
            }
        }
    }

    foreach (Finder::create()->files()->in(techplannerContentDir().'/pages/blog')->name('*.json') as $file) {
        /** @var array{slug: string, title: array{it: string}, created_at: string, content_blocks: array{it: list<array{data: array<string, mixed>}>}} $page */
        $page = json_decode($file->getContents(), true);
        $text = '';
        foreach ($page['content_blocks']['it'] as $block) {
            $content = $block['data']['content'] ?? '';
            $text .= ' '.(is_string($content) ? $content : '');
            /** @var list<array{questions: list<array{question: string, answer: string}>}> $categories */
            $categories = $block['data']['categories'] ?? [];
            foreach ($categories as $category) {
                foreach ($category['questions'] as $faq) {
                    $text .= ' '.$faq['question'].' '.$faq['answer'];
                }
            }
        }
        $minutes = max(1, (int) ceil(count(preg_split('/\s+/u', trim(strip_tags($text)))) / 200));
        [$year, $month, $day] = array_map(intval(...), explode('-', substr($page['created_at'], 0, 10)));
        $image = $page['content_blocks']['it'][0]['data']['image'] ?? null;

        foreach (['it' => [$months, ' min di lettura'], 'en' => [$monthsEn, ' min read']] as $locale => [$names, $unit]) {
            $found = array_values(array_filter($cards[$locale] ?? [], static fn (array $row): bool => $row[0] === $page['slug']));
            Assert::assertCount(1, $found, $locale.' → '.$page['slug'].' deve avere una sola card');
            $card = $found[0][1];
            Assert::assertSame($day.' '.$names[$month - 1].' '.$year, $card['date'], $locale.' → '.$page['slug']);
            Assert::assertSame($minutes.$unit, $card['reading_time'], $locale.' → '.$page['slug']);
            Assert::assertSame($image, $card['image'], $locale.' → '.$page['slug']);
            if ($locale === 'it') {
                Assert::assertSame($page['title']['it'], $card['title'], $page['slug']);
            }
        }
    }
});

test('the header links canonical pages, never their aliases', function (): void {
    $header = file_get_contents(techplannerContentDir().'/sections/header.json');

    foreach (techplannerPageAliases() as $alias) {
        expect($header)->not->toContain("'container0'=>'".$alias."'");
    }
});

test('every page alias stays out of the index while the 301 redirect is off', function (): void {
    /** @var array{noindex_slugs?: list<string>} $head */
    $head = require dirname(__DIR__, 5).'/config/local/techplanner/head.php';
    expect(array_values(array_diff(techplannerPageAliases(), $head['noindex_slugs'] ?? [])))->toBe([]);
});

test('every service page is reachable from home, services page and footer, and declared in the structured data', function (): void {
    $dir = techplannerContentDir();
    $sources = [
        'home' => file_get_contents($dir.'/pages/home.json'),
        'services' => file_get_contents($dir.'/pages/services.json'),
        'footer' => file_get_contents($dir.'/sections/footer.json'),
    ];
    $metatag = file_get_contents(dirname(__DIR__, 5).'/config/local/techplanner/metatag.php');

    foreach (Finder::create()->files()->in($dir.'/pages/services')->name('*.json') as $file) {
        $slug = $file->getBasename('.json');
        foreach ($sources as $name => $json) {
            Assert::assertStringContainsString("'slug0'=>'".$slug."'", $json, $name.' → '.$slug);
        }
        Assert::assertStringContainsString('/it/services/'.$slug."'", $metatag, 'metatag → '.$slug);
    }
});

test('every service page links the deadline table, the page meant to earn inbound links', function (): void {
    foreach (Finder::create()->files()->in(techplannerContentDir().'/pages/services')->name('*.json') as $file) {
        Assert::assertStringContainsString("'slug'=>'scadenzario-radioprotezione-studio'", $file->getContents(), $file->getBasename());
    }
});

test('the social links of footer and contacts are the profiles declared in the structured data', function (): void {
    $dir = techplannerContentDir();
    $metatag = file_get_contents(dirname(__DIR__, 5).'/config/local/techplanner/metatag.php');

    foreach (['sections/footer.json', 'pages/contatti.json'] as $file) {
        $matches = [];
        preg_match_all('#"(?:linkedin|facebook|instagram)": "([^"]+)"#', file_get_contents($dir.'/'.$file), $matches);
        Assert::assertNotSame([], $matches[1], $file);
        foreach ($matches[1] as $url) {
            Assert::assertStringContainsString("'".$url."'", $metatag, $file.' → '.$url);
        }
    }
});

test('every email address the site shows is on the sottana.com domain, the same as the structured data', function (): void {
    $matches = [];
    $text = file_get_contents(dirname(__DIR__, 5).'/config/local/techplanner/metatag.php');
    foreach (Finder::create()->files()->in(techplannerContentDir())->name('*.json') as $file) {
        $text .= $file->getContents();
    }
    preg_match_all('#[A-Za-z0-9._%+-]+@[A-Za-z0-9.-]+\.[a-z]{2,}#', $text, $matches);
    Assert::assertNotSame([], $matches[0]);

    $offenders = array_values(array_unique(array_filter($matches[0], static fn (string $email): bool => ! str_ends_with($email, '@sottana.com') && ! str_ends_with($email, '@pec.it'))));
    Assert::assertSame([], $offenders, 'La mail di Sottana Service è studio@sottana.com (PEC a parte)');
});

test('every image the content shows stays under 250 KB, so pages load fast on mobile', function (): void {
    $laravel = dirname(__DIR__, 5);
    $matches = [];
    $json = '';
    foreach (Finder::create()->files()->in(techplannerContentDir())->name('*.json') as $file) {
        $json .= $file->getContents();
    }
    preg_match_all('#"(/(?:themes/Two/)?images/[^"]+\.(?:jpe?g|png|webp))"#', $json, $matches);
    $paths = array_unique([...$matches[1], '/assets/techplanner/images/map-via-vanzo.png']);

    $offenders = [];
    foreach ($paths as $path) {
        $file = match (true) {
            str_starts_with($path, '/themes/Two/') => $laravel.'/Themes/Two/public/'.substr($path, strlen('/themes/Two/')),
            str_starts_with($path, '/assets/techplanner/') => $laravel.'/Modules/TechPlanner/public/'.substr($path, strlen('/assets/techplanner/')),
            default => dirname($laravel).'/public_html'.$path,
        };
        Assert::assertFileExists($file, $path);
        if (filesize($file) > 250 * 1024) {
            $offenders[] = $path.' ('.intdiv(filesize($file), 1024).' KB)';
        }
    }

    Assert::assertSame([], $offenders, 'Ridimensiona (lato lungo ≤ 1600 px) e ricomprimi (JPEG progressivo q 70-80)');
});
