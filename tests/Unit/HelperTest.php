<?php

namespace Tests\Unit;

use App\Models\Konser;
use PHPUnit\Framework\TestCase;

/**
 * Unit test untuk fungsi kecil yang tidak butuh database.
 */
class HelperTest extends TestCase
{
    public function test_format_rupiah(): void
    {
        $this->assertSame('Rp 0', rupiah(0));
        $this->assertSame('Rp 350.000', rupiah(350000));
        $this->assertSame('Rp 1.250.000', rupiah(1250000));
    }

    public function test_link_youtube_diubah_menjadi_link_embed(): void
    {
        $id = 'abcDEF12345';
        foreach ([
            "https://www.youtube.com/watch?v={$id}",
            "https://youtu.be/{$id}",
            "https://www.youtube.com/shorts/{$id}",
            "https://www.youtube.com/watch?feature=share&v={$id}",
        ] as $url) {
            $konser = new Konser(['video_url' => $url]);
            $this->assertSame("https://www.youtube-nocookie.com/embed/{$id}", $konser->youtubeEmbedUrl(), $url);
        }

        $this->assertNull((new Konser(['video_url' => 'https://vimeo.com/123']))->youtubeEmbedUrl());
        $this->assertNull((new Konser)->youtubeEmbedUrl());
    }
}
