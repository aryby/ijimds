<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use App\Models\Article;
use App\Models\Author;
use App\Models\Category;
use App\Models\Issue;
use App\Models\User;

class ArticleSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        // Get the first user (admin) for article ownership
        $user = User::first();
        $issue = Issue::where('volume', 2)->where('issue_number', 3)->first();
        
        // Get categories from the new CategorySeeder
        $economicsCategory = Category::where('name', 'Economic Theory and Applications')->first();
        $managementCategory = Category::where('name', 'Strategic Management and Leadership')->first();
        $financeCategory = Category::where('name', 'Financial Markets and Institutions')->first();
        $marketingCategory = Category::where('name', 'Marketing Strategies and Consumer Behavior')->first();

        $articles = [
            [
                'title' => 'Problem of the resurgence of two-wheeled vehicles in urban transport in Bamako: The case of motorcycle taxis (Telimani)',
                'abstract' => 'This article is part of the urban dynamics. Indeed, African cities are mostly confronted with public transport problems, which has a considerable impact on socio-economic life in the various agglomerations. Faced with the demographic growth in cities such as Bamako and the inadequacy of means of transport, other types of transport have appeared to compensate for the deficit in terms of urban transport. Given the stakes of the problem, we used a mixed approach that consists of questioning the actors of the public transport sub-sector and obtaining the opinions of users of these devices in relation to the spread of these devices. The analysis of the data shows that in addition to being an alternative to other means of transport, motorcycle taxis (Telimani) help to combat youth unemployment. They are also considered by many Bamako residents as an effective way to bypass traffic jams and get to rough areas where other vehicles cannot go. This facilitation of maneuvers constitutes the support of the populations with regard to its propagation in the urban dynamic. In addition to these elements, the difficulties of structuring and mastering the public transport sub-sector remain a concern, especially since the largest number of road accidents concern two-wheeled vehicles due to the inadequacy of safety measures and non-compliance with highway codes.',
                'content' => 'This article examines the resurgence of two-wheeled vehicles in urban transport in Bamako, specifically focusing on motorcycle taxis known as "Telimani". African cities face significant public transport challenges that impact socio-economic life. With demographic growth in cities like Bamako and inadequate transport infrastructure, alternative transport modes have emerged to address urban transport deficits. Our research employed a mixed methodology involving interviews with public transport sector stakeholders and surveys of transport device users. The findings demonstrate that motorcycle taxis not only serve as an alternative transport mode but also contribute to youth employment opportunities. They are also considered by many Bamako residents as an effective way to bypass traffic jams and access areas where other vehicles cannot go. However, the difficulties of structuring and mastering the public transport sub-sector remain a concern, especially since the largest number of road accidents involve two-wheeled vehicles due to inadequate safety measures and non-compliance with highway codes.',
                'keywords' => 'urban transport, motorcycle taxis, Bamako, public transport, youth employment, African cities, traffic management, road safety',
                'status' => 'published',
                'page_start' => 1,
                'page_end' => 9,
                'published_date' => '2024-12-01',
                'views' => 150,
                'downloads' => 45,
                'doi' => '10.62241/ijimds.23.0109.2344',
                'pdf_file' => 'articles/pdfs/g9oLoPmhVgqyqv2HeiU0ZA0hw4BzrAuwk41z7oox.pdf',
                'author_names' => [
                    'Mahamadou CISSE',
                    'Bakary Dagno', 
                    'Ibrahima Dembele',
                    'Moussa Adama Coulibaly',
                    'Alassan Keïta',
                    'Alibourou Guirou',
                    'Abdoulaye Togo'
                ],
                'category_name' => 'Economic Theory and Applications',
            ],
            [
                'title' => 'Mega-sporting events: imbroglio of measuring legacies',
                'abstract' => 'It is commonly accepted that mega-sporting events are catalysts for socio-economic development in developed and developing countries. They are of great importance today for economists and policymakers concerning the multiple political, socioeconomic, cultural, geopolitical, and environmental issues and effects as well as the Nation branding of the country that hosts them. The human rights dimension is also starting to gain importance because MSE can amplify discrimination and violence. This article examines this conviction by demonstrating how mega-sporting events generate a significant number of material and immaterial effects and legacies which could be both negative and positive. As a result, the organization of mega sporting events poses a real controversy regarding approaches to their evaluation and measurement.',
                'content' => 'Mega-sporting events (MSE) are widely recognized as catalysts for socio-economic development across both developed and developing nations. These events hold significant importance for economists and policymakers due to their multifaceted impacts on political, socioeconomic, cultural, geopolitical, and environmental dimensions, as well as their influence on nation branding. The human rights aspect is increasingly gaining prominence as MSE can potentially amplify discrimination and violence. This research examines these assumptions by analyzing how mega-sporting events generate substantial material and immaterial effects and legacies, which can be both positive and negative. Consequently, organizing mega sporting events presents genuine controversy regarding evaluation and measurement approaches.',
                'keywords' => 'mega-sporting events, legacy measurement, socio-economic development, nation branding, human rights',
                'status' => 'published',
                'page_start' => 15,
                'page_end' => 28,
                'published_date' => '2024-12-01',
                'views' => 120,
                'downloads' => 38,
                'pdf_file' => 'articles/pdfs/h2mNpQrStUvWxYzA1B2C3D4E5F6G7H8I9J0K1L2M3.pdf',
                'author_names' => ['Brahim Dinar', 'Sanae Hanine'],
                'category_name' => 'Strategic Management and Leadership',
            ],
            [
                'title' => 'Readers\' Comment: Editorial Note',
                'abstract' => 'The editorial staff of International Journal of Intelligent Management and Data Systems is happy to see the increasing involvement and comments we have had from our cherished readers. The direction and relevancy of our publication are much shaped by your careful feedback, criticism, and ideas. Your views help us guarantee that our material stays grounded, contemporary, and relevant as we work to close the gap between academic research and practical management and economic issues. The variety of viewpoints developing from various areas, academic backgrounds, and professional sectors really inspires us. We view this as sign of a vibrant and developing intellectual community whether it be a reaction to a theoretical framework, a remark on policy consequences, or recommendations for future subjects. We encourage you to keep expressing your thoughts.',
                'content' => 'The editorial staff of International Journal of Intelligent Management and Data Systems is delighted to witness the growing engagement and valuable comments from our esteemed readers. The direction and relevance of our publication are significantly influenced by your thoughtful feedback, constructive criticism, and innovative ideas. Your perspectives help ensure that our content remains grounded, contemporary, and relevant as we strive to bridge the gap between academic research and practical management and economic challenges. The diversity of viewpoints emerging from various regions, academic backgrounds, and professional sectors truly inspires us. We view this as evidence of a vibrant and evolving intellectual community, whether it be responses to theoretical frameworks, comments on policy implications, or suggestions for future topics. We encourage you to continue sharing your thoughts and perspectives.',
                'keywords' => 'editorial, reader engagement, academic community, feedback, IJIMDS',
                'status' => 'published',
                'page_start' => 29,
                'page_end' => 29,
                'published_date' => '2024-12-01',
                'views' => 85,
                'downloads' => 22,
                'pdf_file' => 'articles/pdfs/i3nOqRsTuVwXyZb2C3D4E5F6G7H8I9J0K1L2M3N4O5.pdf',
                'author_names' => ['Nassera Habbat'],
                'category_name' => 'Strategic Management and Leadership',
            ],
            [
                'title' => 'AI-Powered Marketing: Transforming Consumer Engagement in the Digital Era',
                'abstract' => 'Artificial intelligence\'s (AI) fast development has opened a new age of marketing marked by unmatched degrees of personalisation, automation, and data-driven decision-making. This study investigates how artificial intelligence (AI) technologies—from machine learning algorithms and chatbots to predictive analytics and recommendation systems—are changing customer interaction in digital marketing environments. We show the transforming power of artificial intelligence in improving consumer experiences, streamlining marketing efforts, and building brand loyalty by means of case studies, present industry practices, and academic research. Moreover, the study looks at ethical issues such data protection, algorithmic bias, and openness that follow AI use in marketing.',
                'content' => 'The rapid advancement of artificial intelligence (AI) has ushered in a new era of marketing characterized by unprecedented levels of personalization, automation, and data-driven decision-making. This research investigates how AI technologies—ranging from machine learning algorithms and chatbots to predictive analytics and recommendation systems—are revolutionizing customer interaction in digital marketing environments. Through case studies, current industry practices, and academic research, we demonstrate the transformative power of artificial intelligence in enhancing consumer experiences, optimizing marketing campaigns, and fostering brand loyalty. Additionally, the study examines ethical considerations including data privacy, algorithmic bias, and transparency that accompany AI implementation in marketing.',
                'keywords' => 'artificial intelligence, digital marketing, consumer engagement, personalization, ethics, AI technologies',
                'status' => 'published',
                'page_start' => 30,
                'page_end' => 42,
                'published_date' => '2024-12-01',
                'views' => 200,
                'downloads' => 67,
                'pdf_file' => 'articles/pdfs/j4oPrStUvWxYzAc3D4E5F6G7H8I9J0K1L2M3N4O5P6.pdf',
                'author_names' => ['Hicham Nouri'],
                'category_name' => 'Marketing Strategies and Consumer Behavior',
            ],
        ];

        foreach ($articles as $index => $articleData) {
            // Get or create category
            $category = Category::where('name', $articleData['category_name'])->first();
            
            if (!$category) {
                // If category doesn't exist, use the first available category
                $category = Category::first();
            }
            
            // Create article
            $article = Article::create([
                'title' => $articleData['title'],
                'slug' => \Illuminate\Support\Str::slug($articleData['title']) . '-' . now()->format('Y-m-d'),
                'abstract' => $articleData['abstract'],
                'content' => $articleData['content'],
                'keywords' => $articleData['keywords'],
                'status' => $articleData['status'],
                'issue_id' => $issue->id,
                'category_id' => $category->id,
                'user_id' => $user->id,
                'page_start' => $articleData['page_start'],
                'page_end' => $articleData['page_end'],
                'published_date' => $articleData['published_date'],
                'views' => $articleData['views'],
                'downloads' => $articleData['downloads'],
                'doi' => $articleData['doi'] ?? null,
                'pdf_file' => $articleData['pdf_file'],
            ]);

            // Attach authors
            foreach ($articleData['author_names'] as $authorIndex => $authorName) {
                $author = Author::where('name', $authorName)->first();
                if ($author) {
                    $article->authors()->attach($author->id, [
                        'is_corresponding_author' => ($authorIndex === 0), // First author is corresponding
                        'author_order' => $authorIndex + 1
                    ]);
                }
            }
        }
    }
}
