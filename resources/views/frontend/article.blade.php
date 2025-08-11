@extends('layouts.guest')

@section('title', $article->title ?? 'Article')

@section('content')

<div class="ijmed_cnt_content has_sidebar">
    <div class="ijmed_cnt_main" role="main">
        <div class="page page_article">

            <nav class="cmp_breadcrumbs" role="navigation" aria-label="You are here:">
                <ol>
                    <li>
                        <a href="{{ route('home') }}">
                            Home
                        </a>
                        <span class="separator">/</span>
                    </li>
                    <li>
                        <a href="{{ route('articles') }}">
                            Articles
                        </a>
                        <span class="separator">/</span>
                    </li>
                    <li class="current" aria-current="page">
                        <span aria-current="page">
                            {{ $article->title ?? 'Article' }}
                        </span>
                    </li>
                </ol>
            </nav>

            <h3 class="m-0 p-0">{{ $article->title ?? 'Article' }}</h3>

            <!-- Article Meta -->
            <div class="article-meta">
                <div class="row">
                    <div class="col-md-6 mt-2">
                        @if($article->published_date)
                        <p class="small text-muted m-0">

                            Published: {{ $article->published_date->format('F d, Y') }}
                        </p>
                        @endif
                        @if($article->doi)
                        <p class="small text-muted m-0">

                            DOI: <a href="https://doi.org/{{ $article->doi }}" class="academic-link" target="_blank">{{
                                $article->doi }}</a>
                        </p>
                        @endif
                        {{-- @if($article->category)
                        <p class="small text-muted m-0">
                            <i class="fas fa-tag me-2"></i>
                            Category: <span class="badge bg-infos">{{ $article->category->name }}</span>
                        </p>
                        @endif --}}
                    </div>
                    <div class="col-md-6 text-md-end">
                        <p class="small text-muted m-0">

                            {{ number_format($article->views ?? 0) }} views
                        </p>
                        <p class="small text-muted m-0">

                            {{ number_format($article->downloads ?? 0) }} downloads
                        </p>
                        {{-- <p class="small text-muted m-0">
                            <i class="fas fa-file-alt me-2"></i>
                            Article ID: {{ $article->id ?? 'N/A' }}
                        </p> --}}
                    </div>
                </div>
            </div>

            <!-- Cover Image -->
            @if($article->cover_image)
            <div class="mb-4">
                <div class="cover-image-container">
                    <img src="{{ Storage::url($article->cover_image) }}" alt="Article Cover" class="article-cover">
                    <div class="cover-image-overlay">
                        <i class="fas fa-image"></i>
                    </div>
                </div>
            </div>
            @endif

            <!-- Abstract -->
            @if($article->abstract)
            <div class="mb-4">
                <h5 class="fw-semibold mb-2">Abstract</h5>
                <p class="text-muted"  style="text-align:justify;text-justify:inter-word;">{{ $article->abstract }}</p>
            </div>
            @endif

            <!-- Keywords -->
            {{-- @if($article->keywords)
            <div class="mb-4">
                <h6 class="fw-semibold mb-2">Keywords</h6>
                <div class="d-flex flex-wrap gap-2">
                    @foreach(explode(',', $article->keywords) as $keyword)
                    <span class="badge bg-secondary">{{ trim($keyword) }}</span>
                    @endforeach
                </div>
            </div>
            @endif --}}

            <!-- References -->
            @if($article->references)
            <div class="mt-5">
                <h5 class="fw-semibold mb-3">References</h5>
                <div class="references">
                    {!! $article->references !!}
                </div>
            </div>
            @endif

            <!-- Author Information -->
            @if($article->authors && $article->authors->count())
            <div class="mt-5">
                <h5 class="fw-semibold mb-3">Authors</h5>
                <div class="row">
                    @foreach($article->authors as $author)
                    <div class="col-md-6">
                        <div>
                            <h6 class="fw-semibold m-0">{{ $author->name }}</h6>
                            @if($author->affiliation)
                            <p class="small text-muted m-0">{{ $author->affiliation }}</p>
                            @endif
                            @if($author->email)
                            <p class="small m-0">
                                <a href="mailto:{{ $author->email }}" class="academic-link">{{ $author->email }}</a>
                            </p>
                            @endif
                        </div>
                    </div>
                    @endforeach
                </div>
            </div>
            @endif

            <!-- Related Articles -->
            @if(isset($relatedArticles) && $relatedArticles->count() > 0)
            <div class="mt-5">
                <div class="hr-container">
                    <span class="hr-text">Related Articles</span>
                </div>
                <div class="">
                    <div class="sections">
                        <div class="section">
                            <ul class="cmp_article_list articles">
                                @foreach($relatedArticles as $relatedArticle)
                                <li>
                                    <div class="obj_article_summary">
                                        <h3 class="title">
                                            <a id="article-{{ $relatedArticle->id }}"
                                                href="{{ route('article.show', $relatedArticle->slug) }}"
                                                target="_blank">
                                                {{ $relatedArticle->title }}
                                            </a>
                                        </h3>
                                        @if($relatedArticle->doi)
                                        <div id="doi_article-{{ $relatedArticle->id }}" class="doiInSummary">
                                            <strong>
                                                DOI:
                                            </strong>
                                            <a href="https://doi.org/{{ $relatedArticle->doi }}" target="_blank">
                                                https://doi.org/{{ $relatedArticle->doi }}
                                            </a>
                                        </div>
                                        @endif

                                        <div class="meta">
                                            @if($relatedArticle->authors && $relatedArticle->authors->count())
                                            <div class="authors">
                                                {{ $relatedArticle->authors->pluck('name')->join(', ') }}
                                            </div>
                                            @endif

                                            @if($relatedArticle->page_start && $relatedArticle->page_end)
                                            <div class="pages">{{ $relatedArticle->page_start }}-{{
                                                $relatedArticle->page_end }}</div>
                                            @endif
                                        </div>

                                        <ul class="galleys_links">
                                            @if($relatedArticle->pdf_file)
                                            <li>
                                                <a class="obj_galley_link pdf"
                                                    href="{{ route('article.download', $relatedArticle) }}"
                                                    id="article-{{ $relatedArticle->id }}-galley"
                                                    aria-labelledby="article-{{ $relatedArticle->id }}-galley article-{{ $relatedArticle->id }}">
                                                    PDF
                                                </a>
                                            </li>
                                            @endif
                                        </ul>
                                    </div>
                                </li>
                                @endforeach
                            </ul>
                        </div>
                    </div>
                </div>
            </div>
            @endif

        </div><!-- .page -->

    </div><!-- ijmed_cnt_main -->

    <!-- Sidebar -->
    <div class="ijmed_cnt_sidebar" role="complementary">
        <div class="pkp_block block_custom" id="customblock-journal-information">
            <h2 class="title">Journal Information</h2>
            <div class="content">
                <div class="journalcard__metrics">
                    <div class="journalcard__metrics">
                        <span class="sc-hwwEjo cdchLr">
                            <strong>Editor-in-Chief:</strong> Nassera Habbat
                            <span class="jgG6ef">, </span>
                            <span class="jgG6ef">Hassan I University of Settat, Morocco</span>
                        </span>
                    </div>
                    <div class="journalcard__metrics">
                        <span class="sc-hwwEjo cdchLr">
                            <strong>Frequency:&nbsp;</strong>Quarterly
                        </span>
                    </div>
                    <div class="journalcard__metrics">
                        <span class="sc-kPVwWT hZDpyF">
                            <span class="sc-hwwEjo cdchLr">
                                <strong>Submission to First Decision: </strong>15 days
                            </span>
                        </span>
                    </div>
                    <div class="journalcard__metrics">
                        <span class="sc-kPVwWT hZDpyF">
                            <span class="sc-hwwEjo cdchLr">
                                <strong>Submission to Acceptance:</strong> 45 days
                            </span>
                        </span>
                    </div>
                    <div class="journalcard__metrics">
                        <span class="sc-kPVwWT hZDpyF">
                            <span class="sc-hwwEjo cdchLr">
                                <strong>Accept to Publish:</strong> 11 days
                            </span>
                        </span>
                    </div>
                    <div class="journalcard__metrics">
                        <strong>Acceptance Rate: </strong>50%
                    </div>
                    <div class="journalcard__metrics">
                        <span class="sc-kPVwWT hZDpyF">
                            <span class="sc-hwwEjo cdchLr">
                                {{-- <strong>ISSN:</strong> 3009-576X --}}
                            </span>
                        </span>
                    </div>
                    
                </div>
            </div>
        </div>

        <!-- Article Actions -->
        <div class="pkp_block block_article_actions">
            <h2 class="pkp_screen_reader">Article Actions</h2>
            <div class="content">

                <div class="d-grid gap-2 mb-3">
                    @if($article->pdf_file)
                    <a href="{{ route('article.download', $article) }}" class="button-home w-100 text-center">
                        <i class="fas fa-download me-2"></i>Download PDF
                    </a>
                    @else
                    <button class="button-home w-100 text-center" disabled>
                        <i class="fas fa-download me-2"></i>PDF Not Available
                    </button>
                    @endif
                    <button onclick="shareArticle()" class="button-home">
                        <i class="fas fa-share me-2"></i>Share Article
                    </button>
                    <button onclick="printArticle()" class="button-home">
                        <i class="fas fa-print me-2"></i>Print Article
                    </button>
                </div>
            </div>
        </div>

        

        <!-- Citation -->
        <div class="pkp_block block_citation">
            <h2 class="pkp_screen_reader">Cite This Article</h2>
            <div class="content">
                <div class="mb-3">
                    <label class="form-label small">APA Citation</label>
                    <textarea class="form-control small" rows="3" readonly>
