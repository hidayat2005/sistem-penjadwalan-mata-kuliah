<?php

declare(strict_types=1);

namespace App\Http\Controllers\Announcement;

use App\Contracts\Services\AnnouncementServiceInterface;
use App\Http\Controllers\Controller;
use App\Http\Requests\Announcement\StoreAnnouncementRequest;
use App\Http\Requests\Announcement\UpdateAnnouncementRequest;

class AnnouncementController extends Controller
{
    public function __construct(protected AnnouncementServiceInterface $announcementService) {}

    public function index()
    {
        $announcements = $this->announcementService->getAll();
        return view('announcement.index', compact('announcements'));
    }

    public function create()
    {
        return view('announcement.create');
    }

    public function store(StoreAnnouncementRequest $request)
    {
        $data = $request->validated();
        $data['created_by'] = auth()->id();
        $data['published_at'] = $data['status'] === 'Published' ? now() : null;
        
        $this->announcementService->create($data);
        return redirect()->route('announcements.index')
            ->with('success', 'Pengumuman berhasil ditambahkan');
    }

    public function edit(int $id)
    {
        $announcement = $this->announcementService->findById($id);
        abort_if(!$announcement, 404);
        return view('announcement.edit', compact('announcement'));
    }

    public function update(UpdateAnnouncementRequest $request, int $id)
    {
        $data = $request->validated();
        if ($data['status'] === 'Published' && !$request->input('published_at')) {
            $data['published_at'] = now();
        }
        $this->announcementService->update($id, $data);
        return redirect()->route('announcements.index')
            ->with('success', 'Pengumuman berhasil diperbarui');
    }

    public function destroy(int $id)
    {
        $this->announcementService->delete($id);
        return redirect()->route('announcements.index')
            ->with('success', 'Pengumuman berhasil dihapus');
    }
}