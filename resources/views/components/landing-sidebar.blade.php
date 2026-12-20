
<div class="ijmed_cnt_sidebar left" role="complementary">
@if (isset($sidebarData))
            <div class="pkp_block block_custom" id="customblock-journal-information">
            <h2 class="title">Journal Information</h2>
            <div class="content">
                <div class="journalcard__metrics" style="text-align:justify;text-justify:inter-character;">
                    <div class="journalcard__metrics">
                        <span class="sc-hwwEjo cdchLr">
                            <strong>Editor-in-Chief:</strong> {{ $sidebarData->editor_in_chief }}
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
                        <strong>ISSN:</strong> 3119-6047
                    </div>


                </div>
            </div>
        </div>
@endif       


        <div class="pkp_block block_make_submission">
            <h2 class="pkp_screen_reader">
                Make a Submission
            </h2>
            <div class="content">
                <a class="block_make_submission_link" href="{{ route('make-submission') }}">
                    Make a Submission
                </a>
            </div>
        </div>

        @if (isset($categories) && $categories->count() > 0)
            <div class="pkp_block block_keyword_cloud">
                <h2 class="title">Keywords</h2>
                <div class="content" id="wordcloud">
                    <svg viewBox="0 0 300 200" width="100%">
                        <g transform="translate(150,100)scale(1)">
                            @foreach ($categories as $index => $category)
                                <text class="keyword" text-anchor="middle"
                                    transform="translate({{ rand(-100, 100) }},{{ rand(-80, 80) }})rotate({{ rand(-90, 90) }})"
                                    style="font-size: {{ rand(14, 20) }}px; font-family: serif; fill: {{ ['#1f77b4', '#ff7f0e', '#2ca02c', '#d62728', '#9467bd', '#8c564b', '#e377c2', '#7f7f7f', '#bcbd22', '#17becf'][$index % 10] }}; cursor: pointer; opacity: 0.7;">
                                    {{ $category->name }}
                                </text>
                            @endforeach
                        </g>
                    </svg>
                </div>

                <script>
                    function randomColor() {
                        var cores = ['#1f77b4', '#ff7f0e', '#2ca02c', '#d62728', '#9467bd', '#8c564b', '#e377c2', '#7f7f7f', '#bcbd22',
                            '#17becf'
                        ];
                        return cores[Math.floor(Math.random() * cores.length)];
                    }

                    document.addEventListener("DOMContentLoaded", function() {
                        var keywords = [
                            @foreach ($categories as $category)
                                {
                                    "text": "{{ $category->name }}",
                                    "size": 1
                                }
                                @if (!$loop->last)
                                    ,
                                @endif
                            @endforeach
                        ];

                        var totalWeight = 0;
                        var blockWidth = 300;
                        var blockHeight = 200;
                        var transitionDuration = 200;
                        var length_keywords = keywords.length;
                        var layout = d3.layout.cloud();

                        layout.size([blockWidth, blockHeight])
                            .words(keywords)
                            .fontSize(function(d) {
                                return fontSize(+d.size);
                            })
                            .on('end', draw);

                        var svg = d3.select("#wordcloud").append("svg")
                            .attr("viewBox", "0 0 " + blockWidth + " " + blockHeight)
                            .attr("width", '100%');

                        function update() {
                            var words = layout.words();
                            fontSize = d3.scaleLinear().range([16, 34]);
                            if (words.length) {
                                fontSize.domain([+words[words.length - 1].size || 1, +words[0].size]);
                            }
                        }

                        keywords.forEach(function(item, index) {
                            totalWeight += item.size;
                        });

                        update();

                        function draw(words, bounds) {
                            var width = layout.size()[0],
                                height = layout.size()[1];

                            scaling = bounds ?
                                Math.min(
                                    width / Math.abs(bounds[1].x - width / 2),
                                    width / Math.abs(bounds[0].x - width / 2),
                                    height / Math.abs(bounds[1].y - height / 2),
                                    height / Math.abs(bounds[0].y - height / 2),
                                ) / 2 :
                                1;

                            svg
                                .append("g")
                                .attr(
                                    "transform",
                                    "translate(" + [width >> 1, height >> 1] + ")scale(" + scaling + ")",
                                )
                                .selectAll("text")
                                .data(words)
                                .enter().append("text")
                                .style("font-size", function(d) {
                                    return d.size + "px";
                                })
                                .style("font-family", 'serif')
                                .style("fill", randomColor)
                                .style('cursor', 'pointer')
                                .style('opacity', 0.7)
                                .attr('class', 'keyword')
                                .attr("text-anchor", "middle")
                                .attr("transform", function(d) {
                                    return "translate(" + [d.x, d.y] + ")rotate(" + d.rotate + ")";
                                })
                                .text(function(d) {
                                    return d.text;
                                })
                                .on("click", function(d, i) {
                                    window.location = "{{ route('articles') }}?category=" + encodeURIComponent(d.text);
                                })
                                .on("mouseover", function(d, i) {
                                    d3.select(this).transition()
                                        .duration(transitionDuration)
                                        .style('font-size', function(d) {
                                            return (d.size + 3) + "px";
                                        })
                                        .style('opacity', 1);
                                })
                                .on("mouseout", function(d, i) {
                                    d3.select(this).transition()
                                        .duration(transitionDuration)
                                        .style('font-size', function(d) {
                                            return d.size + "px";
                                        })
                                        .style('opacity', 0.7);
                                })
                                .on('resize', function() {
                                    update()
                                });
                        }

                        layout.start();
                    });
                </script>
            </div>
        @endif

        @if (isset($mostViewedArticles) && $mostViewedArticles->count() > 0)
            <div class="pkp_block block_developed_by" style="text-align:justify;text-justify:inter-word;">
                <div class="content">
                    <span class="title">Most Read</span>
                    <ul class="most_read">
                        @foreach ($mostViewedArticles as $article)
                            <li class="most_read_article">
                                <div class="most_read_article_title">
                                    <a
                                        href="{{ route('article.show', $article->slug) }}">{{ Str::limit($article->title, 80) }}</a>
                                </div>
                                <div class="most_read_article_journal">
                                    <span class="fa fa-eye"></span> {{ number_format($article->views ?? 0) }}
                                </div>
                            </li>
                        @endforeach
                    </ul>
                </div>
            </div>
        @endif

    </div><!-- pkp_sidebar.left -->

