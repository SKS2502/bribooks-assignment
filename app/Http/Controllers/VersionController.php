<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Services\VersionService;

class VersionController extends Controller
{
    protected $versionService;

    public function __construct(VersionService $versionService)
    {
        $this->versionService = $versionService;
    }

    public function index($bookId)
    {
        return response()->json($this->versionService->getVersions($bookId));
    }

    public function store($bookId)
    {
        $version = $this->versionService->createVersion($bookId);
        return response()->json($version, 201);
    }

    public function show($bookId, $versionId)
    {
        return response()->json($this->versionService->getVersion($bookId, $versionId));
    }
}
