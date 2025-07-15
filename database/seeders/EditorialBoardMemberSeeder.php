<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use App\Models\EditorialBoardMember;

class EditorialBoardMemberSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $members = [
            // Editor in Chief
            [
                'name' => 'Nassera Habbat',
                'affiliation' => 'Hassan I University of Settat',
                'country' => 'Morocco',
                'role' => 'editor_in_chief',
                'specialization' => 'Economic management and decision-making processes',
                'scopus_link' => '#',
                'website_link' => '#',
                'orcid_link' => 'https://orcid.org/0000-0001-9026-4613',
                'email' => 'nassera.habbat@usmba.ac.ma',
                'bio' => 'Nassera Habbat is currently affiliated with the Faculty of Economics and Management, Hassan I University of Settat, Morocco. She specializes in economic management and decision-making processes with extensive experience in academic research and publication.',
                'profile_image' => null,
                'sort_order' => 1,
            ],
            
            // Associate Editor
            [
                'name' => 'Hicham Nouri',
                'affiliation' => 'Hassan II University of Casablanca',
                'country' => 'Morocco',
                'role' => 'associate_editor',
                'specialization' => 'Management and economic decision-making',
                'scopus_link' => '#',
                'website_link' => '#',
                'orcid_link' => 'https://orcid.org/0000-0001-9552-0233',
                'email' => 'hicham.nouri@univh2c.ma',
                'profile_image' => null,
                'sort_order' => 2,
            ],
            
            // International Board Members
            [
                'name' => 'Mourade Azrour',
                'affiliation' => 'Moulay Ismaïl University',
                'country' => 'Morocco',
                'role' => 'board_member',
                'specialization' => 'Economic theory and applications',
                'scopus_link' => '#',
                'website_link' => '#',
                'orcid_link' => 'https://orcid.org/0000-0002-6743-4175',
                'profile_image' => null,
                'sort_order' => 3,
            ],
            [
                'name' => 'Mohamed Nouri',
                'affiliation' => 'Sultan Moulay Slimane University',
                'country' => 'Morocco',
                'role' => 'board_member',
                'specialization' => 'Strategic management and leadership',
                'scopus_link' => '#',
                'website_link' => '#',
                'orcid_link' => 'https://orcid.org/0000-0003-2129-4223',
                'profile_image' => null,
                'sort_order' => 4,
            ],
            [
                'name' => 'Fatima Ezzahraa Ben Bouazza',
                'affiliation' => 'Hassan I University of Settat',
                'country' => 'Morocco',
                'role' => 'board_member',
                'specialization' => 'Financial markets and institutions',
                'scopus_link' => '#',
                'website_link' => '#',
                'orcid_link' => 'https://orcid.org/0000-0001-9552-0233',
                'profile_image' => null,
                'sort_order' => 5,
            ],
            [
                'name' => 'Bommisetti Ravi Kumar',
                'affiliation' => 'Maris Stella College',
                'country' => 'India',
                'role' => 'board_member',
                'specialization' => 'Economics and management',
                'scopus_link' => '#',
                'website_link' => '#',
                'orcid_link' => 'https://orcid.org/0000-0002-5666-475X',
                'profile_image' => null,
                'sort_order' => 6,
            ],
            [
                'name' => 'Meriem HOUMER',
                'affiliation' => 'Ibn Zohr University',
                'country' => 'Morocco',
                'role' => 'board_member',
                'specialization' => 'Economic research and analysis',
                'scopus_link' => '#',
                'website_link' => '#',
                'orcid_link' => 'https://orcid.org/0000-0002-4533-4739',
                'profile_image' => null,
                'sort_order' => 7,
            ],
            [
                'name' => 'Zahra BERRADI',
                'affiliation' => 'Abdelmalek Essaadi University',
                'country' => 'Morocco',
                'role' => 'board_member',
                'specialization' => 'Management studies',
                'scopus_link' => '#',
                'website_link' => '#',
                'orcid_link' => 'https://orcid.org/0000-0001-7867-2665',
                'profile_image' => null,
                'sort_order' => 8,
            ],
            [
                'name' => 'Lamyae BENNIS',
                'affiliation' => 'Sidi Mohamed Ben Abdellah University',
                'country' => 'Morocco',
                'role' => 'board_member',
                'specialization' => 'Business administration',
                'scopus_link' => '#',
                'website_link' => '#',
                'orcid_link' => 'https://orcid.org/0000-0002-9908-3744',
                'profile_image' => null,
                'sort_order' => 9,
            ],
            [
                'name' => 'Houda Anoun',
                'affiliation' => 'Hassan II University',
                'country' => 'Morocco',
                'role' => 'board_member',
                'specialization' => 'Economic policy and development',
                'scopus_link' => '#',
                'website_link' => '#',
                'orcid_link' => 'https://orcid.org/0000-0002-9577-0969',
                'profile_image' => null,
                'sort_order' => 10,
            ],
            [
                'name' => 'Naoufal Rouky',
                'affiliation' => 'Hassan I University of Settat',
                'country' => 'Morocco',
                'role' => 'board_member',
                'specialization' => 'Financial economics',
                'scopus_link' => '#',
                'website_link' => '#',
                'orcid_link' => 'https://orcid.org/0000-0003-0484-3956',
                'profile_image' => null,
                'sort_order' => 11,
            ],
            [
                'name' => 'Jamal Mabrouki',
                'affiliation' => 'Mohamed 5 University',
                'country' => 'Morocco',
                'role' => 'board_member',
                'specialization' => 'Management and organizational behavior',
                'scopus_link' => null,
                'website_link' => null,
                'orcid_link' => null,
                'profile_image' => null,
                'sort_order' => 12,
            ],
            [
                'name' => 'Mohammad Sadegh Ebrahimi',
                'affiliation' => 'Isfahan University of Technology',
                'country' => 'Iran',
                'role' => 'board_member',
                'specialization' => 'Industrial engineering and management',
                'scopus_link' => '#',
                'website_link' => '#',
                'orcid_link' => 'https://orcid.org/0000-0002-6766-2506',
                'profile_image' => null,
                'sort_order' => 13,
            ],
            [
                'name' => 'Azidine Guezzaz',
                'affiliation' => 'Moulay Ismail University',
                'country' => 'Morocco',
                'role' => 'board_member',
                'specialization' => 'Information systems and management',
                'scopus_link' => '#',
                'website_link' => '#',
                'orcid_link' => 'https://orcid.org/0000-0002-5426-2618',
                'profile_image' => null,
                'sort_order' => 14,
            ],
            [
                'name' => 'Ahlam Qafas',
                'affiliation' => 'Ibn Tofail University',
                'country' => 'Morocco',
                'role' => 'board_member',
                'specialization' => 'Economics and business administration',
                'scopus_link' => '#',
                'website_link' => '#',
                'orcid_link' => 'https://orcid.org/0000-0001-6499-396X',
                'profile_image' => null,
                'sort_order' => 15,
            ],
        ];

        foreach ($members as $member) {
            EditorialBoardMember::create($member);
        }
    }
}
