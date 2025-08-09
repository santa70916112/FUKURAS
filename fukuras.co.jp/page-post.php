<?php 
    get_header();
?>
<script>
    // Category Filter Functionality
    document.addEventListener('DOMContentLoaded', function() {
        const categoryFilters = document.querySelectorAll('.category-filter');
        const blogCards = document.querySelectorAll('.blog-card');
        
        categoryFilters.forEach(filter => {
            filter.addEventListener('click', function() {
                // Remove active class from all filters
                categoryFilters.forEach(f => f.classList.remove('active'));
                // Add active class to clicked filter
                this.classList.add('active');
                
                const selectedCategory = this.getAttribute('data-category');
                
                // Show/hide blog cards based on category
                blogCards.forEach(card => {
                    if (selectedCategory === 'all' || card.getAttribute('data-category') === selectedCategory) {
                        card.style.display = 'block';
                    } else {
                        card.style.display = 'none';
                    }
                });
            });
        });
        
        // Pagination Functionality
        const paginationItems = document.querySelectorAll('.pagination-item');
        const paginationArrow = document.querySelector('.pagination-arrow');
        
        paginationItems.forEach(item => {
            item.addEventListener('click', function() {
                // Remove active class from all pagination items
                paginationItems.forEach(p => p.classList.remove('active'));
                // Add active class to clicked item
                this.classList.add('active');
                
                // Here you would typically load the corresponding page content
                // For now, we'll just show a console message
                console.log('Page ' + this.textContent + ' selected');
            });
        });
        
        // Next page arrow functionality
        if (paginationArrow) {
            paginationArrow.addEventListener('click', function() {
                const currentActive = document.querySelector('.pagination-item.active');
                const nextItem = currentActive.nextElementSibling;
                
                if (nextItem && nextItem.classList.contains('pagination-item')) {
                    paginationItems.forEach(p => p.classList.remove('active'));
                    nextItem.classList.add('active');
                    console.log('Next page selected');
                }
            });
        }
    });
</script>

