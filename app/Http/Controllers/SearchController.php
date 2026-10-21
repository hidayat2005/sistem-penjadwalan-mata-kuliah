<?php

declare(strict_types=1);

namespace App\Http\Controllers;

use App\Models\Course;
use App\Models\Faculty;
use App\Models\Room;
use App\Models\Lecturer;
use App\Models\Building;
use App\Models\Schedule;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class SearchController extends Controller
{
    public function index(Request $request)
    {
        $query = trim($request->input('q', ''));

        if ($query === '') {
            return view('search.index', ['query' => '', 'results' => []]);
        }

        $term = '%' . $query . '%';
        $results = [];

        $courses = Course::where('name', 'LIKE', $term)
            ->orWhere('code', 'LIKE', $term)
            ->limit(5)->get();

        foreach ($courses as $item) {
            $results[] = [
                'type' => 'Mata Kuliah',
                'name' => $item->code . ' — ' . $item->name,
                'url' => route('courses.index'),
            ];
        }

        $rooms = Room::where('name', 'LIKE', $term)
            ->orWhere('code', 'LIKE', $term)
            ->limit(5)->get();

        foreach ($rooms as $item) {
            $results[] = [
                'type' => 'Ruangan',
                'name' => $item->code . ' — ' . $item->name,
                'url' => route('rooms.index'),
            ];
        }

        $lecturers = Lecturer::where('name', 'LIKE', $term)
            ->orWhere('nidn', 'LIKE', $term)
            ->limit(5)->get();

        foreach ($lecturers as $item) {
            $results[] = [
                'type' => 'Dosen',
                'name' => $item->name,
                'url' => route('faculties.index'),
            ];
        }

        $buildings = Building::where('name', 'LIKE', $term)
            ->orWhere('code', 'LIKE', $term)
            ->limit(5)->get();

        foreach ($buildings as $item) {
            $results[] = [
                'type' => 'Gedung',
                'name' => $item->code . ' — ' . $item->name,
                'url' => route('buildings.index'),
            ];
        }

        return view('search.index', ['query' => $query, 'results' => $results]);
    }
}
