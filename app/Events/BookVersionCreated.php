<?php

namespace App\Events;

use App\Models\BookVersion;
use Illuminate\Foundation\Events\Dispatchable;
use Illuminate\Queue\SerializesModels;

class BookVersionCreated
{
    use Dispatchable, SerializesModels;

    public BookVersion $version;

    public function __construct(BookVersion $version)
    {
        $this->version = $version;
    }
}
