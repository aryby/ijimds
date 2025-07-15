<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use App\Models\Issue;

class IssueSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $issues = [
            [
                'volume' => 2,
                'issue_number' => 3,
                'title' => 'Economic and Management Decisions',
                'description' => 'International Journal of Intelligent Management and Data Systems  (IJIMDS) - Volume 02 Issue 03. This issue features research on urban transport economics, mega-sporting events legacy measurement, editorial perspectives, and AI-powered marketing transformation.',
                'publication_date' => '2024-12-01',
                'status' => 'published',
                'cover_image' => null,
                'is_special_issue' => false,
                'special_issue_title' => null,
            ],
            [
                'volume' => 2,
                'issue_number' => 2,
                'title' => 'Economic and Management Decisions',
                'description' => 'International Journal of Intelligent Management and Data Systems  (IJIMDS) - Volume 02 Issue 02. This issue covers various aspects of economic decision-making and management strategies.',
                'publication_date' => '2024-08-01',
                'status' => 'published',
                'cover_image' => null,
                'is_special_issue' => false,
                'special_issue_title' => null,
            ],
            [
                'volume' => 2,
                'issue_number' => 1,
                'title' => 'Economic and Management Decisions',
                'description' => 'International Journal of Intelligent Management and Data Systems  (IJIMDS) - Volume 02 Issue 01. This inaugural issue of Volume 2 presents cutting-edge research in economics and management.',
                'publication_date' => '2024-04-01',
                'status' => 'published',
                'cover_image' => null,
                'is_special_issue' => false,
                'special_issue_title' => null,
            ],
            [
                'volume' => 1,
                'issue_number' => 3,
                'title' => 'Economic and Management Decisions',
                'description' => 'International Journal of Intelligent Management and Data Systems  (IJIMDS) - Volume 01 Issue 03. This issue explores various dimensions of economic management and decision-making processes.',
                'publication_date' => '2023-12-01',
                'status' => 'published',
                'cover_image' => null,
                'is_special_issue' => false,
                'special_issue_title' => null,
            ],
            [
                'volume' => 1,
                'issue_number' => 2,
                'title' => 'Economic and Management Decisions',
                'description' => 'International Journal of Intelligent Management and Data Systems  (IJIMDS) - Volume 01 Issue 02. This issue presents research on economic theories and management practices.',
                'publication_date' => '2023-08-01',
                'status' => 'published',
                'cover_image' => null,
                'is_special_issue' => false,
                'special_issue_title' => null,
            ],
            [
                'volume' => 1,
                'issue_number' => 1,
                'title' => 'Economic and Management Decisions',
                'description' => 'International Journal of Intelligent Management and Data Systems  (IJIMDS) - Volume 01 Issue 01. The inaugural issue of International Journal of Intelligent Management and Data Systems featuring foundational research in economic and management decision-making.',
                'publication_date' => '2023-04-01',
                'status' => 'published',
                'cover_image' => null,
                'is_special_issue' => false,
                'special_issue_title' => null,
            ],
        ];

        foreach ($issues as $issue) {
            Issue::create($issue);
        }
    }
}
