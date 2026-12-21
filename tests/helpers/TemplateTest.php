<?php

declare(strict_types=1);

use PHPUnit\Framework\TestCase;
use Vasil\Turshija\Exceptions\TemplateFileDoesNotExist;
use Vasil\Turshija\Exceptions\TemplateInvalidData;
use Vasil\Turshija\Helpers\PageData;
use Vasil\Turshija\Helpers\Template;

final class TemplateTest extends TestCase
{
    public function testMissingTemplate(): void
    {
        $this->expectException(TemplateFileDoesNotExist::class);
        Template::render('not-existing');
    }

    public function testInvalidData(): void
    {
        $this->expectException(TemplateInvalidData::class);
        Template::render('index.php', null);
    }

    public function testRender(): void
    {
        $post = Template::render('post.php', ['post' => '<p></p>', 'title' => 'Title']);
        $this->assertIsString($post);

        $this->assertStringContainsString('<p></p>', $post);
        $this->assertStringContainsString('Title', $post);
    }

    public function testHomepagePhotos(): void
    {
        $html = Template::render('homepage.php', ['posts' => [], 'photos' => []]);
        $this->assertStringNotContainsString('class="photos"', $html);

        $html = Template::render('homepage.php', ['posts' => [], 'photos' => ['a b.jpg']]);
        $this->assertStringContainsString('<a href="/assets/photos/a%20b.jpg" target="_blank" rel="noopener"><img src="/assets/photos/thumbs/a%20b.jpg"', $html);
    }

    public function testPostPhotos(): void
    {
        $html = Template::render('post.php', ['post' => '', 'title' => 'T', 'photos' => []]);
        $this->assertStringNotContainsString('class="photos"', $html);

        $html = Template::render('post.php', ['post' => '', 'title' => 'T', 'photos' => ['/assets/photos/IMG_1.jpeg']]);
        $this->assertStringContainsString('<a href="/assets/photos/IMG_1.jpeg" target="_blank" rel="noopener" aria-label="Open photo in a new tab"><img src="/assets/photos/IMG_1.jpeg"', $html);

        $post = new PageData(['title' => 'T', 'date' => '2026-01-01'], '', '/posts/hike.md');
        $post->setPhotos(['IMG 2.jpeg']);
        $html = Template::render('homepage.php', ['posts' => [$post], 'photos' => []]);
        $this->assertStringContainsString('<a class="post-photos" href="/hike" aria-label="Photos from T">', $html);
        $this->assertStringContainsString('<img src="/assets/photos/thumbs/IMG%202.jpeg"', $html);
    }

    public function testPhotoSizes(): void
    {
        $sizes = ['/assets/photos/thumbs/a.jpg' => [267, 200], '/assets/photos/a.jpg' => [1000, 750]];

        $html = Template::render('homepage.php', ['posts' => [], 'photos' => ['a.jpg', 'b.jpg'], 'sizes' => $sizes]);
        $this->assertStringContainsString('<img src="/assets/photos/thumbs/a.jpg" width="267" height="200" alt="A"', $html);
        $this->assertStringContainsString('<img src="/assets/photos/thumbs/b.jpg" alt="B"', $html);

        $html = Template::render('post.php', ['post' => '', 'title' => 'T', 'photos' => ['/assets/photos/a.jpg'], 'sizes' => $sizes]);
        $this->assertStringContainsString('<img src="/assets/photos/a.jpg" width="1000" height="750" alt="A"', $html);
    }

    public function testOnlyLaterHomepagePhotosAreLazy(): void
    {
        $photos = array_map(fn($i) => "p$i.jpg", range(1, 10));
        $html = Template::render('homepage.php', ['posts' => [], 'photos' => $photos]);

        $this->assertStringContainsString('thumbs/p8.jpg" alt="" />', $html);
        $this->assertStringContainsString('thumbs/p9.jpg" alt="" loading="lazy" />', $html);
        $this->assertSame(2, substr_count($html, 'loading="lazy"'));
    }

    public function testAltTextFromFileName(): void
    {
        $html = Template::render('homepage.php', ['posts' => [], 'photos' => ['2026-11-03-lamppost-at-sunset.jpg', 'IMG_1.jpeg']]);
        $this->assertStringContainsString('<a href="/assets/photos/2026-11-03-lamppost-at-sunset.jpg" target="_blank" rel="noopener"><img src="/assets/photos/thumbs/2026-11-03-lamppost-at-sunset.jpg" alt="Lamppost at sunset"', $html);
        $this->assertStringContainsString('<a href="/assets/photos/IMG_1.jpeg" target="_blank" rel="noopener" aria-label="Open photo in a new tab"><img src="/assets/photos/thumbs/IMG_1.jpeg" alt=""', $html);

        $html = Template::render('post.php', ['post' => '', 'title' => 'T', 'photos' => ['/assets/photos/a%20%22quoted%22%20sky.jpg']]);
        $this->assertStringContainsString('alt="A &quot;quoted&quot; sky"', $html);
    }

    public function testContentIsInMainLandmark(): void
    {
        $website = new PageData([], '', '/index.md');
        $html = Template::render('index.php', ['header' => '<nav></nav>', 'footer' => '<footer></footer>', 'content' => '<p>Body</p>', 'title' => 'T', 'website' => $website]);

        $this->assertMatchesRegularExpression('#</nav>\s*<main>\s*<p>Body</p>\s*</main>\s*<footer>#', $html);
    }

    public function testTitleIsEscaped(): void
    {
        $post = Template::render('post.php', ['post' => '<p></p>', 'title' => 'Say "hi" & <b>x</b>']);
        $this->assertStringContainsString('Say &quot;hi&quot; &amp; &lt;b&gt;x&lt;/b&gt;', $post);

        $header = Template::render('header.php', ['title' => 'A "quoted" site']);
        $this->assertStringContainsString('data-glitch="A &quot;quoted&quot; site"', $header);
    }
}
