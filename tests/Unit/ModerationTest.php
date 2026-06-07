<?php

namespace Tests\Unit;

use Tests\TestCase;
use App\Services\ModerationService;

class ModerationTest extends TestCase
{
    protected ModerationService $service;

    protected function setUp(): void
    {
        parent::setUp();
        $this->service = new ModerationService();
    }

    public function test_clean_content_passes_moderation()
    {
        $result = $this->service->checkContent('This is a perfectly fine paragraph about creative writing.');

        $this->assertTrue($result['passed']);
        $this->assertEmpty($result['flagged_words']);
    }

    public function test_content_with_profanity_fails_moderation()
    {
        $result = $this->service->checkContent('This content contains a badword in it.');

        $this->assertFalse($result['passed']);
        $this->assertContains('badword', $result['flagged_words']);
    }

    public function test_content_with_restricted_word_fails_moderation()
    {
        $result = $this->service->checkContent('This content is marked as restricted access.');

        $this->assertFalse($result['passed']);
        $this->assertContains('restricted', $result['flagged_words']);
    }

    public function test_check_is_case_insensitive()
    {
        $result = $this->service->checkContent('There is some PROFANITY here.');

        $this->assertFalse($result['passed']);
        $this->assertContains('profanity', $result['flagged_words']);
    }

    public function test_empty_content_passes_moderation()
    {
        $result = $this->service->checkContent('');

        $this->assertTrue($result['passed']);
    }
}