<body>
    <!-- Google Tag Manager (noscript) -->
    <noscript><iframe src="https://www.googletagmanager.com/ns.html?id=GTM-TMXP3H53" height="0" width="0"
            style="display:none;visibility:hidden"></iframe></noscript>
    <!-- End Google Tag Manager (noscript) -->

    <header id="header" class="header-back">
        <div class="headerContent top-header-div">
            <h1 class="headerLogo">
                <a href="">
                    <span>業界15年のキャリアを通じて培った提案力</span>
                    <img class="headerLogoImage" src="<?php echo get_stylesheet_directory_uri(); ?>/images/headerLogo.png" alt="株式会社FUKURAS">
                </a>
            </h1>
            <div id="nav_content" class="headerNav">
                <ul>
                    <li class="linkedList"><a href="<?php echo site_url();?>/fukuras.co.jp/corporation">法人のお客様</a>
                    <li class="linkedList"><a href="<?php echo site_url();?>/fukuras.co.jp/individual">個人のお客様</a>
                    <li class="linkedList"><a href="">強み</a>

                    </li>
                    <li class="linkedList"><a href="<?php echo site_url();?>/fukuras.co.jp/company">会社概要</a></li>
                    <li class="linkedList"><a href="<?php echo site_url();?>/fukuras.co.jp/recruit">採用情報</a></li>
                    <li class="linkedList"><a href="<?php echo site_url();?>/fukuras.co.jp/contact">お問い合わせ</a></li>
                    <li class="linkedList"><a href="<?php echo site_url();?>/fukuras.co.jp/post">ブログ</a></li>
                </ul>
                <a href="" class="instaLink sp">
                    <img src="<?php echo get_stylesheet_directory_uri(); ?>/images/Insta_gradient.svg" alt="">
                </a>
            </div>
            <div class="headerLink top-header pc">
                <a href="" class="instaLink">
                    <img src="<?php echo get_stylesheet_directory_uri(); ?>/images/camera-black.png" alt="">
                </a>
                <a href="" target="_blank" class="headerLineLink top-header-icon pc rounded-icon">
                    <div class="top-header header-icon-button">
                        <img src="<?php echo get_stylesheet_directory_uri(); ?>/images/LINE.png" alt="">
                        <p>無料相談</p>
                    </div>
                </a>
                <a href="" class="rounded-icon headerDocumentLink top-header-icon pc">
                    <div class="top-header header-icon-button"><img class="document-icon-add"
                            src="<?php echo get_stylesheet_directory_uri(); ?>/images/document.png">資料請求</div>
                </a>
            </div>
            <button id="nav-open" class="hamburgerBtn sp container" onclick="myFunction(this)">
                <span class="bar1"></span>
                <span class="bar2"></span>
                <span class="bar3"></span>
            </button>
        </div>
    </header>

    <main>
        <div class="bana bana-back">
            <div class="circle-left">
                <div class="small-circle-left small-circle-margin">
                    <div class="small-circle"></div>
                    <p>ブログ</p>
                </div>
                <div class="small-div"></div>
            </div>
        </div>
        
        <!-- Blog Listing Section -->
        <section class="blog-listing-section">
            <div class="blog-listing-container">
                <h2 class="blog-listing-title">ブログ一覧</h2>
                
                <!-- Category Filter Buttons -->
                <div class="blog-category-filters">
                    <button class="category-filter active" data-category="all">ALL</button>
                    <button class="category-filter" data-category="notice">お知らせ</button>
                    <button class="category-filter" data-category="category1">カテゴリ</button>
                    <button class="category-filter" data-category="category2">カテゴリ</button>
                </div>
                
                <!-- Blog Cards Grid -->
                <div class="blog-cards-grid">
                    <!-- Blog Card 1 -->
                    <div class="blog-card" data-category="notice">
                        <div class="blog-card-image">
                            <div class="new-tag">NEW</div>
                        </div>
                        <div class="blog-card-content">
                            <span class="blog-category">お知らせ</span>
                            <h3 class="blog-title">タイトル</h3>
                            <p class="blog-date">2025.07.01</p>
                        </div>
                    </div>
                    
                    <!-- Blog Card 2 -->
                    <div class="blog-card" data-category="category1">
                        <div class="blog-card-image"></div>
                        <div class="blog-card-content">
                            <span class="blog-category">カテゴリ</span>
                            <h3 class="blog-title">タイトル</h3>
                            <p class="blog-date">2025.06.28</p>
                        </div>
                    </div>
                    
                    <!-- Blog Card 3 -->
                    <div class="blog-card" data-category="category2">
                        <div class="blog-card-image"></div>
                        <div class="blog-card-content">
                            <span class="blog-category">カテゴリ</span>
                            <h3 class="blog-title">タイトル</h3>
                            <p class="blog-date">2025.06.25</p>
                        </div>
                    </div>
                    
                    <!-- Blog Card 4 -->
                    <div class="blog-card" data-category="notice">
                        <div class="blog-card-image"></div>
                        <div class="blog-card-content">
                            <span class="blog-category">お知らせ</span>
                            <h3 class="blog-title">タイトル</h3>
                            <p class="blog-date">2025.06.22</p>
                        </div>
                    </div>
                    
                    <!-- Blog Card 5 -->
                    <div class="blog-card" data-category="category1">
                        <div class="blog-card-image"></div>
                        <div class="blog-card-content">
                            <span class="blog-category">カテゴリ</span>
                            <h3 class="blog-title">タイトル</h3>
                            <p class="blog-date">2025.06.19</p>
                        </div>
                    </div>
                    
                    <!-- Blog Card 6 -->
                    <div class="blog-card" data-category="category2">
                        <div class="blog-card-image"></div>
                        <div class="blog-card-content">
                            <span class="blog-category">カテゴリ</span>
                            <h3 class="blog-title">タイトル</h3>
                            <p class="blog-date">2025.06.16</p>
                        </div>
                    </div>
                    
                    <!-- Blog Card 7 -->
                    <div class="blog-card" data-category="notice">
                        <div class="blog-card-image"></div>
                        <div class="blog-card-content">
                            <span class="blog-category">お知らせ</span>
                            <h3 class="blog-title">タイトル</h3>
                            <p class="blog-date">2025.06.13</p>
                        </div>
                    </div>
                    
                    <!-- Blog Card 8 -->
                    <div class="blog-card" data-category="category1">
                        <div class="blog-card-image"></div>
                        <div class="blog-card-content">
                            <span class="blog-category">カテゴリ</span>
                            <h3 class="blog-title">タイトル</h3>
                            <p class="blog-date">2025.06.10</p>
                        </div>
                    </div>
                </div>
                
                <!-- Pagination -->
                <div class="blog-pagination">
                    <span class="pagination-item active">1</span>
                    <span class="pagination-item">2</span>
                    <span class="pagination-arrow">&#8250;</span>
                </div>
            </div>
        </section>
        
         <section id="contactArea"> 
            <div class="contactCard">
                <div class="contactAreaContent">
                    <span style="font-size: 50px;"><b>Contact</b></span><br>
                    <span>お問い合わせ</span>
                    <p class="contactUpperText">
                        太陽光発電・オール電化・リフォームのことならお気軽にお問い合わせください。
                    </p>
                    <div class="contactLink">
                        <a style="padding-inline: 10%;" href="" target="_blank" class="lineLink">
                            <img src="<?php echo get_stylesheet_directory_uri(); ?>/images/LINE.png" alt="LINE">
                            <span style="font-size: 14px;">LINEで無料相談</span>
                            <span class="arrow">&#8250;</span>
                        </a>
                        <a href="" class="documentDL title-button">
                            <span class="icon"><img src="<?php echo get_stylesheet_directory_uri(); ?>/images/document-icon.png" alt="資料"></span>
                            <span style="font-size: 14px;">資料のダウンロードはこちら</span>
                            <span class="arrow">&#8250;</span>
                        </a>
                    </div>
                    <div class="lawyerLink">
                        <img src="<?php echo get_stylesheet_directory_uri(); ?>/images/bottomBanner.jpg" alt="弁護士費用保険「事業者のミカタ」">
                    </div>
                </div>
            </div>
            <p class="contactBottomText"><b class="slash-title">\
                </b><b class="slash-title-name">太陽光発電や蓄電池に関するトラブルでお困りの方へ</b><b class="slash-title">
                    /</b><br>私たちは専門的な相談を受け付けています。<br class="pc">近年、再生可能エネルギーの導入が進む中で、多くの住宅において太陽光発電システムが導入されていますが、<br
                    class="pc">その分、トラブルや不具合が発生するケースも増えています。例えばパネルの発電効率低下やパワコンの効率低下、<br
                    class="pc">蓄電池の劣化、設置業者とのトラブルなど、多岐にわたる問題に対応いたします。</p>
        </section> 
    </main>

<?php
    get_footer(); 
?>