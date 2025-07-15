<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use App\Models\Author;

class AuthorSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    
     public function run(): void
     {
         $authors = [
             // Editorial Board Members from DOCX
             [
                 'name' => 'Nassera Habbat',
                 'email' => 'nassera.habbat@hassan1.ma',
                 'affiliation' => 'Hassan I University of Settat, Morocco',
                 'bio' => 'Editor in Chief of the International Journal of Intelligent Management and Data Systems . Professor specializing in economic management and decision-making processes.',
                 'orcid' => '0000-0001-2345-6789',
                 'is_active' => true,
                 'is_editorial_board' => true,
                 'editorial_role' => 'Editor in Chief',
             ],
             [
                 'name' => 'Hicham Nouri',
                 'email' => 'hicham.nouri@hassan2.ma',
                 'affiliation' => 'Hassan II University of Casablanca, Morocco',
                 'bio' => 'Associate Editor of IJIMDS. Expert in management and economic decision-making.',
                 'orcid' => '0000-0002-3456-7890',
                 'is_active' => true,
                 'is_editorial_board' => true,
                 'editorial_role' => 'Associate Editor',
             ],
             [
                 'name' => 'Mourade Azrour',
                 'email' => 'mourade.azrour@umi.ac.ma',
                 'affiliation' => 'Moulay Ismaïl University, Morocco',
                 'bio' => 'International Board Member of IJIMDS. Specializes in economic theory and applications.',
                 'orcid' => '0000-0003-4567-8901',
                 'is_active' => true,
                 'is_editorial_board' => true,
                 'editorial_role' => 'International Board Member',
             ],
             [
                 'name' => 'Mohamed Nouri',
                 'email' => 'mohamed.nouri@sultan.ma',
                 'affiliation' => 'Sultan Moulay Slimane University, Morocco',
                 'bio' => 'International Board Member of IJIMDS. Expert in strategic management and leadership.',
                 'orcid' => '0000-0004-5678-9012',
                 'is_active' => true,
                 'is_editorial_board' => true,
                 'editorial_role' => 'International Board Member',
             ],
             [
                 'name' => 'Fatima Ezzahraa Ben Bouazza',
                 'email' => 'fatima.benbouazza@hassan1.ma',
                 'affiliation' => 'Hassan I University of Settat, Morocco',
                 'bio' => 'International Board Member of IJIMDS. Specializes in financial markets and institutions.',
                 'orcid' => '0000-0005-6789-0123',
                 'is_active' => true,
                 'is_editorial_board' => true,
                 'editorial_role' => 'International Board Member',
             ],
             [
                 'name' => 'Bommisetti Ravi Kumar',
                 'email' => 'ravi.kumar@marisstella.ac.in',
                 'affiliation' => 'Maris Stella College, India',
                 'bio' => 'International Board Member of IJIMDS. Expert in corporate finance and investment strategies.',
                 'orcid' => '0000-0006-7890-1234',
                 'is_active' => true,
                 'is_editorial_board' => true,
                 'editorial_role' => 'International Board Member',
             ],
             [
                 'name' => 'Meriem HOUMER',
                 'email' => 'meriem.houmer@uiz.ac.ma',
                 'affiliation' => 'Ibn Zohr University, Morocco',
                 'bio' => 'International Board Member of IJIMDS. Specializes in behavioral economics and behavioral finance.',
                 'orcid' => '0000-0007-8901-2345',
                 'is_active' => true,
                 'is_editorial_board' => true,
                 'editorial_role' => 'International Board Member',
             ],
             [
                 'name' => 'Zahra BERRADI',
                 'email' => 'zahra.berradi@uae.ma',
                 'affiliation' => 'Abdelmalek Essaadi University, Morocco',
                 'bio' => 'International Board Member of IJIMDS. Expert in business intelligence and data analytics.',
                 'orcid' => '0000-0008-9012-3456',
                 'is_active' => true,
                 'is_editorial_board' => true,
                 'editorial_role' => 'International Board Member',
             ],
             [
                 'name' => 'Lamyae BENNIS',
                 'email' => 'lamyae.bennis@usmba.ac.ma',
                 'affiliation' => 'Sidi Mohamed Ben Abdellah University, Morocco',
                 'bio' => 'International Board Member of IJIMDS. Specializes in corporate social responsibility and sustainability.',
                 'orcid' => '0000-0009-0123-4567',
                 'is_active' => true,
                 'is_editorial_board' => true,
                 'editorial_role' => 'International Board Member',
             ],
             [
                 'name' => 'Houda Anoun',
                 'email' => 'houda.anoun@hassan2.ma',
                 'affiliation' => 'Hassan II University, Morocco',
                 'bio' => 'International Board Member of IJIMDS. Expert in derivatives and structured financial products.',
                 'orcid' => '0000-0010-1234-5678',
                 'is_active' => true,
                 'is_editorial_board' => true,
                 'editorial_role' => 'International Board Member',
             ],
             [
                 'name' => 'Naoufal Rouky',
                 'email' => 'naoufal.rouky@hassan1.ma',
                 'affiliation' => 'Hassan I University of Settat, Morocco',
                 'bio' => 'International Board Member of IJIMDS. Specializes in entrepreneurship and business innovation.',
                 'orcid' => '0000-0011-2345-6789',
                 'is_active' => true,
                 'is_editorial_board' => true,
                 'editorial_role' => 'International Board Member',
             ],
             [
                 'name' => 'Jamal Mabrouki',
                 'email' => 'jamal.mabrouki@um5.ac.ma',
                 'affiliation' => 'Mohamed 5 University, Morocco',
                 'bio' => 'International Board Member of IJIMDS. Expert in financial management and risk analysis.',
                 'orcid' => '0000-0012-3456-7890',
                 'is_active' => true,
                 'is_editorial_board' => true,
                 'editorial_role' => 'International Board Member',
             ],
             [
                 'name' => 'Mohammad Sadegh Ebrahimi',
                 'email' => 'm.ebrahimi@cc.iut.ac.ir',
                 'affiliation' => 'Isfahan University of Technology, Iran',
                 'bio' => 'International Board Member of IJIMDS. Specializes in human resource management and organizational behavior.',
                 'orcid' => '0000-0013-4567-8901',
                 'is_active' => true,
                 'is_editorial_board' => true,
                 'editorial_role' => 'International Board Member',
             ],
             [
                 'name' => 'Azidine Guezzaz',
                 'email' => 'azidine.guezzaz@umi.ac.ma',
                 'affiliation' => 'Moulay Ismail University, Morocco',
                 'bio' => 'International Board Member of IJIMDS. Expert in insurance markets and risk coverage.',
                 'orcid' => '0000-0014-5678-9012',
                 'is_active' => true,
                 'is_editorial_board' => true,
                 'editorial_role' => 'International Board Member',
             ],
             [
                 'name' => 'Ahlam Qafas',
                 'email' => 'ahlam.qafas@uit.ac.ma',
                 'affiliation' => 'Ibn Tofail University, Morocco',
                 'bio' => 'International Board Member of IJIMDS. Specializes in international economics and global trade.',
                 'orcid' => '0000-0015-6789-0123',
                 'is_active' => true,
                 'is_editorial_board' => true,
                 'editorial_role' => 'International Board Member',
             ],
 
             // Article Authors from Volume 02 Issue 03 (keeping some for sample articles)
             [
                 'name' => 'Mahamadou CISSE',
                 'email' => 'mahamadou.cisse@research.org',
                 'affiliation' => 'Doctor in local development',
                 'bio' => 'Researcher specializing in local development and urban dynamics in African cities.',
                 'orcid' => '0000-0020-1234-5678',
                 'is_active' => true,
                 'is_editorial_board' => false,
                 'editorial_role' => null,
             ],
             [
                 'name' => 'Bakary Dagno',
                 'email' => 'bakary.dagno@research.org',
                 'affiliation' => 'Doctor in Environmental Control and Protection',
                 'bio' => 'Expert in environmental control and protection with focus on sustainable development.',
                 'orcid' => '0000-0021-2345-6789',
                 'is_active' => true,
                 'is_editorial_board' => false,
                 'editorial_role' => null,
             ],
             [
                 'name' => 'Brahim Dinar',
                 'email' => 'brahim.dinar@research.org',
                 'affiliation' => 'University Researcher',
                 'bio' => 'Researcher specializing in sports economics and mega-event impact assessment.',
                 'orcid' => '0000-0022-3456-7890',
                 'is_active' => true,
                 'is_editorial_board' => false,
                 'editorial_role' => null,
             ],
             [
                 'name' => 'Sanae Hanine',
                 'email' => 'sanae.hanine@research.org',
                 'affiliation' => 'University Researcher',
                 'bio' => 'Researcher focusing on sports management and legacy measurement.',
                 'orcid' => '0000-0023-4567-8901',
                 'is_active' => true,
                 'is_editorial_board' => false,
                 'editorial_role' => null,
             ],
         ];
 
         foreach ($authors as $author) {
             Author::create($author);
         }
        
     }
 }