@if($article->authors && $article->authors->count())
{{ $article->authors->first()->name }}@if($article->authors->count() > 1) et al.@endif
@else
Author, A.
@endif
({{ $article->published_date ? $article->published_date->format('Y') : 'n.d.' }}). 
{{ $article->title }}. 
<em>International Journal of Intelligent Management and Data Systems</em>.
@if($article->doi)
https://doi.org/{{ $article->doi }}
@endif
                            </textarea>
                </div>
                <button class="button-home" onclick="copyCitation()">
                    <i class="fas fa-copy me-2"></i>Copy Citation
                </button>
            </div>
        </div>

        <!-- Quick Links -->
        <!-- Removed as per request -->

    </div><!-- ijmed_cnt_sidebar -->

</div><!-- ijmed_cnt_content -->

<style>
    /* Responsive modal for share dialog */
    @media (max-width: 576px) {
        #shareModal .modal-dialog {
            max-width: 95vw;
            margin: 1.75rem auto;
        }

        #shareModal .modal-content {
            padding: 0.5rem;
        }
    }
</style>
<script>
    function copyCitation() {
        const textarea = document.querySelector('textarea');
        textarea.select();
        document.execCommand('copy');

        // Show feedback
        const button = document.querySelector('button');
        const originalText = button.innerHTML;
        button.innerHTML = '<i class="fas fa-check me-2"></i>Copied!';
        button.classList.remove('button-home');
        button.classList.add('btn-success');

        setTimeout(() => {
            button.innerHTML = originalText;
            button.classList.remove('btn-success');
            button.classList.add('button-home');
        }, 2000);
    }

    function printArticle() {
        // Create a new window for printing
        const printWindow = window.open('', '_blank');
        const currentUrl = window.location.href;
        const articleTitle = '{{ $article->title }}';
        const articleAuthors = '{{ $article->authors ? $article->authors->pluck("name")->join(", ") : "" }}';
        const articleAbstract = '{{ $article->abstract ?: "" }}';
        const articleContent = '{{ $article->content ?: "" }}';
        const articleDoi = '{{ $article->doi ?: "" }}';
        const articleDate = '{{ $article->published_date ? $article->published_date->format("F d, Y") : "" }}';

        printWindow.document.write(`
        <!DOCTYPE html>
        <html>
        <head>
            <title>${articleTitle} - IJIMDS</title>
            <style>
                body { font-family: Arial, sans-serif; line-height: 1.6; margin: 20px; }
                .header { text-align: center; border-bottom: 2px solid #333; padding-bottom: 20px; margin-bottom: 30px; }
                .title { font-size: 24px; font-weight: bold; margin-bottom: 10px; }
                .authors { font-size: 16px; color: #666; margin-bottom: 10px; }
                .meta { font-size: 14px; color: #888; margin-bottom: 20px; }
                .abstract { background: #f9f9f9; padding: 15px; margin: 20px 0; border-left: 4px solid #007bff; }
                .abstract h3 { margin-top: 0; }
                .content { margin: 30px 0; }
                .footer { margin-top: 40px; padding-top: 20px; border-top: 1px solid #ddd; font-size: 12px; color: #666; text-align: center; }
                @media print {
                    body { margin: 0; }
                    .no-print { display: none; }
                }
            </style>
        </head>
        <body>
            <div class="header">
                <div class="title">${articleTitle}</div>
                <div class="authors">${articleAuthors}</div>
                <div class="meta">
                    International Journal of Intelligent Management and Data Systems  (IJIMDS)<br>
                    ${articleDate}${articleDoi ? '<br>DOI: ' + articleDoi : ''}
                </div>
            </div>
            
            ${articleAbstract ? `
            <div class="abstract">
                <h3>Abstract</h3>
                <p>${articleAbstract}</p>
            </div>
            ` : ''}
            
            <div class="content">
                ${articleContent || '<p>Article content not available for printing.</p>'}
            </div>
            
            <div class="footer">
                <p>Printed from: ${currentUrl}</p>
                <p>International Journal of Intelligent Management and Data Systems  (IJIMDS) - ISSN: 3009-576X</p>
                <p>© ${new Date().getFullYear()} Scientific Research Discovery (SRD)</p>
            </div>
            
            <script>
                window.onload = function() {
                    window.print();
                    window.onafterprint = function() {
                        window.close();
                    };
                };
            <\\/script>
        </body>
        </html>
    `);

        printWindow.document.close();
    }

    function shareArticle() {
        const articleTitle = @json($article -> title);
        const articleUrl = window.location.href;
        const articleAuthors = @json($article -> authors ? $article -> authors -> pluck('name') -> join(', ') : '');
        const shareText = `${articleTitle} by ${articleAuthors} - International Journal of Intelligent Management and Data Systems  (IJIMDS)`;
        if (navigator.share) {
            navigator.share({
                title: articleTitle,
                text: shareText,
                url: articleUrl
            }).catch(console.error);
        } else {
            showSimpleShareModal(articleTitle, shareText, articleUrl);
        }
    }

    function showSimpleShareModal(title, text, url) {
        // Remove existing modal if any
        const existingModal = document.getElementById('shareModal');
        if (existingModal) existingModal.remove();
        // Modal HTML
        const modalHTML = `
        <div id="shareModal" class="modal fade show" style="display: block; background: rgba(0,0,0,0.5); z-index: 2000;">
            <div class="modal-dialog modal-dialog-centered">
                <div class="modal-content">
                    <div class="modal-header">
                        <h5 class="modal-title">
                            <i class="fas fa-share me-2"></i>Share Article
                        </h5>
                        <button type="button" class="btn-close" onclick="closeShareModal()"></button>
                    </div>
                    <div class="modal-body">
                        <div class="row g-2">
                            <div class="col-6">
                                <button class="button-home" onclick="copyArticleLink('${url}'); closeShareModal();">
                                    <i class="fas fa-link me-2"></i>Copy Link
                                </button>
                            </div>
                            <div class="col-6">
                                <button class="button-home" onclick="shareViaEmail('${title}', '${text}', '${url}'); closeShareModal();">
                                    <i class="fas fa-envelope me-2"></i>Email
                                </button>
                            </div>
                            <div class="col-6">
                                <button class="button-home" onclick="shareViaTwitter('${text}', '${url}'); closeShareModal();">
                                    <i class="fab fa-twitter me-2"></i>Twitter
                                </button>
                            </div>
                            <div class="col-6">
                                <button class="button-home" onclick="shareViaLinkedIn('${title}', '${text}', '${url}'); closeShareModal();">
                                    <i class="fab fa-linkedin me-2"></i>LinkedIn
                                </button>
                            </div>
                            <div class="col-6">
                                <button class="button-home" onclick="shareViaFacebook('${url}'); closeShareModal();">
                                    <i class="fab fa-facebook me-2"></i>Facebook
                                </button>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    `;
        document.body.insertAdjacentHTML('beforeend', modalHTML);
        // Close modal when clicking outside
        document.getElementById('shareModal').addEventListener('click', function (e) {
            if (e.target === this) closeShareModal();
        });
        // Trap focus inside modal for accessibility
        setTimeout(function () {
            const firstBtn = document.querySelector('#shareModal button.button-home');
            if (firstBtn) firstBtn.focus();
        }, 100);
    }

    function closeShareModal() {
        const modal = document.getElementById('shareModal');
        if (modal) modal.remove();
    }

    function copyArticleLink(url) {
        navigator.clipboard.writeText(url).then(() => {
            showShareFeedback('Link copied to clipboard!');
        }).catch(() => {
            // Fallback for older browsers
            const textArea = document.createElement('textarea');
            textArea.value = url;
            document.body.appendChild(textArea);
            textArea.select();
            document.execCommand('copy');
            document.body.removeChild(textArea);
            showShareFeedback('Link copied to clipboard!');
        });
    }

    function shareViaEmail(title, text, url) {
        const subject = encodeURIComponent(title);
        const body = encodeURIComponent(`${text}\n\nRead the full article: ${url}`);
        window.open(`mailto:?subject=${subject}&body=${body}`);
    }

    function shareViaTwitter(text, url) {
        const twitterText = encodeURIComponent(text);
        const twitterUrl = encodeURIComponent(url);
        window.open(`https://twitter.com/intent/tweet?text=${twitterText}&url=${twitterUrl}`);
    }

    function shareViaLinkedIn(title, text, url) {
        const linkedInUrl = encodeURIComponent(url);
        const linkedInTitle = encodeURIComponent(title);
        const linkedInSummary = encodeURIComponent(text);
        window.open(`https://www.linkedin.com/sharing/share-offsite/?url=${linkedInUrl}&title=${linkedInTitle}&summary=${linkedInSummary}`);
    }

    function shareViaFacebook(url) {
        const facebookUrl = encodeURIComponent(url);
        window.open(`https://www.facebook.com/sharer/sharer.php?u=${facebookUrl}`);
    }

    function showShareFeedback(message) {
        // Create feedback toast
        const toastHTML = `
        <div id="shareToast" class="position-fixed top-0 end-0 p-3" style="z-index: 1050;">
            <div class="toast show" role="alert">
                <div class="toast-header">
                    <i class="fas fa-check-circle text-success me-2"></i>
                    <strong class="me-auto">Success</strong>
                    <button type="button" class="btn-close" onclick="closeShareToast()"></button>
                </div>
                <div class="toast-body">
                    ${message}
                </div>
            </div>
        </div>
    `;
        document.body.insertAdjacentHTML('beforeend', toastHTML);
        setTimeout(closeShareToast, 3000);
    }

    function closeShareToast() {
        const toast = document.getElementById('shareToast');
        if (toast) toast.remove();
    }
</script>
@endsection