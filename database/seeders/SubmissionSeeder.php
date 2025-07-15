<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use App\Models\Submission;
use App\Models\User;
use App\Models\Category;

class SubmissionSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $users = User::all();
        $categories = Category::all();
        
        if ($users->isEmpty() || $categories->isEmpty()) {
            return;
        }

        $submissions = [
            [
                'title' => 'Machine Learning Applications in Sports Analytics',
                'abstract' => 'This study explores the application of machine learning algorithms in sports analytics, focusing on performance prediction and player evaluation. We analyze various ML models including neural networks, random forests, and support vector machines to predict game outcomes and player statistics.',
                'keywords' => 'machine learning, sports analytics, performance prediction, neural networks',
                'manuscript_file' => 'submissions/manuscripts/sample_manuscript_1.pdf',
                'supplementary_files' => 'submissions/supplementary/supplementary_data_1.zip',
                'status' => 'submitted',
                'cover_letter' => 'Dear Editor, We are pleased to submit our manuscript on machine learning applications in sports analytics. This research contributes to the growing field of sports technology and provides practical insights for coaches and analysts.',
                'reviewer_comments' => 'The manuscript presents interesting findings but requires additional statistical analysis and clearer methodology description.',
                'editor_comments' => 'Please address the reviewer comments and provide more detailed experimental results.',
                'submission_date' => now()->subDays(30)->toDateString(),
                'review_deadline' => now()->addDays(15),
            ],
            [
                'title' => 'Digital Marketing Strategies in the Post-Pandemic Era',
                'abstract' => 'This research examines the evolution of digital marketing strategies following the COVID-19 pandemic. We analyze consumer behavior changes and the effectiveness of various digital marketing approaches in the new normal.',
                'keywords' => 'digital marketing, post-pandemic, consumer behavior, marketing strategies',
                'manuscript_file' => 'submissions/manuscripts/sample_manuscript_2.pdf',
                'supplementary_files' => null,
                'status' => 'under_review',
                'cover_letter' => 'Our research addresses the critical changes in digital marketing landscape post-pandemic and provides actionable insights for marketers.',
                'reviewer_comments' => 'Excellent research design and comprehensive analysis. Minor revisions needed for clarity.',
                'editor_comments' => 'Strong manuscript with valuable contributions to the field.',
                'submission_date' => now()->subDays(45)->toDateString(),
                'review_deadline' => now()->addDays(5),
            ],
            [
                'title' => 'Urban Development and Transportation Planning',
                'abstract' => 'This study investigates the relationship between urban development patterns and transportation planning strategies. We examine case studies from major cities and propose integrated planning approaches.',
                'keywords' => 'urban development, transportation planning, city planning, sustainable development',
                'manuscript_file' => 'submissions/manuscripts/sample_manuscript_3.pdf',
                'supplementary_files' => 'submissions/supplementary/urban_planning_data.zip',
                'status' => 'accepted',
                'cover_letter' => 'This research provides important insights for urban planners and policymakers in developing sustainable transportation systems.',
                'reviewer_comments' => 'Well-researched and comprehensive study with practical implications.',
                'editor_comments' => 'Accepted for publication. Excellent contribution to the field.',
                'submission_date' => now()->subDays(60)->toDateString(),
                'review_deadline' => now()->subDays(10),
            ],
            [
                'title' => 'Economic Impact of Mega Sporting Events',
                'abstract' => 'This paper analyzes the economic impact of mega sporting events on host cities and regions. We examine both short-term and long-term economic effects using econometric models.',
                'keywords' => 'mega events, economic impact, sports economics, host cities',
                'manuscript_file' => 'submissions/manuscripts/sample_manuscript_4.pdf',
                'supplementary_files' => null,
                'status' => 'rejected',
                'cover_letter' => 'Our research provides critical analysis of the economic implications of hosting major sporting events.',
                'reviewer_comments' => 'The methodology has significant flaws and the conclusions are not well-supported by the data.',
                'editor_comments' => 'The manuscript does not meet our publication standards. Major revisions would be required.',
                'submission_date' => now()->subDays(75)->toDateString(),
                'review_deadline' => now()->subDays(20),
            ],
            [
                'title' => 'Artificial Intelligence in Educational Technology',
                'abstract' => 'This study explores the integration of artificial intelligence in educational technology platforms. We examine the effectiveness of AI-powered learning systems and their impact on student outcomes.',
                'keywords' => 'artificial intelligence, educational technology, learning systems, student outcomes',
                'manuscript_file' => 'submissions/manuscripts/sample_manuscript_5.pdf',
                'supplementary_files' => 'submissions/supplementary/ai_education_data.zip',
                'status' => 'submitted',
                'cover_letter' => 'Our research addresses the growing importance of AI in education and provides evidence-based recommendations for implementation.',
                'reviewer_comments' => null,
                'editor_comments' => null,
                'submission_date' => now()->subDays(10)->toDateString(),
                'review_deadline' => now()->addDays(30),
            ],
        ];

        foreach ($submissions as $submissionData) {
            Submission::create([
                'title' => $submissionData['title'],
                'abstract' => $submissionData['abstract'],
                'keywords' => $submissionData['keywords'],
                'manuscript_file' => $submissionData['manuscript_file'],
                'supplementary_files' => $submissionData['supplementary_files'],
                'status' => $submissionData['status'],
                'cover_letter' => $submissionData['cover_letter'],
                'reviewer_comments' => $submissionData['reviewer_comments'],
                'editor_comments' => $submissionData['editor_comments'],
                'submission_date' => $submissionData['submission_date'],
                'review_deadline' => $submissionData['review_deadline'],
                'user_id' => $users->random()->id,
                'category_id' => $categories->random()->id,
            ]);
        }
    }
} 