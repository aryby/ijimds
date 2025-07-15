<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use App\Models\Category;

class CategorySeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $categories = [
            [
                'name' => 'Accounting, Control, and Auditing',
                'slug' => 'accounting-control-auditing',
                'description' => 'Research in accounting principles, financial control systems, and auditing practices',
                'is_active' => true,
            ],
            [
                'name' => 'Financial Markets and Institutions',
                'slug' => 'financial-markets-institutions',
                'description' => 'Studies of financial markets, banking institutions, and financial intermediation',
                'is_active' => true,
            ],
            [
                'name' => 'Banking and Financial Services',
                'slug' => 'banking-financial-services',
                'description' => 'Research on banking operations, financial services, and banking regulations',
                'is_active' => true,
            ],
            [
                'name' => 'Behavioral Economics and Behavioral Finance',
                'slug' => 'behavioral-economics-finance',
                'description' => 'Psychological aspects of economic decision-making and financial behavior',
                'is_active' => true,
            ],
            [
                'name' => 'Business Intelligence and Data Analytics',
                'slug' => 'business-intelligence-analytics',
                'description' => 'Data-driven business insights, analytics, and business intelligence systems',
                'is_active' => true,
            ],
            [
                'name' => 'Corporate Finance and Investment Strategies',
                'slug' => 'corporate-finance-investment',
                'description' => 'Corporate financial management, investment decisions, and capital structure',
                'is_active' => true,
            ],
            [
                'name' => 'Corporate Social Responsibility (CSR) and Sustainability',
                'slug' => 'csr-sustainability',
                'description' => 'Corporate social responsibility, sustainable business practices, and ESG',
                'is_active' => true,
            ],
            [
                'name' => 'Derivatives and Structured Financial Products',
                'slug' => 'derivatives-structured-products',
                'description' => 'Financial derivatives, structured products, and risk management instruments',
                'is_active' => true,
            ],
            [
                'name' => 'Economic Theory and Applications',
                'slug' => 'economic-theory-applications',
                'description' => 'Economic theory development and practical applications in various sectors',
                'is_active' => true,
            ],
            [
                'name' => 'Entrepreneurship and Business Innovation',
                'slug' => 'entrepreneurship-innovation',
                'description' => 'Entrepreneurial processes, business innovation, and startup development',
                'is_active' => true,
            ],
            [
                'name' => 'Financial Management and Risk Analysis',
                'slug' => 'financial-management-risk',
                'description' => 'Financial management practices and comprehensive risk analysis methodologies',
                'is_active' => true,
            ],
            [
                'name' => 'Human Resource Management and Organizational Behavior',
                'slug' => 'hr-management-organizational-behavior',
                'description' => 'HR practices, organizational behavior, and workplace dynamics',
                'is_active' => true,
            ],
            [
                'name' => 'Insurance Markets and Risk Coverage',
                'slug' => 'insurance-markets-risk-coverage',
                'description' => 'Insurance industry, risk coverage mechanisms, and actuarial science',
                'is_active' => true,
            ],
            [
                'name' => 'International Economics and Global Trade',
                'slug' => 'international-economics-trade',
                'description' => 'International trade, global economics, and cross-border economic relations',
                'is_active' => true,
            ],
            [
                'name' => 'International Finance and Cross-Border Investment',
                'slug' => 'international-finance-cross-border',
                'description' => 'International financial flows, foreign direct investment, and global finance',
                'is_active' => true,
            ],
            [
                'name' => 'Islamic Finance and Ethical Investment',
                'slug' => 'islamic-finance-ethical-investment',
                'description' => 'Islamic financial principles, ethical investment, and Shariah-compliant finance',
                'is_active' => true,
            ],
            [
                'name' => 'Strategic Management and Leadership',
                'slug' => 'strategic-management-leadership',
                'description' => 'Strategic planning, organizational leadership, and management strategies',
                'is_active' => true,
            ],
            [
                'name' => 'Market Finance and Capital Markets',
                'slug' => 'market-finance-capital-markets',
                'description' => 'Capital markets, securities trading, and market finance mechanisms',
                'is_active' => true,
            ],
            [
                'name' => 'Marketing Strategies and Consumer Behavior',
                'slug' => 'marketing-strategies-consumer-behavior',
                'description' => 'Marketing strategies, consumer behavior analysis, and market research',
                'is_active' => true,
            ],
            [
                'name' => 'Risk Assessment and Risk Management',
                'slug' => 'risk-assessment-management',
                'description' => 'Risk assessment methodologies and comprehensive risk management strategies',
                'is_active' => true,
            ],
            [
                'name' => 'Artificial Intelligence & Emerging Technologies in Economic and Management',
                'slug' => 'ai-emerging-technologies',
                'description' => 'AI applications in business, emerging technologies, and digital transformation',
                'is_active' => true,
            ],
        ];

        foreach ($categories as $category) {
            Category::create($category);
        }
    }
}
