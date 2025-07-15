@extends('layouts.guest')

@section('title', 'Ethical Policies - IJIMDS')

@section('content')

<div class="ijmed_cnt_content has_sidebar">
    <div class="ijmed_cnt_main" role="main">
        <a id="pkp_content_main"></a>

        <nav class="cmp_breadcrumbs" role="navigation">
            <ol>
                <li>
                    <a href="{{ route('home') }}">
                        Home
                    </a>
                    <span class="separator">/</span>
                                    </li>
                <li class="current">
                    <span aria-current="page">
                        ETHICAL POLICIES
                    </span>
                                    </li>
            </ol>
        </nav>

        <div class="page">
            <h1 class="page_title">ETHICAL POLICIES</h1>
            
            <section class="homepage_about">
                <a id="homepageAbout"></a>
                <h2>Publication Ethics and Malpractice Statement</h2>
                <p>At the International Journal of Intelligent Management and Data Systems , we are committed to upholding the highest standards of ethical publishing practices.</p>
                <p>Our publication ethics are based on the Principles of Transparency and Best Practice in Scholarly Publishing and the guidelines of the Committee on Publication Ethics (COPE).</p>
                <p>All parties involved — editors, reviewers, and authors — are expected to adhere to these principles to ensure the integrity and quality of the scientific record.</p>
                
                <h2>Duties of Editors</h2>
                <p>The Editor-in-Chief and editorial team of International Journal of Intelligent Management and Data Systems  are responsible for evaluating all manuscripts based solely on their academic merit, originality, clarity, and relevance to the journal's scope, without regard to race, gender, nationality, religious beliefs, or political philosophy.</p>
                <ul>
                    <li>All manuscripts undergo double-blind peer-review by at least two independent reviewers with expertise in the relevant fields of economics, management, finance, and entrepreneurship.</li>
                    <li>The final decision to accept or reject a manuscript rests with the Editor-in-Chief, based on the scientific validity, importance to the research community, reviewers' feedback, and applicable legal requirements, such as libel and copyright infringement.</li>
                    <li>Editors guarantee the confidentiality of all submitted materials and reviewer identities.</li>
                    <li>Editors will not use unpublished materials disclosed in a manuscript for their own research without the author's explicit written consent.</li>
                    <li>In cases of suspected ethical misconduct, the Editor will initiate investigations and, when necessary, issue corrections, retractions, or expressions of concern.</li>
                </ul>
                
                <h2>Duties of Reviewers</h2>
                <p>Peer reviewers play a critical role in maintaining the scientific quality and integrity of the International Journal of Intelligent Management and Data Systems .</p>
                <ul>
                    <li>Reviews must be objective, constructive, and free from personal bias.</li>
                    <li>Reviewers must assess the validity of the methodology, the reliability of results, and the ethical standards of the research.</li>
                    <li>Reviewers must disclose any conflict of interest before agreeing to review a submission.</li>
                    <li>Suggestions to cite the reviewer's own work must be justified on scientific grounds and not aimed at boosting citation counts.</li>
                    <li>All manuscripts must be treated as confidential documents. Reviewers must not share or discuss the paper with others without prior authorization from the editor.</li>
                </ul>
                
                <h2>Duties of Authors</h2>
                <p>Authors submitting to International Journal of Intelligent Management and Data Systems  must adhere to the following ethical standards:</p>
                <ul>
                    <li>Manuscripts must represent original research and must not have been published or submitted elsewhere.</li>
                    <li>Authors are required to participate actively in the peer-review process and respond promptly to editorial queries.</li>
                    <li>Accurate reporting of methods, results, and interpretations is mandatory. Fabrication, falsification, and plagiarism are strictly prohibited.</li>
                    <li>Authors must properly cite all sources and obtain permission for any copyrighted material.</li>
                    <li>Multiple, redundant, or concurrent submissions to other journals are considered unethical.</li>
                    <li>All individuals who have made substantial contributions must be listed as co-authors. Others should be acknowledged appropriately.</li>
                    <li>Authors must disclose all sources of financial support for their research and clearly state any potential conflicts of interest.</li>
                    <li>In case of major errors discovered post-publication, authors must promptly notify the editor to initiate corrections or retractions.</li>
                </ul>
                
                <h2>Plagiarism and Research Misconduct</h2>
                <p>International Journal of Intelligent Management and Data Systems  maintains a zero-tolerance policy toward plagiarism and unethical practices.</p>
                <p>All submissions are screened using plagiarism detection software.</p>
                <p>Confirmed cases of plagiarism, data fabrication, or manipulation will lead to immediate rejection or retraction of the article, and authors may be subject to further disciplinary measures.</p>
                
                <h2>Retractions, Corrections, and Expressions of Concern</h2>
                <p>In accordance with COPE guidelines, International Journal of Intelligent Management and Data Systems  will:</p>
                <ul>
                    <li>Issue corrections for honest errors.</li>
                    <li>Issue retractions for ethical violations.</li>
                    <li>Publish expressions of concern if necessary during investigations.</li>
                </ul>
                
                <h2>Open Access and Copyright Policy</h2>
                <p>All articles in International Journal of Intelligent Management and Data Systems  are published under an open-access license, ensuring immediate, free access to the full content, while respecting the author's copyright.</p>
            </section>

        </div><!-- .page -->

    </div><!-- ijmed_cnt_main -->

    @include('components.landing-sidebar')
                </div>

@endsection 