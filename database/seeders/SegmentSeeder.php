<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class SegmentSeeder extends Seeder
{
    public function run()
    {
        DB::table('segments')->truncate();

        $segments = json_decode(file_get_contents(base_path('database/seeders/segments.json')), true);

        $this->insertSegments($segments);
    }

    private function insertSegments(array $segments, $parentId = null)
    {
        foreach ($segments as $segment) {
            $segmentId = DB::table('segments')->insertGetId([
                'name' => $segment['name'],
                'description' => $segment['description'] ?? null,
                'parent_id' => $segment['parent_id'] ?? $parentId,
                'created_at' => now(),
                'updated_at' => now(),
            ]);

            if (!empty($segment['children'])) {
                $this->insertSegments($segment['children'], $segmentId);
            }
        }
    }
}