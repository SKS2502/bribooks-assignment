<?php

namespace App\Services;

class ModerationService
{
    /**
     * List of profanity/restricted words to check against.
     * In production, this would come from a database or external API.
     */
    protected array $restrictedWords = [
        'badword',
        'profanity',
        'restricted',
        'offensive',
        'inappropriate',
    ];

    /**
     * Check content for restricted words
     *
     * @param string $content
     * @return array ['passed' => bool, 'flagged_words' => array]
     */
    public function checkContent(string $content): array
    {
        $flagged = [];

        foreach ($this->restrictedWords as $word) {
            if (stripos($content, $word) !== false) {
                $flagged[] = $word;
            }
        }

        return [
            'passed' => empty($flagged),
            'flagged_words' => $flagged,
        ];
    }

    /**
     * Moderate all content within a book
     *
     * @param \App\Models\Book $book
     * @return array ['passed' => bool, 'issues' => array]
     */
    public function moderateBook(\App\Models\Book $book): array
    {
        $book->load('chapters.pages');
        $issues = [];

        foreach ($book->chapters as $chapter) {
            foreach ($chapter->pages as $page) {
                $result = $this->checkContent($page->content ?? '');
                if (!$result['passed']) {
                    $issues[] = [
                        'chapter_id' => $chapter->id,
                        'page_id' => $page->id,
                        'page_number' => $page->page_number,
                        'flagged_words' => $result['flagged_words'],
                    ];
                }
            }
        }

        return [
            'passed' => empty($issues),
            'issues' => $issues,
        ];
    }
}
